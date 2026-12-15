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
}
