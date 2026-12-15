<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Realisasi_model extends CI_Model
{
	public function get_for_period($periode, $sampaiTanggal = NULL)
	{
		$awal = $periode . '-01';
		$akhir = periode_akhir_bulan($periode);
		$this->db->select('r.*, i.kode, i.tipe_data, i.sumber');
		$this->db->from('kpi_realisasi r');
		$this->db->join('kpi_indikator i', 'i.id = r.indikator_id');
		$this->db->where('r.tanggal >=', $awal);
		$this->db->where('r.tanggal <=', $akhir);
		if ($sampaiTanggal !== NULL) {
			$this->db->where('r.tanggal <=', $sampaiTanggal);
		}
		$this->db->order_by('r.karyawan_id', 'ASC');
		$this->db->order_by('r.indikator_id', 'ASC');
		$this->db->order_by('r.tanggal', 'ASC');
		$this->db->order_by('r.id', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_for_karyawan_period($karyawan_id, $periode, $sampaiTanggal = NULL)
	{
		$awal = $periode . '-01';
		$akhir = periode_akhir_bulan($periode);
		$this->db->select('r.*, i.kode, i.tipe_data, i.sumber');
		$this->db->from('kpi_realisasi r');
		$this->db->join('kpi_indikator i', 'i.id = r.indikator_id');
		$this->db->where('r.karyawan_id', $karyawan_id);
		$this->db->where('r.tanggal >=', $awal);
		$this->db->where('r.tanggal <=', $akhir);
		if ($sampaiTanggal !== NULL) {
			$this->db->where('r.tanggal <=', $sampaiTanggal);
		}
		$this->db->order_by('r.indikator_id', 'ASC');
		$this->db->order_by('r.tanggal', 'ASC');
		$this->db->order_by('r.id', 'ASC');
		return $this->db->get()->result_array();
	}

	public function get_for_karyawan_indikator_month($karyawan_id, $indikator_id, $periode)
	{
		$awal = $periode . '-01';
		$akhir = periode_akhir_bulan($periode);
		return $this->db->where('karyawan_id', $karyawan_id)
			->where('indikator_id', $indikator_id)
			->where('tanggal >=', $awal)
			->where('tanggal <=', $akhir)
			->order_by('tanggal', 'ASC')
			->order_by('id', 'ASC')
			->get('kpi_realisasi')
			->result_array();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('kpi_realisasi', array('id' => $id))->row_array();
	}

	/**
	 * Simpan/ubah satu entri. REPLACE memanfaatkan UNIQUE(karyawan_id, indikator_id, tanggal)
	 * sehingga double-submit tidak membuat duplikat.
	 */
	public function upsert($data)
	{
		return $this->db->replace('kpi_realisasi', $data);
	}

	public function delete($id)
	{
		return $this->db->where('id', $id)->delete('kpi_realisasi');
	}

	public function delete_by_karyawan($karyawan_id)
	{
		return $this->db->where('karyawan_id', $karyawan_id)->delete('kpi_realisasi');
	}

	public function count_by_karyawan($karyawan_id)
	{
		return $this->db->where('karyawan_id', $karyawan_id)->count_all_results('kpi_realisasi');
	}

	public function get_periods_for_karyawan($karyawan_id, $limit = 12)
	{
		$this->db->select("DATE_FORMAT(tanggal, '%Y-%m') AS periode", FALSE);
		$this->db->where('karyawan_id', $karyawan_id);
		$this->db->group_by('periode');
		$this->db->order_by('periode', 'DESC');
		$this->db->limit((int) $limit);
		return array_column($this->db->get('kpi_realisasi')->result_array(), 'periode');
	}

	public function get_periods()
	{
		$this->db->select("DATE_FORMAT(tanggal, '%Y-%m') AS periode", FALSE);
		$this->db->group_by('periode');
		$this->db->order_by('periode', 'DESC');
		return array_column($this->db->get('kpi_realisasi')->result_array(), 'periode');
	}

	public function get_entries_for_period($periode)
	{
		$awal = $periode . '-01';
		$akhir = periode_akhir_bulan($periode);
		$this->db->select('r.*, k.nik, k.nama AS karyawan_nama, i.kode, i.nama AS indikator_nama, i.satuan');
		$this->db->from('kpi_realisasi r');
		$this->db->join('karyawan k', 'k.id = r.karyawan_id');
		$this->db->join('kpi_indikator i', 'i.id = r.indikator_id');
		$this->db->where('r.tanggal >=', $awal);
		$this->db->where('r.tanggal <=', $akhir);
		$this->db->order_by('r.tanggal', 'DESC');
		$this->db->order_by('k.nama', 'ASC');
		$this->db->order_by('i.kode', 'ASC');
		return $this->db->get()->result_array();
	}
}
