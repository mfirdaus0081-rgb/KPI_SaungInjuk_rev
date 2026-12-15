<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Karyawan_model', 'karyawan_model');
		$this->load->model('Indikator_model', 'indikator_model');
		$this->load->model('Realisasi_model', 'realisasi_model');
		$this->load->model('Pengesahan_model', 'pengesahan_model');
	}

	public function index()
	{
		$periode = $this->input->get('periode');
		if (!periode_valid($periode)) {
			$periode = periode_default();
		}

		$tanggal = $this->input->get('tanggal');
		if (!tanggal_valid($tanggal) || substr($tanggal, 0, 7) !== $periode || $tanggal > date('Y-m-d')) {
			$tanggal = NULL;
		}

		if ($this->role === 'admin') {
			$this->dashboardAdmin();
			return;
		}

		$hasil = $this->hitung($periode, $tanggal);

		if ($this->role === 'karyawan') {
			$this->dashboardKaryawan($periode, $tanggal, $hasil);
			return;
		}

		$this->dashboardManajemen($periode, $tanggal, $hasil);
	}

	private function dashboardAdmin()
	{
		$data = array(
			'judul' => 'Dashboard Admin - KPI Saung Injuk',
			'per_jabatan' => $this->karyawan_model->count_per_jabatan(),
			'total_aktif' => $this->karyawan_model->count_total(TRUE),
			'total_nonaktif' => $this->karyawan_model->count_total(FALSE),
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('dashboard/admin', $data);
	}

	private function dashboardManajemen($periode, $tanggal, $hasil)
	{
		$trend = $this->trendCabang($periode, 6);
		$karyawanChart = array();
		foreach ($hasil['karyawan'] as $row) {
			$karyawanChart[] = array(
				'nama' => $row['karyawan']['nama'],
				'nik' => $row['karyawan']['nik'],
				'nilai' => $row['nilai_akhir'],
			);
		}

		$reguChart = array();
		foreach ($hasil['regu'] as $row) {
			$reguChart[] = array('nama' => $row['nama'], 'nilai' => $row['rata_rata'], 'lengkap' => $row['jumlah_lengkap'], 'anggota' => $row['jumlah_anggota']);
		}
		$jabatanChart = array();
		foreach ($hasil['jabatan'] as $row) {
			$jabatanChart[] = array('nama' => $row['nama'], 'nilai' => $row['rata_rata'], 'lengkap' => $row['jumlah_lengkap'], 'anggota' => $row['jumlah_anggota']);
		}

		$data = array(
			'judul' => 'Dashboard - KPI Saung Injuk',
			'periode' => $periode,
			'tanggal' => $tanggal,
			'periode_options' => periode_bulan_options(18),
			'hasil' => $hasil,
			'karyawan_chart' => $karyawanChart,
			'regu_chart' => $reguChart,
			'jabatan_chart' => $jabatanChart,
			'trend_chart' => $trend,
			'pengesahan_kc' => $this->pengesahanKc($periode),
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$data['chart_karyawan_json'] = json_aman($karyawanChart);
		$data['chart_regu_json'] = json_aman($reguChart);
		$data['chart_jabatan_json'] = json_aman($jabatanChart);
		$data['chart_trend_json'] = json_aman($trend);
		$this->render('dashboard/manajemen', $data);
	}

	private function dashboardKaryawan($periode, $tanggal, $hasil)
	{
		$karyawan_id = $this->karyawan_id();
		$sendiri = isset($hasil['karyawan'][$karyawan_id]) ? $hasil['karyawan'][$karyawan_id] : NULL;
		$regu = NULL;
		if ($sendiri && !empty($sendiri['karyawan']['regu_id']) && isset($hasil['regu'][$sendiri['karyawan']['regu_id']])) {
			$regu = $hasil['regu'][$sendiri['karyawan']['regu_id']];
			// Privasi: rata-rata regu hanya untuk regu dengan minimal 3 anggota aktif.
			if ($regu['jumlah_anggota'] < 3) {
				$regu = NULL;
			}
		}

		$trend = array('labels' => array(), 'nilai' => array());
		for ($i = 5; $i >= 0; $i--) {
			$p = periode_shift($periode, -$i);
			$h = $this->hitung($p, NULL);
			$trend['labels'][] = periode_label($p);
			$trend['nilai'][] = isset($h['karyawan'][$karyawan_id]) ? $h['karyawan'][$karyawan_id]['nilai_akhir'] : NULL;
		}

		$data = array(
			'judul' => 'Dashboard Saya - KPI Saung Injuk',
			'periode' => $periode,
			'tanggal' => $tanggal,
			'periode_options' => periode_bulan_options(18),
			'hasil' => $sendiri,
			'regu' => $regu,
			'trend_json' => json_aman($trend),
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
		);
		$this->render('dashboard/karyawan', $data);
	}

	private function hitung($periode, $sampaiTanggal = NULL)
	{
		$karyawan = $this->karyawan_model->get_all(TRUE);
		$indikator = $this->indikator_model->get_all_grouped();
		$realisasi = $this->realisasi_model->get_for_period($periode, $sampaiTanggal);
		return $this->kpi_calc->hitungSemua($karyawan, $indikator, $realisasi, $periode, $sampaiTanggal);
	}

	private function trendCabang($periode, $jumlah)
	{
		$labels = array();
		$nilai = array();
		for ($i = $jumlah - 1; $i >= 0; $i--) {
			$p = periode_shift($periode, -$i);
			$h = $this->hitung($p, NULL);
			$labels[] = periode_label($p);
			$nilai[] = isset($h['cabang'][0]) ? $h['cabang'][0]['rata_rata'] : NULL;
		}
		return array('labels' => $labels, 'nilai' => $nilai);
	}

	private function pengesahanKc($periode)
	{
		$kc = $this->karyawan_model->get_kepala_cabang();
		if (!$kc) {
			return NULL;
		}
		return $this->pengesahan_model->get_by_periode_karyawan($periode, $kc['id']);
	}
}
