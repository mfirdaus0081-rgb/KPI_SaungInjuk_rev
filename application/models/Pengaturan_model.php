<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan_model extends CI_Model
{
	const DEFAULTS = array(
		'nama_rumah_makan' => 'Rumah Makan Saung Injuk',
		'nama_cabang' => 'Bojongsari',
		'alamat' => 'Bojongsari, Cijeruk',
		'nomor_telepon' => '',
		'periode_default' => 'otomatis',
		'tenggat_input_hari' => '3',
		'pengingat_tenggat_aktif' => '1',
		'skala_nilai_utama' => '100',
		'min_anggota_regu_tampil' => '3',
	);

	public function get_all_map()
	{
		$map = array();
		$rows = $this->db->get('pengaturan')->result_array();
		foreach ($rows as $row) {
			$map[$row['kunci']] = $row['nilai'];
		}
		return $map;
	}

	public function get_map_with_defaults($kunci = NULL)
	{
		$defaults = self::DEFAULTS;
		if ($kunci !== NULL) {
			$defaults = array_intersect_key($defaults, array_flip((array) $kunci));
		}
		return array_merge($defaults, $this->get_all_map());
	}

	public function get($kunci, $default = NULL)
	{
		$row = $this->db->get_where('pengaturan', array('kunci' => $kunci))->row_array();
		if ($row) {
			return $row['nilai'];
		}
		if ($default !== NULL) {
			return $default;
		}
		return isset(self::DEFAULTS[$kunci]) ? self::DEFAULTS[$kunci] : NULL;
	}

	public function get_row($kunci)
	{
		return $this->db->get_where('pengaturan', array('kunci' => $kunci))->row_array();
	}

	/**
	 * Simpan satu nilai pengaturan (upsert) dan perbarui audit pengubah.
	 */
	public function set($kunci, $nilai, $pengguna_id = NULL)
	{
		$data = array(
			'nilai' => (string) $nilai,
			'diubah_oleh' => $pengguna_id !== NULL ? (int) $pengguna_id : NULL,
			'diubah_pada' => date('Y-m-d H:i:s'),
		);
		if ($this->get_row($kunci)) {
			return $this->db->where('kunci', $kunci)->update('pengaturan', $data);
		}
		$data['kunci'] = $kunci;
		return $this->db->insert('pengaturan', $data);
	}

	/**
	 * Perbarui beberapa kunci sekaligus. Mengembalikan FALSE bila ada query gagal.
	 * Pemanggil bertanggung jawab atas transaksi dan log perubahan.
	 */
	public function set_banyak(array $nilai_baru, $pengguna_id = NULL)
	{
		foreach ($nilai_baru as $kunci => $nilai) {
			if ($this->set($kunci, $nilai, $pengguna_id) === FALSE) {
				return FALSE;
			}
		}
		return TRUE;
	}

	public function get_nilai_tersimpan(array $kunci)
	{
		$map = $this->get_map_with_defaults($kunci);
		$hasil = array();
		foreach ((array) $kunci as $k) {
			$hasil[$k] = isset($map[$k]) ? (string) $map[$k] : '';
		}
		return $hasil;
	}
}
