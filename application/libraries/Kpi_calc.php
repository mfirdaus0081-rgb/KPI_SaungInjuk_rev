<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Satu sumber kebenaran untuk seluruh perhitungan KPI.
 *
 * Library ini sengaja tidak bergantung pada CI agar mudah diuji manual:
 * input berupa array data mentah, output berupa array hasil hitung.
 */
class Kpi_calc
{
	const JABATAN_KEPALA_CABANG = 'Kepala Cabang';

	/**
	 * Hitung seluruh karyawan, rata-rata regu/jabatan/cabang, dan K4 Kepala Cabang.
	 *
	 * @param array $karyawan          Karyawan keyed by id (wajib punya jabatan_id, regu_id, jabatan_nama, regu_nama, aktif).
	 * @param array $indikatorByJabatan Indikator keyed by jabatan_id, isinya array baris indikator.
	 * @param array $realisasi         Baris realisasi (karyawan_id, indikator_id, tanggal, pembilang, penyebut).
	 * @param string $periode          YYYY-MM.
	 * @param string|null $sampaiTanggal YYYY-MM-DD untuk mode harian kumulatif.
	 * @return array
	 */
	public function hitungSemua(array $karyawan, array $indikatorByJabatan, array $realisasi, $periode, $sampaiTanggal = NULL)
	{
		// Validasi invariant master KPI di server: total bobot tiap jabatan = 100%
		// dan target arah turun harus > 0.
		$galat = $this->validasiIndikator($indikatorByJabatan);
		if (!empty($galat)) {
			throw new RuntimeException('Master KPI tidak valid: ' . implode(' ', $galat));
		}

		// Normalisasi: pemanggil boleh mengirim array numerik biasa, tetapi
		// seluruh perhitungan harus memakai id karyawan sebagai kunci.
		$terindex = array();
		foreach ($karyawan as $row) {
			if (isset($row['id'])) {
				$terindex[(int) $row['id']] = $row;
			}
		}
		$karyawan = $terindex;

		$realisasi = $this->kelompokkanRealisasi($realisasi);
		$hasil = array();
		$kepalaCabangId = NULL;

		foreach ($karyawan as $id => $row) {
			if ($this->adalahKepalaCabang($row)) {
				$kepalaCabangId = $id;
			}
		}

		// Hitung karyawan non-Kepala Cabang lebih dulu.
		foreach ($karyawan as $id => $row) {
			if ($id === $kepalaCabangId) {
				continue;
			}
			$hasil[$id] = $this->hitungKaryawan(
				$row,
				isset($indikatorByJabatan[$row['jabatan_id']]) ? $indikatorByJabatan[$row['jabatan_id']] : array(),
				isset($realisasi[$id]) ? $realisasi[$id] : array(),
				array(),
				$sampaiTanggal
			);
		}

		$k4 = $this->ringkasanK4($hasil);

		// Kepala Cabang dihitung paling akhir dengan K4 otomatis.
		if ($kepalaCabangId !== NULL && isset($karyawan[$kepalaCabangId])) {
			$kc = $karyawan[$kepalaCabangId];
			$otomatis = array();
			$indikatorKc = isset($indikatorByJabatan[$kc['jabatan_id']]) ? $indikatorByJabatan[$kc['jabatan_id']] : array();
			foreach ($indikatorKc as $ind) {
				if (isset($ind['sumber']) && $ind['sumber'] === 'otomatis') {
					$otomatis[$ind['id']] = $k4['rata_rata_skala_100'];
				}
			}
			$hasil[$kepalaCabangId] = $this->hitungKaryawan(
				$kc,
				$indikatorKc,
				isset($realisasi[$kepalaCabangId]) ? $realisasi[$kepalaCabangId] : array(),
				$otomatis,
				$sampaiTanggal
			);
		}

		$regu = $this->ringkasanKelompok($hasil, $karyawan, 'regu_id');
		$jabatan = $this->ringkasanKelompok($hasil, $karyawan, 'jabatan_id');
		$cabang = $this->ringkasanKelompok($hasil, $karyawan, NULL);

		return array(
			'periode' => $periode,
			'sampai_tanggal' => $sampaiTanggal,
			'karyawan' => $hasil,
			'regu' => $regu,
			'jabatan' => $jabatan,
			'cabang' => $cabang,
			'k4' => $k4,
		);
	}

	/**
	 * Hitung satu karyawan.
	 *
	 * @param array $karyawanRow
	 * @param array $indikator
	 * @param array $realisasiKaryawan indikator_id => array baris realisasi
	 * @param array $nilaiOtomatis indikator_id => nilai (untuk sumber otomatis)
	 * @param string|null $sampaiTanggal
	 * @return array
	 */
	public function hitungKaryawan(array $karyawanRow, array $indikator, array $realisasiKaryawan, array $nilaiOtomatis = array(), $sampaiTanggal = NULL)
	{
		$detail = array();
		$total = 0.0;
		$lengkap = TRUE;
		$terisi = 0;
		$jumlahIndikator = 0;

		foreach ($indikator as $ind) {
			$jumlahIndikator++;
			$nilai = NULL;

			if (isset($ind['sumber']) && $ind['sumber'] === 'otomatis') {
				if (array_key_exists($ind['id'], $nilaiOtomatis) && $nilaiOtomatis[$ind['id']] !== NULL) {
					$nilai = (float) $nilaiOtomatis[$ind['id']];
				}
			} else {
				$rows = isset($realisasiKaryawan[$ind['id']]) ? $realisasiKaryawan[$ind['id']] : array();
				$nilai = $this->agregasiIndikator($ind['tipe_data'], $rows, $sampaiTanggal);
			}

			$adaData = $nilai !== NULL;
			if ($adaData) {
				$terisi++;
			} else {
				$lengkap = FALSE;
			}

			$capaian = $adaData ? $this->capaian($ind['arah'], $nilai, (float) $ind['target']) : NULL;
			$skor = $capaian === NULL ? NULL : $this->skor($capaian);
			$kontribusi = $skor === NULL ? NULL : ((float) $ind['bobot'] / 100) * $skor;

			if ($adaData && $kontribusi !== NULL) {
				$total += $kontribusi;
			}

			$detail[$ind['id']] = array(
				'indikator' => $ind,
				'realisasi' => $nilai,
				'capaian' => $capaian,
				'skor' => $skor,
				'kontribusi' => $kontribusi,
				'ada_data' => $adaData,
			);
		}

		$nilaiAkhirRaw = $lengkap ? $total : NULL;
		$nilaiAkhir = $nilaiAkhirRaw === NULL ? NULL : round($nilaiAkhirRaw, 2, PHP_ROUND_HALF_UP);
		$skalaRaw = $nilaiAkhirRaw === NULL ? NULL : ($nilaiAkhirRaw / 5) * 100;
		$skala = $skalaRaw === NULL ? NULL : round($skalaRaw, 2, PHP_ROUND_HALF_UP);

		return array(
			'karyawan' => $karyawanRow,
			'indikator' => $detail,
			'lengkap' => $lengkap && $jumlahIndikator > 0,
			'jumlah_terisi' => $terisi,
			'jumlah_indikator' => $jumlahIndikator,
			'nilai_akhir_raw' => $nilaiAkhirRaw,
			'nilai_akhir' => $nilaiAkhir,
			'nilai_skala_100_raw' => $skalaRaw,
			'nilai_skala_100' => $skala,
			'kategori' => $nilaiAkhir === NULL ? NULL : $this->kategori($nilaiAkhir),
			'sementara' => $sampaiTanggal !== NULL,
		);
	}

	/**
	 * Agregasi realisasi satu indikator sesuai tipe_data.
	 * Mengembalikan NULL jika belum ada data / penyebut tidak valid.
	 */
	public function agregasiIndikator($tipeData, array $rows, $sampaiTanggal = NULL)
	{
		if (empty($rows)) {
			return NULL;
		}

		$valid = array();
		foreach ($rows as $row) {
			if ($sampaiTanggal !== NULL && (!isset($row['tanggal']) || $row['tanggal'] > $sampaiTanggal)) {
				continue;
			}
			$valid[] = $row;
		}
		if (empty($valid)) {
			return NULL;
		}

		if ($tipeData === 'langsung') {
			usort($valid, function ($a, $b) {
				$ta = isset($a['tanggal']) ? $a['tanggal'] : '';
				$tb = isset($b['tanggal']) ? $b['tanggal'] : '';
				if ($ta === $tb) {
					$ia = isset($a['id']) ? (int) $a['id'] : 0;
					$ib = isset($b['id']) ? (int) $b['id'] : 0;
					return $ib - $ia;
				}
				return strcmp($tb, $ta);
			});
			return isset($valid[0]['pembilang']) ? (float) $valid[0]['pembilang'] : NULL;
		}

		$pembilang = 0.0;
		$penyebut = 0.0;
		foreach ($valid as $row) {
			$pembilang += isset($row['pembilang']) ? (float) $row['pembilang'] : 0.0;
			$penyebut += isset($row['penyebut']) ? (float) $row['penyebut'] : 0.0;
		}

		if ($tipeData === 'jumlah') {
			return $pembilang;
		}

		if ($tipeData === 'persen' || $tipeData === 'rata_rata') {
			if ($penyebut <= 0) {
				return NULL;
			}
			$nilai = $pembilang / $penyebut;
			return $tipeData === 'persen' ? $nilai * 100 : $nilai;
		}

		return NULL;
	}

	public function capaian($arah, $realisasi, $target)
	{
		$target = (float) $target;
		if ($target <= 0) {
			return NULL;
		}
		$realisasi = (float) $realisasi;
		if ($arah === 'turun') {
			$capaian = ((2 * $target) - $realisasi) / $target * 100;
			return max($capaian, 0.0);
		}
		return ($realisasi / $target) * 100;
	}

	public function skor($capaian)
	{
		if ($capaian === NULL) {
			return NULL;
		}
		$capaian = (float) $capaian;
		if ($capaian >= 100) {
			return 5;
		}
		if ($capaian >= 90) {
			return 4;
		}
		if ($capaian >= 80) {
			return 3;
		}
		if ($capaian >= 70) {
			return 2;
		}
		return 1;
	}

	public function kategori($nilai)
	{
		$nilai = round((float) $nilai, 2, PHP_ROUND_HALF_UP);
		if ($nilai >= 4.50) {
			return 'Sangat Baik';
		}
		if ($nilai >= 3.75) {
			return 'Baik';
		}
		if ($nilai >= 3.00) {
			return 'Cukup';
		}
		if ($nilai >= 2.00) {
			return 'Kurang';
		}
		return 'Sangat Kurang';
	}

	public function adalahKepalaCabang(array $karyawanRow)
	{
		return isset($karyawanRow['jabatan_nama']) && $karyawanRow['jabatan_nama'] === self::JABATAN_KEPALA_CABANG;
	}

	/**
	 * Cek invariant data master. Dipakai sebelum perhitungan agar data master
	 * yang rusak tidak menghasilkan nilai yang menyesatkan.
	 *
	 * @param array $indikatorByJabatan
	 * @return array daftar pesan galat; kosong jika valid.
	 */
	public function validasiIndikator(array $indikatorByJabatan)
	{
		$galat = array();
		foreach ($indikatorByJabatan as $jabatanId => $daftar) {
			$total = 0.0;
			foreach ($daftar as $ind) {
				$total += (float) $ind['bobot'];
				if ($ind['arah'] === 'turun' && (float) $ind['target'] <= 0) {
					$galat[] = 'Target turun ' . $ind['kode'] . ' pada jabatan #' . $jabatanId . ' harus > 0.';
				}
			}
			if (abs($total - 100.0) > 0.001) {
				$galat[] = 'Total bobot jabatan #' . $jabatanId . ' = ' . $this->formatBobot($total) . '%, harus 100%.';
			}
		}
		return $galat;
	}

	private function formatBobot($nilai)
	{
		return number_format((float) $nilai, 2, ',', '.');
	}

	/**
	 * Rata-rata nilai skala 100 karyawan non-KC yang lengkap.
	 */
	private function ringkasanK4(array $hasil)
	{
		$nilai = array();
		foreach ($hasil as $row) {
			if (!empty($row['lengkap']) && $row['nilai_skala_100_raw'] !== NULL) {
				$nilai[] = (float) $row['nilai_skala_100_raw'];
			}
		}
		$jumlah = count($nilai);
		$rata = $jumlah > 0 ? array_sum($nilai) / $jumlah : NULL;
		return array(
			'rata_rata_skala_100' => $rata,
			'rata_rata_skala_100_tampil' => $rata === NULL ? NULL : round($rata, 2, PHP_ROUND_HALF_UP),
			'jumlah_lengkap' => $jumlah,
			'jumlah_anggota' => count($hasil),
		);
	}

	/**
	 * Ringkasan nilai akhir per kelompok (regu_id / jabatan_id / NULL = cabang).
	 */
	private function ringkasanKelompok(array $hasil, array $karyawan, $key)
	{
		$kelompok = array();
		foreach ($karyawan as $id => $row) {
			if (!isset($hasil[$id])) {
				continue;
			}
			// Kepala Cabang (dan admin) tidak masuk regu mana pun.
			if ($key === 'regu_id' && $this->adalahKepalaCabang($row)) {
				continue;
			}
			$groupId = $key === NULL ? 0 : (isset($row[$key]) ? $row[$key] : NULL);
			if ($groupId === NULL) {
				continue;
			}
			if (!isset($kelompok[$groupId])) {
				if ($key === NULL) {
					$nama = 'Cabang';
				} elseif ($key === 'regu_id') {
					$nama = isset($row['regu_nama']) ? $row['regu_nama'] : '-';
				} else {
					$nama = isset($row['jabatan_nama']) ? $row['jabatan_nama'] : '-';
				}
				$kelompok[$groupId] = array(
					'nama' => $nama,
					'nilai' => array(),
					'jumlah_anggota' => 0,
				);
			}
			$kelompok[$groupId]['jumlah_anggota']++;
			if (!empty($hasil[$id]['lengkap']) && $hasil[$id]['nilai_akhir'] !== NULL) {
				$kelompok[$groupId]['nilai'][] = (float) $hasil[$id]['nilai_akhir'];
			}
		}

		foreach ($kelompok as $groupId => $data) {
			$jumlah = count($data['nilai']);
			$rata = $jumlah > 0 ? array_sum($data['nilai']) / $jumlah : NULL;
			$kelompok[$groupId]['rata_rata'] = $rata === NULL ? NULL : round($rata, 2, PHP_ROUND_HALF_UP);
			$kelompok[$groupId]['jumlah_lengkap'] = $jumlah;
			unset($kelompok[$groupId]['nilai']);
		}
		ksort($kelompok);
		return $kelompok;
	}

	private function kelompokkanRealisasi(array $rows)
	{
		$out = array();
		foreach ($rows as $row) {
			$kid = isset($row['karyawan_id']) ? (int) $row['karyawan_id'] : 0;
			$iid = isset($row['indikator_id']) ? (int) $row['indikator_id'] : 0;
			if ($kid <= 0 || $iid <= 0) {
				continue;
			}
			if (!isset($out[$kid])) {
				$out[$kid] = array();
			}
			if (!isset($out[$kid][$iid])) {
				$out[$kid][$iid] = array();
			}
			$out[$kid][$iid][] = $row;
		}
		return $out;
	}
}
