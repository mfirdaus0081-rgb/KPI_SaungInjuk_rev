<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="mb-6">
	<h1 class="text-2xl font-bold tracking-tight text-slate-900">Input Realisasi KPI</h1>
	<p class="text-sm text-slate-500">Satu karyawan per layar. Tanggal 1 = ringkasan bulanan; tanggal lain = entri harian. Jangan campur kedua mode dalam satu bulan.</p>
</div>

<div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:p-5">
	<form method="get" action="<?= site_url('realisasi') ?>" class="grid gap-3 sm:grid-cols-3">
		<div class="sm:col-span-2">
			<label for="karyawan_id" class="block text-sm font-medium text-slate-700">Karyawan</label>
			<select id="karyawan_id" name="karyawan_id" class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
				<?php foreach ($karyawan_list as $row): ?>
					<option value="<?= (int) $row['id'] ?>" <?= (int) $row['id'] === (int) $karyawan_id ? 'selected' : '' ?>>
						<?= html_escape($row['nik'] . ' - ' . $row['nama'] . ' (' . $row['jabatan_nama'] . ')') ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
		<div>
			<label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal</label>
			<input id="tanggal" name="tanggal" type="date" value="<?= html_escape($tanggal) ?>" max="<?= date('Y-m-d') ?>" required
				class="mt-1 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
		</div>
		<div class="sm:col-span-3">
			<button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-slate-800">Tampilkan Form</button>
		</div>
	</form>
</div>

<?php if (!$karyawan): ?>
	<div class="mt-6 rounded-2xl bg-white px-6 py-12 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-200">Karyawan tidak ditemukan atau sudah nonaktif.</div>
<?php else: ?>
	<div class="mt-4 flex flex-col gap-2 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:flex-row sm:items-center sm:justify-between sm:p-5">
		<div>
			<p class="font-semibold text-slate-900"><?= html_escape($karyawan['nama']) ?> <span class="font-normal text-slate-500">(<?= html_escape($karyawan['nik']) ?>)</span></p>
			<p class="text-sm text-slate-500"><?= html_escape($karyawan['jabatan_nama']) ?><?= !empty($karyawan['regu_nama']) ? ' &middot; ' . html_escape($karyawan['regu_nama']) : '' ?></p>
		</div>
		<div class="flex flex-wrap items-center gap-2">
			<span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">Periode <?= html_escape(periode_label($periode)) ?></span>
			<?php if (!empty($pengesahan)): ?>
				<span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">Disahkan</span>
			<?php endif; ?>
		</div>
	</div>

	<?php if (!empty($pengesahan)): ?>
		<div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
			Nilai Kepala Cabang periode ini sudah disahkan. Menyimpan perubahan realisasi Kepala Cabang akan membatalkan pengesahan dan wajib disahkan ulang.
		</div>
	<?php endif; ?>

	<?php if (!empty($errors)): ?>
		<div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
			<p class="font-semibold">Periksa kembali input berikut:</p>
			<ul class="mt-1 list-disc space-y-1 pl-5">
				<?php foreach ($errors as $err): ?>
					<li><?= $err ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if (empty($indikator)): ?>
		<div class="mt-4 rounded-2xl bg-white px-6 py-12 text-center text-sm text-slate-500 shadow-sm ring-1 ring-slate-200">Jabatan ini belum memiliki indikator KPI.</div>
	<?php else: ?>
		<?= form_open('realisasi/simpan', array('class' => 'mt-4')) ?>
			<input type="hidden" name="karyawan_id" value="<?= (int) $karyawan_id ?>">
			<input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">

			<div class="space-y-4">
				<?php foreach ($indikator as $ind): ?>
					<?php
					$iid = (int) $ind['id'];
					$butuhPenyebut = in_array($ind['tipe_data'], array('persen', 'rata_rata'), TRUE);
					$existingRow = isset($existing[$iid][$tanggal]) ? $existing[$iid][$tanggal] : NULL;
					$valP = isset($old['pembilang_' . $iid]) ? $old['pembilang_' . $iid] : ($existingRow ? $existingRow['pembilang'] : '');
					$valD = isset($old['penyebut_' . $iid]) ? $old['penyebut_' . $iid] : ($existingRow ? $existingRow['penyebut'] : '');
					?>
					<div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200 sm:p-5">
						<div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
							<div>
								<p class="text-sm font-semibold text-slate-900"><span class="text-emerald-700"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?></p>
								<p class="mt-1 text-xs text-slate-500">
									Bobot <?= format_angka($ind['bobot'], 0) ?>% &middot; Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?> &middot; Arah <?= html_escape($ind['arah']) ?> &middot; Tipe <?= html_escape($ind['tipe_data']) ?>
								</p>
								<?php if ($ind['tipe_data'] === 'langsung'): ?>
									<p class="mt-1 text-xs font-medium text-amber-700">Tipe langsung hanya satu entri per bulan: gunakan tanggal 1 sebagai ringkasan bulanan.</p>
								<?php endif; ?>
							</div>
							<?php if ($ind['sumber'] === 'otomatis'): ?>
								<span class="inline-flex w-fit rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800 ring-1 ring-sky-200">Otomatis</span>
							<?php endif; ?>
						</div>

						<?php if ($ind['sumber'] === 'otomatis'): ?>
							<p class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-sm text-slate-600">Nilai dihitung otomatis dari rata-rata nilai skala 100 karyawan lain. Tidak perlu diinput.</p>
						<?php elseif ($butuhPenyebut): ?>
							<div class="mt-3 grid gap-3 sm:grid-cols-2">
								<div>
									<label for="pembilang_<?= $iid ?>" class="block text-xs font-medium text-slate-600">Pembilang / nilai</label>
									<input id="pembilang_<?= $iid ?>" name="pembilang_<?= $iid ?>" type="number" step="any" min="0" inputmode="decimal" value="<?= html_escape($valP) ?>"
										class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
								</div>
								<div>
									<label for="penyebut_<?= $iid ?>" class="block text-xs font-medium text-slate-600">Penyebut</label>
									<input id="penyebut_<?= $iid ?>" name="penyebut_<?= $iid ?>" type="number" step="any" min="0.0001" inputmode="decimal" value="<?= html_escape($valD) ?>"
										class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
									<p class="mt-1 text-xs text-slate-500">Penyebut harus lebih dari 0.</p>
								</div>
							</div>
						<?php else: ?>
							<div class="mt-3">
								<label for="pembilang_<?= $iid ?>" class="block text-xs font-medium text-slate-600"><?= $ind['tipe_data'] === 'jumlah' ? 'Jumlah / nilai' : 'Nilai' ?></label>
								<input id="pembilang_<?= $iid ?>" name="pembilang_<?= $iid ?>" type="number" step="any" min="0" inputmode="decimal" value="<?= html_escape($valP) ?>"
									class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
							</div>
						<?php endif; ?>

						<p class="mt-2 text-xs text-slate-500">Kosongkan kedua kolom jika belum ada data. Isi <strong>0</strong> jika nilainya benar-benar nol.</p>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="sticky bottom-0 z-20 mt-4 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-lg backdrop-blur sm:p-4">
				<button type="submit" class="w-full rounded-xl bg-emerald-700 px-5 py-3.5 text-base font-semibold text-white shadow hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-300">
					Simpan Realisasi <?= html_escape($karyawan['nama']) ?>
				</button>
				<p class="mt-2 text-center text-xs text-slate-500">Data disimpan per KPI. Menyimpan ulang pada tanggal yang sama akan memperbarui nilai.</p>
			</div>
		<?= form_close() ?>
	<?php endif; ?>

	<?php
	$adaEntri = FALSE;
	foreach ($existing as $rows) {
		if (!empty($rows)) { $adaEntri = TRUE; break; }
	}
	?>
	<?php if ($adaEntri): ?>
		<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
			<div class="border-b border-slate-200 px-5 py-4">
				<h2 class="font-semibold text-slate-900">Entri realisasi periode <?= html_escape(periode_label($periode)) ?></h2>
				<p class="mt-1 text-xs text-slate-500">Ringkasan data yang sudah tersimpan untuk karyawan ini.</p>
			</div>
			<div class="overflow-x-auto">
				<table class="min-w-full divide-y divide-slate-200">
					<thead class="bg-slate-50">
						<tr>
							<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</th>
							<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">KPI</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Pembilang</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Penyebut</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-100">
						<?php foreach ($indikator as $ind): ?>
							<?php if (empty($existing[(int) $ind['id']])) continue; ?>
							<?php foreach ($existing[(int) $ind['id']] as $tgl => $row): ?>
								<tr>
									<td class="px-4 py-2 text-sm text-slate-600"><?= html_escape($tgl) ?><?= $tgl === $periode . '-01' ? ' <span class="text-xs text-slate-400">(bulanan)</span>' : ' <span class="text-xs text-slate-400">(harian)</span>' ?></td>
									<td class="px-4 py-2 text-sm text-slate-700"><?= html_escape($ind['kode'] . ' ' . $ind['nama']) ?></td>
									<td class="px-4 py-2 text-right text-sm text-slate-900"><?= format_angka($row['pembilang'], 2) ?></td>
									<td class="px-4 py-2 text-right text-sm text-slate-900"><?= $row['penyebut'] === NULL ? '-' : format_angka($row['penyebut'], 2) ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
<?php endif; ?>
