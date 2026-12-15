<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$status = nilai_status_label($hasil, $periode);
$kembali = $role === 'karyawan' ? site_url('dashboard') : site_url('penilaian?periode=' . rawurlencode($periode));
?>
<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
	<div>
		<div class="flex flex-wrap items-center gap-2">
			<a href="<?= $kembali ?>" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">&larr; Kembali</a>
			<span class="text-slate-300">/</span>
			<span class="text-sm text-slate-500"><?= html_escape(periode_label($periode)) ?></span>
		</div>
		<h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900"><?= html_escape($karyawan['nama']) ?></h1>
		<p class="text-sm text-slate-500"><?= html_escape($karyawan['nik']) ?> &middot; <?= html_escape($karyawan['jabatan_nama']) ?><?= !empty($karyawan['regu_nama']) ? ' &middot; ' . html_escape($karyawan['regu_nama']) : '' ?></p>
	</div>
	<form method="get" action="<?= site_url('penilaian/detail/' . (int) $karyawan['id']) ?>" class="flex flex-wrap items-end gap-2">
		<div>
			<label for="periode" class="block text-xs font-medium text-slate-500">Periode</label>
			<select id="periode" name="periode" class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
				<?php foreach ($periode_options as $value => $label): ?>
					<option value="<?= html_escape($value) ?>" <?= $value === $periode ? 'selected' : '' ?>><?= html_escape($label) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div>
			<label for="tanggal" class="block text-xs font-medium text-slate-500">Tanggal (opsional)</label>
			<input id="tanggal" name="tanggal" type="date" value="<?= html_escape($tanggal) ?>" max="<?= date('Y-m-d') ?>"
				class="mt-1 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
		</div>
		<button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-800">Tampilkan</button>
	</form>
</div>

<?php if (!empty($tanggal)): ?>
	<div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
		Mode harian kumulatif sampai <strong><?= html_escape($tanggal) ?></strong>. Nilai berlabel <strong>Sementara</strong>.
		Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.
	</div>
<?php elseif ($periode === periode_default()): ?>
	<div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
		Periode ini masih berjalan. Nilai berlabel <strong>Sementara</strong> dan dapat berubah sampai bulan berakhir.
		Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.
	</div>
<?php endif; ?>

<?php if (empty($hasil['lengkap'])): ?>
	<div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
		<strong>Belum lengkap (<?= (int) $hasil['jumlah_terisi'] ?> dari <?= (int) $hasil['jumlah_indikator'] ?> KPI).</strong>
		Nilai akhir dan kategori belum dihitung. Lengkapi data realisasi terlebih dahulu.
	</div>
<?php endif; ?>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Nilai akhir</p>
		<p class="mt-2 text-4xl font-bold text-emerald-700"><?= format_nilai($hasil['nilai_akhir']) ?></p>
		<p class="mt-1 text-xs text-slate-500">Skala 1 - 5</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Skala 100</p>
		<p class="mt-2 text-4xl font-bold text-slate-900"><?= format_nilai($hasil['nilai_skala_100']) ?></p>
		<p class="mt-1 text-xs text-slate-500">Nilai akhir / 5 x 100</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Kategori</p>
		<p class="mt-2">
			<?php if ($hasil['kategori'] !== NULL): ?>
				<span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold ring-1 <?= kategori_class($hasil['kategori']) ?>"><?= html_escape($hasil['kategori']) ?></span>
			<?php else: ?>
				<span class="text-slate-400">-</span>
			<?php endif; ?>
		</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Status nilai</p>
		<p class="mt-2"><span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold ring-1 <?= $status['class'] ?>"><?= html_escape($status['label']) ?></span></p>
		<?php if ($periode === periode_default()): ?>
			<p class="mt-2 text-xs text-slate-500">Bulan berjalan, nilai dapat berubah.</p>
		<?php endif; ?>
	</div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<div class="border-b border-slate-200 px-5 py-4">
		<h2 class="font-semibold text-slate-900">Rincian per KPI</h2>
		<p class="mt-1 text-xs text-slate-500">Kontribusi = bobot x skor. Skor ditentukan dari capaian tanpa pembulatan.</p>
	</div>
	<div class="overflow-x-auto">
		<table class="table-mobile min-w-full divide-y divide-slate-200">
			<thead class="bg-slate-50">
				<tr>
					<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">KPI</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Realisasi</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Capaian</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Skor</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Bobot</th>
					<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Kontribusi</th>
				</tr>
			</thead>
			<tbody class="divide-y divide-slate-100">
				<?php foreach ($hasil['indikator'] as $row): ?>
					<?php $ind = $row['indikator']; ?>
					<tr>
						<td data-label="KPI" class="px-4 py-3 text-sm">
							<div class="font-medium text-slate-900"><span class="text-emerald-700"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?></div>
							<div class="mt-1 text-xs text-slate-500">
								Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?> &middot; <?= html_escape($ind['arah']) ?>
								<?php if ($ind['sumber'] === 'otomatis'): ?>
									&middot; <span class="font-medium text-sky-700">otomatis</span>
								<?php endif; ?>
							</div>
						</td>
						<td data-label="Realisasi" class="px-4 py-3 text-right text-sm text-slate-900"><?= $row['ada_data'] ? format_realisasi($row['realisasi'], $ind['satuan'], $ind['tipe_data']) : '<span class="text-slate-400">Belum ada data</span>' ?></td>
						<td data-label="Capaian" class="px-4 py-3 text-right text-sm text-slate-700"><?= format_capaian($row['capaian']) ?></td>
						<td data-label="Skor" class="px-4 py-3 text-right text-sm font-semibold text-slate-900"><?= $row['skor'] === NULL ? '-' : (int) $row['skor'] ?></td>
						<td data-label="Bobot" class="px-4 py-3 text-right text-sm text-slate-600"><?= format_angka($ind['bobot'], 0) ?>%</td>
						<td data-label="Kontribusi" class="px-4 py-3 text-right text-sm font-semibold text-slate-900"><?= $row['kontribusi'] === NULL ? '-' : format_angka($row['kontribusi'], 3) ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<tfoot class="bg-slate-50">
				<tr>
					<td colspan="5" class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Nilai akhir</td>
					<td class="px-4 py-3 text-right text-sm font-bold text-emerald-700"><?= format_nilai($hasil['nilai_akhir']) ?></td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-3">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Rata-rata regu</h2>
		<?php if ($regu): ?>
			<p class="mt-3 text-3xl font-bold text-emerald-700"><?= format_nilai($regu['rata_rata']) ?></p>
			<p class="mt-1 text-sm text-slate-600"><?= html_escape($regu['nama']) ?></p>
			<p class="mt-1 text-xs text-slate-500"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
		<?php else: ?>
			<p class="mt-3 text-sm text-slate-500">Tidak ditampilkan. Rata-rata regu hanya tersedia jika regu memiliki minimal 3 anggota aktif.</p>
		<?php endif; ?>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Pengesahan Kepala Cabang</h2>
		<?php if (!$adalah_kc): ?>
			<p class="mt-3 text-sm text-slate-500">Pengesahan hanya berlaku untuk nilai Kepala Cabang.</p>
		<?php elseif ($pengesahan): ?>
			<p class="mt-3"><span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">Disahkan</span></p>
			<p class="mt-2 text-sm text-slate-600">Oleh <?= html_escape($pengesahan['pengesah_username']) ?></p>
			<p class="text-xs text-slate-500"><?= html_escape(date('d/m/Y H:i', strtotime($pengesahan['disahkan_pada']))) ?></p>
			<?php if (!empty($pengesahan['catatan'])): ?>
				<p class="mt-2 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-600"><?= nl2br(html_escape($pengesahan['catatan'])) ?></p>
			<?php endif; ?>
		<?php else: ?>
			<p class="mt-3 text-sm text-slate-500">Belum disahkan untuk periode ini.</p>
		<?php endif; ?>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Catatan</h2>
		<p class="mt-3 text-sm text-slate-500">Feedback tidak mengubah skor KPI. Catatan dan tanggapan disimpan sebagai riwayat dan tidak dapat diedit atau dihapus.</p>
	</div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<div class="border-b border-slate-200 px-5 py-4">
		<h2 class="font-semibold text-slate-900">Feedback periode <?= html_escape(periode_label($periode)) ?></h2>
	</div>
	<div class="px-5 py-4">
		<?php if (empty($feedback)): ?>
			<p class="py-4 text-sm text-slate-500">Belum ada catatan atau tanggapan untuk periode ini.</p>
		<?php else: ?>
			<ul class="space-y-3">
				<?php foreach ($feedback as $fb): ?>
					<li class="rounded-xl border <?= $fb['tipe'] === 'catatan' ? 'border-sky-200 bg-sky-50' : 'border-emerald-200 bg-emerald-50' ?> p-4">
						<div class="flex flex-wrap items-center gap-2 text-xs">
							<span class="inline-flex rounded-full px-2.5 py-1 font-semibold <?= $fb['tipe'] === 'catatan' ? 'bg-sky-100 text-sky-800' : 'bg-emerald-100 text-emerald-800' ?>"><?= $fb['tipe'] === 'catatan' ? 'Catatan Kepala Cabang' : 'Tanggapan Karyawan' ?></span>
							<span class="font-medium text-slate-700"><?= html_escape($fb['username']) ?></span>
							<span class="text-slate-500"><?= html_escape(date('d/m/Y H:i', strtotime($fb['dibuat_pada']))) ?></span>
						</div>
						<p class="mt-2 whitespace-pre-line text-sm text-slate-700"><?= html_escape($fb['isi']) ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ($boleh_feedback || $boleh_tanggapan): ?>
			<?= form_open('penilaian/feedback/' . (int) $karyawan['id'], array('class' => 'mt-5 space-y-3')) ?>
				<input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
				<div>
					<label for="isi" class="block text-sm font-medium text-slate-700"><?= $boleh_feedback ? 'Tulis catatan untuk karyawan' : 'Tulis tanggapan' ?></label>
					<textarea id="isi" name="isi" rows="3" required maxlength="2000"
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
						placeholder="<?= $boleh_feedback ? 'Catatan untuk periode ini...' : 'Tanggapan untuk catatan Kepala Cabang...' ?>"></textarea>
					<?= form_error('isi', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<button type="submit" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-800"><?= $boleh_feedback ? 'Kirim Catatan' : 'Kirim Tanggapan' ?></button>
			<?= form_close() ?>
		<?php else: ?>
			<p class="mt-5 text-xs text-slate-500">Hanya Kepala Cabang yang dapat membuat catatan dan karyawan yang bersangkutan yang dapat menanggapi.</p>
		<?php endif; ?>
	</div>
</div>
