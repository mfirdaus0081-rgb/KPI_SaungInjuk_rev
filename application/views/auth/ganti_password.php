<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nama_rumah_makan = (string) pengaturan_nilai('nama_rumah_makan', 'Rumah Makan Saung Injuk');
$nama_cabang = (string) pengaturan_nilai('nama_cabang', 'Bojongsari');
$alamat = (string) pengaturan_nilai('alamat', 'Bojongsari, Cijeruk');
$nomor_telepon = (string) pengaturan_nilai('nomor_telepon', '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($judul) ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<script src="https://cdn.tailwindcss.com/3.4.16"></script>
	<script>
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						primary: { 50: '#eef2ff', 100: '#e0e7ff', 500: '#4f6ef7', 600: '#3d5af0', 700: '#2f46c9' }
					},
					fontFamily: {
						sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
					}
				}
			}
		};
	</script>
	<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="auth-body">
	<main class="auth-main">
		<div class="auth-wrap is-wide">
			<div class="auth-brand">
				<span class="brand-mark">SI</span>
				<h1 class="auth-title">Ganti Password</h1>
				<p class="auth-subtitle"><?= html_escape($user['username']) ?> &middot; <?= html_escape(role_label($user['role'])) ?></p>
			</div>

			<div class="auth-card">
				<?php if (!$wajib): ?>
					<div style="margin-bottom:16px">
						<a href="<?= site_url('dashboard') ?>" class="stat-link" style="margin-top:0"><?= ikon_svg('arrow-left') ?> Kembali ke dashboard</a>
					</div>
				<?php endif; ?>

				<?php if (!empty($info) || !empty($error)): ?>
					<div class="alerts">
						<?php if (!empty($info)): ?>
							<div class="alert alert-info" role="status"><?= ikon_svg('info') ?><p><?= html_escape($info) ?></p></div>
						<?php endif; ?>
						<?php if (!empty($error)): ?>
							<div class="alert alert-danger" role="alert"><?= ikon_svg('warning') ?><div><?= $error ?></div></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ($wajib): ?>
					<div class="alert alert-warning" style="margin-bottom:16px"><?= ikon_svg('warning') ?><p>Password sementara wajib diganti sebelum Anda dapat membuka halaman lain.</p></div>
				<?php endif; ?>

				<?= form_open('ganti-password', array('style' => 'display:grid;gap:16px')) ?>
					<div class="form-group">
						<label for="password_lama" class="form-label">Password saat ini</label>
						<input id="password_lama" name="password_lama" type="password" required autocomplete="current-password" class="form-input">
						<?= form_error('password_lama', '<p class="form-error">', '</p>') ?>
					</div>
					<div class="form-group">
						<label for="password_baru" class="form-label">Password baru</label>
						<input id="password_baru" name="password_baru" type="password" required minlength="8" autocomplete="new-password" class="form-input">
						<p class="form-help">Minimal 8 karakter.</p>
						<?= form_error('password_baru', '<p class="form-error">', '</p>') ?>
					</div>
					<div class="form-group">
						<label for="password_ulang" class="form-label">Konfirmasi password baru</label>
						<input id="password_ulang" name="password_ulang" type="password" required minlength="8" autocomplete="new-password" class="form-input">
						<?= form_error('password_ulang', '<p class="form-error">', '</p>') ?>
					</div>
					<button type="submit" class="btn btn-primary btn-block">Simpan Password Baru</button>
				<?= form_close() ?>

				<?php if (!$wajib): ?>
					<div class="auth-links">
						<?= form_open('logout', array('data-confirm' => 'Keluar dari aplikasi?', 'data-confirm-title' => 'Keluar', 'data-confirm-ok' => 'Ya, keluar')) ?>
							<button type="submit" class="btn btn-ghost" style="color:var(--danger)">Keluar dari aplikasi</button>
						<?= form_close() ?>
					</div>
				<?php endif; ?>
			</div>

			<p class="auth-footer"><?= html_escape($nama_rumah_makan) ?> &middot; <?= html_escape($alamat !== '' ? $alamat : 'Cabang ' . $nama_cabang) ?><?php if ($nomor_telepon !== ''): ?> &middot; Telp <?= html_escape($nomor_telepon) ?><?php endif; ?></p>
		</div>
	</main>
	<dialog id="confirm-dialog" class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
		<form method="dialog" class="confirm-panel">
			<h2 id="confirm-title" class="confirm-title">Konfirmasi</h2>
			<p id="confirm-message" class="confirm-message">Lanjutkan aksi ini?</p>
			<div class="confirm-actions">
				<button type="submit" value="cancel" class="btn btn-secondary">Batal</button>
				<button type="submit" value="confirm" id="confirm-ok" class="btn btn-danger">Ya, lanjutkan</button>
			</div>
		</form>
	</dialog>
	<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
