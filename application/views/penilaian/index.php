<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$cabang = isset($hasil['cabang'][0]) ? $hasil['cabang'][0] : array('rata_rata' => NULL, 'jumlah_lengkap' => 0, 'jumlah_anggota' => 0);
$k4 = $hasil['k4'];
?>
<div class="page-header">
	<div class="page-heading">
		<div class="page-title-row">
			<h1 class="page-title">Rekap Penilaian</h1>
			<?= badge_mode_baca($role) ?>
		</div>
		<p class="page-subtitle">Semua karyawan diurutkan dari nilai tertinggi. Seri diurutkan berdasarkan nama A-Z.</p>
	</div>
	<form method="get" action="<?= site_url('penilaian') ?>" class="filter-bar">
		<div class="filter-field">
			<label for="periode" class="filter-label">Periode</label>
			<select id="periode" name="periode" class="form-select">
				<?php foreach ($periode_options as $value => $label): ?>
					<option value="<?= html_escape($value) ?>" <?= $value === $periode ? 'selected' : '' ?>><?= html_escape($label) ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<button type="submit" class="btn btn-primary">Tampilkan</button>
	</form>
</div>

<div class="stat-grid is-3">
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
		'label' => 'Karyawan dinilai',
		'value' => (string) count($daftar),
		'meta' => 'Periode ' . html_escape(periode_label($periode)),
		'icon' => 'karyawan',
	));
	?>
</div>

<?php if ($periode === periode_berjalan()): ?>
	<div class="alert alert-warning section">
		<?= ikon_svg('warning') ?>
		<p>Periode ini masih berjalan. Nilai berlabel <strong>Sementara</strong> dapat berubah sampai bulan berakhir. Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.</p>
	</div>
<?php endif; ?>

<div class="card section">
	<div class="card-header">
		<div>
			<h2 class="card-title">Daftar nilai <?= html_escape(periode_label($periode)) ?></h2>
			<p class="card-subtitle">Nilai dalam <?= html_escape(skala_nilai_label()) ?>. Kategori memakai nilai akhir yang dibulatkan dua desimal.</p>
		</div>
	</div>
	<?php if (empty($daftar)): ?>
		<?= empty_state(array(
			'title' => 'Belum ada data periode ini',
			'text' => 'Data akan muncul setelah realisasi diinput.',
			'icon' => 'penilaian',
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
					<?php $no = 1; foreach ($daftar as $row): ?>
						<?php $status = nilai_status_label($row, $periode); ?>
						<tr>
							<td data-label="#" class="muted">
								<span class="rank-badge<?= $no <= 3 && !empty($row['lengkap']) ? ' is-top' : '' ?>"><?= $no++ ?></span>
							</td>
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
									<a href="<?= site_url('penilaian/detail/' . (int) $row['karyawan']['id'] . '?periode=' . rawurlencode($periode)) ?>" class="btn btn-secondary btn-sm">Detail</a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>
