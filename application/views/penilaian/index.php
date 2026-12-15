<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$cabang = isset($hasil['cabang'][0]) ? $hasil['cabang'][0] : array('rata_rata' => NULL, 'jumlah_lengkap' => 0, 'jumlah_anggota' => 0);
$k4 = $hasil['k4'];
?>
<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Rekap Penilaian</h1>
		<p class="text-sm text-slate-500">Semua karyawan diurutkan dari nilai tertinggi. Seri diurutkan berdasarkan nama A-Z.</p>
	</div>
	<form method="get" action="<?= site_url('penilaian') ?>" class="flex items-end gap-2">
		<div>
			<label for="periode" class="block text-xs font-medium text-slate-500">Periode</label>
			<select id="periode" name="periode" class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
				<?php foreach ($periode_options as $value => $label): ?>
					<option value="<?= html_escape($value) ?>" <?= $value === $periode ? 'selected' : '' ?>><?= html_escape($label) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-800">Tampilkan</button>
	</form>
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-3">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Rata-rata cabang</p>
		<p class="mt-2 text-3xl font-bold text-emerald-700"><?= format_nilai($cabang['rata_rata']) ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $cabang['jumlah_lengkap'] ?> dari <?= (int) $cabang['jumlah_anggota'] ?> karyawan lengkap</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">K4 Kepala Cabang</p>
		<p class="mt-2 text-3xl font-bold text-slate-900"><?= format_nilai($k4['rata_rata_skala_100_tampil']) ?></p>
		<p class="mt-1 text-xs text-slate-500">Skala 100 &middot; <?= (int) $k4['jumlah_lengkap'] ?> dari <?= (int) $k4['jumlah_anggota'] ?> karyawan lengkap</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Karyawan dinilai</p>
		<p class="mt-2 text-3xl font-bold text-slate-900"><?= count($daftar) ?></p>
		<p class="mt-1 text-xs text-slate-500">Periode <?= html_escape(periode_label($periode)) ?></p>
	</div>
</div>

<?php if ($periode === periode_default()): ?>
	<div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
		Periode ini masih berjalan. Nilai berlabel <strong>Sementara</strong> dapat berubah sampai bulan berakhir.
		Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.
	</div>
<?php endif; ?>

<div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<?php if (empty($daftar)): ?>
		<p class="px-5 py-14 text-center text-sm text-slate-500">Belum ada data periode ini.</p>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="table-mobile min-w-full divide-y divide-slate-200">
				<thead class="bg-slate-50">
					<tr>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">#</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jabatan</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Regu</th>
						<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Nilai</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
						<th class="px-4 py-3"></th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<?php $no = 1; foreach ($daftar as $row): ?>
						<?php $status = nilai_status_label($row, $periode); ?>
						<tr class="hover:bg-slate-50">
							<td data-label="#" class="px-4 py-3 text-sm text-slate-500"><?= $no++ ?></td>
							<td data-label="NIK" class="px-4 py-3 text-sm text-slate-500"><?= html_escape($row['karyawan']['nik']) ?></td>
							<td data-label="Nama" class="px-4 py-3 text-sm font-medium text-slate-900"><?= html_escape($row['karyawan']['nama']) ?></td>
							<td data-label="Jabatan" class="px-4 py-3 text-sm text-slate-600"><?= html_escape($row['karyawan']['jabatan_nama']) ?></td>
							<td data-label="Regu" class="px-4 py-3 text-sm text-slate-600"><?= html_escape($row['karyawan']['regu_nama'] ?: '-') ?></td>
							<td data-label="Nilai" class="px-4 py-3 text-right text-sm font-bold text-slate-900"><?= format_nilai($row['nilai_akhir']) ?></td>
							<td data-label="Kategori" class="px-4 py-3 text-sm">
								<?php if ($row['kategori'] !== NULL): ?>
									<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 <?= kategori_class($row['kategori']) ?>"><?= html_escape($row['kategori']) ?></span>
								<?php else: ?>
									<span class="text-slate-400">-</span>
								<?php endif; ?>
							</td>
							<td data-label="Status" class="px-4 py-3 text-sm">
								<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 <?= $status['class'] ?>"><?= html_escape($status['label']) ?></span>
							</td>
							<td data-label="Aksi" class="px-4 py-3 text-right">
								<a href="<?= site_url('penilaian/detail/' . (int) $row['karyawan']['id'] . '?periode=' . rawurlencode($periode)) ?>" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Detail</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
