<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penilaian extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Karyawan_model', 'karyawan_model');
		$this->load->model('Indikator_model', 'indikator_model');
		$this->load->model('Realisasi_model', 'realisasi_model');
		$this->load->model('Feedback_model', 'feedback_model');
		$this->load->model('Pengesahan_model', 'pengesahan_model');
		$this->load->model('Log_model', 'log_model');
	}

	public function index()
	{
		$this->require_role(array('kepala_cabang', 'pemilik', 'admin'));

		$periode = $this->input->get('periode');
		if (!periode_valid($periode)) {
			$periode = periode_default();
		}

		$hasil = $this->hitung($periode, NULL);
		$daftar = array_values($hasil['karyawan']);
		usort($daftar, function ($a, $b) {
			$na = $a['nilai_akhir'];
			$nb = $b['nilai_akhir'];
			if ($na === NULL && $nb === NULL) {
				return strcmp($a['karyawan']['nama'], $b['karyawan']['nama']);
			}
			if ($na === NULL) {
				return 1;
			}
			if ($nb === NULL) {
				return -1;
			}
			if ($na == $nb) {
				return strcmp($a['karyawan']['nama'], $b['karyawan']['nama']);
			}
			return $na < $nb ? 1 : -1;
		});

		$data = array(
			'judul' => 'Rekap Penilaian - KPI Saung Injuk',
			'periode' => $periode,
			'periode_options' => periode_bulan_options(18),
			'daftar' => $daftar,
			'hasil' => $hasil,
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('penilaian/index', $data);
	}

	public function detail($karyawan_id = 0)
	{
		$this->require_role(array('kepala_cabang', 'pemilik', 'karyawan', 'admin'));
		$karyawan_id = (int) $karyawan_id;
		$karyawan = $this->karyawan_model->get_by_id($karyawan_id);
		if (!$karyawan) {
			show_404();
		}

		if ($this->role === 'karyawan' && $this->karyawan_id() !== $karyawan_id) {
			show_error('Anda hanya dapat melihat nilai sendiri.', 403, 'Akses ditolak');
		}

		$periode = $this->input->get('periode');
		if (!periode_valid($periode)) {
			$periode = periode_default();
		}
		$tanggal = $this->input->get('tanggal');
		if (!tanggal_valid($tanggal) || substr($tanggal, 0, 7) !== $periode || $tanggal > date('Y-m-d')) {
			$tanggal = NULL;
		}

		$hasil = $this->hitung($periode, $tanggal);
		$sendiri = isset($hasil['karyawan'][$karyawan_id]) ? $hasil['karyawan'][$karyawan_id] : NULL;
		if (!$sendiri) {
			show_error('Data KPI karyawan belum tersedia.', 404, 'Data tidak ditemukan');
		}

		$regu = NULL;
		if (!empty($karyawan['regu_id']) && isset($hasil['regu'][$karyawan['regu_id']])) {
			$regu = $hasil['regu'][$karyawan['regu_id']];
			if ($this->role === 'karyawan' && $regu['jumlah_anggota'] < min_anggota_regu_tampil()) {
				$regu = NULL;
			}
		}

		$pengesahan = NULL;
		if ($this->kpi_calc->adalahKepalaCabang($karyawan)) {
			$pengesahan = $this->pengesahan_model->get_by_periode_karyawan($periode, $karyawan_id);
		}

		$data = array(
			'judul' => 'Detail Penilaian - ' . $karyawan['nama'],
			'periode' => $periode,
			'tanggal' => $tanggal,
			'periode_options' => periode_bulan_options(18),
			'karyawan' => $karyawan,
			'hasil' => $sendiri,
			'regu' => $regu,
			'adalah_kc' => $this->kpi_calc->adalahKepalaCabang($karyawan),
			'pengesahan' => $pengesahan,
			'feedback' => $this->feedback_model->get_by_karyawan_periode($karyawan_id, $periode),
			'boleh_feedback' => $this->role === 'kepala_cabang',
			'boleh_tanggapan' => $this->role === 'karyawan' && $this->karyawan_id() === $karyawan_id,
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('penilaian/detail', $data);
	}

	public function feedback($karyawan_id = 0)
	{
		$this->require_role(array('kepala_cabang', 'karyawan'));
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}

		$karyawan_id = (int) $karyawan_id;
		$karyawan = $this->karyawan_model->get_by_id($karyawan_id);
		if (!$karyawan) {
			show_404();
		}

		$periode = (string) $this->input->post('periode');
		if (!periode_valid($periode)) {
			$this->session->set_flashdata('error', 'Periode tidak valid.');
			redirect('dashboard');
		}

		if ($this->role === 'karyawan' && $this->karyawan_id() !== $karyawan_id) {
			show_error('Anda hanya dapat menanggapi feedback sendiri.', 403, 'Akses ditolak');
		}

		$this->form_validation->set_rules('isi', 'Isi feedback', 'trim|required|max_length[2000]');
		if ($this->form_validation->run() !== TRUE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('penilaian/detail/' . $karyawan_id . '?periode=' . rawurlencode($periode));
		}

		$tipe = $this->role === 'kepala_cabang' ? 'catatan' : 'tanggapan';
		$isi = (string) $this->input->post('isi', TRUE);

		$this->feedback_model->insert(array(
			'karyawan_id' => $karyawan_id,
			'periode' => $periode,
			'pengirim_id' => (int) $this->user['id'],
			'tipe' => $tipe,
			'isi' => $isi,
		));
		$this->log_model->insert((int) $this->user['id'], 'feedback_' . $tipe, 'Karyawan #' . $karyawan_id . ', periode ' . $periode);
		$this->session->set_flashdata('success', $tipe === 'catatan' ? 'Catatan berhasil dikirim.' : 'Tanggapan berhasil dikirim.');
		redirect('penilaian/detail/' . $karyawan_id . '?periode=' . rawurlencode($periode));
	}

	private function hitung($periode, $sampaiTanggal = NULL)
	{
		$karyawan = $this->karyawan_model->get_all(TRUE);
		$indikator = $this->indikator_model->get_all_grouped();
		$realisasi = $this->realisasi_model->get_for_period($periode, $sampaiTanggal);
		return $this->kpi_calc->hitungSemua($karyawan, $indikator, $realisasi, $periode, $sampaiTanggal);
	}
}
