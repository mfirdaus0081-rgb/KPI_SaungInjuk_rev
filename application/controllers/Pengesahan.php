<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengesahan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_role('pemilik');
		$this->load->model('Karyawan_model', 'karyawan_model');
		$this->load->model('Indikator_model', 'indikator_model');
		$this->load->model('Realisasi_model', 'realisasi_model');
		$this->load->model('Pengesahan_model', 'pengesahan_model');
		$this->load->model('Log_model', 'log_model');
	}

	public function index()
	{
		$periode = $this->input->get('periode');
		if (!periode_valid($periode)) {
			$periode = periode_default();
		}

		$kc = $this->karyawan_model->get_kepala_cabang();
		$hasil = $this->hitung($periode);
		$hasilKc = $kc && isset($hasil['karyawan'][$kc['id']]) ? $hasil['karyawan'][$kc['id']] : NULL;
		$pengesahan = $kc ? $this->pengesahan_model->get_by_periode_karyawan($periode, $kc['id']) : NULL;

		$data = array(
			'judul' => 'Pengesahan Nilai Kepala Cabang - KPI Saung Injuk',
			'periode' => $periode,
			'periode_options' => periode_bulan_options(18),
			'kc' => $kc,
			'hasil_kc' => $hasilKc,
			'pengesahan' => $pengesahan,
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('pengesahan/index', $data);
	}

	public function sahkan()
	{
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan.', 405, 'Metode tidak diizinkan');
		}

		$periode = (string) $this->input->post('periode');
		if (!periode_valid($periode)) {
			$this->session->set_flashdata('error', 'Periode tidak valid.');
			redirect('pengesahan');
		}

		$kc = $this->karyawan_model->get_kepala_cabang();
		if (!$kc) {
			$this->session->set_flashdata('error', 'Kepala Cabang aktif tidak ditemukan.');
			redirect('pengesahan?periode=' . rawurlencode($periode));
		}

		$hasil = $this->hitung($periode);
		$hasilKc = isset($hasil['karyawan'][$kc['id']]) ? $hasil['karyawan'][$kc['id']] : NULL;
		if (!$hasilKc || empty($hasilKc['lengkap'])) {
			$terisi = $hasilKc ? $hasilKc['jumlah_terisi'] : 0;
			$total = $hasilKc ? $hasilKc['jumlah_indikator'] : 0;
			$this->session->set_flashdata('error', 'Nilai Kepala Cabang belum lengkap (' . $terisi . ' dari ' . $total . ' KPI). Pengesahan ditolak.');
			redirect('pengesahan?periode=' . rawurlencode($periode));
		}

		$catatan = trim((string) $this->input->post('catatan', TRUE));
		if (mb_strlen($catatan) > 1000) {
			$this->session->set_flashdata('error', 'Catatan maksimal 1000 karakter.');
			redirect('pengesahan?periode=' . rawurlencode($periode));
		}

		$this->pengesahan_model->save(array(
			'periode' => $periode,
			'karyawan_id' => (int) $kc['id'],
			'disahkan_oleh' => (int) $this->user['id'],
			'catatan' => $catatan !== '' ? $catatan : NULL,
			'disahkan_pada' => date('Y-m-d H:i:s'),
		));
		$this->log_model->insert((int) $this->user['id'], 'pengesahan_sahkan', 'Periode ' . $periode . ' untuk ' . $kc['nik'] . ($catatan !== '' ? '; catatan: ' . $catatan : ''));
		$this->session->set_flashdata('success', 'Nilai Kepala Cabang periode ' . periode_label($periode) . ' berhasil disahkan.');
		redirect('pengesahan?periode=' . rawurlencode($periode));
	}

	private function hitung($periode)
	{
		$karyawan = $this->karyawan_model->get_all(TRUE);
		$indikator = $this->indikator_model->get_all_grouped();
		$realisasi = $this->realisasi_model->get_for_period($periode);
		return $this->kpi_calc->hitungSemua($karyawan, $indikator, $realisasi, $periode, NULL);
	}
}
