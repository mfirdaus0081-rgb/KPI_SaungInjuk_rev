<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Regu_model extends CI_Model
{
	public function get_all()
	{
		return $this->db->order_by('id', 'ASC')->get('regu')->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('regu', array('id' => $id))->row_array();
	}

	/**
	 * Daftar regu beserta jumlah anggota aktif (aktif = 1 dan belum dihapus).
	 */
	public function get_dengan_jumlah_aktif()
	{
		$this->db->select('r.id, r.nama, COUNT(k.id) AS jumlah_anggota_aktif');
		$this->db->from('regu r');
		$this->db->join('karyawan k', 'k.regu_id = r.id AND k.aktif = 1 AND k.dihapus_pada IS NULL', 'left');
		$this->db->group_by('r.id, r.nama');
		$this->db->order_by('r.id', 'ASC');
		return $this->db->get()->result_array();
	}
}
