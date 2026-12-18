<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$icon = isset($icon) ? $icon : 'info';
$title = isset($title) ? $title : 'Belum ada data';
$text = isset($text) ? $text : '';
$action_url = isset($action_url) ? $action_url : '';
$action_label = isset($action_label) ? $action_label : '';
?>
<div class="empty-state">
	<span class="empty-icon"><?= ikon_svg($icon) ?></span>
	<p class="empty-title"><?= html_escape($title) ?></p>
	<?php if ($text !== ''): ?>
		<p class="empty-text"><?= html_escape($text) ?></p>
	<?php endif; ?>
	<?php if ($action_url !== '' && $action_label !== ''): ?>
		<div class="empty-action">
			<a href="<?= $action_url ?>" class="<?= isset($action_class) && $action_class !== '' ? html_escape($action_class) : 'btn btn-primary btn-sm' ?>"><?= html_escape($action_label) ?></a>
		</div>
	<?php endif; ?>
</div>
