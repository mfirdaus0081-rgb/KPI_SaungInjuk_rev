<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nama_user = !empty($user['karyawan_nama']) ? $user['karyawan_nama'] : $user['username'];
$role_user = $role;
$success = isset($flash_success) ? $flash_success : $this->session->flashdata('success');
$error = isset($flash_error) ? $flash_error : $this->session->flashdata('error');
$info = isset($flash_info) ? $flash_info : $this->session->flashdata('info');
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($judul) ?></title>
	<script src="https://cdn.tailwindcss.com/3.4.16"></script>
	<script>
		tailwind.config = {
			theme: {
				extend: {
					colors: {
						brand: { 50:'#ecfdf5', 100:'#d1fae5', 500:'#10b981', 700:'#047857', 800:'#065f46', 900:'#064e3b' }
					}
				}
			}
		};
	</script>
	<style>
		body { font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif; }
		[aria-current="page"] { background: rgba(255,255,255,.16); }
		.table-sticky th { position: sticky; top: 0; z-index: 10; }
		@media (max-width: 640px) {
			.table-mobile thead { display: none; }
			.table-mobile tr { display: block; border-bottom: 1px solid #e2e8f0; padding: .75rem 0; }
			.table-mobile td { display: flex; justify-content: space-between; gap: 1rem; border: 0; padding: .25rem .75rem; }
			.table-mobile td::before { content: attr(data-label); font-weight: 600; color: #475569; }
		}
	</style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
<header class="sticky top-0 z-40 bg-emerald-800 text-white shadow-lg">
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
		<div class="flex h-16 items-center justify-between gap-4">
			<a href="<?= site_url('dashboard') ?>" class="flex items-center gap-2 font-semibold tracking-tight">
				<span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-lg">SI</span>
				<span class="hidden sm:inline">KPI Saung Injuk</span>
				<span class="sm:hidden">KPI</span>
			</a>
			<button type="button" id="menu-toggle" class="rounded-lg p-2 hover:bg-white/10 md:hidden" aria-label="Buka menu" aria-expanded="false">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
			</button>
			<nav id="main-menu" class="hidden absolute left-0 right-0 top-16 border-t border-white/10 bg-emerald-800 px-4 py-3 md:static md:flex md:items-center md:gap-1 md:border-0 md:bg-transparent md:p-0">
				<a href="<?= site_url('dashboard') ?>" <?= menu_aktif('dashboard') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Dashboard</a>
				<?php if ($role_user === 'kepala_cabang'): ?>
					<a href="<?= site_url('realisasi') ?>" <?= menu_aktif('realisasi') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Input Realisasi</a>
					<a href="<?= site_url('penilaian') ?>" <?= menu_aktif('penilaian') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Rekap Penilaian</a>
				<?php elseif ($role_user === 'pemilik'): ?>
					<a href="<?= site_url('penilaian') ?>" <?= menu_aktif('penilaian') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Rekap Penilaian</a>
					<a href="<?= site_url('pengesahan') ?>" <?= menu_aktif('pengesahan') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Pengesahan</a>
				<?php elseif ($role_user === 'admin'): ?>
					<a href="<?= site_url('karyawan') ?>" <?= menu_aktif('karyawan') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Kelola Karyawan</a>
				<?php elseif ($role_user === 'karyawan'): ?>
					<a href="<?= site_url('penilaian/detail/' . (int) $user['karyawan_id']) ?>" <?= menu_aktif('penilaian') ? 'aria-current="page"' : '' ?> class="block rounded-lg px-3 py-2 text-sm font-medium hover:bg-white/10">Nilai Saya</a>
				<?php endif; ?>
				<div class="mt-2 border-t border-white/10 pt-2 md:ml-4 md:mt-0 md:flex md:items-center md:gap-2 md:border-0 md:pt-0">
					<div class="px-3 py-1 text-xs text-emerald-100 md:text-right">
						<div class="font-semibold text-white"><?= html_escape($nama_user) ?></div>
						<div><?= html_escape(role_label($role_user)) ?></div>
					</div>
					<a href="<?= site_url('ganti-password') ?>" class="block rounded-lg px-3 py-2 text-sm hover:bg-white/10">Ganti Password</a>
					<?= form_open('logout', array('class' => 'inline', 'onsubmit' => "return confirm('Keluar dari aplikasi?')")) ?>
						<button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-white/10 md:w-auto">Keluar</button>
					<?= form_close() ?>
				</div>
			</nav>
		</div>
	</div>
</header>

<main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
	<?php if (!empty($success)): ?>
		<div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status"><?= html_escape($success) ?></div>
	<?php endif; ?>
	<?php if (!empty($error)): ?>
		<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert"><?= $error ?></div>
	<?php endif; ?>
	<?php if (!empty($info)): ?>
		<div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800" role="status"><?= html_escape($info) ?></div>
	<?php endif; ?>
