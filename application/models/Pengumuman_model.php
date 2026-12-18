<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman_model extends CI_Model
{
	/**
	 * Pengumuman aktif yang sedang dalam jadwal tayang pada tanggal tertentu.
	 * Batas tanggal inklusif: tampil_sampai boleh sama dengan hari ini.
	 */
	public function get_aktif_hari_ini($tanggal = NULL)
	{
		$tanggal = $tanggal !== NULL ? $tanggal : date('Y-m-d');
		$this->db->from('pengumuman');
		$this->db->where('aktif', 1);
		$this->db->where('tampil_mulai <=', $tanggal);
		$this->db->group_start();
		$this->db->where('tampil_sampai IS NULL', NULL, FALSE);
		$this->db->or_where('tampil_sampai >=', $tanggal);
		$this->db->group_end();
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get()->row_array();
		return $row ? $row : NULL;
	}

	/**
	 * Baris yang sedang dipegang halaman pengaturan: utamakan baris aktif,
	 * lalu baris terbaru bila semuanya nonaktif.
	 */
	public function get_current()
	{
		$this->db->order_by('aktif', 'DESC');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get('pengumuman')->row_array();
		return $row ? $row : NULL;
	}

	public function get_aktif()
	{
		$this->db->where('aktif', 1);
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get('pengumuman')->row_array();
		return $row ? $row : NULL;
	}

	public function get_by_id($id)
	{
		$row = $this->db->get_where('pengumuman', array('id' => (int) $id))->row_array();
		return $row ? $row : NULL;
	}

	/**
	 * Simpan pengumuman (insert bila $id kosong, update bila ada) dan jaga
	 * agar hanya ada satu baris aktif pada satu waktu (A15).
	 * Pemanggil bertanggung jawab atas transaksi dan log aktivitas.
	 */
	public function simpan(array $data, $id = NULL, $pengguna_id = NULL)
	{
		$sekarang = date('Y-m-d H:i:s');
		$fields = array(
			'judul' => $data['judul'],
			'isi' => $data['isi'],
			'tipe' => $data['tipe'],
			'tampil_mulai' => $data['tampil_mulai'],
			'tampil_sampai' => $data['tampil_sampai'],
			'aktif' => (int) $data['aktif'],
		);

		if ($id !== NULL) {
			$fields['diubah_oleh'] = $pengguna_id !== NULL ? (int) $pengguna_id : NULL;
			$fields['diubah_pada'] = $sekarang;
			$ok = $this->db->where('id', (int) $id)->update('pengumuman', $fields);
			if ($ok === FALSE) {
				return FALSE;
			}
			$id = (int) $id;
		} else {
			$fields['dibuat_oleh'] = $pengguna_id !== NULL ? (int) $pengguna_id : NULL;
			$fields['dibuat_pada'] = $sekarang;
			$ok = $this->db->insert('pengumuman', $fields);
			if ($ok === FALSE) {
				return FALSE;
			}
			$id = (int) $this->db->insert_id();
		}

		if ((int) $data['aktif'] === 1) {
			$ok = $this->db->where('id !=', $id)
				->where('aktif', 1)
				->update('pengumuman', array(
					'aktif' => 0,
					'diubah_oleh' => $pengguna_id !== NULL ? (int) $pengguna_id : NULL,
					'diubah_pada' => $sekarang,
				));
			if ($ok === FALSE) {
				return FALSE;
			}
		}

		return TRUE;
	}
}
