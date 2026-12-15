<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback_model extends CI_Model
{
	public function get_by_karyawan_periode($karyawan_id, $periode)
	{
		$this->db->select('f.*, p.username, p.role');
		$this->db->from('feedback f');
		$this->db->join('pengguna p', 'p.id = f.pengirim_id', 'left');
		$this->db->where('f.karyawan_id', $karyawan_id);
		$this->db->where('f.periode', $periode);
		$this->db->order_by('f.dibuat_pada', 'ASC');
		$this->db->order_by('f.id', 'ASC');
		return $this->db->get()->result_array();
	}

	public function insert($data)
	{
		$this->db->insert('feedback', $data);
		return $this->db->insert_id();
	}

	public function count_by_karyawan($karyawan_id)
	{
		return $this->db->where('karyawan_id', $karyawan_id)->count_all_results('feedback');
	}
}
