<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_model extends CI_Model
{
	public function insert($pengguna_id, $aksi, $detail = NULL, $nilai_lama = NULL, $nilai_baru = NULL)
	{
		return $this->db->insert('log_aktivitas', array(
			'pengguna_id' => $pengguna_id,
			'aksi' => $aksi,
			'detail' => $detail,
			'nilai_lama' => $nilai_lama,
			'nilai_baru' => $nilai_baru,
		));
	}

	public function get_recent($limit = 50)
	{
		$this->db->select('l.*, p.username');
		$this->db->from('log_aktivitas l');
		$this->db->join('pengguna p', 'p.id = l.pengguna_id', 'left');
		$this->db->order_by('l.id', 'DESC');
		$this->db->limit((int) $limit);
		return $this->db->get()->result_array();
	}
}
