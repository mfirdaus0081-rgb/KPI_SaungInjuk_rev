<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_role('admin');
		$this->load->model('Karyawan_model', 'karyawan_model');
		$this->load->model('Jabatan_model', 'jabatan_model');
		$this->load->model('Regu_model', 'regu_model');
		$this->load->model('Pengguna_model', 'pengguna_model');
		$this->load->model('Log_model', 'log_model');
	}

	public function index()
	{
		$data = array(
			'judul' => 'Kelola Karyawan - KPI Saung Injuk',
			'daftar' => $this->karyawan_model->get_all(),
			'total_aktif' => $this->karyawan_model->count_total(TRUE),
			'total_nonaktif' => $this->karyawan_model->count_total(FALSE),
			'flash_success' => $this->session->flashdata('success'),
			'flash_error' => $this->session->flashdata('error'),
			'flash_info' => $this->session->flashdata('info'),
			'temp_password' => $this->session->flashdata('temp_password'),
		);
		$this->render('karyawan/index', $data);
	}

	public function tambah()
	{
		$data = array(
			'judul' => 'Tambah Karyawan - KPI Saung Injuk',
			'mode' => 'tambah',
			'karyawan' => NULL,
			'jabatan_list' => $this->jabatan_model->get_all(),
			'regu_list' => $this->regu_model->get_all(),
			'errors' => array(),
			'flash_error' => $this->session->flashdata('error'),
		);

		if ($this->input->method() === 'post') {
			$errors = $this->validasi(FALSE, 0);
			if (empty($errors)) {
				$nik = strtoupper(trim((string) $this->input->post('nik', TRUE)));
				$nama = trim((string) $this->input->post('nama', TRUE));
				$jabatan_id = (int) $this->input->post('jabatan_id');
				$jabatan = $this->jabatan_model->get_by_id($jabatan_id);
				$regu_id = $jabatan['nama'] === Kpi_calc::JABATAN_KEPALA_CABANG ? 0 : (int) $this->input->post('regu_id');
				$aktif = $this->input->post('aktif') ? 1 : 0;

				if ($jabatan['nama'] === Kpi_calc::JABATAN_KEPALA_CABANG && $this->karyawan_model->get_kepala_cabang()) {
					$errors[] = 'Kepala Cabang aktif sudah ada. Nonaktifkan yang lama terlebih dahulu.';
				}

				if (empty($errors)) {
					$this->db->trans_start();
					$karyawan_id = $this->karyawan_model->create(array(
						'nik' => $nik,
						'nama' => $nama,
						'jabatan_id' => $jabatan_id,
						'regu_id' => $regu_id > 0 ? $regu_id : NULL,
						'aktif' => $aktif,
					));

					$password = $this->passwordSementara();
					$role = $jabatan['nama'] === Kpi_calc::JABATAN_KEPALA_CABANG ? 'kepala_cabang' : 'karyawan';
					$this->pengguna_model->create(array(
						'username' => $nik,
						'password_hash' => password_hash($password, PASSWORD_DEFAULT),
						'role' => $role,
						'karyawan_id' => $karyawan_id,
						'wajib_ganti_password' => 1,
					));
					$this->db->trans_complete();

					if ($this->db->trans_status() === FALSE) {
						$this->session->set_flashdata('error', 'Gagal menambah karyawan.');
						redirect('karyawan');
					}

					$this->log_model->insert((int) $this->user['id'], 'karyawan_tambah', $nik . ' - ' . $nama);
					$this->session->set_flashdata('success', 'Karyawan berhasil ditambahkan.');
					$this->session->set_flashdata('temp_password', 'Password sementara untuk ' . $nik . ': ' . $password . ' (tampil sekali, wajib diganti saat login).');
					redirect('karyawan');
				}
			}
			$data['errors'] = $errors;
		}

		$this->render('karyawan/form', $data);
	}

	public function ubah($id = 0)
	{
		$id = (int) $id;
		$karyawan = $this->karyawan_model->get_by_id($id);
		if (!$karyawan) {
			show_404();
		}

		$data = array(
			'judul' => 'Ubah Karyawan - KPI Saung Injuk',
			'mode' => 'ubah',
			'karyawan' => $karyawan,
			'jabatan_list' => $this->jabatan_model->get_all(),
			'regu_list' => $this->regu_model->get_all(),
			'errors' => array(),
			'flash_error' => $this->session->flashdata('error'),
		);

		if ($this->input->method() === 'post') {
			$errors = $this->validasi(TRUE, $id);
			if (empty($errors)) {
				$nama = trim((string) $this->input->post('nama', TRUE));
				$regu_id = $karyawan['jabatan_nama'] === Kpi_calc::JABATAN_KEPALA_CABANG ? 0 : (int) $this->input->post('regu_id');
				$aktif = $this->input->post('aktif') ? 1 : 0;

				// Cegah dua Kepala Cabang aktif saat akun lama diaktifkan kembali.
				if ($aktif === 1 && $karyawan['jabatan_nama'] === Kpi_calc::JABATAN_KEPALA_CABANG) {
					$kc = $this->karyawan_model->get_kepala_cabang();
					if ($kc && (int) $kc['id'] !== $id) {
						$errors[] = 'Kepala Cabang aktif sudah ada. Nonaktifkan yang lama terlebih dahulu.';
					}
				}

				if (empty($errors)) {
					// Admin tidak boleh mengubah jabatan (tetap dari seed/pembuatan awal).
					$this->karyawan_model->update($id, array(
						'nama' => $nama,
						'regu_id' => $regu_id > 0 ? $regu_id : NULL,
						'aktif' => $aktif,
					));

					$this->log_model->insert((int) $this->user['id'], 'karyawan_ubah', $karyawan['nik'] . ' - ' . $nama);
					$this->session->set_flashdata('success', 'Data karyawan berhasil diubah.');
					redirect('karyawan');
				}
			}
			$data['errors'] = $errors;
		}

		$this->render('karyawan/form', $data);
	}

	public function nonaktif($id = 0)
	{
		$this->aksiPost('nonaktif');
		$id = (int) $id;
		$karyawan = $this->karyawan_model->get_by_id($id);
		if (!$karyawan) {
			show_404();
		}
		$this->karyawan_model->set_aktif($id, 0);
		$this->log_model->insert((int) $this->user['id'], 'karyawan_nonaktif', $karyawan['nik'] . ' - ' . $karyawan['nama']);
		$this->session->set_flashdata('success', 'Karyawan ' . $karyawan['nama'] . ' dinonaktifkan. Riwayat nilainya tetap tersimpan.');
		redirect('karyawan');
	}

	public function hapus($id = 0)
	{
		$this->aksiPost('hapus');
		$id = (int) $id;
		$karyawan = $this->karyawan_model->get_by_id($id);
		if (!$karyawan) {
			show_404();
		}

		if ($this->karyawan_model->has_history($id)) {
			$this->session->set_flashdata('error', 'Karyawan tidak bisa dihapus permanen karena sudah memiliki realisasi, feedback, atau pengesahan. Gunakan nonaktifkan.');
			redirect('karyawan');
		}

		$this->db->trans_start();
		$this->karyawan_model->arsip_nik($karyawan['nik'], $karyawan['nama']);
		$this->pengguna_model->delete_by_karyawan($id);
		$this->karyawan_model->delete($id);
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->session->set_flashdata('error', 'Gagal menghapus karyawan.');
			redirect('karyawan');
		}

		$this->log_model->insert((int) $this->user['id'], 'karyawan_hapus', $karyawan['nik'] . ' - ' . $karyawan['nama'] . ' (NIK diarsipkan)');
		$this->session->set_flashdata('success', 'Karyawan dihapus permanen. NIK ' . $karyawan['nik'] . ' tidak dapat dipakai ulang.');
		redirect('karyawan');
	}

	public function resetPassword($id = 0)
	{
		$this->aksiPost('reset');
		$id = (int) $id;
		$karyawan = $this->karyawan_model->get_by_id($id);
		if (!$karyawan) {
			show_404();
		}
		$akun = $this->pengguna_model->get_by_karyawan($id);
		if (!$akun) {
			$this->session->set_flashdata('error', 'Akun login untuk karyawan ini tidak ditemukan.');
			redirect('karyawan');
		}

		$password = $this->passwordSementara();
		$this->pengguna_model->update_password($akun['id'], password_hash($password, PASSWORD_DEFAULT), 1);
		$this->log_model->insert((int) $this->user['id'], 'reset_password', $karyawan['nik'] . ' - ' . $karyawan['nama']);
		$this->session->set_flashdata('temp_password', 'Password sementara untuk ' . $karyawan['nik'] . ': ' . $password . ' (tampil sekali, wajib diganti saat login).');
		$this->session->set_flashdata('success', 'Password karyawan berhasil direset.');
		redirect('karyawan');
	}

	private function validasi($isEdit, $id)
	{
		$this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[100]');
		$this->form_validation->set_rules('regu_id', 'Regu', 'integer');
		if (!$isEdit) {
			$this->form_validation->set_rules('nik', 'NIK', 'trim|required|max_length[20]');
			$this->form_validation->set_rules('jabatan_id', 'Jabatan', 'required|integer');
		}

		$errors = array();
		if ($this->form_validation->run() !== TRUE) {
			$errors[] = validation_errors();
		}

		if (!$isEdit) {
			$nik = strtoupper(trim((string) $this->input->post('nik', TRUE)));
			if ($nik !== '' && $this->karyawan_model->nik_terpakai($nik)) {
				$errors[] = 'NIK sudah pernah dipakai dan tidak boleh dipakai ulang.';
			}
			if ($nik !== '' && $this->pengguna_model->get_by_username($nik)) {
				$errors[] = 'NIK/username sudah dipakai akun lain.';
			}
			if ($nik !== '' && !preg_match('/^[A-Z0-9-]+$/', $nik)) {
				$errors[] = 'NIK hanya boleh huruf, angka, dan tanda hubung.';
			}
		}

		if (!$isEdit) {
			$jabatan_id = (int) $this->input->post('jabatan_id');
			if (!$this->jabatan_model->get_by_id($jabatan_id)) {
				$errors[] = 'Jabatan tidak valid.';
			}
		}
		$regu_id = (int) $this->input->post('regu_id');
		if ($regu_id > 0 && !$this->regu_model->get_by_id($regu_id)) {
			$errors[] = 'Regu tidak valid.';
		}

		return $errors;
	}

	private function aksiPost($aksi)
	{
		if ($this->input->method() !== 'post') {
			show_error('Aksi ' . $aksi . ' harus dikirim melalui tombol (POST).', 405, 'Metode tidak diizinkan');
		}
	}

	private function passwordSementara()
	{
		return 'Kpi-' . bin2hex(random_bytes(5));
	}
}
