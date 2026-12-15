<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$cabang = isset($hasil['cabang'][0]) ? $hasil['cabang'][0] : array('rata_rata' => NULL, 'jumlah_lengkap' => 0, 'jumlah_anggota' => 0);
$k4 = $hasil['k4'];
$statusKc = !empty($pengesahan_kc) ? 'Disahkan' : 'Belum disahkan';
?>
<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard KPI</h1>
		<p class="text-sm text-slate-500">Ringkasan nilai karyawan, regu, jabatan, dan cabang.</p>
	</div>
	<form method="get" action="<?= site_url('dashboard') ?>" class="flex flex-col gap-2 sm:flex-row sm:items-end">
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
		Mode harian kumulatif sampai <strong><?= html_escape($tanggal) ?></strong>. Nilai bersifat <strong>Sementara</strong>.
		Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.
	</div>
<?php endif; ?>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Rata-rata cabang</p>
		<p class="mt-2 text-3xl font-bold text-emerald-700"><?= format_nilai($cabang['rata_rata']) ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $cabang['jumlah_lengkap'] ?> dari <?= (int) $cabang['jumlah_anggota'] ?> karyawan lengkap</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">K4 Kepala Cabang (skala 100)</p>
		<p class="mt-2 text-3xl font-bold text-slate-900"><?= format_nilai($k4['rata_rata_skala_100_tampil']) ?></p>
		<p class="mt-1 text-xs text-slate-500"><?= (int) $k4['jumlah_lengkap'] ?> dari <?= (int) $k4['jumlah_anggota'] ?> karyawan lengkap</p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Pengesahan Kepala Cabang</p>
		<p class="mt-2"><span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold ring-1 <?= !empty($pengesahan_kc) ? 'bg-emerald-100 text-emerald-800 ring-emerald-200' : 'bg-amber-100 text-amber-800 ring-amber-200' ?>"><?= $statusKc ?></span></p>
		<?php if (!empty($pengesahan_kc)): ?>
			<p class="mt-2 text-xs text-slate-500">Oleh <?= html_escape($pengesahan_kc['pengesah_username']) ?> pada <?= html_escape(date('d/m/Y H:i', strtotime($pengesahan_kc['disahkan_pada']))) ?></p>
		<?php else: ?>
			<p class="mt-2 text-xs text-slate-500">Periode <?= html_escape(periode_label($periode)) ?></p>
		<?php endif; ?>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Jumlah karyawan</p>
		<p class="mt-2 text-3xl font-bold text-slate-900"><?= count($hasil['karyawan']) ?></p>
		<p class="mt-1 text-xs text-slate-500">Aktif pada periode ini</p>
	</div>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
	<?php foreach ($hasil['regu'] as $regu): ?>
		<div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
			<p class="text-sm font-semibold text-slate-800"><?= html_escape($regu['nama']) ?></p>
			<p class="mt-1 text-2xl font-bold text-emerald-700"><?= format_nilai($regu['rata_rata']) ?></p>
			<p class="text-xs text-slate-500"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
		</div>
	<?php endforeach; ?>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-2">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Nilai akhir per karyawan</h2>
		<div class="chart-wrap mt-4 h-72"><canvas id="chartKaryawan"></canvas></div>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Rata-rata per regu</h2>
		<div class="chart-wrap mt-4 h-72"><canvas id="chartRegu"></canvas></div>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Rata-rata per jabatan</h2>
		<div class="chart-wrap mt-4 h-72"><canvas id="chartJabatan"></canvas></div>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<h2 class="font-semibold text-slate-900">Tren rata-rata cabang (6 periode)</h2>
		<div class="chart-wrap mt-4 h-72"><canvas id="chartTrend"></canvas></div>
	</div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<div class="flex flex-col gap-1 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
		<h2 class="font-semibold text-slate-900">Rincian nilai <?= html_escape(periode_label($periode)) ?></h2>
		<a href="<?= site_url('penilaian?periode=' . rawurlencode($periode)) ?>" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Buka rekap penilaian &rarr;</a>
	</div>
	<?php if (empty($hasil['karyawan'])): ?>
		<p class="px-5 py-10 text-center text-sm text-slate-500">Belum ada data periode ini.</p>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="table-mobile min-w-full divide-y divide-slate-200">
				<thead class="bg-slate-50">
					<tr>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jabatan</th>
						<th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Nilai</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</th>
						<th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
						<th class="px-4 py-3"></th>
					</tr>
				</thead>
				<tbody class="divide-y divide-slate-100">
					<?php foreach ($hasil['karyawan'] as $id => $row): ?>
						<?php $status = nilai_status_label($row, $periode); ?>
						<tr class="hover:bg-slate-50">
							<td data-label="NIK" class="px-4 py-3 text-sm text-slate-500"><?= html_escape($row['karyawan']['nik']) ?></td>
							<td data-label="Nama" class="px-4 py-3 text-sm font-medium text-slate-900"><?= html_escape($row['karyawan']['nama']) ?></td>
							<td data-label="Jabatan" class="px-4 py-3 text-sm text-slate-600"><?= html_escape($row['karyawan']['jabatan_nama']) ?></td>
							<td data-label="Nilai" class="px-4 py-3 text-right text-sm font-semibold text-slate-900"><?= format_nilai($row['nilai_akhir']) ?></td>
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
								<a href="<?= site_url('penilaian/detail/' . (int) $id . '?periode=' . rawurlencode($periode) . (!empty($tanggal) ? '&tanggal=' . rawurlencode($tanggal) : '')) ?>" class="text-sm font-medium text-emerald-700 hover:text-emerald-800">Detail</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
	(function () {
		if (typeof Chart === 'undefined') {
			document.querySelectorAll('.chart-wrap').forEach(function (el) {
				el.innerHTML = '<p class="flex h-full items-center justify-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">Grafik tidak dapat dimuat. Data tetap tersedia pada tabel di bawah.</p>';
			});
			return;
		}
		var dataKaryawan = <?= $chart_karyawan_json ?>;
		var dataRegu = <?= $chart_regu_json ?>;
		var dataJabatan = <?= $chart_jabatan_json ?>;
		var dataTrend = <?= $chart_trend_json ?>;
		var opsi = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 5, ticks: { stepSize: 1 } } } };
		new Chart(document.getElementById('chartKaryawan'), {
			type: 'bar',
			data: { labels: dataKaryawan.map(function (x) { return x.nama; }), datasets: [{ data: dataKaryawan.map(function (x) { return x.nilai; }), backgroundColor: '#10b981', borderRadius: 4 }] },
			options: Object.assign({}, opsi, { scales: { x: { ticks: { autoSkip: false, maxRotation: 90, minRotation: 45, font: { size: 9 } } }, y: opsi.scales.y } })
		});
		new Chart(document.getElementById('chartRegu'), {
			type: 'bar',
			data: { labels: dataRegu.map(function (x) { return x.nama; }), datasets: [{ data: dataRegu.map(function (x) { return x.nilai; }), backgroundColor: '#059669', borderRadius: 6 }] },
			options: opsi
		});
		new Chart(document.getElementById('chartJabatan'), {
			type: 'bar',
			data: { labels: dataJabatan.map(function (x) { return x.nama; }), datasets: [{ data: dataJabatan.map(function (x) { return x.nilai; }), backgroundColor: '#0f766e', borderRadius: 6 }] },
			options: Object.assign({}, opsi, { indexAxis: 'y', scales: { x: { beginAtZero: true, max: 5 }, y: { ticks: { font: { size: 10 } } } } })
		});
		new Chart(document.getElementById('chartTrend'), {
			type: 'line',
			data: { labels: dataTrend.labels, datasets: [{ data: dataTrend.nilai, borderColor: '#047857', backgroundColor: 'rgba(16,185,129,.15)', fill: true, tension: .3, pointRadius: 3, spanGaps: false }] },
			options: opsi
		});
	})();
</script>
