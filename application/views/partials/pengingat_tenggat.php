<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$periode = isset($periode) ? $periode : '';
$label = isset($label) ? $label : periode_label($periode);
$jumlah = isset($jumlah) ? (int) $jumlah : 0;
$url_default = periode_valid($periode)
	? site_url('realisasi?tanggal=' . rawurlencode($periode . '-01'))
	: site_url('realisasi');
$url = isset($url) && $url !== '' ? $url : $url_default;
?>
<div class="alert alert-warning pengingat-tenggat" role="alert">
	<?= ikon_svg('warning') ?>
	<div class="pengingat-body">
		<p>Tenggat input periode <strong><?= html_escape($label) ?></strong> sudah lewat. <strong><?= $jumlah ?></strong> karyawan belum punya realisasi.</p>
	</div>
	<div class="pengingat-actions">
		<a href="<?= html_escape($url) ?>" class="btn btn-ghost btn-sm">Input realisasi</a>
		<?= form_open('dashboard/tutup-pengingat', array('class' => 'pengingat-dismiss')) ?>
			<input type="hidden" name="periode" value="<?= html_escape($periode) ?>">
			<button type="submit" class="icon-btn pengingat-close" aria-label="Tutup pengingat"><?= ikon_svg('close') ?></button>
		<?= form_close() ?>
	</div>
</div>
