<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Periode_model extends CI_Model
{
	/**
	 * Ambil satu baris periode berdasarkan bulan YYYY-MM.
	 */
	public function get_by_bulan($bulan)
	{
		return $this->db->get_where('periode', array('bulan' => $bulan))->row_array();
	}

	public function is_ditutup($bulan)
	{
		$row = $this->get_by_bulan($bulan);
		return $row && $row['status'] === 'ditutup';
	}

	/**
	 * Semua baris periode beserta username penutup/pembuka kembali.
	 */
	public function get_all_dengan_pengguna()
	{
		$this->db->select('p.*, pd.username AS ditutup_username, pb.username AS dibuka_ulang_username');
		$this->db->from('periode p');
		$this->db->join('pengguna pd', 'pd.id = p.ditutup_oleh', 'left');
		$this->db->join('pengguna pb', 'pb.id = p.dibuka_ulang_oleh', 'left');
		$this->db->order_by('p.bulan', 'DESC');
		return $this->db->get()->result_array();
	}

	public function get_bulan_dari_realisasi()
	{
		$this->db->select("DISTINCT DATE_FORMAT(tanggal, '%Y-%m') AS bulan", FALSE);
		$this->db->order_by('bulan', 'DESC');
		return array_column($this->db->get('kpi_realisasi')->result_array(), 'bulan');
	}

	public function count_entri($bulan)
	{
		$awal = $bulan . '-01';
		$akhir = periode_akhir_bulan($bulan);
		$this->db->where('tanggal >=', $awal);
		$this->db->where('tanggal <=', $akhir);
		return (int) $this->db->count_all_results('kpi_realisasi');
	}

	/**
	 * Jumlah karyawan aktif (belum dihapus) yang belum memiliki satu pun entri
	 * realisasi pada bulan tersebut.
	 */
	public function count_karyawan_tanpa_realisasi($bulan)
	{
		$awal = $bulan . '-01';
		$akhir = periode_akhir_bulan($bulan);

		$aktif = $this->db->select('id')
			->from('karyawan')
			->where('aktif', 1)
			->where('dihapus_pada IS NULL', NULL, FALSE)
			->get()
			->result_array();
		$id_aktif = array_map('intval', array_column($aktif, 'id'));
		if (empty($id_aktif)) {
			return 0;
		}

		$sudah = $this->db->distinct()
			->select('karyawan_id')
			->from('kpi_realisasi')
			->where('tanggal >=', $awal)
			->where('tanggal <=', $akhir)
			->where_in('karyawan_id', $id_aktif)
			->get()
			->result_array();
		$id_sudah = array_map('intval', array_column($sudah, 'karyawan_id'));

		return count(array_diff($id_aktif, $id_sudah));
	}

	/**
	 * Periode terbaru yang tenggat inputnya (akhir bulan + tenggat hari) sudah lewat.
	 * Mengembalikan array('periode' => YYYY-MM, 'tenggat' => YYYY-MM-DD) atau NULL.
	 */
	public function periode_tenggat_terlewat($sekarang = NULL)
	{
		$ts = $sekarang !== NULL ? strtotime((string) $sekarang) : time();
		if ($ts === FALSE) {
			$ts = time();
		}
		$hari = (int) pengaturan_nilai('tenggat_input_hari', 3);
		if ($hari < 1) {
			$hari = 1;
		} elseif ($hari > 15) {
			$hari = 15;
		}

		$hari_ini = date('Y-m-d', $ts);
		$kandidat = periode_shift(date('Y-m', $ts), -1);
		for ($i = 0; $i < 24; $i++) {
			$akhir = periode_akhir_bulan($kandidat);
			$tenggat = date('Y-m-d', strtotime($akhir . ' +' . $hari . ' days'));
			if ($tenggat <= $hari_ini) {
				return array('periode' => $kandidat, 'tenggat' => $tenggat);
			}
			$kandidat = periode_shift($kandidat, -1);
		}
		return NULL;
	}

	/**
	 * Info pengingat tenggat untuk dashboard Kepala Cabang.
	 * NULL bila switch nonaktif, semua sudah berdata, periode ditutup, atau tenggat belum lewat.
	 */
	public function info_pengingat($sekarang = NULL)
	{
		if ((string) pengaturan_nilai('pengingat_tenggat_aktif', '1') !== '1') {
			return NULL;
		}
		$terlewat = $this->periode_tenggat_terlewat($sekarang);
		if (!$terlewat) {
			return NULL;
		}
		$bulan = $terlewat['periode'];
		if ($this->is_ditutup($bulan)) {
			return NULL;
		}
		$jumlah = $this->count_karyawan_tanpa_realisasi($bulan);
		if ($jumlah <= 0) {
			return NULL;
		}
		return array(
			'periode' => $bulan,
			'label' => periode_label($bulan),
			'jumlah' => $jumlah,
			'tenggat' => $terlewat['tenggat'],
		);
	}

	public function tutup($bulan, $pengguna_id)
	{
		if (!$this->get_by_bulan($bulan)) {
			$insert = $this->db->insert('periode', array('bulan' => $bulan, 'status' => 'dibuka'));
			if ($insert === FALSE) {
				return FALSE;
			}
		}
		return $this->db->where('bulan', $bulan)->update('periode', array(
			'status' => 'ditutup',
			'ditutup_oleh' => (int) $pengguna_id,
			'ditutup_pada' => date('Y-m-d H:i:s'),
		));
	}

	public function buka_kembali($bulan, $alasan, $pengguna_id)
	{
		return $this->db->where('bulan', $bulan)->update('periode', array(
			'status' => 'dibuka',
			'dibuka_ulang_oleh' => (int) $pengguna_id,
			'dibuka_ulang_pada' => date('Y-m-d H:i:s'),
			'alasan_buka_ulang' => $alasan,
		));
	}
}
