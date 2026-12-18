<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$status = nilai_status_label($hasil, $periode);
$kembali = $role === 'karyawan' ? site_url('dashboard') : site_url('penilaian?periode=' . rawurlencode($periode));
$skala_utama = skala_nilai_utama();
$nilai_utama = nilai_utama_dari_hasil($hasil, $skala_utama);
$skala_pembanding = $skala_utama === 100 ? 5 : 100;
$nilai_pembanding = nilai_utama_dari_hasil($hasil, $skala_pembanding);
$min_anggota = min_anggota_regu_tampil();
?>
<div class="page-header">
	<div class="page-heading">
		<div class="breadcrumb">
			<a href="<?= $kembali ?>"><?= ikon_svg('arrow-left') ?> Kembali</a>
			<span class="breadcrumb-sep">/</span>
			<span><?= html_escape(periode_label($periode)) ?></span>
		</div>
		<div class="page-title-row">
			<h1 class="page-title"><?= html_escape($karyawan['nama']) ?></h1>
			<?= badge_mode_baca($role) ?>
		</div>
		<p class="page-subtitle"><?= html_escape($karyawan['nik']) ?> &middot; <?= html_escape($karyawan['jabatan_nama']) ?><?= !empty($karyawan['regu_nama']) ? ' &middot; ' . html_escape($karyawan['regu_nama']) : '' ?></p>
	</div>
	<form method="get" action="<?= site_url('penilaian/detail/' . (int) $karyawan['id']) ?>" class="filter-bar">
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

<?php if (!empty($tanggal)): ?>
	<div class="alert alert-info" style="margin-bottom:16px">
		<?= ikon_svg('info') ?>
		<p>Mode harian kumulatif sampai <strong><?= html_escape($tanggal) ?></strong>. Nilai berlabel <strong>Sementara</strong>. Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.</p>
	</div>
<?php elseif ($periode === periode_berjalan()): ?>
	<div class="alert alert-info" style="margin-bottom:16px">
		<?= ikon_svg('info') ?>
		<p>Periode ini masih berjalan. Nilai berlabel <strong>Sementara</strong> dan dapat berubah sampai bulan berakhir. Di awal bulan, nilai KPI komplain/selisih kas bisa terlihat terlalu bagus karena data belum mencakup sebulan penuh.</p>
	</div>
<?php endif; ?>

<?php if (empty($hasil['lengkap'])): ?>
	<div class="alert alert-warning" style="margin-bottom:16px">
		<?= ikon_svg('warning') ?>
		<p><strong>Belum lengkap (<?= (int) $hasil['jumlah_terisi'] ?> dari <?= (int) $hasil['jumlah_indikator'] ?> KPI).</strong> Nilai akhir dan kategori belum dihitung. Lengkapi data realisasi terlebih dahulu.</p>
	</div>
<?php endif; ?>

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
		'meta' => $hasil['lengkap'] ? 'Dari nilai akhir yang dibulatkan' : 'Belum dapat ditentukan',
		'icon' => 'pengesahan',
	));
	echo stat_card(array(
		'label' => 'Status nilai',
		'value_html' => badge_status($status['label'], $status['class']),
		'meta' => $periode === periode_berjalan() ? 'Bulan berjalan, nilai dapat berubah' : 'Periode ' . html_escape(periode_label($periode)),
		'icon' => 'clock',
	));
	?>
</div>

<div class="grid grid-2 section">
	<div class="card">
		<div class="card-header">
			<div>
				<h2 class="card-title">Rata-rata regu</h2>
				<p class="card-subtitle">Rata-rata hanya tersedia jika regu memiliki minimal <?= (int) $min_anggota ?> anggota aktif.</p>
			</div>
		</div>
		<div class="card-body">
			<?php if ($regu): ?>
				<p class="stat-label"><?= html_escape($regu['nama']) ?></p>
				<p class="stat-value is-primary"><?= format_nilai_utama_rata($regu['rata_rata']) ?></p>
				<p class="stat-meta"><?= (int) $regu['jumlah_lengkap'] ?> dari <?= (int) $regu['jumlah_anggota'] ?> anggota lengkap</p>
			<?php else: ?>
				<p class="empty-text">Tidak ditampilkan untuk periode ini.</p>
			<?php endif; ?>
		</div>
	</div>
	<div class="card">
		<div class="card-header">
			<div>
				<h2 class="card-title">Pengesahan Kepala Cabang</h2>
				<p class="card-subtitle">Pengesahan hanya berlaku untuk nilai Kepala Cabang.</p>
			</div>
		</div>
		<div class="card-body">
			<?php if (!$adalah_kc): ?>
				<p class="empty-text">Karyawan ini bukan Kepala Cabang.</p>
			<?php elseif ($pengesahan): ?>
				<p><?= badge_status('Disahkan', 'badge-success') ?></p>
				<p class="stat-meta" style="margin-top:8px">Oleh <?= html_escape($pengesahan['pengesah_username']) ?> &middot; <?= html_escape(date('d/m/Y H:i', strtotime($pengesahan['disahkan_pada']))) ?></p>
				<?php if (!empty($pengesahan['catatan'])): ?>
					<p class="note" style="margin-top:8px"><?= nl2br(html_escape($pengesahan['catatan'])) ?></p>
				<?php endif; ?>
			<?php else: ?>
				<p><?= badge_status('Belum disahkan', 'badge-warning') ?></p>
				<p class="stat-meta" style="margin-top:8px">Pemilik belum mengesahkan periode ini.</p>
			<?php endif; ?>
		</div>
	</div>
</div>

<div class="detail-columns section">
	<div class="card">
		<div class="card-header">
			<div>
				<h2 class="card-title">Rincian per KPI</h2>
				<p class="card-subtitle">Kontribusi = bobot x skor. Skor ditentukan dari capaian tanpa pembulatan.</p>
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
						<th class="num">Bobot</th>
						<th class="num">Kontribusi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($hasil['indikator'] as $row): ?>
						<?php $ind = $row['indikator']; ?>
						<tr>
							<td data-label="KPI" class="cell-title">
								<span class="kpi-code"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?>
								<span class="cell-sub">
									Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?> &middot; <?= html_escape($ind['arah']) ?>
									<?php if ($ind['sumber'] === 'otomatis'): ?>
										&middot; <strong>otomatis</strong>
									<?php endif; ?>
								</span>
							</td>
							<td data-label="Realisasi" class="num"><?= $row['ada_data'] ? format_realisasi($row['realisasi'], $ind['satuan'], $ind['tipe_data']) : '<span class="text-muted">Belum ada data</span>' ?></td>
							<td data-label="Capaian" class="num muted"><?= format_capaian($row['capaian']) ?></td>
							<td data-label="Skor" class="num strong"><?= $row['skor'] === NULL ? '-' : (int) $row['skor'] ?></td>
							<td data-label="Bobot" class="num muted"><?= format_angka($ind['bobot'], 0) ?>%</td>
							<td data-label="Kontribusi" class="num strong"><?= $row['kontribusi'] === NULL ? '-' : format_angka($row['kontribusi'], 3) ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;gap:12px">
			<span class="strong">Nilai akhir (<?= html_escape(skala_nilai_label($skala_utama)) ?>)</span>
			<span class="stat-value is-primary" style="margin:0;font-size:24px"><?= format_nilai($nilai_utama) ?></span>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<div>
				<h2 class="card-title">Feedback</h2>
				<p class="card-subtitle">Periode <?= html_escape(periode_label($periode)) ?></p>
			</div>
		</div>
		<div class="card-body">
			<?php if (empty($feedback)): ?>
				<p class="empty-text">Belum ada catatan atau tanggapan untuk periode ini.</p>
			<?php else: ?>
				<ul class="feedback-list">
					<?php foreach ($feedback as $fb): ?>
						<li class="feedback-item <?= $fb['tipe'] === 'catatan' ? 'is-catatan' : 'is-tanggapan' ?>">
							<div class="feedback-head">
								<span class="badge <?= $fb['tipe'] === 'catatan' ? 'badge-info' : 'badge-success' ?>"><?= $fb['tipe'] === 'catatan' ? 'Catatan Kepala Cabang' : 'Tanggapan Karyawan' ?></span>
								<span class="feedback-author"><?= html_escape($fb['username']) ?></span>
								<span class="feedback-date"><?= html_escape(date('d/m/Y H:i', strtotime($fb['dibuat_pada']))) ?></span>
							</div>
							<p class="feedback-body"><?= html_escape($fb['isi']) ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ($boleh_feedback || $boleh_tanggapan): ?>
			<div class="card-footer">
				<?= form_open('penilaian/feedback/' . (int) $karyawan['id'], array('style' => 'display:grid;gap:12px')) ?>
					<input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
					<div class="form-group">
						<label for="isi" class="form-label"><?= $boleh_feedback ? 'Tulis catatan untuk karyawan' : 'Tulis tanggapan' ?></label>
						<textarea id="isi" name="isi" rows="3" required maxlength="2000" class="form-textarea"
							placeholder="<?= $boleh_feedback ? 'Catatan untuk periode ini...' : 'Tanggapan untuk catatan Kepala Cabang...' ?>"></textarea>
						<?= form_error('isi', '<p class="form-error">', '</p>') ?>
					</div>
					<button type="submit" class="btn btn-primary btn-block"><?= $boleh_feedback ? 'Kirim Catatan' : 'Kirim Tanggapan' ?></button>
				<?= form_close() ?>
			</div>
		<?php elseif ($role !== 'admin'): ?>
			<div class="card-footer">
				<p class="form-help">Hanya Kepala Cabang yang dapat membuat catatan dan karyawan yang bersangkutan yang dapat menanggapi.</p>
			</div>
		<?php endif; ?>
	</div>
</div>
