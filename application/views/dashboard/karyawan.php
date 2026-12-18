<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $skala_utama = skala_nilai_utama(); ?>
<div class="page-header">
	<div class="page-heading">
		<h1 class="page-title">Dashboard Saya</h1>
		<p class="page-subtitle">Nilai KPI pribadi dan tren beberapa periode terakhir.</p>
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

<?php if (!empty($tanggal)): ?>
	<div class="alert alert-info" style="margin-bottom:16px">
		<?= ikon_svg('info') ?>
		<p>Mode harian kumulatif sampai <strong><?= html_escape($tanggal) ?></strong>. Nilai bersifat <strong>Sementara</strong>. Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.</p>
	</div>
<?php endif; ?>

<?php if (!$hasil): ?>
	<div class="card">
		<?= empty_state(array(
			'title' => 'Belum ada data periode ini',
			'text' => 'Nilai akan muncul setelah Kepala Cabang menginput realisasi.',
			'icon' => 'chart',
		)) ?>
	</div>
<?php else: ?>
	<?php $status = nilai_status_label($hasil, $periode); ?>
	<?php
	$nilai_utama = nilai_utama_dari_hasil($hasil, $skala_utama);
	$skala_pembanding = $skala_utama === 100 ? 5 : 100;
	$nilai_pembanding = nilai_utama_dari_hasil($hasil, $skala_pembanding);
	$min_anggota = min_anggota_regu_tampil();
	?>
	<div class="stat-grid">
		<?php
		echo stat_card(array(
			'label' => 'Nilai akhir',
			'value' => format_nilai($nilai_utama),
			'accent' => 'primary',
			'meta' => html_escape(skala_nilai_label($skala_utama)),
			'icon' => 'chart',
		));
		echo stat_card(array(
			'label' => skala_nilai_label($skala_pembanding),
			'value' => format_nilai($nilai_pembanding),
			'meta' => 'Tampilan pembanding',
			'icon' => 'penilaian',
		));
		echo stat_card(array(
			'label' => 'Kategori',
			'value_html' => badge_kategori($hasil['kategori']),
			'meta' => html_escape($status['label']),
			'icon' => 'pengesahan',
		));
		echo stat_card(array(
			'label' => 'Kelengkapan KPI',
			'value' => (int) $hasil['jumlah_terisi'] . ' / ' . (int) $hasil['jumlah_indikator'],
			'meta' => 'KPI yang sudah memiliki data',
			'icon' => 'nilai',
			'progress' => array('done' => (int) $hasil['jumlah_terisi'], 'total' => (int) $hasil['jumlah_indikator']),
			'link' => site_url('penilaian/detail/' . (int) $user['karyawan_id'] . '?periode=' . rawurlencode($periode)),
			'link_label' => 'Lihat rincian',
		));
		?>
	</div>

	<div class="detail-columns section">
		<?= chart_card(array(
			'id' => 'chartTrend',
			'title' => 'Tren nilai akhir',
			'subtitle' => 'Enam periode terakhir. Garis putus-putus adalah rata-rata.',
		)) ?>
		<div class="card">
			<div class="card-header">
				<div>
					<h2 class="card-title">Rata-rata regu</h2>
					<p class="card-subtitle">Hanya ditampilkan jika regu memiliki minimal <?= (int) $min_anggota ?> anggota aktif.</p>
				</div>
			</div>
			<div class="card-body">
				<?php if ($regu): ?>
					<p class="stat-label"><?= html_escape($regu['nama']) ?></p>
					<p class="stat-value is-primary"><?= format_nilai_utama_rata($regu['rata_rata']) ?></p>
					<p class="stat-meta"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
				<?php else: ?>
					<p class="empty-text">Rata-rata regu belum dapat ditampilkan untuk periode ini.</p>
				<?php endif; ?>
				<p class="note" style="margin-top:16px">Nilai karyawan lain tidak pernah ditampilkan. Anda hanya dapat melihat nilai sendiri dan rata-rata regu.</p>
			</div>
		</div>
	</div>

	<?php if ($periode === periode_berjalan()): ?>
		<div class="alert alert-warning section">
			<?= ikon_svg('warning') ?>
			<p>Nilai bulan berjalan masih <strong>Sementara</strong> dan dapat berubah sampai data bulan ini lengkap.</p>
		</div>
	<?php endif; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
	(function () {
		if (typeof Chart === 'undefined') {
			document.querySelectorAll('.chart-wrap').forEach(function (el) {
				el.innerHTML = '<p class="chart-fallback">Grafik tidak dapat dimuat.</p>';
			});
			return;
		}
		var dataTrend = <?= $trend_json ?>;
		var skalaMax = <?= (int) $skala_utama ?>;
		var skalaStep = skalaMax === 100 ? 20 : 1;
		var primary = '#4F6EF7';
		var muted = '#9CA3AF';
		var valid = dataTrend.nilai.filter(function (v) { return v !== null; });
		var avg = valid.length ? valid.reduce(function (a, b) { return a + Number(b); }, 0) / valid.length : null;

		Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
		Chart.defaults.font.size = 11;
		Chart.defaults.color = '#6B7280';

		var elTrend = document.getElementById('chartTrend');
		if (!elTrend) return;

		new Chart(elTrend, {
			type: 'line',
			data: {
				labels: dataTrend.labels,
				datasets: [
					{
						label: 'Nilai akhir',
						data: dataTrend.nilai,
						borderColor: primary,
						backgroundColor: 'rgba(79, 110, 247, 0.12)',
						fill: true,
						tension: 0.3,
						pointRadius: 3,
						pointBackgroundColor: primary,
						spanGaps: false
					},
					{
						label: 'Rata-rata',
						data: dataTrend.nilai.map(function () { return avg; }),
						borderColor: muted,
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
				plugins: {
					legend: { display: false },
					tooltip: { backgroundColor: '#111827', titleColor: '#FFFFFF', bodyColor: '#E5E7EB', padding: 10, cornerRadius: 8, displayColors: false }
				},
				scales: {
					x: { grid: { display: false }, ticks: { font: { size: 10 } } },
					y: { beginAtZero: true, max: skalaMax, ticks: { stepSize: skalaStep }, grid: { color: '#F3F4F6', drawBorder: false } }
				}
			}
		});
	})();
</script>
