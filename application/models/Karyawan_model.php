<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Karyawan_model extends CI_Model
{
	public function get_all($aktif = NULL)
	{
		$this->db->select('k.*, j.nama AS jabatan_nama, r.nama AS regu_nama');
		$this->db->from('karyawan k');
		$this->db->join('jabatan j', 'j.id = k.jabatan_id', 'left');
		$this->db->join('regu r', 'r.id = k.regu_id', 'left');
		if ($aktif !== NULL) {
			$this->db->where('k.aktif', $aktif ? 1 : 0);
		}
		$this->db->order_by('k.nama', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_by_id($id)
	{
		$this->db->select('k.*, j.nama AS jabatan_nama, r.nama AS regu_nama');
		$this->db->from('karyawan k');
		$this->db->join('jabatan j', 'j.id = k.jabatan_id', 'left');
		$this->db->join('regu r', 'r.id = k.regu_id', 'left');
		$this->db->where('k.id', $id);
		return $this->db->get()->row_array();
	}

	public function get_by_nik($nik)
	{
		return $this->db->get_where('karyawan', array('nik' => $nik))->row_array();
	}

	public function get_kepala_cabang()
	{
		if (!class_exists('Kpi_calc')) {
			$this->load->library('Kpi_calc');
		}
		$this->db->select('k.*, j.nama AS jabatan_nama, r.nama AS regu_nama');
		$this->db->from('karyawan k');
		$this->db->join('jabatan j', 'j.id = k.jabatan_id', 'left');
		$this->db->join('regu r', 'r.id = k.regu_id', 'left');
		$this->db->where('j.nama', Kpi_calc::JABATAN_KEPALA_CABANG);
		$this->db->where('k.aktif', 1);
		$this->db->order_by('k.id', 'ASC');
		return $this->db->get()->row_array();
	}

	public function create($data)
	{
		$this->db->insert('karyawan', $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		return $this->db->where('id', $id)->update('karyawan', $data);
	}

	public function set_aktif($id, $aktif)
	{
		return $this->db->where('id', $id)->update('karyawan', array('aktif' => $aktif ? 1 : 0));
	}

	public function delete($id)
	{
		return $this->db->where('id', $id)->delete('karyawan');
	}

	public function has_history($id)
	{
		$realisasi = $this->db->where('karyawan_id', $id)->count_all_results('kpi_realisasi');
		if ($realisasi > 0) {
			return TRUE;
		}
		$feedback = $this->db->where('karyawan_id', $id)->count_all_results('feedback');
		if ($feedback > 0) {
			return TRUE;
		}
		$pengesahan = $this->db->where('karyawan_id', $id)->count_all_results('pengesahan');
		if ($pengesahan > 0) {
			return TRUE;
		}
		return FALSE;
	}

	public function nik_terpakai($nik)
	{
		if ($this->db->where('nik', $nik)->count_all_results('karyawan') > 0) {
			return TRUE;
		}
		return $this->db->where('nik', $nik)->count_all_results('nik_arsip') > 0;
	}

	public function arsip_nik($nik, $nama)
	{
		return $this->db->insert('nik_arsip', array(
			'nik' => $nik,
			'nama' => $nama,
		));
	}

	public function count_per_jabatan()
	{
		$this->db->select('j.id, j.nama, COUNT(k.id) AS jumlah');
		$this->db->from('jabatan j');
		$this->db->join('karyawan k', 'k.jabatan_id = j.id AND k.aktif = 1', 'left');
		$this->db->group_by('j.id, j.nama');
		$this->db->order_by('j.id', 'ASC');
		return $this->db->get()->result_array();
	}

	public function count_total($aktif = NULL)
	{
		if ($aktif !== NULL) {
			$this->db->where('aktif', $aktif ? 1 : 0);
		}
		return $this->db->count_all_results('karyawan');
	}

	public function get_by_jabatan($jabatan_id)
	{
		$this->db->where('jabatan_id', $jabatan_id);
		$this->db->where('aktif', 1);
		$this->db->order_by('nama', 'ASC');
		return $this->db->get('karyawan')->result_array();
	}
}
