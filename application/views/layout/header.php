<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nama_user = !empty($user['karyawan_nama']) ? $user['karyawan_nama'] : $user['username'];
$role_user = $role;
$success = isset($flash_success) ? $flash_success : $this->session->flashdata('success');
$error = isset($flash_error) ? $flash_error : $this->session->flashdata('error');
$info = isset($flash_info) ? $flash_info : $this->session->flashdata('info');
$judul_halaman = trim(str_replace(' - KPI Saung Injuk', '', $judul));
$nama_rumah_makan = (string) pengaturan_nilai('nama_rumah_makan', 'Rumah Makan Saung Injuk');
$nama_cabang = (string) pengaturan_nilai('nama_cabang', 'Bojongsari');

$menu_utama = array(
	array('label' => 'Dashboard', 'url' => site_url('dashboard'), 'segmen' => 'dashboard', 'ikon' => 'dashboard'),
);
if ($role_user === 'kepala_cabang') {
	$menu_utama[] = array('label' => 'Input Realisasi', 'url' => site_url('realisasi'), 'segmen' => 'realisasi', 'ikon' => 'realisasi');
	$menu_utama[] = array('label' => 'Rekap Penilaian', 'url' => site_url('penilaian'), 'segmen' => 'penilaian', 'ikon' => 'penilaian');
} elseif ($role_user === 'pemilik') {
	$menu_utama[] = array('label' => 'Rekap Penilaian', 'url' => site_url('penilaian'), 'segmen' => 'penilaian', 'ikon' => 'penilaian');
	$menu_utama[] = array('label' => 'Pengesahan', 'url' => site_url('pengesahan'), 'segmen' => 'pengesahan', 'ikon' => 'pengesahan');
} elseif ($role_user === 'admin') {
	$menu_utama[] = array('label' => 'Rekap Penilaian', 'url' => site_url('penilaian'), 'segmen' => 'penilaian', 'ikon' => 'penilaian');
	$menu_utama[] = array('label' => 'Kelola Karyawan', 'url' => site_url('karyawan'), 'segmen' => 'karyawan', 'ikon' => 'karyawan');
	$menu_utama[] = array('label' => 'Pengaturan', 'url' => site_url('pengaturan'), 'segmen' => 'pengaturan', 'ikon' => 'settings');
} elseif ($role_user === 'karyawan') {
	$menu_utama[] = array('label' => 'Nilai Saya', 'url' => site_url('penilaian/detail/' . (int) $user['karyawan_id']), 'segmen' => 'penilaian', 'ikon' => 'nilai');
}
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
<body>
<div class="app-shell">
	<aside id="app-sidebar" class="app-sidebar" aria-label="Menu utama">
		<div class="sidebar-brand">
			<a href="<?= site_url('dashboard') ?>" class="flex items-center gap-2.5 min-w-0">
				<span class="brand-mark">SI</span>
				<span class="brand-text">
					<span class="brand-name"><?= html_escape($nama_rumah_makan) ?></span>
					<span class="brand-sub">Cabang <?= html_escape($nama_cabang) ?></span>
				</span>
			</a>
			<button type="button" class="sidebar-close" data-sidebar-close aria-label="Tutup menu"><?= ikon_svg('close') ?></button>
		</div>

		<nav class="sidebar-nav">
			<div class="nav-group">
				<p class="nav-label">Menu utama</p>
				<?php foreach ($menu_utama as $item): ?>
					<a href="<?= $item['url'] ?>" class="nav-link" <?= menu_aktif($item['segmen']) ? 'aria-current="page"' : '' ?>>
						<?= ikon_svg($item['ikon']) ?>
						<span><?= html_escape($item['label']) ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="nav-group">
				<p class="nav-label">Lainnya</p>
				<a href="<?= site_url('ganti-password') ?>" class="nav-link" <?= menu_aktif('ganti-password') ? 'aria-current="page"' : '' ?>>
					<?= ikon_svg('password') ?>
					<span>Ganti Password</span>
				</a>
			</div>
		</nav>

		<div class="sidebar-footer">
			<div class="sidebar-user">
				<span class="avatar"><?= html_escape(inisial_nama($nama_user)) ?></span>
				<span class="sidebar-user-text">
					<span class="sidebar-user-name"><?= html_escape($nama_user) ?></span>
					<span class="sidebar-user-role"><?= html_escape(role_label($role_user)) ?></span>
				</span>
			</div>
			<?= form_open('logout', array('data-confirm' => 'Keluar dari aplikasi?', 'data-confirm-title' => 'Keluar', 'data-confirm-ok' => 'Ya, keluar')) ?>
				<button type="submit" class="sidebar-logout">
					<?= ikon_svg('logout') ?>
					<span>Keluar</span>
				</button>
			<?= form_close() ?>
		</div>
	</aside>

	<div class="sidebar-overlay" id="sidebar-overlay"></div>

	<div class="app-main">
		<header class="app-topbar">
			<button type="button" class="icon-btn" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu">
				<?= ikon_svg('menu') ?>
			</button>
			<div class="topbar-brand">
				<span class="brand-mark">SI</span>
				<span class="brand-text">
					<span class="brand-name"><?= html_escape($nama_rumah_makan) ?></span>
					<span class="brand-sub">Cabang <?= html_escape($nama_cabang) ?></span>
				</span>
			</div>
			<h1 class="topbar-title"><?= html_escape($judul_halaman) ?></h1>

			<details class="user-menu">
				<summary aria-label="Menu pengguna">
					<span class="avatar avatar-sm"><?= html_escape(inisial_nama($nama_user)) ?></span>
					<?= ikon_svg('chevron-down') ?>
				</summary>
				<div class="user-menu-panel">
					<div class="user-menu-head">
						<strong><?= html_escape($nama_user) ?></strong>
						<span><?= html_escape(role_label($role_user)) ?></span>
					</div>
					<a href="<?= site_url('ganti-password') ?>"><?= ikon_svg('password') ?> Ganti Password</a>
					<?= form_open('logout', array('data-confirm' => 'Keluar dari aplikasi?', 'data-confirm-title' => 'Keluar', 'data-confirm-ok' => 'Ya, keluar')) ?>
						<button type="submit"><?= ikon_svg('logout') ?> Keluar</button>
					<?= form_close() ?>
				</div>
			</details>
		</header>

		<main class="app-content" id="main-content">
			<?php if (!empty($success) || !empty($error) || !empty($info)): ?>
				<div class="alerts">
					<?php if (!empty($success)): ?>
						<div class="alert alert-success" role="status"><?= ikon_svg('check') ?><p><?= html_escape($success) ?></p></div>
					<?php endif; ?>
					<?php if (!empty($error)): ?>
						<div class="alert alert-danger" role="alert"><?= ikon_svg('warning') ?><div><?= $error ?></div></div>
					<?php endif; ?>
					<?php if (!empty($info)): ?>
						<div class="alert alert-info" role="status"><?= ikon_svg('info') ?><p><?= html_escape($info) ?></p></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
