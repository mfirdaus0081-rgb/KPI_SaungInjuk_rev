<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="page-header">
	<div class="page-heading">
		<h1 class="page-title">Kelola Karyawan</h1>
		<p class="page-subtitle">Tambah, ubah, nonaktifkan, reset password, atau hapus permanen data karyawan.</p>
	</div>
	<div class="page-actions">
		<a href="<?= site_url('karyawan/tambah') ?>" class="btn btn-primary"><?= ikon_svg('plus') ?> Tambah Karyawan</a>
	</div>
</div>

<?php if (!empty($temp_password)): ?>
	<div class="alert alert-warning" role="alert" style="margin-bottom:16px">
		<?= ikon_svg('warning') ?>
		<div>
			<p><strong>Password sementara (tampil sekali)</strong></p>
			<p class="mono break-all" style="margin-top:6px;padding:8px 10px;border-radius:8px;background:rgba(255,255,255,.7);font-size:16px"><?= html_escape($temp_password) ?></p>
			<p class="form-help" style="margin-top:6px">Catat sekarang. Password ini tidak akan ditampilkan lagi dan wajib diganti saat login pertama.</p>
		</div>
	</div>
<?php endif; ?>

<div class="stat-grid is-2">
	<?php
	echo stat_card(array(
		'label' => 'Karyawan aktif',
		'value' => (string) (int) $total_aktif,
		'accent' => 'primary',
		'meta' => 'Dapat login dan masuk perhitungan KPI',
		'icon' => 'karyawan',
	));
	echo stat_card(array(
		'label' => 'Karyawan nonaktif',
		'value' => (string) (int) $total_nonaktif,
		'accent' => 'muted',
		'meta' => 'Riwayat KPI tetap tersimpan',
		'icon' => 'user',
	));
	?>
</div>

<div class="card section">
	<div class="card-header">
		<div>
			<h2 class="card-title">Daftar karyawan</h2>
			<p class="card-subtitle">NIK dan jabatan tidak dapat diubah setelah karyawan dibuat.</p>
		</div>
	</div>
	<?php if (empty($daftar)): ?>
		<?= empty_state(array(
			'title' => 'Belum ada data karyawan',
			'text' => 'Tambahkan karyawan pertama untuk mulai mengelola akun.',
			'icon' => 'karyawan',
			'action_url' => site_url('karyawan/tambah'),
			'action_label' => 'Tambah Karyawan',
		)) ?>
	<?php else: ?>
		<div class="table-wrap">
			<table class="data-table">
				<thead>
					<tr>
						<th>NIK</th>
						<th>Nama</th>
						<th>Jabatan</th>
						<th>Regu</th>
						<th>Status</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($daftar as $row): ?>
						<tr>
							<td data-label="NIK" class="muted mono"><?= html_escape($row['nik']) ?></td>
							<td data-label="Nama" class="cell-title">
								<?= html_escape($row['nama']) ?>
								<span class="cell-sub"><?= html_escape($row['jabatan_nama']) ?><?= !empty($row['regu_nama']) ? ' &middot; ' . html_escape($row['regu_nama']) : '' ?></span>
							</td>
							<td data-label="Jabatan" class="muted"><?= html_escape($row['jabatan_nama']) ?></td>
							<td data-label="Regu" class="muted"><?= html_escape($row['regu_nama'] ?: '-') ?></td>
							<td data-label="Status">
								<?php if ((int) $row['aktif'] === 1): ?>
									<?= badge_status('Aktif', 'badge-success') ?>
								<?php else: ?>
									<?= badge_status('Nonaktif', 'badge-neutral') ?>
								<?php endif; ?>
							</td>
							<td data-label="" class="cell-actions">
								<div class="action-row">
									<a href="<?= site_url('karyawan/ubah/' . (int) $row['id']) ?>" class="btn btn-secondary btn-sm">Ubah</a>

									<?= form_open('karyawan/reset-password/' . (int) $row['id'], array('data-confirm' => 'Reset password karyawan ini? Password lama tidak berlaku lagi.', 'data-confirm-title' => 'Reset password', 'data-confirm-ok' => 'Ya, reset')) ?>
										<button type="submit" class="btn btn-secondary btn-sm">Reset Password</button>
									<?= form_close() ?>

									<?php if ((int) $row['aktif'] === 1): ?>
										<?= form_open('karyawan/nonaktif/' . (int) $row['id'], array('data-confirm' => 'Nonaktifkan karyawan ini? Riwayat nilainya tetap tersimpan.', 'data-confirm-title' => 'Nonaktifkan karyawan', 'data-confirm-ok' => 'Ya, nonaktifkan')) ?>
											<button type="submit" class="btn btn-danger-outline btn-sm">Nonaktifkan</button>
										<?= form_close() ?>
									<?php endif; ?>

									<?= form_open('karyawan/hapus/' . (int) $row['id'], array('data-confirm' => 'Hapus permanen? Hanya karyawan tanpa riwayat yang dapat dihapus. NIK tidak dapat dipakai ulang.', 'data-confirm-title' => 'Hapus permanen', 'data-confirm-ok' => 'Ya, hapus')) ?>
										<button type="submit" class="btn btn-danger-outline btn-sm">Hapus</button>
									<?= form_close() ?>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
</div>

<div class="note section">
	<strong>Nonaktifkan</strong> adalah cara default menghapus karyawan: akun tidak bisa login, tetapi seluruh riwayat KPI tetap tersimpan.
	<strong>Hapus permanen</strong> hanya berhasil jika karyawan belum memiliki realisasi, feedback, atau pengesahan. NIK yang pernah dipakai akan diarsipkan dan tidak dapat digunakan lagi.
</div>
