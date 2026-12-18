<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$subtitle = isset($subtitle) ? $subtitle : '';
$summary = isset($summary) ? $summary : '';
?>
<div class="card card-chart">
	<div class="card-header">
		<div>
			<h2 class="card-title"><?= html_escape($title) ?></h2>
			<?php if ($subtitle !== ''): ?>
				<p class="card-subtitle"><?= html_escape($subtitle) ?></p>
			<?php endif; ?>
		</div>
	</div>
	<div class="card-body">
		<div class="chart-wrap"><canvas id="<?= html_escape($id) ?>" aria-label="<?= html_escape($title) ?>" role="img"></canvas></div>
		<?php if ($summary !== ''): ?>
			<div class="chart-summary"><?= $summary ?></div>
		<?php endif; ?>
	</div>
</div>
