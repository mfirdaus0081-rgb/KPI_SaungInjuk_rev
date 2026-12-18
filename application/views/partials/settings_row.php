<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$label_id = $id !== '' ? $id . '-label' : '';
$help_id = $id !== '' ? $id . '-help' : '';
$error_id = $id !== '' ? $id . '-error' : '';
?>
<div class="settings-row<?= $locked ? ' is-locked' : '' ?>">
	<div class="settings-row-label">
		<?php if ($locked): ?>
			<span class="form-label"<?= $label_id !== '' ? ' id="' . html_escape($label_id) . '"' : '' ?>><?= html_escape($label) ?></span>
		<?php else: ?>
			<label class="form-label"<?= $id !== '' ? ' for="' . html_escape($id) . '"' : '' ?><?= $label_id !== '' ? ' id="' . html_escape($label_id) . '"' : '' ?>><?= html_escape($label) ?><?php if (!empty($required)): ?> <span class="form-required" aria-hidden="true">*</span><?php endif; ?></label>
		<?php endif; ?>
	</div>
	<div class="settings-row-control">
		<?php if ($locked): ?>
			<span class="form-static"><?= ikon_svg('lock') ?><span><?= html_escape($value) ?></span><span class="locked-inline">(dikunci sistem)</span></span>
		<?php else: ?>
			<?= $control ?>
			<?php if ($error !== ''): ?>
				<p class="form-error"<?= $error_id !== '' ? ' id="' . html_escape($error_id) . '"' : '' ?> role="alert"><?= html_escape($error) ?></p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<div class="settings-row-help">
		<?php if ($helper !== ''): ?>
			<p class="form-help"<?= $help_id !== '' ? ' id="' . html_escape($help_id) . '"' : '' ?>><?= html_escape($helper) ?></p>
		<?php endif; ?>
	</div>
</div>
