<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nilai = array_merge(array(
	'nama_rumah_makan' => '',
	'nama_cabang' => '',
	'alamat' => '',
	'nomor_telepon' => '',
), isset($nilai) ? $nilai : array());
$errors = isset($errors) ? $errors : array();
$preview = profil_judul($nilai['nama_rumah_makan'], $nilai['nama_cabang']);

$err_nama_rm = isset($errors['nama_rumah_makan']) ? $errors['nama_rumah_makan'] : '';
$err_nama_cabang = isset($errors['nama_cabang']) ? $errors['nama_cabang'] : '';
$err_alamat = isset($errors['alamat']) ? $errors['alamat'] : '';
$err_telepon = isset($errors['nomor_telepon']) ? $errors['nomor_telepon'] : '';

$control_nama_rm = '<input id="nama_rumah_makan" name="nama_rumah_makan" type="text" value="' . html_escape($nilai['nama_rumah_makan']) . '" required minlength="3" maxlength="100" autocomplete="organization" class="form-input' . ($err_nama_rm !== '' ? ' is-invalid' : '') . '" aria-describedby="nama_rumah_makan-help' . ($err_nama_rm !== '' ? ' nama_rumah_makan-error' : '') . '"' . ($err_nama_rm !== '' ? ' aria-invalid="true"' : '') . '>';
$control_nama_cabang = '<input id="nama_cabang" name="nama_cabang" type="text" value="' . html_escape($nilai['nama_cabang']) . '" required maxlength="60" autocomplete="off" class="form-input' . ($err_nama_cabang !== '' ? ' is-invalid' : '') . '" aria-describedby="nama_cabang-help' . ($err_nama_cabang !== '' ? ' nama_cabang-error' : '') . '"' . ($err_nama_cabang !== '' ? ' aria-invalid="true"' : '') . '>';
$control_alamat = '<textarea id="alamat" name="alamat" rows="2" maxlength="200" class="form-textarea' . ($err_alamat !== '' ? ' is-invalid' : '') . '" aria-describedby="alamat-help' . ($err_alamat !== '' ? ' alamat-error' : '') . '"' . ($err_alamat !== '' ? ' aria-invalid="true"' : '') . '>' . html_escape($nilai['alamat']) . '</textarea>';
$control_telepon = '<input id="nomor_telepon" name="nomor_telepon" type="tel" value="' . html_escape($nilai['nomor_telepon']) . '" maxlength="30" autocomplete="tel" placeholder="Contoh: 0812-3456-7890" class="form-input' . ($err_telepon !== '' ? ' is-invalid' : '') . '" aria-describedby="nomor_telepon-help' . ($err_telepon !== '' ? ' nomor_telepon-error' : '') . '"' . ($err_telepon !== '' ? ' aria-invalid="true"' : '') . '>';
?>
<div class="page-header">
	<div class="page-heading">
		<?= breadcrumb($breadcrumb) ?>
		<h1 class="page-title">Profil cabang</h1>
		<p class="page-subtitle">Identitas yang tampil di judul aplikasi dan laporan.</p>
	</div>
</div>

<div class="settings-page">
	<div class="card preview-card">
		<div class="card-body">
			<p class="preview-label">Pratinjau judul</p>
			<p class="preview-title" data-profil-preview><?= html_escape($preview) ?></p>
			<p class="form-help">Judul tampil di top bar aplikasi dan laporan.</p>
		</div>
	</div>

	<?= form_open('pengaturan/profil-cabang', array(
		'id' => 'form-profil-cabang',
		'class' => 'card settings-card section',
		'data-unsaved-form' => 'form-profil-cabang',
	)) ?>
		<div class="settings-rows">
			<?= settings_row(array(
				'id' => 'nama_rumah_makan',
				'label' => 'Nama rumah makan',
				'control' => $control_nama_rm,
				'helper' => 'Tampil di judul aplikasi dan laporan.',
				'error' => $err_nama_rm,
				'required' => TRUE,
			)) ?>
			<?= settings_row(array(
				'id' => 'nama_cabang',
				'label' => 'Nama cabang',
				'control' => $control_nama_cabang,
				'helper' => 'Tampil di bawah nama rumah makan.',
				'error' => $err_nama_cabang,
				'required' => TRUE,
			)) ?>
			<?= settings_row(array(
				'id' => 'alamat',
				'label' => 'Alamat',
				'control' => $control_alamat,
				'helper' => 'Opsional, maksimal 200 karakter.',
				'error' => $err_alamat,
			)) ?>
			<?= settings_row(array(
				'id' => 'nomor_telepon',
				'label' => 'Nomor telepon',
				'control' => $control_telepon,
				'helper' => 'Opsional. Ditampilkan di footer dan halaman masuk.',
				'error' => $err_telepon,
			)) ?>
			<?= settings_row(array(
				'id' => 'zona_waktu',
				'label' => 'Zona waktu',
				'locked' => TRUE,
				'value' => 'WIB',
				'helper' => 'Dipakai untuk seluruh tanggal dan tenggat input.',
			)) ?>
		</div>
		<div class="settings-actions">
			<button type="submit" class="btn btn-primary">Simpan perubahan</button>
		</div>
	<?= form_close() ?>
	<?= unsaved_bar('form-profil-cabang') ?>
</div>
