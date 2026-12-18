<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$items = isset($items) && is_array($items) ? array_values($items) : array();
$jumlah = count($items);
?>
<?php if ($jumlah > 0): ?>
	<nav class="breadcrumb" aria-label="Breadcrumb">
		<?php foreach ($items as $i => $item): ?>
			<?php
			$terakhir = $i === $jumlah - 1;
			$induk = $i === $jumlah - 2;
			$url = isset($item['url']) ? $item['url'] : '';
			$label = isset($item['label']) ? $item['label'] : '';
			?>
			<?php if (!$terakhir): ?>
				<a href="<?= html_escape($url) ?>" class="breadcrumb-link<?= $induk ? ' breadcrumb-mobile-back' : ' breadcrumb-desktop-item' ?>">
					<?php if ($induk): ?><span class="breadcrumb-back-icon" aria-hidden="true"><?= ikon_svg('arrow-left') ?></span><?php endif; ?>
					<span><?= html_escape($label) ?></span>
				</a>
				<span class="breadcrumb-sep breadcrumb-desktop-item" aria-hidden="true">/</span>
			<?php else: ?>
				<span class="breadcrumb-current breadcrumb-desktop-item" aria-current="page"><?= html_escape($label) ?></span>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
<?php endif; ?>
