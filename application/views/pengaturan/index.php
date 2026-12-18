<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$daftar_kartu = array(
	array(
		'judul' => 'Profil cabang',
		'deskripsi' => 'Nama rumah makan, nama cabang, alamat, dan nomor telepon.',
		'ikon' => 'building',
		'url' => site_url('pengaturan/profil-cabang'),
	),
	array(
		'judul' => 'Periode & tenggat',
		'deskripsi' => 'Periode default, tenggat input, pengingat Kepala Cabang, serta tutup dan buka kembali periode.',
		'ikon' => 'clock',
		'url' => site_url('pengaturan/periode'),
	),
	array(
		'judul' => 'Pengumuman',
		'deskripsi' => 'Tulis pengumuman yang tampil di dashboard semua pengguna.',
		'ikon' => 'bell',
		'url' => site_url('pengaturan/pengumuman'),
	),
	array(
		'judul' => 'Tampilan & privasi',
		'deskripsi' => 'Skala nilai utama dan batas minimal anggota regu yang ditampilkan.',
		'ikon' => 'eye',
		'url' => site_url('pengaturan/tampilan-privasi'),
	),
	array(
		'judul' => 'Organisasi',
		'deskripsi' => 'Kelola karyawan, regu, dan perpindahan penugasan.',
		'ikon' => 'karyawan',
		'url' => '',
	),
	array(
		'judul' => 'Keamanan',
		'deskripsi' => 'Akun admin, reset password, dan kebijakan keamanan.',
		'ikon' => 'shield',
		'url' => '',
	),
	array(
		'judul' => 'Log aktivitas',
		'deskripsi' => 'Riwayat perubahan pengaturan dan aktivitas pengguna.',
		'ikon' => 'list',
		'url' => '',
	),
);
?>
<div class="page-header">
	<div class="page-heading">
		<h1 class="page-title">Pengaturan</h1>
		<p class="page-subtitle">Kelola identitas cabang, periode input, dan pengaturan aplikasi lainnya.</p>
	</div>
</div>

<div class="settings-hub">
	<?php foreach ($daftar_kartu as $kartu): ?>
		<?php if ($kartu['url'] !== ''): ?>
			<a href="<?= html_escape($kartu['url']) ?>" class="card hub-card">
				<div class="card-body">
					<span class="hub-icon"><?= ikon_svg($kartu['ikon']) ?></span>
					<h2 class="hub-title"><?= html_escape($kartu['judul']) ?></h2>
					<p class="hub-desc"><?= html_escape($kartu['deskripsi']) ?></p>
					<span class="hub-link">Buka pengaturan <?= ikon_svg('arrow-right') ?></span>
				</div>
			</a>
		<?php else: ?>
			<div class="card hub-card is-disabled" aria-disabled="true">
				<div class="card-body">
					<span class="hub-icon"><?= ikon_svg($kartu['ikon']) ?></span>
					<h2 class="hub-title"><?= html_escape($kartu['judul']) ?></h2>
					<p class="hub-desc"><?= html_escape($kartu['deskripsi']) ?></p>
					<span class="badge badge-neutral">Segera hadir</span>
				</div>
			</div>
		<?php endif; ?>
	<?php endforeach; ?>
</div>
