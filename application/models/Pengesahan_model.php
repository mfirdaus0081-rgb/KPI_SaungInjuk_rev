<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengesahan_model extends CI_Model
{
	public function get_by_periode($periode)
	{
		$this->db->select('s.*, k.nik, k.nama AS karyawan_nama, p.username AS pengesah_username');
		$this->db->from('pengesahan s');
		$this->db->join('karyawan k', 'k.id = s.karyawan_id');
		$this->db->join('pengguna p', 'p.id = s.disahkan_oleh', 'left');
		$this->db->where('s.periode', $periode);
		return $this->db->get()->result_array();
	}

	public function get_by_periode_karyawan($periode, $karyawan_id)
	{
		$this->db->select('s.*, p.username AS pengesah_username');
		$this->db->from('pengesahan s');
		$this->db->join('pengguna p', 'p.id = s.disahkan_oleh', 'left');
		$this->db->where('s.periode', $periode);
		$this->db->where('s.karyawan_id', $karyawan_id);
		return $this->db->get()->row_array();
	}

	public function save($data)
	{
		return $this->db->replace('pengesahan', $data);
	}

	public function delete($periode, $karyawan_id)
	{
		return $this->db->where('periode', $periode)
			->where('karyawan_id', $karyawan_id)
			->delete('pengesahan');
	}

	public function delete_by_karyawan($karyawan_id)
	{
		return $this->db->where('karyawan_id', $karyawan_id)->delete('pengesahan');
	}
}
