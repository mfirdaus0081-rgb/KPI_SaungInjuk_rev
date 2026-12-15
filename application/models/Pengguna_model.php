<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
	public function get_by_username($username)
	{
		$this->db->select('p.*, k.nama AS karyawan_nama, k.aktif AS karyawan_aktif, j.nama AS jabatan_nama, r.nama AS regu_nama');
		$this->db->from('pengguna p');
		$this->db->join('karyawan k', 'k.id = p.karyawan_id', 'left');
		$this->db->join('jabatan j', 'j.id = k.jabatan_id', 'left');
		$this->db->join('regu r', 'r.id = k.regu_id', 'left');
		$this->db->where('p.username', $username);
		return $this->db->get()->row_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('p.*, k.nama AS karyawan_nama, k.aktif AS karyawan_aktif, k.nik AS karyawan_nik, j.nama AS jabatan_nama, r.nama AS regu_nama');
		$this->db->from('pengguna p');
		$this->db->join('karyawan k', 'k.id = p.karyawan_id', 'left');
		$this->db->join('jabatan j', 'j.id = k.jabatan_id', 'left');
		$this->db->join('regu r', 'r.id = k.regu_id', 'left');
		$this->db->where('p.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_by_karyawan($karyawan_id)
	{
		return $this->db->get_where('pengguna', array('karyawan_id' => $karyawan_id))->row_array();
	}

	public function create($data)
	{
		$this->db->insert('pengguna', $data);
		return $this->db->insert_id();
	}

	public function update_password($id, $hash, $wajib_ganti = 0)
	{
		return $this->db->where('id', $id)->update('pengguna', array(
			'password_hash' => $hash,
			'wajib_ganti_password' => $wajib_ganti ? 1 : 0,
		));
	}

	public function set_wajib_ganti($id, $flag)
	{
		return $this->db->where('id', $id)->update('pengguna', array(
			'wajib_ganti_password' => $flag ? 1 : 0,
		));
	}

	public function delete_by_karyawan($karyawan_id)
	{
		return $this->db->where('karyawan_id', $karyawan_id)->delete('pengguna');
	}

	public function get_login_attempt($username)
	{
		return $this->db->get_where('login_percobaan', array('username' => $username))->row_array();
	}

	/**
	 * Catat login gagal. Setelah 5 gagal, akun terkunci 15 menit.
	 * Return jumlah gagal terbaru.
	 */
	public function record_failed_login($username)
	{
		$sekarang = date('Y-m-d H:i:s');
		$row = $this->get_login_attempt($username);
		$jumlah = $row ? (int) $row['jumlah_gagal'] : 0;
		$terkunci = $row ? $row['terkunci_sampai'] : NULL;

		// Jika lock lama sudah lewat, mulai hitungan baru.
		if ($terkunci !== NULL && $terkunci <= $sekarang) {
			$jumlah = 0;
			$terkunci = NULL;
		}

		$jumlah++;
		if ($jumlah >= 5) {
			$terkunci = date('Y-m-d H:i:s', time() + 15 * 60);
			$jumlah = 5;
		}

		if ($row) {
			$this->db->where('username', $username)->update('login_percobaan', array(
				'jumlah_gagal' => $jumlah,
				'terkunci_sampai' => $terkunci,
			));
		} else {
			$this->db->insert('login_percobaan', array(
				'username' => $username,
				'jumlah_gagal' => $jumlah,
				'terkunci_sampai' => $terkunci,
			));
		}
		return $jumlah;
	}

	public function clear_login_attempt($username)
	{
		return $this->db->where('username', $username)->delete('login_percobaan');
	}
}
