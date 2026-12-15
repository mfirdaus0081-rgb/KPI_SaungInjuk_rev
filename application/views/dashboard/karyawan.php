<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="mb-6 flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Saya</h1>
		<p class="text-sm text-slate-500">Nilai KPI pribadi dan tren beberapa periode terakhir.</p>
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

<?php if (!$hasil): ?>
	<div class="rounded-2xl bg-white px-6 py-14 text-center shadow-sm ring-1 ring-slate-200">
		<p class="text-lg font-semibold text-slate-800">Belum ada data periode ini</p>
		<p class="mt-1 text-sm text-slate-500">Nilai akan muncul setelah Kepala Cabang menginput realisasi.</p>
	</div>
<?php else: ?>
	<?php $status = nilai_status_label($hasil, $periode); ?>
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
			<p class="mt-2 text-xs text-slate-500"><?= html_escape($status['label']) ?></p>
		</div>
		<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
			<p class="text-sm font-medium text-slate-500">Kelengkapan KPI</p>
			<p class="mt-2 text-2xl font-bold text-slate-900"><?= (int) $hasil['jumlah_terisi'] ?> / <?= (int) $hasil['jumlah_indikator'] ?></p>
			<p class="mt-1 text-xs text-slate-500">KPI yang sudah memiliki data</p>
			<a href="<?= site_url('penilaian/detail/' . (int) $user['karyawan_id'] . '?periode=' . rawurlencode($periode)) ?>" class="mt-3 inline-flex text-sm font-semibold text-emerald-700 hover:text-emerald-800">Lihat rincian &rarr;</a>
		</div>
	</div>

	<div class="mt-6 grid gap-4 lg:grid-cols-3">
		<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
			<h2 class="font-semibold text-slate-900">Tren nilai akhir</h2>
			<div class="chart-wrap mt-4 h-72"><canvas id="chartTrend"></canvas></div>
		</div>
		<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
			<h2 class="font-semibold text-slate-900">Rata-rata regu</h2>
			<?php if ($regu): ?>
				<p class="mt-3 text-3xl font-bold text-emerald-700"><?= format_nilai($regu['rata_rata']) ?></p>
				<p class="mt-1 text-sm text-slate-600"><?= html_escape($regu['nama']) ?></p>
				<p class="mt-1 text-xs text-slate-500"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
			<?php else: ?>
				<p class="mt-3 text-sm text-slate-500">Tidak ditampilkan. Rata-rata regu hanya ditampilkan jika regu memiliki minimal 3 anggota aktif.</p>
			<?php endif; ?>
			<p class="mt-4 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-500">Nilai karyawan lain tidak pernah ditampilkan. Anda hanya dapat melihat nilai sendiri dan rata-rata regu.</p>
		</div>
	</div>

	<?php if ($periode === periode_default()): ?>
		<div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
			Nilai bulan berjalan masih <strong>Sementara</strong> dan dapat berubah sampai data bulan ini lengkap.
		</div>
	<?php endif; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
	(function () {
		if (typeof Chart === 'undefined') {
			document.querySelectorAll('.chart-wrap').forEach(function (el) {
				el.innerHTML = '<p class="flex h-full items-center justify-center rounded-xl bg-slate-50 px-4 text-center text-sm text-slate-500">Grafik tidak dapat dimuat.</p>';
			});
			return;
		}
		var dataTrend = <?= $trend_json ?>;
		new Chart(document.getElementById('chartTrend'), {
			type: 'line',
			data: { labels: dataTrend.labels, datasets: [{ data: dataTrend.nilai, borderColor: '#047857', backgroundColor: 'rgba(16,185,129,.15)', fill: true, tension: .3, pointRadius: 3, spanGaps: false }] },
			options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 5, ticks: { stepSize: 1 } } } }
		});
	})();
</script>
