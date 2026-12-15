<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
	<div>
		<h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Admin</h1>
		<p class="text-sm text-slate-500">Ringkasan jumlah karyawan aktif per jabatan. Admin tidak dapat melihat nilai KPI.</p>
	</div>
	<a href="<?= site_url('karyawan') ?>" class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-emerald-800">Kelola Karyawan</a>
</div>

<div class="grid gap-4 sm:grid-cols-2">
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Karyawan aktif</p>
		<p class="mt-2 text-3xl font-bold text-emerald-700"><?= (int) $total_aktif ?></p>
	</div>
	<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
		<p class="text-sm font-medium text-slate-500">Karyawan nonaktif</p>
		<p class="mt-2 text-3xl font-bold text-slate-700"><?= (int) $total_nonaktif ?></p>
	</div>
</div>

<div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
	<div class="border-b border-slate-200 px-5 py-4">
		<h2 class="font-semibold text-slate-900">Jumlah karyawan aktif per jabatan</h2>
	</div>
	<div class="overflow-x-auto">
		<table class="min-w-full divide-y divide-slate-200">
			<thead class="bg-slate-50">
				<tr>
					<th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jabatan</th>
					<th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aktif</th>
				</tr>
			</thead>
			<tbody class="divide-y divide-slate-100">
				<?php foreach ($per_jabatan as $row): ?>
					<tr>
						<td class="px-5 py-3 text-sm text-slate-700"><?= html_escape($row['nama']) ?></td>
						<td class="px-5 py-3 text-right text-sm font-semibold text-slate-900"><?= (int) $row['jumlah'] ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
