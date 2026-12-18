<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base controller untuk semua halaman yang membutuhkan login.
 * Guard peran dan refresh data pengguna dilakukan di server.
 */
class MY_Controller extends CI_Controller
{
	protected $user;
	protected $role;

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Kpi_calc');
		$this->load->model('Pengguna_model', 'pengguna_model');

		$pengguna_id = (int) $this->session->userdata('pengguna_id');
		if ($pengguna_id <= 0) {
			redirect('login');
		}

		$user = $this->pengguna_model->get_by_id($pengguna_id);
		if (!$user) {
			$this->session->sess_destroy();
			redirect('login');
		}

		if ((int) $user['aktif'] !== 1) {
			$this->session->sess_destroy();
			$this->session->set_flashdata('error', 'Akun sudah dinonaktifkan. Hubungi admin.');
			redirect('login');
		}

		if (!empty($user['karyawan_id']) && (int) $user['karyawan_aktif'] !== 1) {
			$this->session->sess_destroy();
			$this->session->set_flashdata('error', 'Akun karyawan sudah dinonaktifkan. Hubungi admin.');
			redirect('login');
		}

		$this->user = $user;
		$this->role = $user['role'];
		$this->session->set_userdata(array(
			'pengguna_id' => (int) $user['id'],
			'username' => $user['username'],
			'role' => $user['role'],
			'karyawan_id' => $user['karyawan_id'] !== NULL ? (int) $user['karyawan_id'] : NULL,
			'nama' => !empty($user['karyawan_nama']) ? $user['karyawan_nama'] : $user['username'],
			'wajib_ganti_password' => (int) $user['wajib_ganti_password'],
		));

		// Password sementara wajib diganti sebelum mengakses halaman lain.
		if ((int) $user['wajib_ganti_password'] === 1 && $this->router->fetch_class() !== 'auth') {
			redirect('ganti-password');
		}
	}

	protected function require_role($roles)
	{
		$roles = is_array($roles) ? $roles : array($roles);
		if (!in_array($this->role, $roles, TRUE)) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses ditolak');
		}
	}

	protected function is_role($role)
	{
		return $this->role === $role;
	}

	protected function is_one_of($roles)
	{
		return in_array($this->role, $roles, TRUE);
	}

	protected function karyawan_id()
	{
		return !empty($this->user['karyawan_id']) ? (int) $this->user['karyawan_id'] : NULL;
	}

	protected function render($view, $data = array())
	{
		$data['judul'] = isset($data['judul']) ? $data['judul'] : 'KPI Saung Injuk';
		$data['user'] = $this->user;
		$data['role'] = $this->role;
		$this->load->view('layout/header', $data);
		$this->load->view($view, $data);
		$this->load->view('layout/footer', $data);
	}
}
