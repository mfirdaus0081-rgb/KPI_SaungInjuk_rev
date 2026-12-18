<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="page-header">
	<div class="page-heading">
		<h1 class="page-title">Pengesahan Nilai Kepala Cabang</h1>
		<p class="page-subtitle">Pemilik mengesahkan nilai Kepala Cabang per periode setelah seluruh KPI lengkap.</p>
	</div>
	<form method="get" action="<?= site_url('pengesahan') ?>" class="filter-bar">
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

<?php if (!$kc): ?>
	<div class="card">
		<?= empty_state(array(
			'title' => 'Kepala Cabang aktif tidak ditemukan',
			'text' => 'Hubungi admin untuk memastikan data Kepala Cabang aktif.',
			'icon' => 'user',
		)) ?>
	</div>
<?php elseif (!$hasil_kc): ?>
	<div class="card">
		<?= empty_state(array(
			'title' => 'Belum ada data periode ini',
			'text' => 'Nilai Kepala Cabang akan muncul setelah realisasi diinput.',
			'icon' => 'penilaian',
		)) ?>
	</div>
<?php else: ?>
	<?php
	$lengkap = !empty($hasil_kc['lengkap']);
	$sudah = !empty($pengesahan);
	$nilai_utama_kc = nilai_utama_dari_hasil($hasil_kc);
	?>
	<div class="detail-columns">
		<div class="card">
			<div class="card-header">
				<div>
					<h2 class="card-title"><?= html_escape($kc['nama']) ?></h2>
					<p class="card-subtitle"><?= html_escape($kc['nik']) ?> &middot; <?= html_escape($kc['jabatan_nama']) ?> &middot; <?= html_escape(periode_label($periode)) ?></p>
				</div>
				<?php if ($sudah): ?>
					<?= badge_status('Disahkan', 'badge-success') ?>
				<?php elseif ($lengkap): ?>
					<?= badge_status('Siap disahkan', 'badge-info') ?>
				<?php else: ?>
					<?= badge_status('Belum lengkap', 'badge-warning') ?>
				<?php endif; ?>
			</div>
			<div class="card-body">
				<div class="stat-grid is-3">
					<div class="stat-card">
						<p class="stat-label">Nilai akhir</p>
						<p class="stat-value is-primary" style="font-size:24px"><?= format_nilai($nilai_utama_kc) ?></p>
						<p class="stat-meta"><?= html_escape(skala_nilai_label()) ?></p>
					</div>
					<div class="stat-card">
						<p class="stat-label">Kategori</p>
						<p style="margin:10px 0 0"><?= badge_kategori($hasil_kc['kategori']) ?></p>
					</div>
					<div class="stat-card">
						<p class="stat-label">Kelengkapan</p>
						<p class="stat-value" style="font-size:24px"><?= (int) $hasil_kc['jumlah_terisi'] ?> / <?= (int) $hasil_kc['jumlah_indikator'] ?></p>
						<p class="stat-meta">KPI terisi</p>
					</div>
				</div>

				<?php if (!$lengkap): ?>
					<div class="alert alert-warning" style="margin-top:16px">
						<?= ikon_svg('warning') ?>
						<p>Nilai Kepala Cabang <strong>belum lengkap (<?= (int) $hasil_kc['jumlah_terisi'] ?> dari <?= (int) $hasil_kc['jumlah_indikator'] ?> KPI)</strong>. Pengesahan baru dapat dilakukan setelah semua KPI memiliki data.</p>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="card">
			<div class="card-header">
				<div>
					<h2 class="card-title">Status pengesahan</h2>
					<p class="card-subtitle">Periode <?= html_escape(periode_label($periode)) ?></p>
				</div>
			</div>
			<div class="card-body">
				<?php if ($sudah): ?>
					<p class="strong" style="margin:0">Disahkan oleh <?= html_escape($pengesahan['pengesah_username']) ?></p>
					<p class="stat-meta"><?= html_escape(date('d/m/Y H:i', strtotime($pengesahan['disahkan_pada']))) ?></p>
					<?php if (!empty($pengesahan['catatan'])): ?>
						<p class="note" style="margin-top:12px"><?= nl2br(html_escape($pengesahan['catatan'])) ?></p>
					<?php endif; ?>
					<div class="alert alert-info" style="margin-top:16px">
						<?= ikon_svg('info') ?>
						<p>Jika Kepala Cabang mengubah realisasi periode ini, status pengesahan otomatis kembali menjadi <strong>Belum disahkan</strong>.</p>
					</div>
				<?php else: ?>
					<p class="empty-text">Periode ini belum disahkan.</p>
					<?= form_open('pengesahan/sahkan', array('style' => 'display:grid;gap:12px;margin-top:16px', 'data-loading' => 'true')) ?>
						<input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
						<div class="form-group">
							<label for="catatan" class="form-label">Catatan (opsional)</label>
							<textarea id="catatan" name="catatan" rows="3" maxlength="1000" class="form-textarea" placeholder="Catatan pengesahan..."></textarea>
						</div>
						<button type="submit" <?= $lengkap ? '' : 'disabled' ?> class="btn btn-primary btn-block">
							Sahkan Nilai Kepala Cabang
						</button>
						<?php if (!$lengkap): ?>
							<p class="form-help" style="text-align:center">Tombol aktif setelah nilai lengkap.</p>
						<?php endif; ?>
					<?= form_close() ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="card section">
		<div class="card-header">
			<div>
				<h2 class="card-title">Rincian KPI Kepala Cabang</h2>
				<p class="card-subtitle">K4 dihitung otomatis dari rata-rata nilai skala 100 karyawan non-KC yang lengkap.</p>
			</div>
		</div>
		<div class="table-wrap">
			<table class="data-table">
				<thead>
					<tr>
						<th>KPI</th>
						<th class="num">Realisasi</th>
						<th class="num">Capaian</th>
						<th class="num">Skor</th>
						<th class="num">Kontribusi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($hasil_kc['indikator'] as $row): ?>
						<?php $ind = $row['indikator']; ?>
						<tr>
							<td data-label="KPI" class="cell-title">
								<span class="kpi-code"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?>
								<span class="cell-sub">Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?><?= $ind['sumber'] === 'otomatis' ? ' &middot; otomatis' : '' ?></span>
							</td>
							<td data-label="Realisasi" class="num"><?= $row['ada_data'] ? format_realisasi($row['realisasi'], $ind['satuan'], $ind['tipe_data']) : '<span class="text-muted">Belum ada data</span>' ?></td>
							<td data-label="Capaian" class="num muted"><?= format_capaian($row['capaian']) ?></td>
							<td data-label="Skor" class="num strong"><?= $row['skor'] === NULL ? '-' : (int) $row['skor'] ?></td>
							<td data-label="Kontribusi" class="num strong"><?= $row['kontribusi'] === NULL ? '-' : format_angka($row['kontribusi'], 3) ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
<?php endif; ?>
