<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_role('admin');
		$this->load->model('Pengaturan_model', 'pengaturan_model');
		$this->load->model('Periode_model', 'periode_model');
		$this->load->model('Pengumuman_model', 'pengumuman_model');
		$this->load->model('Regu_model', 'regu_model');
		$this->load->model('Log_model', 'log_model');
	}

	public function index()
	{
		$data = array(
			'judul' => 'Pengaturan - KPI Saung Injuk',
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengaturan/index', $data);
	}

	public function profilCabang()
	{
		$kunci = array('nama_rumah_makan', 'nama_cabang', 'alamat', 'nomor_telepon');
		$tersimpan = $this->pengaturan_model->get_nilai_tersimpan($kunci);
		$nilai = $tersimpan;
		$errors = array();

		if ($this->input->method() === 'post') {
			$input = array(
				'nama_rumah_makan' => trim((string) $this->input->post('nama_rumah_makan', TRUE)),
				'nama_cabang' => trim((string) $this->input->post('nama_cabang', TRUE)),
				'alamat' => trim((string) $this->input->post('alamat', TRUE)),
				'nomor_telepon' => trim((string) $this->input->post('nomor_telepon', TRUE)),
			);
			$nilai = $input;

			$nama_rm = $input['nama_rumah_makan'];
			if ($nama_rm === '') {
				$errors['nama_rumah_makan'] = 'Nama rumah makan wajib diisi.';
			} elseif ($this->panjang_teks($nama_rm) < 3) {
				$errors['nama_rumah_makan'] = 'Nama rumah makan minimal 3 karakter.';
			} elseif ($this->panjang_teks($nama_rm) > 100) {
				$errors['nama_rumah_makan'] = 'Nama rumah makan maksimal 100 karakter.';
			}

			$nama_cabang = $input['nama_cabang'];
			if ($nama_cabang === '') {
				$errors['nama_cabang'] = 'Nama cabang wajib diisi.';
			} elseif ($this->panjang_teks($nama_cabang) > 60) {
				$errors['nama_cabang'] = 'Nama cabang maksimal 60 karakter.';
			}

			if ($this->panjang_teks($input['alamat']) > 200) {
				$errors['alamat'] = 'Alamat maksimal 200 karakter.';
			}

			$telepon = $input['nomor_telepon'];
			if ($telepon !== '') {
				if ($this->panjang_teks($telepon) > 30) {
					$errors['nomor_telepon'] = 'Nomor telepon maksimal 30 karakter.';
				} elseif (!preg_match('/^[0-9+\-\s().]+$/', $telepon)) {
					$errors['nomor_telepon'] = 'Nomor telepon hanya boleh berisi angka, spasi, +, -, dan tanda kurung.';
				}
			}

			if (empty($errors)) {
				$berubah = array();
				foreach ($kunci as $k) {
					if ((string) $input[$k] !== (string) $tersimpan[$k]) {
						$berubah[$k] = array('lama' => (string) $tersimpan[$k], 'baru' => (string) $input[$k]);
					}
				}

				if (empty($berubah)) {
					$this->session->set_flashdata('toast', 'Tidak ada perubahan untuk disimpan.');
					redirect('pengaturan/profil-cabang');
				}

				$baru = array();
				foreach ($berubah as $k => $diff) {
					$baru[$k] = $diff['baru'];
				}

				$this->db->trans_begin();
				$ok = $this->pengaturan_model->set_banyak($baru, (int) $this->user['id']);
				if ($ok) {
					$this->catat_perubahan($berubah);
				}
				if (!$ok || $this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('error', 'Gagal menyimpan profil cabang. Silakan coba lagi.');
					redirect('pengaturan/profil-cabang');
				}
				$this->db->trans_commit();
				pengaturan_semua(TRUE);
				$this->session->set_flashdata('toast', 'Profil cabang disimpan.');
				redirect('pengaturan/profil-cabang');
			}
		}

		$data = array(
			'judul' => 'Profil Cabang - KPI Saung Injuk',
			'breadcrumb' => array(
				array('label' => 'Pengaturan', 'url' => site_url('pengaturan')),
				array('label' => 'Profil cabang'),
			),
			'nilai' => $nilai,
			'errors' => $errors,
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengaturan/profil_cabang', $data);
	}

	public function periode()
	{
		$kunci = array('periode_default', 'tenggat_input_hari', 'pengingat_tenggat_aktif');
		$tersimpan = $this->pengaturan_model->get_nilai_tersimpan($kunci);
		$nilai = $tersimpan;
		$errors = array();

		if ($this->input->method() === 'post') {
			$input = array(
				'periode_default' => trim((string) $this->input->post('periode_default', TRUE)),
				'tenggat_input_hari' => trim((string) $this->input->post('tenggat_input_hari', TRUE)),
				'pengingat_tenggat_aktif' => $this->input->post('pengingat_tenggat_aktif') ? '1' : '0',
			);
			$nilai = $input;

			if ($input['periode_default'] !== 'otomatis' && !periode_valid($input['periode_default'])) {
				$errors['periode_default'] = 'Periode default tidak valid.';
			}

			if (!preg_match('/^\d+$/', $input['tenggat_input_hari'])) {
				$errors['tenggat_input_hari'] = 'Tenggat harus antara 1 dan 15 hari.';
			} else {
				$tenggat = (int) $input['tenggat_input_hari'];
				if ($tenggat < 1 || $tenggat > 15) {
					$errors['tenggat_input_hari'] = 'Tenggat harus antara 1 dan 15 hari.';
				} else {
					$input['tenggat_input_hari'] = (string) $tenggat;
					$nilai['tenggat_input_hari'] = (string) $tenggat;
				}
			}

			if (empty($errors)) {
				$berubah = array();
				foreach ($kunci as $k) {
					if ((string) $input[$k] !== (string) $tersimpan[$k]) {
						$berubah[$k] = array('lama' => (string) $tersimpan[$k], 'baru' => (string) $input[$k]);
					}
				}

				if (empty($berubah)) {
					$this->session->set_flashdata('toast', 'Tidak ada perubahan untuk disimpan.');
					redirect('pengaturan/periode');
				}

				$baru = array();
				foreach ($berubah as $k => $diff) {
					$baru[$k] = $diff['baru'];
				}

				$this->db->trans_begin();
				$ok = $this->pengaturan_model->set_banyak($baru, (int) $this->user['id']);
				if ($ok) {
					$this->catat_perubahan($berubah);
				}
				if (!$ok || $this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('error', 'Gagal menyimpan periode dan tenggat. Silakan coba lagi.');
					redirect('pengaturan/periode');
				}
				$this->db->trans_commit();
				pengaturan_semua(TRUE);
				$this->session->set_flashdata('toast', 'Periode dan tenggat disimpan.');
				redirect('pengaturan/periode');
			}
		}

		$opsi_bulan = periode_bulan_options(18);
		if (periode_valid($nilai['periode_default']) && !isset($opsi_bulan[$nilai['periode_default']])) {
			$opsi_bulan[$nilai['periode_default']] = periode_label($nilai['periode_default']);
		}
		krsort($opsi_bulan);
		$opsi_periode = array('otomatis' => 'Otomatis (bulan berjalan)');
		foreach ($opsi_bulan as $v => $l) {
			$opsi_periode[$v] = $l;
		}

		$data = array(
			'judul' => 'Periode dan Tenggat - KPI Saung Injuk',
			'breadcrumb' => array(
				array('label' => 'Pengaturan', 'url' => site_url('pengaturan')),
				array('label' => 'Periode & tenggat'),
			),
			'nilai' => $nilai,
			'tersimpan' => $tersimpan,
			'errors' => $errors,
			'opsi_periode' => $opsi_periode,
			'daftar_periode' => $this->daftar_periode(),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengaturan/periode', $data);
	}

	public function tutupPeriode()
	{
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!periode_valid($bulan)) {
			$this->session->set_flashdata('error', 'Periode tidak valid.');
			redirect('pengaturan/periode');
		}

		$row = $this->periode_model->get_by_bulan($bulan);
		if ($row && $row['status'] === 'ditutup') {
			$this->session->set_flashdata('error', 'Periode ' . periode_label($bulan) . ' sudah ditutup.');
			redirect('pengaturan/periode');
		}

		$status_lama = $row ? $row['status'] : 'dibuka';
		$this->db->trans_begin();
		$ok = $this->periode_model->tutup($bulan, (int) $this->user['id']);
		if ($ok) {
			$this->log_model->insert(
				(int) $this->user['id'],
				'periode_tutup',
				'Menutup periode ' . periode_label($bulan) . ' (' . $bulan . ')',
				$status_lama,
				'ditutup'
			);
		}
		if (!$ok || $this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Gagal menutup periode ' . periode_label($bulan) . '. Silakan coba lagi.');
			redirect('pengaturan/periode');
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('toast', 'Periode ' . periode_label($bulan) . ' ditutup.');
		redirect('pengaturan/periode');
	}

	public function bukaKembaliPeriode()
	{
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}

		$bulan = trim((string) $this->input->post('bulan', TRUE));
		if (!periode_valid($bulan)) {
			$this->session->set_flashdata('error', 'Periode tidak valid.');
			redirect('pengaturan/periode');
		}

		$row = $this->periode_model->get_by_bulan($bulan);
		if (!$row || $row['status'] !== 'ditutup') {
			$this->session->set_flashdata('error', 'Hanya periode yang ditutup yang dapat dibuka kembali.');
			redirect('pengaturan/periode');
		}

		$alasan = trim((string) $this->input->post('alasan', TRUE));
		$panjang = $this->panjang_teks($alasan);
		if ($panjang < 10) {
			$this->session->set_flashdata('error', 'Alasan buka kembali minimal 10 karakter.');
			redirect('pengaturan/periode');
		}
		if ($panjang > 500) {
			$this->session->set_flashdata('error', 'Alasan buka kembali maksimal 500 karakter.');
			redirect('pengaturan/periode');
		}

		$this->db->trans_begin();
		$ok = $this->periode_model->buka_kembali($bulan, $alasan, (int) $this->user['id']);
		if ($ok) {
			$this->log_model->insert(
				(int) $this->user['id'],
				'periode_buka_kembali',
				'Membuka kembali periode ' . periode_label($bulan) . ' (' . $bulan . '). Alasan: ' . $alasan,
				'ditutup',
				'dibuka'
			);
		}
		if (!$ok || $this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Gagal membuka kembali periode ' . periode_label($bulan) . '. Silakan coba lagi.');
			redirect('pengaturan/periode');
		}
		$this->db->trans_commit();
		$this->session->set_flashdata('toast', 'Periode ' . periode_label($bulan) . ' dibuka kembali untuk koreksi.');
		redirect('pengaturan/periode');
	}

	public function tampilanPrivasi()
	{
		$kunci = array('skala_nilai_utama', 'min_anggota_regu_tampil');
		$tersimpan = $this->pengaturan_model->get_nilai_tersimpan($kunci);
		$nilai = $tersimpan;
		$errors = array();

		if ($this->input->method() === 'post') {
			$input = array(
				'skala_nilai_utama' => trim((string) $this->input->post('skala_nilai_utama', TRUE)),
				'min_anggota_regu_tampil' => trim((string) $this->input->post('min_anggota_regu_tampil', TRUE)),
			);
			$nilai = $input;

			if ($input['skala_nilai_utama'] !== '5' && $input['skala_nilai_utama'] !== '100') {
				$errors['skala_nilai_utama'] = 'Skala nilai utama tidak valid. Pilih Skala 5 atau Skala 100.';
			}

			$min = $input['min_anggota_regu_tampil'];
			if (!preg_match('/^\d+$/', $min)) {
				$errors['min_anggota_regu_tampil'] = 'Minimal anggota regu harus berupa angka bulat 3-10.';
			} else {
				$min_int = (int) $min;
				if ($min_int < 3) {
					$errors['min_anggota_regu_tampil'] = 'Minimal anggota regu tidak boleh kurang dari 3 karena dikunci sistem.';
				} elseif ($min_int > 10) {
					$errors['min_anggota_regu_tampil'] = 'Minimal anggota regu maksimal 10.';
				} else {
					$input['min_anggota_regu_tampil'] = (string) $min_int;
					$nilai['min_anggota_regu_tampil'] = (string) $min_int;
				}
			}

			if (empty($errors)) {
				$berubah = array();
				foreach ($kunci as $k) {
					if ((string) $input[$k] !== (string) $tersimpan[$k]) {
						$berubah[$k] = array('lama' => (string) $tersimpan[$k], 'baru' => (string) $input[$k]);
					}
				}

				if (empty($berubah)) {
					$this->session->set_flashdata('toast', 'Tidak ada perubahan untuk disimpan.');
					redirect('pengaturan/tampilan-privasi');
				}

				$baru = array();
				foreach ($berubah as $k => $diff) {
					$baru[$k] = $diff['baru'];
				}

				$this->db->trans_begin();
				$ok = $this->pengaturan_model->set_banyak($baru, (int) $this->user['id']);
				if ($ok) {
					$this->catat_perubahan($berubah);
				}
				if (!$ok || $this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('error', 'Gagal menyimpan tampilan dan privasi. Silakan coba lagi.');
					redirect('pengaturan/tampilan-privasi');
				}
				$this->db->trans_commit();
				pengaturan_semua(TRUE);
				$this->session->set_flashdata('toast', 'Tampilan dan privasi disimpan.');
				redirect('pengaturan/tampilan-privasi');
			}
		}

		$regu_min = array();
		foreach ($this->regu_model->get_dengan_jumlah_aktif() as $row) {
			$nama_regu = (string) $row['nama'];
			if (stripos($nama_regu, 'regu') !== 0) {
				$nama_regu = 'Regu ' . $nama_regu;
			}
			$regu_min[] = array(
				'nama' => $nama_regu,
				'jumlah' => (int) $row['jumlah_anggota_aktif'],
			);
		}

		$data = array(
			'judul' => 'Tampilan & Privasi - KPI Saung Injuk',
			'breadcrumb' => array(
				array('label' => 'Pengaturan', 'url' => site_url('pengaturan')),
				array('label' => 'Tampilan & privasi'),
			),
			'nilai' => $nilai,
			'tersimpan' => $tersimpan,
			'errors' => $errors,
			'regu_min' => $regu_min,
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengaturan/tampilan_privasi', $data);
	}

	public function pengumuman()
	{
		$tersimpan = $this->pengumuman_model->get_current();
		$nilai = array(
			'judul' => '',
			'isi' => '',
			'tipe' => 'info',
			'tampil_mulai' => date('Y-m-d'),
			'tampil_sampai' => '',
			'aktif' => 0,
		);
		if ($tersimpan) {
			$nilai = array(
				'judul' => $tersimpan['judul'] !== NULL ? (string) $tersimpan['judul'] : '',
				'isi' => (string) $tersimpan['isi'],
				'tipe' => $tersimpan['tipe'] === 'penting' ? 'penting' : 'info',
				'tampil_mulai' => (string) $tersimpan['tampil_mulai'],
				'tampil_sampai' => $tersimpan['tampil_sampai'] !== NULL ? (string) $tersimpan['tampil_sampai'] : '',
				'aktif' => (int) $tersimpan['aktif'] === 1 ? 1 : 0,
			);
		}
		$errors = array();
		$posting = FALSE;

		if ($this->input->method() === 'post') {
			$posting = TRUE;
			$nilai = array(
				'judul' => trim((string) $this->input->post('judul', TRUE)),
				'isi' => trim((string) $this->input->post('isi', TRUE)),
				'tipe' => trim((string) $this->input->post('tipe', TRUE)),
				'tampil_mulai' => trim((string) $this->input->post('tampil_mulai', TRUE)),
				'tampil_sampai' => trim((string) $this->input->post('tampil_sampai', TRUE)),
				'aktif' => $this->input->post('aktif') ? 1 : 0,
			);

			if ($this->panjang_teks($nilai['judul']) > 60) {
				$errors['judul'] = 'Judul maksimal 60 karakter.';
			}

			if ($nilai['aktif'] === 1 && $nilai['isi'] === '') {
				$errors['isi'] = 'Isi pengumuman wajib diisi jika pengumuman ditampilkan.';
			} elseif ($this->panjang_teks($nilai['isi']) > 280) {
				$errors['isi'] = 'Isi pengumuman maksimal 280 karakter.';
			}

			if ($nilai['tipe'] !== 'info' && $nilai['tipe'] !== 'penting') {
				$errors['tipe'] = 'Tipe pengumuman tidak valid.';
			}

			$mulai_valid = tanggal_valid($nilai['tampil_mulai']);
			if ($nilai['tampil_mulai'] === '') {
				$errors['tampil_mulai'] = 'Tanggal tampil mulai wajib diisi.';
			} elseif (!$mulai_valid) {
				$errors['tampil_mulai'] = 'Tanggal tampil mulai tidak valid.';
			}

			if ($nilai['tampil_sampai'] !== '') {
				if (!tanggal_valid($nilai['tampil_sampai'])) {
					$errors['tampil_sampai'] = 'Tanggal tampil sampai tidak valid.';
				} elseif ($mulai_valid && $nilai['tampil_sampai'] < $nilai['tampil_mulai']) {
					$errors['tampil_sampai'] = 'Tanggal tampil sampai harus sama atau setelah tanggal mulai.';
				}
			}

			if (empty($errors)) {
				$baru = array(
					'judul' => $nilai['judul'] !== '' ? $nilai['judul'] : NULL,
					'isi' => $nilai['isi'],
					'tipe' => $nilai['tipe'],
					'tampil_mulai' => $nilai['tampil_mulai'],
					'tampil_sampai' => $nilai['tampil_sampai'] !== '' ? $nilai['tampil_sampai'] : NULL,
					'aktif' => $nilai['aktif'] === 1 ? 1 : 0,
				);

				$lama = NULL;
				if ($tersimpan) {
					$lama = array(
						'judul' => $tersimpan['judul'] !== NULL && $tersimpan['judul'] !== '' ? (string) $tersimpan['judul'] : NULL,
						'isi' => (string) $tersimpan['isi'],
						'tipe' => $tersimpan['tipe'] === 'penting' ? 'penting' : 'info',
						'tampil_mulai' => (string) $tersimpan['tampil_mulai'],
						'tampil_sampai' => $tersimpan['tampil_sampai'] !== NULL && $tersimpan['tampil_sampai'] !== '' ? (string) $tersimpan['tampil_sampai'] : NULL,
						'aktif' => (int) $tersimpan['aktif'] === 1 ? 1 : 0,
					);
				}

				if ($tersimpan && $baru === $lama) {
					$this->session->set_flashdata('toast', 'Tidak ada perubahan untuk disimpan.');
					redirect('pengaturan/pengumuman');
				}

				$this->db->trans_begin();
				$ok = $this->pengumuman_model->simpan($baru, $tersimpan ? (int) $tersimpan['id'] : NULL, (int) $this->user['id']);
				if ($ok) {
					$detail = 'Pengumuman disimpan: ' . ($baru['judul'] !== NULL ? $baru['judul'] : '(tanpa judul)')
						. ' (' . ($baru['aktif'] === 1 ? 'aktif' : 'nonaktif') . ')';
					$this->log_model->insert(
						(int) $this->user['id'],
						'pengumuman_simpan',
						$detail,
						$this->ringkas_pengumuman($lama),
						$this->ringkas_pengumuman($baru)
					);
				}
				if (!$ok || $this->db->trans_status() === FALSE) {
					$this->db->trans_rollback();
					$this->session->set_flashdata('error', 'Gagal menyimpan pengumuman. Silakan coba lagi.');
					redirect('pengaturan/pengumuman');
				}
				$this->db->trans_commit();
				$this->session->set_flashdata(
					'toast',
					$baru['aktif'] === 1
						? 'Pengumuman disimpan dan tampil di dashboard.'
						: 'Pengumuman disimpan sebagai nonaktif.'
				);
				redirect('pengaturan/pengumuman');
			}
		}

		$ada_pengumuman = $tersimpan !== NULL;
		$tampilkan_form = $ada_pengumuman || $posting || $this->input->get('tulis') === '1';
		$punya_aktif = $tersimpan && (int) $tersimpan['aktif'] === 1;

		$data = array(
			'judul' => 'Pengumuman - KPI Saung Injuk',
			'breadcrumb' => array(
				array('label' => 'Pengaturan', 'url' => site_url('pengaturan')),
				array('label' => 'Pengumuman'),
			),
			'nilai' => $nilai,
			'errors' => $errors,
			'ada_pengumuman' => $ada_pengumuman,
			'tampilkan_form' => $tampilkan_form,
			'punya_aktif' => $punya_aktif,
			'catatan_pratinjau' => $this->catatan_pratinjau($nilai),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengaturan/pengumuman', $data);
	}

	private function daftar_periode()
	{
		$baris = $this->periode_model->get_all_dengan_pengguna();
		$map = array();
		$bulan_set = array(periode_berjalan() => TRUE);
		foreach ($baris as $row) {
			$map[$row['bulan']] = $row;
			$bulan_set[$row['bulan']] = TRUE;
		}
		foreach ($this->periode_model->get_bulan_dari_realisasi() as $bulan) {
			if (periode_valid($bulan)) {
				$bulan_set[$bulan] = TRUE;
			}
		}
		krsort($bulan_set);

		$daftar = array();
		foreach (array_keys($bulan_set) as $bulan) {
			if (!periode_valid($bulan)) {
				continue;
			}
			$row = isset($map[$bulan]) ? $map[$bulan] : NULL;
			$ditutup = $row && $row['status'] === 'ditutup';
			$daftar[] = array(
				'bulan' => $bulan,
				'label' => periode_label($bulan),
				'status' => $ditutup ? 'ditutup' : 'dibuka',
				'ditutup_username' => $ditutup && !empty($row['ditutup_username']) ? $row['ditutup_username'] : '',
				'ditutup_pada' => $ditutup && !empty($row['ditutup_pada']) ? $row['ditutup_pada'] : '',
				'jumlah_entri' => $this->periode_model->count_entri($bulan),
				'jumlah_tanpa' => $this->periode_model->count_karyawan_tanpa_realisasi($bulan),
			);
		}
		return $daftar;
	}

	private function catat_perubahan(array $berubah)
	{
		foreach ($berubah as $kunci => $diff) {
			$detail = pengaturan_label($kunci) . ': '
				. pengaturan_nilai_tampilan($kunci, $diff['lama'])
				. ' menjadi '
				. pengaturan_nilai_tampilan($kunci, $diff['baru']);
			$this->log_model->insert(
				(int) $this->user['id'],
				'pengaturan_ubah',
				$detail,
				$diff['lama'],
				$diff['baru']
			);
		}
	}

	private function panjang_teks($teks)
	{
		return function_exists('mb_strlen') ? mb_strlen((string) $teks, 'UTF-8') : strlen((string) $teks);
	}

	private function ringkas_pengumuman($row)
	{
		if (!$row) {
			return NULL;
		}
		$judul = isset($row['judul']) && trim((string) $row['judul']) !== '' ? trim((string) $row['judul']) : '(tanpa judul)';
		$sampai = !empty($row['tampil_sampai']) ? $row['tampil_sampai'] : 'tanpa batas';
		return $judul
			. ' | ' . $row['tipe']
			. ' | ' . $row['tampil_mulai'] . ' s/d ' . $sampai
			. ' | ' . ((int) $row['aktif'] === 1 ? 'Aktif' : 'Nonaktif')
			. ' | ' . $row['isi'];
	}

	private function catatan_pratinjau(array $nilai)
	{
		if ((int) $nilai['aktif'] !== 1) {
			return 'Pratinjau tidak ditampilkan karena switch Tampilkan nonaktif.';
		}
		$mulai = (string) $nilai['tampil_mulai'];
		$sampai = (string) $nilai['tampil_sampai'];
		if (!tanggal_valid($mulai)) {
			return 'Periksa tanggal tampil mulai.';
		}
		if ($sampai !== '' && !tanggal_valid($sampai)) {
			return 'Periksa tanggal tampil sampai.';
		}
		if ($sampai !== '' && $sampai < $mulai) {
			return 'Tanggal tampil sampai harus sama atau setelah tanggal mulai.';
		}
		$hari_ini = date('Y-m-d');
		if ($hari_ini < $mulai) {
			return 'Akan tampil di dashboard mulai ' . $this->tanggal_tampilan($mulai) . '.';
		}
		if ($sampai !== '' && $hari_ini > $sampai) {
			return 'Sudah lewat tanggal tayang dan tidak tampil di dashboard.';
		}
		return $sampai !== ''
			? 'Tampil di dashboard sampai ' . $this->tanggal_tampilan($sampai) . '.'
			: 'Tampil di dashboard tanpa batas tanggal.';
	}

	private function tanggal_tampilan($tanggal)
	{
		return date('d/m/Y', strtotime((string) $tanggal));
	}
}
