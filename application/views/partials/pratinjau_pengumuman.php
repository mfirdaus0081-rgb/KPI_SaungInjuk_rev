<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$judul = isset($judul) ? trim((string) $judul) : '';
$isi = isset($isi) ? (string) $isi : '';
$tipe = isset($tipe) && $tipe === 'penting' ? 'penting' : 'info';
$preview = !empty($preview);
$placeholder = $preview && $isi === '';
?>
<div class="alert <?= $tipe === 'penting' ? 'alert-warning' : 'alert-info' ?> pengumuman-alert" data-pengumuman-alert data-tipe="<?= $tipe ?>">
	<span class="pengumuman-icon" data-pengumuman-icon="info"<?= $tipe === 'penting' ? ' hidden' : '' ?>><?= ikon_svg('info') ?></span>
	<span class="pengumuman-icon" data-pengumuman-icon="penting"<?= $tipe !== 'penting' ? ' hidden' : '' ?>><?= ikon_svg('warning') ?></span>
	<div class="pengumuman-body">
		<p class="pengumuman-judul" data-pengumuman-judul<?= $judul === '' ? ' hidden' : '' ?>><strong><?= html_escape($judul) ?></strong></p>
		<p class="pengumuman-isi<?= $placeholder ? ' is-placeholder' : '' ?>" data-pengumuman-isi><?= html_escape($placeholder ? 'Isi pengumuman akan tampil di sini.' : $isi) ?></p>
	</div>
	<span class="badge badge-warning pengumuman-tipe" data-pengumuman-tipe<?= $tipe !== 'penting' ? ' hidden' : '' ?>>Penting</span>
</div>
