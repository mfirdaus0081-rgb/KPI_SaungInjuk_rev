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
<body class="min-h-screen bg-gradient-to-br from-emerald-900 via-emerald-800 to-slate-900 px-4 py-10">
	<div class="mx-auto flex min-h-[80vh] max-w-md flex-col justify-center">
		<div class="mb-6 text-center text-white">
			<div class="mx-auto mb-3 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-2xl font-semibold">SI</div>
			<h1 class="text-2xl font-bold tracking-tight">KPI Saung Injuk</h1>
			<p class="mt-1 text-sm text-emerald-100">Sistem penilaian kinerja karyawan</p>
		</div>

		<div class="rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
			<h2 class="text-lg font-semibold text-slate-900">Masuk</h2>
			<p class="mt-1 text-sm text-slate-500">Gunakan NIK karyawan atau username admin/pemilik.</p>

			<?php if (!empty($error)): ?>
				<div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert"><?= $error ?></div>
			<?php endif; ?>
			<?php if (!empty($success)): ?>
				<div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status"><?= html_escape($success) ?></div>
			<?php endif; ?>

			<?= form_open('login', array('class' => 'mt-5 space-y-4', 'autocomplete' => 'on')) ?>
				<div>
					<label for="username" class="block text-sm font-medium text-slate-700">NIK / Username</label>
					<input id="username" name="username" type="text" value="<?= html_escape(set_value('username')) ?>" required maxlength="50" autofocus
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
						placeholder="Contoh: SI-001 atau pemilik">
					<?= form_error('username', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<div>
					<label for="password" class="block text-sm font-medium text-slate-700">Password</label>
					<input id="password" name="password" type="password" required maxlength="200"
						class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-base shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-200"
						placeholder="Password">
					<?= form_error('password', '<p class="mt-1 text-sm text-red-600">', '</p>') ?>
				</div>
				<button type="submit" class="w-full rounded-xl bg-emerald-700 px-4 py-3 text-base font-semibold text-white shadow hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-300">
					Masuk
				</button>
			<?= form_close() ?>

			<p class="mt-4 text-center text-xs text-slate-500">Password sementara wajib diganti saat login pertama. Lupa password? Hubungi admin.</p>
		</div>
		<p class="mt-6 text-center text-xs text-emerald-100/80">Rumah Makan Saung Injuk &middot; Bojongsari, Cijeruk</p>
	</div>
</body>
</html>
