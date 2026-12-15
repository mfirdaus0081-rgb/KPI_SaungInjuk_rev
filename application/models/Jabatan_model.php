<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan_model extends CI_Model
{
	public function get_all()
	{
		return $this->db->order_by('id', 'ASC')->get('jabatan')->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('jabatan', array('id' => $id))->row_array();
	}

	public function get_by_name($nama)
	{
		return $this->db->get_where('jabatan', array('nama' => $nama))->row_array();
	}
}
