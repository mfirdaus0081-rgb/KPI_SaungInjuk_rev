<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('periode_valid')) {
	/**
	 * Validasi format periode YYYY-MM.
	 */
	function periode_valid($periode)
	{
		if (!is_string($periode) || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
			return FALSE;
		}
		list($tahun, $bulan) = array_map('intval', explode('-', $periode));
		return checkdate($bulan, 1, $tahun);
	}
}

if (!function_exists('tanggal_valid')) {
	function tanggal_valid($tanggal)
	{
		if (!is_string($tanggal) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
			return FALSE;
		}
		list($tahun, $bulan, $hari) = array_map('intval', explode('-', $tanggal));
		return checkdate($bulan, $hari, $tahun);
	}
}

if (!function_exists('periode_berjalan')) {
	function periode_berjalan()
	{
		return date('Y-m');
	}
}

if (!function_exists('pengaturan_semua')) {
	/**
	 * Baca seluruh pengaturan key-value sekali per request.
	 * Parameter $reset dipakai setelah penyimpanan dalam request yang sama.
	 */
	function pengaturan_semua($reset = FALSE)
	{
		static $cache = NULL;
		if ($reset) {
			$cache = NULL;
		}
		if ($cache !== NULL) {
			return $cache;
		}
		$cache = array();
		$ci =& get_instance();
		if (is_object($ci) && isset($ci->db) && $ci->db->table_exists('pengaturan')) {
			foreach ($ci->db->get('pengaturan')->result_array() as $row) {
				$cache[$row['kunci']] = $row['nilai'];
			}
		}
		return $cache;
	}
}

if (!function_exists('pengaturan_nilai')) {
	function pengaturan_nilai($kunci, $default = NULL)
	{
		$semua = pengaturan_semua();
		if (array_key_exists($kunci, $semua)) {
			return $semua[$kunci];
		}
		return $default;
	}
}

if (!function_exists('pengaturan_label')) {
	function pengaturan_label($kunci)
	{
		$labels = array(
			'nama_rumah_makan' => 'Nama rumah makan',
			'nama_cabang' => 'Nama cabang',
			'alamat' => 'Alamat',
			'nomor_telepon' => 'Nomor telepon',
			'periode_default' => 'Periode default',
			'tenggat_input_hari' => 'Tenggat input',
			'pengingat_tenggat_aktif' => 'Tampilkan pengingat tenggat',
			'skala_nilai_utama' => 'Skala nilai utama',
			'min_anggota_regu_tampil' => 'Minimal anggota regu',
		);
		return isset($labels[$kunci]) ? $labels[$kunci] : $kunci;
	}
}

if (!function_exists('pengaturan_nilai_tampilan')) {
	/**
	 * Nilai pengaturan yang ramah dibaca untuk log/toast.
	 */
	function pengaturan_nilai_tampilan($kunci, $nilai)
	{
		$nilai = (string) $nilai;
		if ($kunci === 'periode_default') {
			return $nilai === 'otomatis' ? 'Otomatis (bulan berjalan)' : periode_label($nilai);
		}
		if ($kunci === 'pengingat_tenggat_aktif') {
			return $nilai === '1' ? 'Aktif' : 'Nonaktif';
		}
		if ($kunci === 'tenggat_input_hari') {
			return $nilai . ' hari';
		}
		if ($nilai === '') {
			return '(kosong)';
		}
		if ($kunci === 'skala_nilai_utama') {
			return 'Skala ' . $nilai;
		}
		if ($kunci === 'min_anggota_regu_tampil') {
			return $nilai . ' anggota';
		}
		return $nilai;
	}
}

if (!function_exists('skala_nilai_utama')) {
	/**
	 * Skala tampilan utama nilai: 5 atau 100. Hanya untuk tampilan,
	 * rumus perhitungan di Kpi_calc tidak berubah.
	 */
	function skala_nilai_utama()
	{
		return (string) pengaturan_nilai('skala_nilai_utama', '100') === '5' ? 5 : 100;
	}
}

if (!function_exists('skala_nilai_label')) {
	function skala_nilai_label($skala = NULL)
	{
		$skala = $skala === NULL ? skala_nilai_utama() : (int) $skala;
		return $skala === 5 ? 'Skala 5' : 'Skala 100';
	}
}

if (!function_exists('min_anggota_regu_tampil')) {
	/**
	 * Batas minimal anggota regu aktif agar rata-rata regu tampil ke karyawan.
	 * Batas bawah 3 dikunci sistem; nilai di luar 3-10 dijaga defensif.
	 */
	function min_anggota_regu_tampil()
	{
		$nilai = (int) pengaturan_nilai('min_anggota_regu_tampil', '3');
		if ($nilai < 3) {
			$nilai = 3;
		}
		if ($nilai > 10) {
			$nilai = 10;
		}
		return $nilai;
	}
}

if (!function_exists('profil_judul')) {
	function profil_judul($nama_rumah_makan, $nama_cabang)
	{
		$nama = trim((string) $nama_rumah_makan);
		$cabang = trim((string) $nama_cabang);
		if ($nama !== '' && $cabang !== '') {
			return $nama . ', Cabang ' . $cabang;
		}
		if ($nama !== '') {
			return $nama;
		}
		if ($cabang !== '') {
			return 'Cabang ' . $cabang;
		}
		return 'Rumah Makan Saung Injuk, Cabang Bojongsari';
	}
}

if (!function_exists('periode_default')) {
	function periode_default()
	{
		$nilai = pengaturan_nilai('periode_default', 'otomatis');
		if ($nilai !== 'otomatis' && periode_valid($nilai)) {
			return $nilai;
		}
		return periode_berjalan();
	}
}

if (!function_exists('periode_shift')) {
	function periode_shift($periode, $bulan)
	{
		$date = DateTime::createFromFormat('!Y-m', $periode);
		if (!$date) {
			return periode_berjalan();
		}
		$date->modify(($bulan >= 0 ? '+' : '') . $bulan . ' month');
		return $date->format('Y-m');
	}
}

if (!function_exists('periode_label')) {
	function periode_label($periode)
	{
		if (!periode_valid($periode)) {
			return '-';
		}
		$bulan = array(
			1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
		);
		list($tahun, $nomor) = array_map('intval', explode('-', $periode));
		return $bulan[$nomor] . ' ' . $tahun;
	}
}

if (!function_exists('periode_bulan_options')) {
	function periode_bulan_options($jumlah = 12, $termasuk_depan = 0)
	{
		$options = array();
		$mulai = periode_shift(periode_berjalan(), $termasuk_depan);
		for ($i = 0; $i < $jumlah; $i++) {
			$p = periode_shift($mulai, -$i);
			$options[$p] = periode_label($p);
		}
		// Pastikan periode default tetap tampil di filter meskipun di luar rentang.
		$default = periode_default();
		if (periode_valid($default) && !isset($options[$default])) {
			$options[$default] = periode_label($default);
		}
		krsort($options);
		return $options;
	}
}

if (!function_exists('periode_akhir_bulan')) {
	function periode_akhir_bulan($periode)
	{
		$date = DateTime::createFromFormat('!Y-m', $periode);
		if (!$date) {
			return NULL;
		}
		return $date->format('Y-m-t');
	}
}

if (!function_exists('tanggal_dalam_periode')) {
	function tanggal_dalam_periode($tanggal, $periode)
	{
		return tanggal_valid($tanggal) && substr($tanggal, 0, 7) === $periode;
	}
}

if (!function_exists('format_angka')) {
	function format_angka($nilai, $desimal = 2)
	{
		if ($nilai === NULL || $nilai === '') {
			return '-';
		}
		return number_format((float) $nilai, $desimal, ',', '.');
	}
}

if (!function_exists('format_nilai')) {
	function format_nilai($nilai)
	{
		return format_angka($nilai, 2);
	}
}

if (!function_exists('nilai_utama_dari_hasil')) {
	/**
	 * Ambil nilai utama satu karyawan sesuai skala tampilan (default: skala utama).
	 */
	function nilai_utama_dari_hasil($hasil, $skala = NULL)
	{
		if (!is_array($hasil)) {
			return NULL;
		}
		$skala = $skala === NULL ? skala_nilai_utama() : (int) $skala;
		if ($skala === 5) {
			return isset($hasil['nilai_akhir']) ? $hasil['nilai_akhir'] : NULL;
		}
		return isset($hasil['nilai_skala_100']) ? $hasil['nilai_skala_100'] : NULL;
	}
}

if (!function_exists('nilai_utama_dari_rata')) {
	/**
	 * Konversi tampilan rata-rata kelompok (Kpi_calc menyimpan rata-rata skala 5)
	 * ke skala utama. Hanya pembacaan tampilan, bukan perhitungan ulang skor.
	 */
	function nilai_utama_dari_rata($rata, $skala = NULL)
	{
		if ($rata === NULL || $rata === '') {
			return NULL;
		}
		$skala = $skala === NULL ? skala_nilai_utama() : (int) $skala;
		$nilai = (float) $rata;
		if ($skala === 100) {
			$nilai = $nilai * 20;
		}
		return round($nilai, 2, PHP_ROUND_HALF_UP);
	}
}

if (!function_exists('format_nilai_utama')) {
	function format_nilai_utama($hasil, $skala = NULL)
	{
		return format_nilai(nilai_utama_dari_hasil($hasil, $skala));
	}
}

if (!function_exists('format_nilai_utama_rata')) {
	function format_nilai_utama_rata($rata, $skala = NULL)
	{
		return format_nilai(nilai_utama_dari_rata($rata, $skala));
	}
}

if (!function_exists('format_capaian')) {
	function format_capaian($capaian)
	{
		return $capaian === NULL ? '-' : format_angka($capaian, 2) . '%';
	}
}

if (!function_exists('format_realisasi')) {
	function format_realisasi($nilai, $satuan = '', $tipe = '')
	{
		if ($nilai === NULL) {
			return '-';
		}
		$teks = format_angka($nilai, 2);
		if ($satuan !== '') {
			$teks .= ' ' . $satuan;
		}
		return $teks;
	}
}

if (!function_exists('kategori_class')) {
	function kategori_class($kategori)
	{
		switch ($kategori) {
			case 'Sangat Baik':
				return 'badge-sangat-baik';
			case 'Baik':
				return 'badge-baik';
			case 'Cukup':
				return 'badge-cukup';
			case 'Kurang':
				return 'badge-kurang';
			case 'Sangat Kurang':
				return 'badge-sangat-kurang';
			default:
				return 'badge-neutral';
		}
	}
}

if (!function_exists('badge_kategori')) {
	function badge_kategori($kategori)
	{
		if ($kategori === NULL || $kategori === '') {
			return '<span class="text-muted">-</span>';
		}
		return '<span class="badge ' . kategori_class($kategori) . '">' . html_escape($kategori) . '</span>';
	}
}

if (!function_exists('badge_status')) {
	function badge_status($label, $class)
	{
		return '<span class="badge badge-dot ' . $class . '">' . html_escape($label) . '</span>';
	}
}

if (!function_exists('badge_mode_baca')) {
	/**
	 * Badge "Mode baca" hanya untuk role admin di header halaman penilaian.
	 */
	function badge_mode_baca($role)
	{
		if ($role !== 'admin') {
			return '';
		}
		return '<span class="badge badge-mode-baca">' . ikon_svg('eye') . 'Mode baca</span>';
	}
}

if (!function_exists('inisial_nama')) {
	function inisial_nama($nama)
	{
		$nama = trim((string) $nama);
		if ($nama === '') {
			return '?';
		}
		$kata = preg_split('/\s+/', $nama);
		$depan = function_exists('mb_substr') ? mb_substr($kata[0], 0, 1) : substr($kata[0], 0, 1);
		$belakang = '';
		if (count($kata) > 1) {
			$terakhir = $kata[count($kata) - 1];
			$belakang = function_exists('mb_substr') ? mb_substr($terakhir, 0, 1) : substr($terakhir, 0, 1);
		}
		$inisial = $depan . $belakang;
		return function_exists('mb_strtoupper') ? mb_strtoupper($inisial) : strtoupper($inisial);
	}
}

if (!function_exists('ikon_svg')) {
	/**
	 * Ikon outline inline (gaya Heroicons) tanpa library tambahan.
	 */
	function ikon_svg($nama, $kelas = '')
	{
		$paths = array(
			'dashboard' => '<path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>',
			'realisasi' => '<path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>',
			'penilaian' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>',
			'pengesahan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.746 3.746 0 0 1-3.296 1.043A3.746 3.746 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z"/>',
			'karyawan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>',
			'nilai' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>',
			'password' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z"/>',
			'logout' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>',
			'menu' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>',
			'close' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>',
			'chevron-down' => '<path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/>',
			'arrow-left' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>',
			'arrow-right' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>',
			'plus' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>',
			'info' => '<path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>',
			'warning' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>',
			'check' => '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>',
			'chart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>',
			'clock' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
			'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
			'user' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>',
			'search' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>',
			'eye' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>',
			'settings' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/>',
			'lock' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>',
			'bell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>',
			'shield' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>',
			'list' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>',
		);

		if (!isset($paths[$nama])) {
			return '';
		}

		$kelas = $kelas !== '' ? ' class="' . html_escape($kelas) . '"' : '';
		return '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"' . $kelas . '>' . $paths[$nama] . '</svg>';
	}
}

if (!function_exists('label_kategori')) {
	function label_kategori($nilai)
	{
		if ($nilai === NULL) {
			return NULL;
		}
		$n = round((float) $nilai, 2, PHP_ROUND_HALF_UP);
		if ($n >= 4.50) {
			return 'Sangat Baik';
		}
		if ($n >= 3.75) {
			return 'Baik';
		}
		if ($n >= 3.00) {
			return 'Cukup';
		}
		if ($n >= 2.00) {
			return 'Kurang';
		}
		return 'Sangat Kurang';
	}
}

if (!function_exists('role_label')) {
	function role_label($role)
	{
		$labels = array(
			'karyawan' => 'Karyawan',
			'kepala_cabang' => 'Kepala Cabang',
			'pemilik' => 'Pemilik',
			'admin' => 'Admin',
		);
		return isset($labels[$role]) ? $labels[$role] : ucfirst($role);
	}
}

if (!function_exists('json_aman')) {
	function json_aman($data)
	{
		return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
	}
}

if (!function_exists('menu_aktif')) {
	function menu_aktif($segmen)
	{
		$ci =& get_instance();
		$uri = trim($ci->uri->uri_string(), '/');
		if ($segmen === 'dashboard') {
			return $uri === '' || strpos($uri, 'dashboard') === 0;
		}
		return $uri === $segmen || strpos($uri, $segmen . '/') === 0;
	}
}

if (!function_exists('nilai_status_label')) {
	function nilai_status_label($hasil, $periode)
	{
		if (empty($hasil['lengkap'])) {
			$terisi = isset($hasil['jumlah_terisi']) ? $hasil['jumlah_terisi'] : 0;
			$total = isset($hasil['jumlah_indikator']) ? $hasil['jumlah_indikator'] : 0;
			return array('label' => 'Belum lengkap (' . $terisi . ' dari ' . $total . ' KPI)', 'class' => 'badge-neutral');
		}
		if (!empty($hasil['sementara']) || $periode === periode_berjalan()) {
			return array('label' => 'Sementara', 'class' => 'badge-info');
		}
		return array('label' => 'Final', 'class' => 'badge-success');
	}
}

if (!function_exists('stat_card')) {
	/**
	 * Render partial kartu statistik dengan seluruh kunci opsional terisi
	 * agar nilai dari pemanggilan sebelumnya tidak terbawa.
	 */
	function stat_card($data = array())
	{
		$data = array_merge(array(
			'label' => '',
			'value' => '',
			'value_html' => '',
			'accent' => '',
			'meta' => '',
			'icon' => 'chart',
			'progress' => NULL,
			'link' => '',
			'link_label' => 'Lihat detail',
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/stat_card', $data, TRUE);
	}
}

if (!function_exists('chart_card')) {
	function chart_card($data = array())
	{
		$data = array_merge(array(
			'id' => '',
			'title' => '',
			'subtitle' => '',
			'summary' => '',
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/chart_card', $data, TRUE);
	}
}

if (!function_exists('empty_state')) {
	function empty_state($data = array())
	{
		$data = array_merge(array(
			'icon' => 'info',
			'title' => 'Belum ada data',
			'text' => '',
			'action_url' => '',
			'action_label' => '',
			'action_class' => 'btn btn-primary btn-sm',
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/empty_state', $data, TRUE);
	}
}

if (!function_exists('settings_row')) {
	function settings_row($data = array())
	{
		$data = array_merge(array(
			'id' => '',
			'label' => '',
			'control' => '',
			'helper' => '',
			'error' => '',
			'required' => FALSE,
			'locked' => FALSE,
			'value' => '',
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/settings_row', $data, TRUE);
	}
}

if (!function_exists('switch_control')) {
	function switch_control($data = array())
	{
		$data = array_merge(array(
			'id' => '',
			'name' => '',
			'checked' => FALSE,
			'value' => '1',
			'labelledby' => '',
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/switch', $data, TRUE);
	}
}

if (!function_exists('breadcrumb')) {
	function breadcrumb($items = array())
	{
		$ci =& get_instance();
		return $ci->load->view('partials/breadcrumb', array('items' => $items), TRUE);
	}
}

if (!function_exists('pengingat_tenggat')) {
	function pengingat_tenggat($data = array())
	{
		$ci =& get_instance();
		return $ci->load->view('partials/pengingat_tenggat', $data, TRUE);
	}
}

if (!function_exists('unsaved_bar')) {
	function unsaved_bar($form_id, $label = 'Simpan perubahan')
	{
		$ci =& get_instance();
		return $ci->load->view('partials/unsaved_bar', array('form_id' => $form_id, 'label' => $label), TRUE);
	}
}

if (!function_exists('pengumuman_alert')) {
	/**
	 * Alert pengumuman yang tampil di dashboard semua role.
	 */
	function pengumuman_alert($data = array())
	{
		$data = array_merge(array(
			'judul' => '',
			'isi' => '',
			'tipe' => 'info',
			'preview' => FALSE,
		), $data);
		$ci =& get_instance();
		return $ci->load->view('partials/pratinjau_pengumuman', $data, TRUE);
	}
}

if (!function_exists('pratinjau_pengumuman')) {
	/**
	 * Pratinjau alert pengumuman di halaman pengaturan admin.
	 * Memakai partial yang sama dengan alert di dashboard.
	 */
	function pratinjau_pengumuman($data = array())
	{
		$data = array_merge(array(
			'judul' => '',
			'isi' => '',
			'tipe' => 'info',
			'preview' => TRUE,
		), $data);
		return pengumuman_alert($data);
	}
}
