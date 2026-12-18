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
		<div class="auth-wrap">
			<div class="auth-brand">
				<span class="brand-mark">SI</span>
				<h1 class="auth-title"><?= html_escape($nama_rumah_makan) ?></h1>
				<p class="auth-subtitle">Cabang <?= html_escape($nama_cabang) ?> &middot; Sistem penilaian kinerja karyawan</p>
			</div>

			<div class="auth-card">
				<h2 class="auth-card-title">Masuk</h2>
				<p class="auth-card-subtitle">Gunakan NIK karyawan atau username admin/pemilik.</p>

				<?php if (!empty($error) || !empty($success)): ?>
					<div class="alerts" style="margin-top:16px">
						<?php if (!empty($error)): ?>
							<div class="alert alert-danger" role="alert"><?= ikon_svg('warning') ?><div><?= $error ?></div></div>
						<?php endif; ?>
						<?php if (!empty($success)): ?>
							<div class="alert alert-success" role="status"><?= ikon_svg('check') ?><p><?= html_escape($success) ?></p></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?= form_open('login', array('autocomplete' => 'on', 'style' => 'margin-top:20px;display:grid;gap:16px')) ?>
					<div class="form-group">
						<label for="username" class="form-label">NIK / Username</label>
						<input id="username" name="username" type="text" value="<?= html_escape(set_value('username')) ?>" required maxlength="50" autofocus
							class="form-input" placeholder="Contoh: SI-001 atau pemilik">
						<?= form_error('username', '<p class="form-error">', '</p>') ?>
					</div>
					<div class="form-group">
						<label for="password" class="form-label">Password</label>
						<input id="password" name="password" type="password" required maxlength="200"
							class="form-input" placeholder="Password">
						<?= form_error('password', '<p class="form-error">', '</p>') ?>
					</div>
					<button type="submit" class="btn btn-primary btn-block">Masuk</button>
				<?= form_close() ?>

				<p class="form-help" style="margin-top:16px;text-align:center">Password sementara wajib diganti saat login pertama. Lupa password? Hubungi admin.</p>
			</div>

			<p class="auth-footer"><?= html_escape($nama_rumah_makan) ?> &middot; <?= html_escape($alamat !== '' ? $alamat : 'Cabang ' . $nama_cabang) ?><?php if ($nomor_telepon !== ''): ?> &middot; Telp <?= html_escape($nomor_telepon) ?><?php endif; ?></p>
		</div>
	</main>
</body>
</html>
