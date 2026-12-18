<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$icon = isset($icon) ? $icon : 'chart';
$accent = isset($accent) ? $accent : '';
$meta = isset($meta) ? $meta : '';
$link = isset($link) ? $link : '';
$link_label = isset($link_label) ? $link_label : 'Lihat detail';
$value_html = isset($value_html) ? $value_html : '';
$progress = isset($progress) ? $progress : NULL;
?>
<div class="stat-card">
	<div class="stat-head">
		<p class="stat-label"><?= html_escape($label) ?></p>
		<span class="stat-icon"><?= ikon_svg($icon) ?></span>
	</div>
	<p class="stat-value<?= $accent !== '' ? ' is-' . html_escape($accent) : '' ?>">
		<?= $value_html !== '' ? $value_html : html_escape($value) ?>
	</p>
	<?php if ($meta !== ''): ?>
		<p class="stat-meta"><?= $meta ?></p>
	<?php endif; ?>
	<?php if ($progress !== NULL && isset($progress['total']) && (int) $progress['total'] > 0): ?>
		<?php $persen = min(100, max(0, ((int) $progress['done'] / (int) $progress['total']) * 100)); ?>
		<div class="progress" style="margin-top:12px" role="progressbar" aria-valuenow="<?= (int) $progress['done'] ?>" aria-valuemin="0" aria-valuemax="<?= (int) $progress['total'] ?>" aria-label="<?= html_escape($label) ?>">
			<div class="progress-bar" style="width:<?= format_angka($persen, 0) ?>%"></div>
		</div>
	<?php endif; ?>
	<?php if ($link !== ''): ?>
		<a href="<?= $link ?>" class="stat-link"><?= html_escape($link_label) ?><?= ikon_svg('arrow-right') ?></a>
	<?php endif; ?>
</div>
