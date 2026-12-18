<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nilai = array_merge(array(
	'skala_nilai_utama' => '100',
	'min_anggota_regu_tampil' => '3',
), isset($nilai) ? $nilai : array());
$tersimpan = array_merge($nilai, isset($tersimpan) ? $tersimpan : array());
$errors = isset($errors) ? $errors : array();
$err_skala = isset($errors['skala_nilai_utama']) ? $errors['skala_nilai_utama'] : '';
$err_min = isset($errors['min_anggota_regu_tampil']) ? $errors['min_anggota_regu_tampil'] : '';
$regu_min = isset($regu_min) ? $regu_min : array();
$skala_terpilih = (string) $nilai['skala_nilai_utama'];
$min_tersimpan = (string) $tersimpan['min_anggota_regu_tampil'];

$control_skala = '<div class="radio-pill-group" id="skala_nilai_utama" role="radiogroup" aria-labelledby="skala_nilai_utama-label"' . ($err_skala !== '' ? ' aria-describedby="skala_nilai_utama-error" aria-invalid="true"' : '') . '>';
foreach (array('5' => 'Skala 5', '100' => 'Skala 100') as $opsi_nilai => $opsi_label) {
	$control_skala .= '<label class="radio-pill"><input type="radio" name="skala_nilai_utama" value="' . $opsi_nilai . '"' . ($skala_terpilih === (string) $opsi_nilai ? ' checked' : '') . '><span>' . $opsi_label . '</span></label>';
}
$control_skala .= '</div>';

$control_min = '<div class="input-suffix-row"><input id="min_anggota_regu_tampil" name="min_anggota_regu_tampil" type="number" min="3" max="10" step="1" inputmode="numeric" value="' . html_escape($nilai['min_anggota_regu_tampil']) . '" required class="form-input input-narrow' . ($err_min !== '' ? ' is-invalid' : '') . '" aria-describedby="min_anggota_regu_tampil-help' . ($err_min !== '' ? ' min_anggota_regu_tampil-error' : '') . '"' . ($err_min !== '' ? ' aria-invalid="true"' : '') . '><span class="input-suffix-text">anggota</span></div>';
?>
<div class="page-header">
	<div class="page-heading">
		<?= breadcrumb($breadcrumb) ?>
		<h1 class="page-title">Tampilan &amp; privasi</h1>
		<p class="page-subtitle">Atur skala tampilan nilai utama dan batas minimal anggota regu yang ditampilkan ke karyawan.</p>
	</div>
</div>

<div class="settings-page">
	<?= form_open('pengaturan/tampilan-privasi', array(
		'id' => 'form-tampilan-privasi',
		'class' => 'card settings-card',
		'data-unsaved-form' => 'form-tampilan-privasi',
		'data-min-anggota-form' => 'true',
		'data-min-anggota-old' => $min_tersimpan,
		'data-min-anggota-regus' => html_escape(json_aman($regu_min)),
	)) ?>
		<div class="settings-rows">
			<?php
			echo settings_row(array(
				'id' => 'skala_nilai_utama',
				'label' => 'Skala nilai utama',
				'control' => $control_skala,
				'helper' => 'Mengubah tampilan utama nilai. Rumus tidak berubah.',
				'error' => $err_skala,
			));

			echo settings_row(array(
				'id' => 'min_anggota_regu_tampil',
				'label' => 'Minimal anggota untuk rata-rata regu',
				'control' => $control_min,
				'helper' => 'Di bawah angka ini, rata-rata regu tidak ditampilkan ke karyawan agar nilai rekan tidak bisa dihitung.',
				'error' => $err_min,
				'required' => TRUE,
			));
			?>
		</div>
		<div class="settings-actions">
			<button type="submit" class="btn btn-primary">Simpan perubahan</button>
		</div>
	<?= form_close() ?>
	<?= unsaved_bar('form-tampilan-privasi') ?>

	<div class="card settings-card section">
		<div class="card-header">
			<div>
				<h2 class="card-title">Dikunci sistem</h2>
				<p class="card-subtitle">Pengaturan berikut tidak dapat diubah dari antarmuka agar perhitungan dan privasi tetap konsisten.</p>
			</div>
		</div>
		<div class="settings-rows">
			<?= settings_row(array(
				'id' => 'rumus_kpi',
				'label' => 'Rumus KPI',
				'locked' => TRUE,
				'value' => 'Capaian, skor, nilai akhir, dan nilai skala 100',
				'helper' => 'Dihitung oleh satu sumber rumus yang sama untuk semua halaman.',
			)) ?>
			<?= settings_row(array(
				'id' => 'ambang_kategori',
				'label' => 'Ambang kategori',
				'locked' => TRUE,
				'value' => 'Sangat Baik >= 4,50; Baik >= 3,75; Cukup >= 3,00; Kurang >= 2,00',
				'helper' => 'Kategori selalu dihitung dari nilai akhir skala 5 yang dibulatkan dua desimal.',
			)) ?>
			<?= settings_row(array(
				'id' => 'batas_bawah_minimal_regu',
				'label' => 'Batas bawah minimal anggota regu',
				'locked' => TRUE,
				'value' => '3 anggota',
				'helper' => 'Batas bawah 3 dikunci sistem demi privasi. Admin hanya dapat menaikkan batas minimal.',
			)) ?>
		</div>
	</div>
</div>
