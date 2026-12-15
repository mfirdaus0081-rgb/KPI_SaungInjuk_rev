<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Pengesahan Nilai Kepala Cabang</h1>
		<p class="text-sm text-slate-500">Pemilik mengesahkan nilai Kepala Cabang per periode setelah seluruh KPI lengkap.</p>
	</div>
	<form method="get" action="<?= site_url('pengesahan') ?>" class="flex items-end gap-2">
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

<?php if (!$kc): ?>
	<div class="rounded-2xl bg-white px-6 py-14 text-center shadow-sm ring-1 ring-slate-200">
		<p class="text-lg font-semibold text-slate-800">Kepala Cabang aktif tidak ditemukan</p>
		<p class="mt-1 text-sm text-slate-500">Hubungi admin untuk memastikan data Kepala Cabang aktif.</p>
	</div>
<?php else: ?>
	<?php if (!$hasil_kc): ?>
		<div class="rounded-2xl bg-white px-6 py-14 text-center shadow-sm ring-1 ring-slate-200">
			<p class="text-lg font-semibold text-slate-800">Belum ada data periode ini</p>
			<p class="mt-1 text-sm text-slate-500">Nilai Kepala Cabang akan muncul setelah realisasi diinput.</p>
		</div>
	<?php else: ?>
		<?php
		$lengkap = !empty($hasil_kc['lengkap']);
		$sudah = !empty($pengesahan);
		?>
		<div class="grid gap-4 lg:grid-cols-3">
			<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
				<div class="flex flex-col gap-1 sm:flex-row sm:items-start sm:justify-between">
					<div>
						<p class="font-semibold text-slate-900"><?= html_escape($kc['nama']) ?> <span class="font-normal text-slate-500">(<?= html_escape($kc['nik']) ?>)</span></p>
						<p class="text-sm text-slate-500"><?= html_escape($kc['jabatan_nama']) ?> &middot; <?= html_escape(periode_label($periode)) ?></p>
					</div>
					<?php if ($sudah): ?>
						<span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800 ring-1 ring-emerald-200">Disahkan</span>
					<?php elseif ($lengkap): ?>
						<span class="inline-flex w-fit rounded-full bg-sky-100 px-3 py-1 text-sm font-semibold text-sky-800 ring-1 ring-sky-200">Siap disahkan</span>
					<?php else: ?>
						<span class="inline-flex w-fit rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-800 ring-1 ring-amber-200">Belum lengkap</span>
					<?php endif; ?>
				</div>

				<div class="mt-4 grid gap-3 sm:grid-cols-3">
					<div class="rounded-xl bg-slate-50 px-4 py-3">
						<p class="text-xs font-medium text-slate-500">Nilai akhir</p>
						<p class="mt-1 text-2xl font-bold text-emerald-700"><?= format_nilai($hasil_kc['nilai_akhir']) ?></p>
					</div>
					<div class="rounded-xl bg-slate-50 px-4 py-3">
						<p class="text-xs font-medium text-slate-500">Kategori</p>
						<p class="mt-2">
							<?php if ($hasil_kc['kategori'] !== NULL): ?>
								<span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 <?= kategori_class($hasil_kc['kategori']) ?>"><?= html_escape($hasil_kc['kategori']) ?></span>
							<?php else: ?>
								<span class="text-slate-400">-</span>
							<?php endif; ?>
						</p>
					</div>
					<div class="rounded-xl bg-slate-50 px-4 py-3">
						<p class="text-xs font-medium text-slate-500">Kelengkapan</p>
						<p class="mt-1 text-lg font-bold text-slate-900"><?= (int) $hasil_kc['jumlah_terisi'] ?> / <?= (int) $hasil_kc['jumlah_indikator'] ?></p>
						<p class="text-xs text-slate-500">KPI terisi</p>
					</div>
				</div>

				<?php if (!$lengkap): ?>
					<div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
						Nilai Kepala Cabang <strong>belum lengkap (<?= (int) $hasil_kc['jumlah_terisi'] ?> dari <?= (int) $hasil_kc['jumlah_indikator'] ?> KPI)</strong>. Pengesahan baru dapat dilakukan setelah semua KPI memiliki data.
					</div>
				<?php endif; ?>
			</div>

			<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
				<h2 class="font-semibold text-slate-900">Status pengesahan</h2>
				<?php if ($sudah): ?>
					<p class="mt-3 text-sm text-slate-600">Disahkan oleh <strong><?= html_escape($pengesahan['pengesah_username']) ?></strong></p>
					<p class="text-xs text-slate-500"><?= html_escape(date('d/m/Y H:i', strtotime($pengesahan['disahkan_pada']))) ?></p>
					<?php if (!empty($pengesahan['catatan'])): ?>
						<div class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-sm text-slate-700"><?= nl2br(html_escape($pengesahan['catatan'])) ?></div>
					<?php endif; ?>
					<div class="mt-4 rounded-xl border border-sky-200 bg-sky-50 px-3 py-2 text-xs text-sky-800">
						Jika Kepala Cabang mengubah realisasi periode ini, status pengesahan otomatis kembali menjadi <strong>Belum disahkan</strong>.
					</div>
				<?php else: ?>
					<p class="mt-3 text-sm text-slate-500">Periode ini belum disahkan.</p>
					<?= form_open('pengesahan/sahkan', array('class' => 'mt-4 space-y-3')) ?>
						<input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
						<div>
							<label for="catatan" class="block text-sm font-medium text-slate-700">Catatan (opsional)</label>
							<textarea id="catatan" name="catatan" rows="3" maxlength="1000"
								class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
								placeholder="Catatan pengesahan..."></textarea>
						</div>
						<button type="submit" <?= $lengkap ? '' : 'disabled' ?>
							class="w-full rounded-xl px-4 py-3 text-sm font-semibold text-white shadow <?= $lengkap ? 'bg-emerald-700 hover:bg-emerald-800' : 'cursor-not-allowed bg-slate-300' ?>">
							Sahkan Nilai Kepala Cabang
						</button>
						<?php if (!$lengkap): ?>
							<p class="text-center text-xs text-slate-500">Tombol aktif setelah nilai lengkap.</p>
						<?php endif; ?>
					<?= form_close() ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
			<div class="border-b border-slate-200 px-5 py-4">
				<h2 class="font-semibold text-slate-900">Rincian KPI Kepala Cabang</h2>
			</div>
			<div class="overflow-x-auto">
				<table class="min-w-full divide-y divide-slate-200">
					<thead class="bg-slate-50">
						<tr>
							<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">KPI</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Realisasi</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Capaian</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Skor</th>
							<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Kontribusi</th>
						</tr>
					</thead>
					<tbody class="divide-y divide-slate-100">
						<?php foreach ($hasil_kc['indikator'] as $row): ?>
							<?php $ind = $row['indikator']; ?>
							<tr>
								<td class="px-4 py-3 text-sm">
									<div class="font-medium text-slate-900"><span class="text-emerald-700"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?></div>
									<div class="text-xs text-slate-500">Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?><?= $ind['sumber'] === 'otomatis' ? ' · otomatis' : '' ?></div>
								</td>
								<td class="px-4 py-3 text-right text-sm text-slate-900"><?= $row['ada_data'] ? format_realisasi($row['realisasi'], $ind['satuan'], $ind['tipe_data']) : '<span class="text-slate-400">Belum ada data</span>' ?></td>
								<td class="px-4 py-3 text-right text-sm text-slate-700"><?= format_capaian($row['capaian']) ?></td>
								<td class="px-4 py-3 text-right text-sm font-semibold text-slate-900"><?= $row['skor'] === NULL ? '-' : (int) $row['skor'] ?></td>
								<td class="px-4 py-3 text-right text-sm font-semibold text-slate-900"><?= $row['kontribusi'] === NULL ? '-' : format_angka($row['kontribusi'], 3) ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
<?php endif; ?>
