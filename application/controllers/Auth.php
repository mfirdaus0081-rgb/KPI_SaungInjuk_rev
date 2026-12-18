<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pengguna_model', 'pengguna_model');
		$this->load->model('Log_model', 'log_model');
	}

	public function login()
	{
		if ($this->session->userdata('pengguna_id')) {
			redirect('dashboard');
		}

		$data['judul'] = 'Masuk - KPI Saung Injuk';
		$data['error'] = $this->session->flashdata('error');
		$data['success'] = $this->session->flashdata('success');

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('username', 'NIK / Username', 'trim|required|max_length[50]');
			$this->form_validation->set_rules('password', 'Password', 'required|max_length[200]');

			if ($this->form_validation->run() === TRUE) {
				$username = (string) $this->input->post('username', TRUE);
				$password = (string) $this->input->post('password', FALSE);
				$attempt = $this->pengguna_model->get_login_attempt($username);
				$sekarang = date('Y-m-d H:i:s');

				if ($attempt && $attempt['terkunci_sampai'] !== NULL && $attempt['terkunci_sampai'] > $sekarang) {
					$sisa = (int) ceil((strtotime($attempt['terkunci_sampai']) - time()) / 60);
					$data['error'] = 'Terlalu banyak percobaan. Coba lagi dalam ' . max($sisa, 1) . ' menit.';
				} else {
					if ($attempt && $attempt['terkunci_sampai'] !== NULL && $attempt['terkunci_sampai'] <= $sekarang) {
						$this->pengguna_model->clear_login_attempt($username);
					}

					$user = $this->pengguna_model->get_by_username($username);
					$valid = $user && password_verify($password, $user['password_hash']);

					if ($valid && (int) $user['aktif'] !== 1) {
						$valid = FALSE;
						$data['error'] = 'Akun sudah dinonaktifkan. Hubungi admin.';
					} elseif ($valid && !empty($user['karyawan_id']) && (int) $user['karyawan_aktif'] !== 1) {
						$valid = FALSE;
						$data['error'] = 'Akun karyawan sudah dinonaktifkan. Hubungi admin.';
					}

					if ($valid) {
						$this->pengguna_model->clear_login_attempt($username);

						// Regenerasi session ID untuk mencegah session fixation.
						$this->session->sess_regenerate(TRUE);
						$this->session->set_userdata(array(
							'pengguna_id' => (int) $user['id'],
							'username' => $user['username'],
							'role' => $user['role'],
							'karyawan_id' => $user['karyawan_id'] !== NULL ? (int) $user['karyawan_id'] : NULL,
							'nama' => !empty($user['karyawan_nama']) ? $user['karyawan_nama'] : $user['username'],
							'wajib_ganti_password' => (int) $user['wajib_ganti_password'],
						));
						$this->log_model->insert((int) $user['id'], 'login', 'Login berhasil sebagai ' . $user['role']);

						if ((int) $user['wajib_ganti_password'] === 1) {
							$this->session->set_flashdata('info', 'Password sementara wajib diganti sebelum melanjutkan.');
							redirect('ganti-password');
						}
						redirect('dashboard');
					}

					$jumlah = $this->pengguna_model->record_failed_login($username);
					$this->log_model->insert(NULL, 'login_gagal', 'Username: ' . $username . '; IP: ' . $this->input->ip_address());
					if ($jumlah >= 5) {
						$data['error'] = 'Terlalu banyak percobaan. Akun dikunci 15 menit.';
					} elseif (empty($data['error'])) {
						$data['error'] = 'NIK/username atau password salah.';
					}
				}
			} else {
				$data['error'] = validation_errors();
			}
		}

		$this->load->view('auth/login', $data);
	}

	public function gantiPassword()
	{
		$pengguna_id = (int) $this->session->userdata('pengguna_id');
		if ($pengguna_id <= 0) {
			redirect('login');
		}

		$user = $this->pengguna_model->get_by_id($pengguna_id);
		if (!$user) {
			$this->session->sess_destroy();
			redirect('login');
		}

		$data['judul'] = 'Ganti Password - KPI Saung Injuk';
		$data['user'] = $user;
		$data['wajib'] = (int) $user['wajib_ganti_password'] === 1;
		$data['error'] = $this->session->flashdata('error');
		$data['info'] = $this->session->flashdata('info');

		if ($this->input->method() === 'post') {
			$this->form_validation->set_rules('password_lama', 'Password saat ini', 'required');
			$this->form_validation->set_rules('password_baru', 'Password baru', 'required|min_length[8]|max_length[200]');
			$this->form_validation->set_rules('password_ulang', 'Konfirmasi password baru', 'required|matches[password_baru]');

			if ($this->form_validation->run() === TRUE) {
				$lama = (string) $this->input->post('password_lama', FALSE);
				$baru = (string) $this->input->post('password_baru', FALSE);

				if (!password_verify($lama, $user['password_hash'])) {
					$data['error'] = 'Password saat ini tidak sesuai.';
				} else {
					$hash = password_hash($baru, PASSWORD_DEFAULT);
					$this->pengguna_model->update_password($pengguna_id, $hash, 0);
					$this->session->sess_regenerate(TRUE);
					$this->session->set_userdata('wajib_ganti_password', 0);
					$this->log_model->insert($pengguna_id, 'ganti_password', 'Password diganti sendiri');
					$this->session->set_flashdata('success', 'Password berhasil diganti.');
					redirect('dashboard');
				}
			} else {
				$data['error'] = validation_errors();
			}
		}

		$this->load->view('auth/ganti_password', $data);
	}

	public function logout()
	{
		if ($this->input->method() !== 'post') {
			show_error('Metode tidak diizinkan. Gunakan tombol Keluar.', 405, 'Metode tidak diizinkan');
		}

		$pengguna_id = (int) $this->session->userdata('pengguna_id');
		if ($pengguna_id > 0) {
			$this->log_model->insert($pengguna_id, 'logout', 'Logout');
		}

		$this->session->sess_destroy();
		redirect('login');
	}
}
