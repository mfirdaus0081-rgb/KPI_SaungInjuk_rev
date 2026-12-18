<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$judul = isset($heading) && $heading !== '' ? $heading : 'Akses ditolak';
$pesan = trim(strip_tags(isset($message) ? $message : ''));
if ($pesan === '') {
	$pesan = 'Anda tidak memiliki akses ke halaman ini.';
}
$url_dashboard = function_exists('site_url') ? site_url('dashboard') : 'dashboard';
$url_css = function_exists('base_url') ? base_url('assets/css/app.css') : 'assets/css/app.css';
$nama_rm = function_exists('pengaturan_nilai') ? (string) pengaturan_nilai('nama_rumah_makan', 'Rumah Makan Saung Injuk') : 'Rumah Makan Saung Injuk';
$nama_cabang = function_exists('pengaturan_nilai') ? (string) pengaturan_nilai('nama_cabang', 'Bojongsari') : 'Bojongsari';
if (trim($nama_rm) === '') {
	$nama_rm = 'Rumah Makan Saung Injuk';
}
if (trim($nama_cabang) === '') {
	$nama_cabang = 'Bojongsari';
}
?><!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($judul) ?> - <?= html_escape($nama_rm) ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?= html_escape($url_css) ?>">
</head>
<body class="auth-body">
	<main class="auth-main">
		<div class="auth-wrap">
			<div class="auth-brand">
				<span class="brand-mark">SI</span>
				<h1 class="auth-title"><?= html_escape($nama_rm) ?></h1>
				<p class="auth-subtitle">Cabang <?= html_escape($nama_cabang) ?> &middot; Sistem penilaian kinerja karyawan</p>
			</div>

			<div class="auth-card">
				<p class="error-code">403</p>
				<h2 class="auth-card-title"><?= html_escape($judul) ?></h2>
				<div class="auth-card-subtitle error-message"><?= html_escape($pesan) ?></div>
				<a href="<?= html_escape($url_dashboard) ?>" class="btn btn-primary btn-block">Kembali ke dashboard</a>
			</div>
		</div>
	</main>
</body>
</html>
