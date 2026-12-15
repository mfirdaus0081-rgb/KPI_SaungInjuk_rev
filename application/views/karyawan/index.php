<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Kelola Karyawan</h1>
		<p class="text-sm text-slate-500">Tambah, ubah, nonaktifkan, reset password, atau hapus permanen data karyawan.</p>
	</div>
	<a href="<?= site_url('karyawan/tambah') ?>" class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-800">+ Tambah Karyawan</a>
</div>

<?php if (!empty($temp_password)): ?>
	<div class="mb-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-4 text-sm text-amber-900" role="alert">
		<p class="font-semibold">Password sementara (tampil sekali)</p>
		<p class="mt-1 break-all rounded-lg bg-white/70 px-3 py-2 font-mono text-base"><?= html_escape($temp_password) ?></p>
		<p class="mt-2 text-xs">Catat sekarang. Password ini tidak akan ditampilkan lagi dan wajib diganti saat login pertama.</p>
	</div>
<?php endif; ?>

<div class="grid gap-4 sm:grid-cols-2">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Karyawan aktif</p>
		<p class="mt-2 text-3xl font-bold text-emerald-700"><?= (int) $total_aktif ?></p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Karyawan nonaktif</p>
		<p class="mt-2 text-3xl font-bold text-slate-700"><?= (int) $total_nonaktif ?></p>
	</div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<div class="overflow-x-auto">
		<table class="table-mobile min-w-full divide-y divide-slate-200">
			<thead class="bg-slate-50">
				<tr>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</th>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jabatan</th>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Regu</th>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
				</tr>
			</thead>
			<tbody class="divide-y divide-slate-100">
				<?php foreach ($daftar as $row): ?>
					<tr class="hover:bg-slate-50">
						<td data-label="NIK" class="px-4 py-3 text-sm font-medium text-slate-700"><?= html_escape($row['nik']) ?></td>
						<td data-label="Nama" class="px-4 py-3 text-sm text-slate-900"><?= html_escape($row['nama']) ?></td>
						<td data-label="Jabatan" class="px-4 py-3 text-sm text-slate-600"><?= html_escape($row['jabatan_nama']) ?></td>
						<td data-label="Regu" class="px-4 py-3 text-sm text-slate-600"><?= html_escape($row['regu_nama'] ?: '-') ?></td>
						<td data-label="Status" class="px-4 py-3 text-sm">
							<?php if ((int) $row['aktif'] === 1): ?>
								<span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">Aktif</span>
							<?php else: ?>
								<span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">Nonaktif</span>
							<?php endif; ?>
						</td>
						<td data-label="Aksi" class="px-4 py-3">
							<div class="flex flex-wrap items-center justify-end gap-2">
								<a href="<?= site_url('karyawan/ubah/' . (int) $row['id']) ?>" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Ubah</a>

								<?= form_open('karyawan/reset-password/' . (int) $row['id'], array('class' => 'inline', 'onsubmit' => "return confirm('Reset password karyawan ini? Password lama tidak berlaku lagi.')")) ?>
									<button type="submit" class="rounded-lg border border-sky-300 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-50">Reset Password</button>
								<?= form_close() ?>

								<?php if ((int) $row['aktif'] === 1): ?>
									<?= form_open('karyawan/nonaktif/' . (int) $row['id'], array('class' => 'inline', 'onsubmit' => "return confirm('Nonaktifkan karyawan ini? Riwayat nilainya tetap tersimpan.')")) ?>
										<button type="submit" class="rounded-lg border border-amber-300 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">Nonaktifkan</button>
									<?= form_close() ?>
								<?php endif; ?>

								<?= form_open('karyawan/hapus/' . (int) $row['id'], array('class' => 'inline', 'onsubmit' => "return confirm('Hapus permanen? Hanya karyawan tanpa riwayat yang dapat dihapus. NIK tidak dapat dipakai ulang.')")) ?>
									<button type="submit" class="rounded-lg border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
								<?= form_close() ?>
							</div>
						</td>
					</tr>
				<?php endforeach; ?>
				<?php if (empty($daftar)): ?>
					<tr>
						<td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada data karyawan.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<div class="mt-4 rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs text-slate-500">
	<strong>Nonaktifkan</strong> adalah cara default menghapus karyawan: akun tidak bisa login, tetapi seluruh riwayat KPI tetap tersimpan.
	<strong>Hapus permanen</strong> hanya berhasil jika karyawan belum memiliki realisasi, feedback, atau pengesahan. NIK yang pernah dipakai akan diarsipkan dan tidak dapat digunakan lagi.
</div>
