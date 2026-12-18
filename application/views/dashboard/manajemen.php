<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$cabang = isset($hasil['cabang'][0]) ? $hasil['cabang'][0] : array('rata_rata' => NULL, 'jumlah_lengkap' => 0, 'jumlah_anggota' => 0);
$k4 = $hasil['k4'];
$statusKc = !empty($pengesahan_kc) ? 'Disahkan' : 'Belum disahkan';
$statusKcClass = !empty($pengesahan_kc) ? 'badge-success' : 'badge-warning';

$kategori_urut = array('Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang');
$kategori_jumlah = array_fill_keys($kategori_urut, 0);
foreach ($hasil['karyawan'] as $row) {
	if ($row['kategori'] !== NULL && isset($kategori_jumlah[$row['kategori']])) {
		$kategori_jumlah[$row['kategori']]++;
	}
}

$regu_tertinggi = NULL;
foreach ($hasil['regu'] as $regu) {
	if ($regu['rata_rata'] === NULL) {
		continue;
	}
	if ($regu_tertinggi === NULL || $regu['rata_rata'] > $regu_tertinggi['rata_rata']) {
		$regu_tertinggi = $regu;
	}
}

$lengkap = 0;
foreach ($hasil['karyawan'] as $row) {
	if (!empty($row['lengkap'])) {
		$lengkap++;
	}
}
?>
<div class="page-header">
	<div class="page-heading">
		<div class="page-title-row">
			<h1 class="page-title">Dashboard KPI</h1>
			<?= badge_mode_baca($role) ?>
		</div>
		<p class="page-subtitle">Ringkasan nilai karyawan, regu, jabatan, dan cabang.</p>
	</div>
	<form method="get" action="<?= site_url('dashboard') ?>" class="filter-bar">
		<div class="filter-field">
			<label for="periode" class="filter-label">Periode</label>
			<select id="periode" name="periode" class="form-select">
				<?php foreach ($periode_options as $value => $label): ?>
					<option value="<?= html_escape($value) ?>" <?= $value === $periode ? 'selected' : '' ?>><?= html_escape($label) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="filter-field">
			<label for="tanggal" class="filter-label">Tanggal (opsional)</label>
			<input id="tanggal" name="tanggal" type="date" value="<?= html_escape($tanggal) ?>" max="<?= date('Y-m-d') ?>" class="form-input">
		</div>
		<button type="submit" class="btn btn-primary">Tampilkan</button>
	</form>
</div>

<?php if (!empty($pengumuman)): ?>
	<div class="pengumuman-wrap">
		<?= pengumuman_alert(array(
			'judul' => $pengumuman['judul'],
			'isi' => $pengumuman['isi'],
			'tipe' => $pengumuman['tipe'],
		)) ?>
	</div>
<?php endif; ?>

<?php if (!empty($pengingat)): ?>
	<div class="pengingat-wrap">
		<?= pengingat_tenggat($pengingat) ?>
	</div>
<?php endif; ?>

<?php if (!empty($tanggal)): ?>
	<div class="alert alert-info" style="margin-bottom:16px">
		<?= ikon_svg('info') ?>
		<p>Mode harian kumulatif sampai <strong><?= html_escape($tanggal) ?></strong>. Nilai bersifat <strong>Sementara</strong>. Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.</p>
	</div>
<?php endif; ?>

<div class="stat-grid">
	<?php
	echo stat_card(array(
		'label' => 'Rata-rata cabang',
		'value' => format_nilai_utama_rata($cabang['rata_rata']),
		'accent' => 'primary',
		'meta' => skala_nilai_label() . ' &middot; ' . (int) $cabang['jumlah_lengkap'] . ' dari ' . (int) $cabang['jumlah_anggota'] . ' karyawan lengkap',
		'icon' => 'chart',
	));
	echo stat_card(array(
		'label' => 'K4 Kepala Cabang',
		'value' => format_nilai($k4['rata_rata_skala_100_tampil']),
		'meta' => 'Skala 100 &middot; ' . (int) $k4['jumlah_lengkap'] . ' dari ' . (int) $k4['jumlah_anggota'] . ' karyawan lengkap',
		'icon' => 'pengesahan',
	));
	echo stat_card(array(
		'label' => 'Pengesahan Kepala Cabang',
		'value_html' => badge_status($statusKc, $statusKcClass),
		'meta' => !empty($pengesahan_kc)
			? 'Oleh ' . html_escape($pengesahan_kc['pengesah_username']) . ' pada ' . html_escape(date('d/m/Y H:i', strtotime($pengesahan_kc['disahkan_pada'])))
			: 'Periode ' . html_escape(periode_label($periode)),
		'icon' => 'check',
	));
	echo stat_card(array(
		'label' => 'Jumlah karyawan',
		'value' => (string) count($hasil['karyawan']),
		'meta' => 'Aktif pada periode ini',
		'icon' => 'karyawan',
	));
	?>
</div>

<div class="grid grid-4 section">
	<?php foreach ($hasil['regu'] as $regu): ?>
		<div class="card">
			<div class="card-body">
				<div class="stat-head">
					<p class="stat-label"><?= html_escape($regu['nama']) ?></p>
					<span class="stat-icon"><?= ikon_svg('building') ?></span>
				</div>
				<p class="stat-value is-primary"><?= format_nilai_utama_rata($regu['rata_rata']) ?></p>
				<p class="stat-meta"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<div class="detail-columns section">
	<?= chart_card(array(
		'id' => 'chartKaryawan',
		'title' => 'Nilai akhir per karyawan',
		'subtitle' => 'Batang biru tua menandai nilai tertinggi. Garis putus-putus adalah rata-rata.',
		'summary' => 'Rata-rata cabang <strong>' . format_nilai_utama_rata($cabang['rata_rata']) . '</strong> &middot; ' . $lengkap . ' karyawan lengkap',
	)) ?>
	<?= chart_card(array(
		'id' => 'chartKategori',
		'title' => 'Distribusi kategori',
		'subtitle' => 'Komposisi kategori dari karyawan yang nilainya lengkap.',
		'summary' => $lengkap . ' karyawan lengkap pada periode ini',
	)) ?>
</div>

<div class="grid grid-3 section">
	<?= chart_card(array(
		'id' => 'chartRegu',
		'title' => 'Rata-rata per regu',
		'subtitle' => 'Regu dengan rata-rata tertinggi disorot.',
		'summary' => $regu_tertinggi ? 'Tertinggi: <strong>' . html_escape($regu_tertinggi['nama']) . '</strong> (' . format_nilai_utama_rata($regu_tertinggi['rata_rata']) . ')' : 'Belum ada regu lengkap',
	)) ?>
	<?= chart_card(array(
		'id' => 'chartJabatan',
		'title' => 'Rata-rata per jabatan',
		'subtitle' => 'Hanya jabatan dengan karyawan lengkap yang dihitung.',
	)) ?>
	<?= chart_card(array(
		'id' => 'chartTrend',
		'title' => 'Tren rata-rata cabang',
		'subtitle' => 'Enam periode terakhir.',
	)) ?>
</div>

<div class="card section">
	<div class="card-header">
		<div>
			<h2 class="card-title">Rincian nilai <?= html_escape(periode_label($periode)) ?></h2>
			<p class="card-subtitle">Nilai dalam <?= html_escape(skala_nilai_label()) ?>. Nilai belum lengkap tidak masuk rata-rata regu, jabatan, cabang, dan K4.</p>
		</div>
		<a href="<?= site_url('penilaian?periode=' . rawurlencode($periode)) ?>" class="card-link">Buka rekap penilaian &rarr;</a>
	</div>
	<?php if (empty($hasil['karyawan'])): ?>
		<?= empty_state(array(
			'title' => 'Belum ada data periode ini',
			'text' => 'Data akan muncul setelah Kepala Cabang menginput realisasi.',
			'icon' => 'chart',
		)) ?>
	<?php else: ?>
		<div class="table-wrap">
			<table class="data-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Karyawan</th>
						<th>Jabatan</th>
						<th>Regu</th>
						<th class="num">Nilai (<?= html_escape(skala_nilai_label()) ?>)</th>
						<th>Kategori</th>
						<th>Status</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php $no = 1; foreach ($hasil['karyawan'] as $id => $row): ?>
						<?php $status = nilai_status_label($row, $periode); ?>
						<tr>
							<td data-label="#" class="muted"><?= $no++ ?></td>
							<td data-label="Karyawan" class="cell-title">
								<?= html_escape($row['karyawan']['nama']) ?>
								<span class="cell-sub"><?= html_escape($row['karyawan']['nik']) ?> &middot; <?= html_escape($row['karyawan']['jabatan_nama']) ?></span>
							</td>
							<td data-label="Jabatan" class="muted"><?= html_escape($row['karyawan']['jabatan_nama']) ?></td>
							<td data-label="Regu" class="muted"><?= html_escape($row['karyawan']['regu_nama'] ?: '-') ?></td>
							<td data-label="Nilai" class="num cell-value"><span class="value-big strong"><?= format_nilai_utama($row) ?></span></td>
							<td data-label="Kategori"><?= badge_kategori($row['kategori']) ?></td>
							<td data-label="Status"><?= badge_status($status['label'], $status['class']) ?></td>
							<td data-label="" class="cell-actions">
								<div class="action-row">
									<a href="<?= site_url('penilaian/detail/' . (int) $id . '?periode=' . rawurlencode($periode) . (!empty($tanggal) ? '&tanggal=' . rawurlencode($tanggal) : '')) ?>" class="btn btn-secondary btn-sm">Detail</a>
								</div>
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
				el.innerHTML = '<p class="chart-fallback">Grafik tidak dapat dimuat. Data tetap tersedia pada tabel di bawah.</p>';
			});
			return;
		}

		var dataKaryawan = <?= $chart_karyawan_json ?>;
		var dataRegu = <?= $chart_regu_json ?>;
		var dataJabatan = <?= $chart_jabatan_json ?>;
		var dataTrend = <?= $chart_trend_json ?>;
		var skalaMax = <?= (int) skala_nilai_utama() ?>;
		var skalaStep = skalaMax === 100 ? 20 : 1;
		var kategoriLabels = <?= json_aman(array_keys($kategori_jumlah)) ?>;
		var kategoriValues = <?= json_aman(array_values($kategori_jumlah)) ?>;
		var kategoriTotal = kategoriValues.reduce(function (a, b) { return a + b; }, 0);
		var kategoriLegenda = kategoriLabels.map(function (label, i) {
			var jumlah = kategoriValues[i];
			var persen = kategoriTotal > 0 ? Math.round(jumlah / kategoriTotal * 100) : 0;
			return label + ' (' + jumlah + ', ' + persen + '%)';
		});
		var warna = {
			primary: '#4F6EF7',
			primary100: '#E0E7FF',
			muted: '#9CA3AF',
			grid: '#F3F4F6',
			text: '#6B7280',
			kategori: ['#15803D', '#1D4ED8', '#A16207', '#C2410C', '#B91C1C']
		};

		Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
		Chart.defaults.font.size = 11;
		Chart.defaults.color = warna.text;

		function tooltip() {
			return {
				backgroundColor: '#111827',
				titleColor: '#FFFFFF',
				bodyColor: '#E5E7EB',
				padding: 10,
				cornerRadius: 8,
				displayColors: false
			};
		}

		function sum(values) {
			var total = 0;
			values.forEach(function (v) { if (v !== null) total += Number(v); });
			return total;
		}

		function average(values) {
			var valid = values.filter(function (v) { return v !== null; });
			if (!valid.length) return null;
			return sum(valid) / valid.length;
		}

		function barOptions(horizontal) {
			var scales = {
				x: { beginAtZero: true, max: skalaMax, ticks: { stepSize: skalaStep }, grid: { color: warna.grid, drawBorder: false } },
				y: { beginAtZero: true, max: skalaMax, ticks: { stepSize: skalaStep }, grid: { color: warna.grid, drawBorder: false } }
			};
			var options = {
				responsive: true,
				maintainAspectRatio: false,
				plugins: { legend: { display: false }, tooltip: tooltip() },
				scales: scales
			};
			if (horizontal) {
				options.indexAxis = 'y';
				options.scales = {
					x: { beginAtZero: true, max: skalaMax, ticks: { stepSize: skalaStep }, grid: { color: warna.grid, drawBorder: false } },
					y: { beginAtZero: true, grid: { display: false }, ticks: { autoSkip: false, font: { size: 10 } } }
				};
			}
			return options;
		}

		function barData(values) {
			var max = Math.max.apply(null, values.map(function (v) { return v === null ? 0 : v; }));
			var avg = average(values);
			return {
				datasets: [
					{
						type: 'bar',
						label: 'Nilai',
						data: values,
						backgroundColor: values.map(function (v) { return v !== null && v === max ? warna.primary : warna.primary100; }),
						borderRadius: 4,
						maxBarThickness: 26
					},
					{
						type: 'line',
						label: 'Rata-rata',
						data: values.map(function () { return avg; }),
						borderColor: warna.muted,
						borderDash: [4, 4],
						borderWidth: 1.5,
						pointRadius: 0,
						fill: false
					}
				]
			};
		}

		var chartKaryawan = document.getElementById('chartKaryawan');
		if (chartKaryawan) {
			chartKaryawan.parentElement.style.height = '520px';
			new Chart(chartKaryawan, {
				type: 'bar',
				data: Object.assign({ labels: dataKaryawan.map(function (x) { return x.nama; }) }, barData(dataKaryawan.map(function (x) { return x.nilai; }))),
				options: barOptions(true)
			});
		}

		var chartRegu = document.getElementById('chartRegu');
		if (chartRegu) {
			new Chart(chartRegu, {
				type: 'bar',
				data: Object.assign({ labels: dataRegu.map(function (x) { return x.nama; }) }, barData(dataRegu.map(function (x) { return x.nilai; }))),
				options: barOptions(false)
			});
		}

		var chartJabatan = document.getElementById('chartJabatan');
		if (chartJabatan) {
			new Chart(chartJabatan, {
				type: 'bar',
				data: Object.assign({ labels: dataJabatan.map(function (x) { return x.nama; }) }, barData(dataJabatan.map(function (x) { return x.nilai; }))),
				options: barOptions(true)
			});
		}

		var chartKategori = document.getElementById('chartKategori');
		if (chartKategori) {
			new Chart(chartKategori, {
				type: 'doughnut',
				data: {
					labels: kategoriLegenda,
					datasets: [{
						data: kategoriValues,
						backgroundColor: warna.kategori,
						borderColor: '#FFFFFF',
						borderWidth: 2
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					cutout: '68%',
					plugins: {
						legend: {
							position: 'bottom',
							labels: { usePointStyle: true, boxWidth: 8, padding: 14 }
						},
						tooltip: tooltip()
					}
				}
			});
		}

		var chartTrend = document.getElementById('chartTrend');
		if (chartTrend) {
			var trendValues = dataTrend.nilai;
			var trendAvg = average(trendValues);
			new Chart(chartTrend, {
				type: 'line',
				data: {
					labels: dataTrend.labels,
					datasets: [
						{
							label: 'Rata-rata cabang',
							data: trendValues,
							borderColor: warna.primary,
							backgroundColor: 'rgba(79, 110, 247, 0.12)',
							fill: true,
							tension: 0.3,
							pointRadius: 3,
							pointBackgroundColor: warna.primary,
							spanGaps: false
						},
						{
							label: 'Rata-rata',
							data: trendValues.map(function () { return trendAvg; }),
							borderColor: warna.muted,
							borderDash: [4, 4],
							borderWidth: 1.5,
							pointRadius: 0,
							fill: false
						}
					]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: { legend: { display: false }, tooltip: tooltip() },
					scales: {
						x: { grid: { display: false }, ticks: { font: { size: 10 } } },
						y: { beginAtZero: true, max: skalaMax, ticks: { stepSize: skalaStep }, grid: { color: warna.grid, drawBorder: false } }
					}
				}
			});
		}
	})();
</script>
