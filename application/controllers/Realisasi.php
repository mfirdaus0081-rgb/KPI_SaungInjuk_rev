<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Realisasi extends MY_Controller
{
	/** Batas nilai wajar agar input tidak merusak perhitungan. */
	const NILAI_MAKS = 1000000;

	public function __construct()
	{
		parent::__construct();
		$this->require_role('kepala_cabang');
		$this->load->model('Karyawan_model', 'karyawan_model');
		$this->load->model('Indikator_model', 'indikator_model');
		$this->load->model('Realisasi_model', 'realisasi_model');
		$this->load->model('Pengesahan_model', 'pengesahan_model');
		$this->load->model('Log_model', 'log_model');
		$this->load->model('Periode_model', 'periode_model');
	}

	public function index()
	{
		$karyawanList = $this->karyawan_model->get_all(TRUE);
		if (empty($karyawanList)) {
			show_error('Belum ada karyawan aktif.', 404, 'Data tidak ditemukan');
		}

		$karyawan_id = (int) $this->input->get('karyawan_id');
		if ($karyawan_id <= 0) {
			$karyawan_id = (int) $karyawanList[0]['id'];
		}

		$tanggal = (string) $this->input->get('tanggal');
		if (!tanggal_valid($tanggal)) {
			$tanggal = date('Y-m-d');
		}
		if ($tanggal > date('Y-m-d')) {
			$tanggal = date('Y-m-d');
		}

		$this->tampilForm($karyawanList, $karyawan_id, $tanggal, array(), array());
	}

	public function simpan()
	{
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}

		$karyawan_id = (int) $this->input->post('karyawan_id');
		$tanggal = (string) $this->input->post('tanggal');
		$karyawanList = $this->karyawan_model->get_all(TRUE);
		$errors = array();

		$karyawan = $this->karyawan_model->get_by_id($karyawan_id);
		if (!$karyawan || (int) $karyawan['aktif'] !== 1) {
			$errors[] = 'Karyawan tidak ditemukan atau sudah nonaktif.';
		}
		if (!tanggal_valid($tanggal)) {
			$errors[] = 'Tanggal tidak valid.';
		} elseif ($tanggal > date('Y-m-d')) {
			$errors[] = 'Tanggal tidak boleh di masa depan.';
		}

		if (!empty($errors)) {
			$this->session->set_flashdata('error', implode(' ', $errors));
			redirect('realisasi?karyawan_id=' . $karyawan_id . '&tanggal=' . rawurlencode($tanggal));
		}

		$periode = substr($tanggal, 0, 7);
		if ($this->periode_model->is_ditutup($periode)) {
			$this->session->set_flashdata('error', 'Periode ' . periode_label($periode) . ' sudah ditutup. Minta admin membuka kembali untuk koreksi.');
			redirect('realisasi?karyawan_id=' . $karyawan_id . '&tanggal=' . rawurlencode($tanggal));
		}

		$awalBulan = $periode . '-01';
		$indikator = $this->indikator_model->get_by_jabatan($karyawan['jabatan_id']);
		$barisSimpan = array();
		$adaPerubahan = FALSE;

		foreach ($indikator as $ind) {
			if ($ind['sumber'] === 'otomatis') {
				continue;
			}
			$fieldPembilang = 'pembilang_' . $ind['id'];
			$fieldPenyebut = 'penyebut_' . $ind['id'];
			$pembilangRaw = trim((string) $this->input->post($fieldPembilang, TRUE));
			$penyebutRaw = trim((string) $this->input->post($fieldPenyebut, TRUE));
			$butuhPenyebut = in_array($ind['tipe_data'], array('persen', 'rata_rata'), TRUE);

			if ($pembilangRaw === '' && (!$butuhPenyebut || $penyebutRaw === '')) {
				continue;
			}
			if ($pembilangRaw === '') {
				$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': nilai wajib diisi.';
				continue;
			}
			if (!is_numeric($pembilangRaw) || !is_finite((float) $pembilangRaw) || (float) $pembilangRaw < 0 || (float) $pembilangRaw > self::NILAI_MAKS) {
				$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': nilai harus angka 0 sampai ' . number_format(self::NILAI_MAKS, 0, ',', '.') . '.';
				continue;
			}
			if ($butuhPenyebut && $penyebutRaw === '') {
				$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': penyebut wajib diisi.';
				continue;
			}
			if ($butuhPenyebut && (!is_numeric($penyebutRaw) || !is_finite((float) $penyebutRaw) || (float) $penyebutRaw <= 0 || (float) $penyebutRaw > self::NILAI_MAKS)) {
				$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': penyebut harus angka di atas 0 dan maksimal ' . number_format(self::NILAI_MAKS, 0, ',', '.') . '.';
				continue;
			}

			$pembilang = (float) $pembilangRaw;
			$penyebut = $butuhPenyebut ? (float) $penyebutRaw : NULL;

			// Tipe langsung adalah nilai bulanan apa adanya: satu entri per bulan.
			if ($ind['tipe_data'] === 'langsung' && $tanggal !== $awalBulan) {
				$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': tipe langsung hanya boleh diisi sebagai ringkasan bulanan (tanggal 1).';
				continue;
			}

			// Dalam satu bulan hanya boleh satu mode: ringkasan bulanan (tanggal 1)
			// atau entri harian (tanggal selain tanggal 1).
			$existing = $this->realisasi_model->get_for_karyawan_indikator_month($karyawan_id, $ind['id'], $periode);
			$rowLama = NULL;
			if (!empty($existing)) {
				$adaHarian = FALSE;
				$adaBulanan = FALSE;
				foreach ($existing as $row) {
					if ($row['tanggal'] === $awalBulan) {
						$adaBulanan = TRUE;
					} else {
						$adaHarian = TRUE;
					}
					if ($row['tanggal'] === $tanggal) {
						$rowLama = $row;
					}
				}
				if ($tanggal === $awalBulan && $adaHarian) {
					$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': sudah ada data harian bulan ini; ringkasan bulanan tidak boleh dicampur.';
					continue;
				}
				if ($tanggal !== $awalBulan && $adaBulanan) {
					$errors[] = $ind['kode'] . ' ' . $ind['nama'] . ': sudah ada ringkasan bulanan; entri harian tidak boleh dicampur.';
					continue;
				}
			}

			// Deteksi perubahan nyata agar pengesahan tidak batal hanya karena
			// menyimpan ulang nilai yang sama.
			if (!$adaPerubahan) {
				if ($rowLama === NULL) {
					$adaPerubahan = TRUE;
				} else {
					$lamaPembilang = round((float) $rowLama['pembilang'], 4);
					$lamaPenyebut = $rowLama['penyebut'] === NULL ? NULL : round((float) $rowLama['penyebut'], 4);
					$baruPenyebut = $penyebut === NULL ? NULL : round($penyebut, 4);
					if ($lamaPembilang != round($pembilang, 4) || $lamaPenyebut !== $baruPenyebut) {
						$adaPerubahan = TRUE;
					}
				}
			}

			$barisSimpan[] = array(
				'karyawan_id' => $karyawan_id,
				'indikator_id' => (int) $ind['id'],
				'tanggal' => $tanggal,
				'pembilang' => $pembilang,
				'penyebut' => $penyebut,
				'diubah_oleh' => (int) $this->user['id'],
				'diubah_pada' => date('Y-m-d H:i:s'),
			);
		}

		if (empty($barisSimpan) && empty($errors)) {
			$errors[] = 'Tidak ada nilai yang diisi.';
		}

		if (!empty($errors)) {
			$this->tampilForm($karyawanList, $karyawan_id, $tanggal, $errors, $this->input->post(NULL, TRUE));
			return;
		}

		$this->db->trans_start();
		foreach ($barisSimpan as $row) {
			$this->realisasi_model->upsert($row);
		}
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('error', 'Gagal menyimpan realisasi. Silakan coba lagi.');
			redirect('realisasi?karyawan_id=' . $karyawan_id . '&tanggal=' . rawurlencode($tanggal));
		}

		$this->log_model->insert(
			(int) $this->user['id'],
			'realisasi_simpan',
			'Karyawan #' . $karyawan_id . ' (' . $karyawan['nik'] . ') tanggal ' . $tanggal . ', ' . count($barisSimpan) . ' KPI'
		);

		// Perubahan nyata realisasi Kepala Cabang membatalkan pengesahan periode.
		if ($adaPerubahan && $this->kpi_calc->adalahKepalaCabang($karyawan)) {
			$sah = $this->pengesahan_model->get_by_periode_karyawan($periode, $karyawan_id);
			if ($sah) {
				$this->pengesahan_model->delete($periode, $karyawan_id);
				$this->log_model->insert(
					(int) $this->user['id'],
					'pengesahan_dibatalkan',
					'Pengesahan ' . $periode . ' dibatalkan karena realisasi Kepala Cabang berubah.'
				);
				$this->session->set_flashdata('info', 'Pengesahan periode ini dibatalkan karena realisasi Kepala Cabang berubah.');
			}
		}

		$this->session->set_flashdata('success', 'Realisasi berhasil disimpan (' . count($barisSimpan) . ' KPI).');
		redirect('realisasi?karyawan_id=' . $karyawan_id . '&tanggal=' . rawurlencode($tanggal));
	}

	private function tampilForm($karyawanList, $karyawan_id, $tanggal, $errors, $old = array())
	{
		$karyawan = $this->karyawan_model->get_by_id($karyawan_id);
		$periode = substr($tanggal, 0, 7);
		$indikator = $karyawan ? $this->indikator_model->get_by_jabatan($karyawan['jabatan_id']) : array();
		$existing = $karyawan ? $this->realisasi_model->get_for_karyawan_period($karyawan_id, $periode) : array();

		$nilaiAda = array();
		foreach ($existing as $row) {
			$nilaiAda[(int) $row['indikator_id']][$row['tanggal']] = $row;
		}

		$pengesahan = $karyawan ? $this->pengesahan_model->get_by_periode_karyawan($periode, $karyawan_id) : NULL;
		$periode_ditutup = $this->periode_model->is_ditutup($periode);

		$data = array(
			'judul' => 'Input Realisasi - KPI Saung Injuk',
			'karyawan_list' => $karyawanList,
			'karyawan_id' => $karyawan_id,
			'karyawan' => $karyawan,
			'tanggal' => $tanggal,
			'periode' => $periode,
			'periode_ditutup' => $periode_ditutup,
			'indikator' => $indikator,
			'existing' => $nilaiAda,
			'pengesahan' => $pengesahan,
			'errors' => $errors,
			'old' => $old,
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
			'flash_info' => $this->session->flashdata('info'),
		);
		$this->render('realisasi/form', $data);
	}
}
