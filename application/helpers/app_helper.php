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

if (!function_exists('periode_default')) {
	function periode_default()
	{
		return date('Y-m');
	}
}

if (!function_exists('periode_shift')) {
	function periode_shift($periode, $bulan)
	{
		$date = DateTime::createFromFormat('!Y-m', $periode);
		if (!$date) {
			return periode_default();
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
		$mulai = periode_shift(periode_default(), $termasuk_depan);
		for ($i = 0; $i < $jumlah; $i++) {
			$p = periode_shift($mulai, -$i);
			$options[$p] = periode_label($p);
		}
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
				return 'bg-emerald-100 text-emerald-800 ring-emerald-200';
			case 'Baik':
				return 'bg-green-100 text-green-800 ring-green-200';
			case 'Cukup':
				return 'bg-amber-100 text-amber-800 ring-amber-200';
			case 'Kurang':
				return 'bg-orange-100 text-orange-800 ring-orange-200';
			case 'Sangat Kurang':
				return 'bg-red-100 text-red-800 ring-red-200';
			default:
				return 'bg-slate-100 text-slate-600 ring-slate-200';
		}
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
			return array('label' => 'Belum lengkap (' . $terisi . ' dari ' . $total . ' KPI)', 'class' => 'bg-slate-100 text-slate-600 ring-slate-200');
		}
		if (!empty($hasil['sementara']) || $periode === periode_default()) {
			return array('label' => 'Sementara', 'class' => 'bg-sky-100 text-sky-800 ring-sky-200');
		}
		return array('label' => 'Final', 'class' => 'bg-emerald-100 text-emerald-800 ring-emerald-200');
	}
}
