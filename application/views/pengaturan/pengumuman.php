<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nilai = array_merge(array(
	'judul' => '',
	'isi' => '',
	'tipe' => 'info',
	'tampil_mulai' => date('Y-m-d'),
	'tampil_sampai' => '',
	'aktif' => 0,
), isset($nilai) ? $nilai : array());
$errors = isset($errors) ? $errors : array();
$tampilkan_form = !empty($tampilkan_form);
$punya_aktif = !empty($punya_aktif);
$catatan_pratinjau = isset($catatan_pratinjau) ? $catatan_pratinjau : '';

$err_judul = isset($errors['judul']) ? $errors['judul'] : '';
$err_isi = isset($errors['isi']) ? $errors['isi'] : '';
$err_tipe = isset($errors['tipe']) ? $errors['tipe'] : '';
$err_mulai = isset($errors['tampil_mulai']) ? $errors['tampil_mulai'] : '';
$err_sampai = isset($errors['tampil_sampai']) ? $errors['tampil_sampai'] : '';

$isi_aktif = (int) $nilai['aktif'] === 1;
$panjang_isi = function_exists('mb_strlen') ? mb_strlen((string) $nilai['isi'], 'UTF-8') : strlen((string) $nilai['isi']);
$min_sampai = tanggal_valid($nilai['tampil_mulai']) ? (string) $nilai['tampil_mulai'] : '';
?>
<div class="page-header">
	<div class="page-heading">
		<?= breadcrumb($breadcrumb) ?>
		<h1 class="page-title">Pengumuman</h1>
		<p class="page-subtitle">Tulis pengumuman yang tampil sebagai alert di dashboard semua pengguna.</p>
	</div>
</div>

<?php if (!$tampilkan_form): ?>
	<div class="settings-page">
		<div class="card">
			<?= empty_state(array(
				'icon' => 'bell',
				'title' => 'Belum ada pengumuman',
				'text' => 'Tulis pengumuman agar tampil di dashboard semua pengguna.',
				'action_url' => site_url('pengaturan/pengumuman?tulis=1'),
				'action_label' => 'Tulis pengumuman',
				'action_class' => 'btn btn-ghost',
			)) ?>
		</div>
	</div>
<?php else: ?>
	<div class="pengumuman-layout">
		<div class="pengumuman-editor">
			<?php
			$form_attrs = array(
				'id' => 'form-pengumuman',
				'class' => 'card settings-card',
				'data-unsaved-form' => 'form-pengumuman',
				'data-pengumuman-form' => 'true',
				'data-loading' => 'true',
			);
			if ($punya_aktif) {
				$form_attrs['data-impact-trigger'] = 'pengumuman';
				$form_attrs['data-impact-title'] = html_escape('Simpan pengumuman');
				$form_attrs['data-impact-message'] = html_escape('Pengumuman saat ini akan diganti.');
				$form_attrs['data-impact-ok'] = html_escape('Simpan pengumuman');
			}
			echo form_open('pengaturan/pengumuman', $form_attrs);
			?>
				<div class="settings-rows">
					<?php
					$control_aktif = switch_control(array(
						'id' => 'aktif',
						'name' => 'aktif',
						'checked' => $isi_aktif,
						'value' => '1',
						'labelledby' => 'aktif-label',
					));
					echo settings_row(array(
						'id' => 'aktif',
						'label' => 'Tampilkan',
						'control' => $control_aktif,
						'helper' => 'Tampilkan pengumuman sebagai alert di dashboard semua pengguna.',
					));

					$control_judul = '<input id="judul" name="judul" type="text" value="' . html_escape($nilai['judul']) . '" maxlength="60" autocomplete="off" class="form-input' . ($err_judul !== '' ? ' is-invalid' : '') . '" aria-describedby="judul-help' . ($err_judul !== '' ? ' judul-error' : '') . '"' . ($err_judul !== '' ? ' aria-invalid="true"' : '') . '>';
					echo settings_row(array(
						'id' => 'judul',
						'label' => 'Judul',
						'control' => $control_judul,
						'helper' => 'Opsional, maksimal 60 karakter.',
						'error' => $err_judul,
					));

					$control_isi = '<div class="textarea-counter-wrap"><textarea id="isi" name="isi" rows="4" maxlength="280" class="form-textarea' . ($err_isi !== '' ? ' is-invalid' : '') . '" aria-describedby="isi-help isi-counter' . ($err_isi !== '' ? ' isi-error' : '') . '" aria-required="' . ($isi_aktif ? 'true' : 'false') . '"' . ($isi_aktif ? ' required' : '') . ($err_isi !== '' ? ' aria-invalid="true"' : '') . '>' . html_escape($nilai['isi']) . '</textarea><div class="textarea-counter-row"><span id="isi-limit" class="textarea-limit" data-char-limit hidden role="alert">Maksimal 280 karakter.</span><span id="isi-counter" class="textarea-counter' . ($panjang_isi >= 252 ? ' is-warning' : '') . '" data-char-counter="isi" aria-live="polite">' . $panjang_isi . '/280</span></div></div>';
					echo settings_row(array(
						'id' => 'isi',
						'label' => 'Isi',
						'control' => $control_isi,
						'helper' => 'Wajib diisi jika pengumuman ditampilkan. Maksimal 280 karakter.',
						'error' => $err_isi,
					));

					$control_tipe = '<div class="radio-pill-group" id="tipe" role="radiogroup" aria-labelledby="tipe-label"' . ($err_tipe !== '' ? ' aria-describedby="tipe-error" aria-invalid="true"' : '') . '>';
					foreach (array('info' => 'Info', 'penting' => 'Penting') as $opsi_nilai => $opsi_label) {
						$control_tipe .= '<label class="radio-pill"><input type="radio" name="tipe" value="' . $opsi_nilai . '"' . ($nilai['tipe'] === $opsi_nilai ? ' checked' : '') . '><span>' . $opsi_label . '</span></label>';
					}
					$control_tipe .= '</div>';
					echo settings_row(array(
						'id' => 'tipe',
						'label' => 'Tipe',
						'control' => $control_tipe,
						'helper' => 'Penting memakai latar kuning di dashboard.',
						'error' => $err_tipe,
					));

					$control_mulai = '<input id="tampil_mulai" name="tampil_mulai" type="date" value="' . html_escape($nilai['tampil_mulai']) . '" required class="form-input' . ($err_mulai !== '' ? ' is-invalid' : '') . '" aria-describedby="tampil_mulai-help' . ($err_mulai !== '' ? ' tampil_mulai-error' : '') . '"' . ($err_mulai !== '' ? ' aria-invalid="true"' : '') . '>';
					echo settings_row(array(
						'id' => 'tampil_mulai',
						'label' => 'Tampil mulai',
						'control' => $control_mulai,
						'helper' => 'Default hari ini.',
						'error' => $err_mulai,
						'required' => TRUE,
					));

					$control_sampai = '<input id="tampil_sampai" name="tampil_sampai" type="date" value="' . html_escape($nilai['tampil_sampai']) . '"' . ($min_sampai !== '' ? ' min="' . html_escape($min_sampai) . '"' : '') . ' class="form-input' . ($err_sampai !== '' ? ' is-invalid' : '') . '" aria-describedby="tampil_sampai-help' . ($err_sampai !== '' ? ' tampil_sampai-error' : '') . '"' . ($err_sampai !== '' ? ' aria-invalid="true"' : '') . '>';
					echo settings_row(array(
						'id' => 'tampil_sampai',
						'label' => 'Tampil sampai',
						'control' => $control_sampai,
						'helper' => 'Opsional. Kosong berarti tanpa batas.',
						'error' => $err_sampai,
					));
					?>
				</div>
				<div class="settings-actions">
					<button type="submit" class="btn btn-primary">Simpan pengumuman</button>
				</div>
			<?= form_close() ?>
			<?= unsaved_bar('form-pengumuman', 'Simpan pengumuman') ?>
		</div>

		<aside class="pengumuman-preview" aria-label="Pratinjau pengumuman">
			<div class="card preview-card">
				<div class="card-body">
					<p class="preview-label">Pratinjau di dashboard</p>
					<div data-pengumuman-preview data-hari-ini="<?= date('Y-m-d') ?>">
						<div class="pengumuman-preview-alert" data-pengumuman-preview-alert<?= $isi_aktif ? '' : ' hidden' ?>>
							<?= pratinjau_pengumuman(array(
								'judul' => $nilai['judul'],
								'isi' => $nilai['isi'],
								'tipe' => $nilai['tipe'],
							)) ?>
						</div>
						<p class="pengumuman-preview-empty" data-pengumuman-preview-empty<?= $isi_aktif ? ' hidden' : '' ?>>Aktifkan Tampilkan untuk melihat pratinjau.</p>
					</div>
					<p class="form-help pengumuman-preview-note" data-pengumuman-preview-note><?= html_escape($catatan_pratinjau) ?></p>
				</div>
			</div>
		</aside>
	</div>
<?php endif; ?>
