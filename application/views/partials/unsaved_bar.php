<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="unsaved-bar" data-unsaved-bar="<?= html_escape($form_id) ?>" hidden>
	<div class="unsaved-bar-inner">
		<p class="unsaved-text">Ada perubahan yang belum disimpan.</p>
		<div class="unsaved-actions">
			<button type="button" class="btn btn-secondary" data-unsaved-cancel>Batalkan</button>
			<button type="submit" form="<?= html_escape($form_id) ?>" class="btn btn-primary"><?= html_escape(isset($label) && $label !== '' ? $label : 'Simpan perubahan') ?></button>
		</div>
	</div>
</div>
