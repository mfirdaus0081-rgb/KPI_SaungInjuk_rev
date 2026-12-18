<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$isEdit = $mode === 'ubah';
$aksi = $isEdit ? site_url('karyawan/ubah/' . (int) $karyawan['id']) : site_url('karyawan/tambah');
$defaultJabatan = $isEdit ? (int) $karyawan['jabatan_id'] : 0;
$defaultRegu = $isEdit && $karyawan['regu_id'] !== NULL ? (int) $karyawan['regu_id'] : 0;
$defaultAktif = $isEdit ? ((int) $karyawan['aktif'] === 1) : TRUE;
?>
<div class="page-header">
	<div class="page-heading">
		<div class="breadcrumb">
			<a href="<?= site_url('karyawan') ?>"><?= ikon_svg('arrow-left') ?> Kembali</a>
			<span class="breadcrumb-sep">/</span>
			<span><?= $isEdit ? 'Ubah Karyawan' : 'Tambah Karyawan' ?></span>
		</div>
		<h1 class="page-title"><?= $isEdit ? 'Ubah Data Karyawan' : 'Tambah Karyawan Baru' ?></h1>
		<p class="page-subtitle"><?= $isEdit ? 'NIK dan jabatan tidak dapat diubah. Anda dapat memperbaiki nama, regu, dan status aktif.' : 'Akun login dibuat otomatis dengan password sementara yang tampil satu kali.' ?></p>
	</div>
</div>

<?php if (!empty($errors)): ?>
	<div class="alert alert-danger" role="alert" style="margin-bottom:16px">
		<?= ikon_svg('warning') ?>
		<div>
			<p><strong>Periksa kembali data berikut:</strong></p>
			<?php foreach ($errors as $err): ?>
				<p><?= $err ?></p>
			<?php endforeach; ?>
		</div>
	</div>
<?php endif; ?>

<?= form_open($aksi, array('style' => 'max-width:672px')) ?>
	<div class="card">
		<div class="card-body">
			<div class="form-grid" id="form-grid-utama">
				<div class="grid grid-2">
					<div class="form-group">
						<label for="nik" class="form-label">NIK <span class="form-required">*</span></label>
						<input id="nik" name="nik" type="text" maxlength="20" <?= $isEdit ? 'readonly' : 'required' ?>
							value="<?= html_escape($isEdit ? $karyawan['nik'] : set_value('nik')) ?>"
							class="form-input">
						<p class="form-help"><?= $isEdit ? 'NIK tidak dapat diubah dan tidak dapat dipakai ulang.' : 'Contoh: SI-031. Hanya huruf, angka, dan tanda hubung.' ?></p>
					</div>

					<div class="form-group">
						<label for="nama" class="form-label">Nama lengkap <span class="form-required">*</span></label>
						<input id="nama" name="nama" type="text" required maxlength="100"
							value="<?= html_escape(set_value('nama', $isEdit ? $karyawan['nama'] : '')) ?>"
							class="form-input">
					</div>
				</div>

				<div class="grid grid-2">
					<div class="form-group">
						<label for="jabatan_id" class="form-label">Jabatan <span class="form-required">*</span></label>
						<?php if ($isEdit): ?>
							<div id="jabatan_id" class="form-input" style="display:flex;align-items:center"><?= html_escape($karyawan['jabatan_nama']) ?></div>
							<p class="form-help">Jabatan tidak dapat diubah oleh admin (tetap dari data awal).</p>
						<?php else: ?>
							<select id="jabatan_id" name="jabatan_id" required class="form-select">
								<option value="">Pilih jabatan</option>
								<?php foreach ($jabatan_list as $jab): ?>
									<option value="<?= (int) $jab['id'] ?>" <?= set_select('jabatan_id', (string) $jab['id'], $defaultJabatan === (int) $jab['id']) ?>>
										<?= html_escape($jab['nama']) ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="form-help">Jabatan menentukan indikator KPI dan peran akun (Kepala Cabang atau Karyawan).</p>
						<?php endif; ?>
					</div>

					<div class="form-group">
						<label for="regu_id" class="form-label">Regu</label>
						<select id="regu_id" name="regu_id" class="form-select">
							<option value="0">Tanpa regu</option>
							<?php foreach ($regu_list as $regu): ?>
								<option value="<?= (int) $regu['id'] ?>" <?= set_select('regu_id', (string) $regu['id'], $defaultRegu === (int) $regu['id']) ?>>
									<?= html_escape($regu['nama']) ?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="form-help">Regu dipakai untuk rata-rata regu. Karyawan tanpa regu tidak masuk rata-rata regu.</p>
					</div>
				</div>

				<div class="form-group">
					<div class="checkbox-row">
						<input type="checkbox" id="aktif" name="aktif" value="1" <?= set_checkbox('aktif', '1', $defaultAktif) ?>>
						<label for="aktif">Akun aktif (dapat login)</label>
					</div>
				<p class="form-help">Jika dinonaktifkan, karyawan tidak dapat login tetapi seluruh riwayat KPI tetap tersimpan.</p>
				</div>
			</div>
		</div>
	</div>

	<div class="form-actions" style="margin-top:16px">
		<a href="<?= site_url('karyawan') ?>" class="btn btn-secondary">Batal</a>
		<button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Karyawan' ?></button>
	</div>
<?= form_close() ?>
