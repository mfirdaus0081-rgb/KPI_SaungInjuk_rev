<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Indikator_model extends CI_Model
{
	public function get_all()
	{
		return $this->db->order_by('jabatan_id', 'ASC')->order_by('kode', 'ASC')->get('kpi_indikator')->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('kpi_indikator', array('id' => $id))->row_array();
	}

	public function get_by_jabatan($jabatan_id)
	{
		return $this->db->where('jabatan_id', $jabatan_id)->order_by('kode', 'ASC')->get('kpi_indikator')->result_array();
	}

	public function get_all_grouped()
	{
		$out = array();
		foreach ($this->get_all() as $row) {
			$out[(int) $row['jabatan_id']][] = $row;
		}
		return $out;
	}

	public function total_bobot($jabatan_id)
	{
		$this->db->select_sum('bobot');
		$this->db->where('jabatan_id', $jabatan_id);
		$row = $this->db->get('kpi_indikator')->row_array();
		return $row && $row['bobot'] !== NULL ? (float) $row['bobot'] : 0.0;
	}
}
