<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$isEdit = $mode === 'ubah';
$aksi = $isEdit ? site_url('karyawan/ubah/' . (int) $karyawan['id']) : site_url('karyawan/tambah');
$defaultJabatan = $isEdit ? (int) $karyawan['jabatan_id'] : 0;
$defaultRegu = $isEdit && $karyawan['regu_id'] !== NULL ? (int) $karyawan['regu_id'] : 0;
$defaultAktif = $isEdit ? ((int) $karyawan['aktif'] === 1) : TRUE;
?>
<div class="mb-6">
	<div class="flex items-center gap-2 text-sm">
		<a href="<?= site_url('karyawan') ?>" class="font-medium text-emerald-700 hover:text-emerald-800">&larr; Kembali</a>
		<span class="text-slate-300">/</span>
		<span class="text-slate-500"><?= $isEdit ? 'Ubah Karyawan' : 'Tambah Karyawan' ?></span>
	</div>
	<h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= $isEdit ? 'Ubah Data Karyawan' : 'Tambah Karyawan Baru' ?></h1>
	<p class="text-sm text-slate-500"><?= $isEdit ? 'NIK dan jabatan tidak dapat diubah. Anda dapat memperbaiki nama, regu, dan status aktif.' : 'Akun login dibuat otomatis dengan password sementara yang tampil satu kali.' ?></p>
</div>

<?php if (!empty($errors)): ?>
	<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
		<p class="font-semibold">Periksa kembali data berikut:</p>
		<div class="mt-1 space-y-1">
			<?php foreach ($errors as $err): ?>
				<div><?= $err ?></div>
			<?php endforeach; ?>
		</div>
	</div>
<?php endif; ?>

<form method="post" action="<?= $aksi ?>" class="max-w-3xl space-y-4">
	<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<div class="grid gap-4 sm:grid-cols-2">
			<div class="sm:col-span-1">
				<label for="nik" class="block text-sm font-medium text-slate-700">NIK</label>
				<input id="nik" name="nik" type="text" maxlength="20" <?= $isEdit ? 'readonly' : 'required' ?>
					value="<?= html_escape($isEdit ? $karyawan['nik'] : set_value('nik')) ?>"
					class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm <?= $isEdit ? 'bg-slate-100 text-slate-500' : 'bg-white focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200' ?>">
				<p class="mt-1 text-xs text-slate-500"><?= $isEdit ? 'NIK tidak dapat diubah dan tidak dapat dipakai ulang.' : 'Contoh: SI-031. Hanya huruf, angka, dan tanda hubung.' ?></p>
			</div>

			<div class="sm:col-span-1">
				<label for="nama" class="block text-sm font-medium text-slate-700">Nama lengkap</label>
				<input id="nama" name="nama" type="text" required maxlength="100"
					value="<?= html_escape(set_value('nama', $isEdit ? $karyawan['nama'] : '')) ?>"
					class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
			</div>

			<div>
				<label for="jabatan_id" class="block text-sm font-medium text-slate-700">Jabatan</label>
				<?php if ($isEdit): ?>
					<div id="jabatan_id" class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-600">
						<?= html_escape($karyawan['jabatan_nama']) ?>
					</div>
					<p class="mt-1 text-xs text-slate-500">Jabatan tidak dapat diubah oleh admin (tetap dari data awal).</p>
				<?php else: ?>
					<select id="jabatan_id" name="jabatan_id" required
						class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
						<option value="">Pilih jabatan</option>
						<?php foreach ($jabatan_list as $jab): ?>
							<option value="<?= (int) $jab['id'] ?>" <?= set_select('jabatan_id', (string) $jab['id'], $defaultJabatan === (int) $jab['id']) ?>>
								<?= html_escape($jab['nama']) ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="mt-1 text-xs text-slate-500">Jabatan menentukan indikator KPI dan peran akun (Kepala Cabang atau Karyawan).</p>
				<?php endif; ?>
			</div>

			<div>
				<label for="regu_id" class="block text-sm font-medium text-slate-700">Regu</label>
				<select id="regu_id" name="regu_id"
					class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
					<option value="0">Tanpa regu</option>
					<?php foreach ($regu_list as $regu): ?>
						<option value="<?= (int) $regu['id'] ?>" <?= set_select('regu_id', (string) $regu['id'], $defaultRegu === (int) $regu['id']) ?>>
							<?= html_escape($regu['nama']) ?>
						</option>
					<?php endforeach; ?>
				</select>
				<p class="mt-1 text-xs text-slate-500">Regu dipakai untuk rata-rata regu. Karyawan tanpa regu tidak masuk rata-rata regu.</p>
			</div>

			<div class="sm:col-span-2">
				<label class="inline-flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
					<input type="checkbox" name="aktif" value="1" <?= set_checkbox('aktif', '1', $defaultAktif) ?>
						class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
					<span class="text-sm text-slate-700">Akun aktif (dapat login)</span>
				</label>
				<p class="mt-1 text-xs text-slate-500">Jika dinonaktifkan, karyawan tidak dapat login tetapi seluruh riwayat KPI tetap tersimpan.</p>
			</div>
		</div>
	</div>

	<div class="flex flex-col gap-2 sm:flex-row sm:justify-end">
		<a href="<?= site_url('karyawan') ?>" class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
		<button type="submit" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-emerald-800">
			<?= $isEdit ? 'Simpan Perubahan' : 'Tambah Karyawan' ?>
		</button>
	</div>
</form>
