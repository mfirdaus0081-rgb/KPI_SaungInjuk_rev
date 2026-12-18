<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $checked = !empty($checked); ?>
<label class="switch-control" for="<?= html_escape($id) ?>">
	<input type="checkbox" class="switch-input sr-only" id="<?= html_escape($id) ?>" name="<?= html_escape($name) ?>" value="<?= html_escape($value) ?>" role="switch" aria-checked="<?= $checked ? 'true' : 'false' ?>"<?= $labelledby !== '' ? ' aria-labelledby="' . html_escape($labelledby) . '"' : '' ?><?= $checked ? ' checked' : '' ?>>
	<span class="switch-track" aria-hidden="true"><span class="switch-knob"></span></span>
	<span class="switch-state" data-switch-state><?= $checked ? 'Aktif' : 'Nonaktif' ?></span>
</label>
