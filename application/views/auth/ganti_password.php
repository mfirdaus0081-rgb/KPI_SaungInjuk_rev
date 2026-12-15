<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape($judul) ?></title>
	<script src="https://cdn.tailwindcss.com/3.4.16"></script>
	<style>body{font-family:ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}</style>
</head>
<body class="min-h-screen bg-slate-100 px-4 py-10">
	<div class="mx-auto max-w-lg">
		<div class="mb-5 text-center">
			<div class="mx-auto mb-2 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-700 text-xl font-semibold text-white">SI</div>
			<h1 class="text-xl font-bold text-slate-900">Ganti Password</h1>
			<p class="text-sm text-slate-500"><?= html_escape($user['username']) ?> &middot; <?= html_escape(role_label($user['role'])) ?></p>
		</div>

		<div class="rounded-2xl bg-white p-6 shadow-xl sm:p-8">
			<?php if (!empty($info)): ?>
				<div class="mb-4 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800"><?= html_escape($info) ?></div>
			<?php endif; ?>
			<?php if (!empty($error)): ?>
				<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert"><?= $error ?></div>
			<?php endif; ?>
			<?php if ($wajib): ?>
				<div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
					Password sementara wajib diganti sebelum Anda dapat membuka halaman lain.
				</div>
			<?php endif; ?>

			<?= form_open('ganti-password', array('class' => 'space-y-4')) ?>
				<div>
					<label for="password_lama" class="block text-sm font-medium text-slate-700">Password saat ini</label>
					<input id="password_lama" name="password_lama" type="password" required autocomplete="current-password"
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
					<?= form_error('password_lama', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<div>
					<label for="password_baru" class="block text-sm font-medium text-slate-700">Password baru</label>
					<input id="password_baru" name="password_baru" type="password" required minlength="8" autocomplete="new-password"
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
					<p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
					<?= form_error('password_baru', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<div>
					<label for="password_ulang" class="block text-sm font-medium text-slate-700">Konfirmasi password baru</label>
					<input id="password_ulang" name="password_ulang" type="password" required minlength="8" autocomplete="new-password"
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200">
					<?= form_error('password_ulang', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 font-semibold text-white shadow hover:bg-emerald-800">
					Simpan Password Baru
				</button>
			<?= form_close() ?>

			<div class="mt-5 border-t border-slate-200 pt-4 text-center">
				<?= form_open('logout') ?>
					<button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Keluar dari aplikasi</button>
				<?= form_close() ?>
			</div>
		</div>
	</div>
</body>
</html>
