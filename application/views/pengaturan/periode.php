<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$nilai = array_merge(array(
	'periode_default' => 'otomatis',
	'tenggat_input_hari' => '3',
	'pengingat_tenggat_aktif' => '1',
), isset($nilai) ? $nilai : array());
$tersimpan = array_merge($nilai, isset($tersimpan) ? $tersimpan : array());
$errors = isset($errors) ? $errors : array();
$err_periode = isset($errors['periode_default']) ? $errors['periode_default'] : '';
$err_tenggat = isset($errors['tenggat_input_hari']) ? $errors['tenggat_input_hari'] : '';
$switch_aktif = (string) $nilai['pengingat_tenggat_aktif'] === '1';
$tenggat_tersimpan = (int) $tersimpan['tenggat_input_hari'];
?>
<div class="page-header">
	<div class="page-heading">
		<?= breadcrumb($breadcrumb) ?>
		<h1 class="page-title">Periode &amp; tenggat</h1>
		<p class="page-subtitle">Atur periode default, batas waktu input, pengingat Kepala Cabang, serta status periode.</p>
	</div>
</div>

<div class="settings-page">
	<?= form_open('pengaturan/periode', array(
		'id' => 'form-pengaturan-periode',
		'class' => 'card settings-card',
		'data-unsaved-form' => 'form-pengaturan-periode',
		'data-deadline-form' => 'true',
		'data-deadline-old' => (string) $tenggat_tersimpan,
	)) ?>
		<div class="settings-rows">
			<?php
			$control_periode = '<select id="periode_default" name="periode_default" class="form-select' . ($err_periode !== '' ? ' is-invalid' : '') . '" aria-describedby="periode_default-help' . ($err_periode !== '' ? ' periode_default-error' : '') . '"' . ($err_periode !== '' ? ' aria-invalid="true"' : '') . '>';
			foreach ($opsi_periode as $opsi_nilai => $opsi_label) {
				$control_periode .= '<option value="' . html_escape($opsi_nilai) . '"' . ((string) $opsi_nilai === (string) $nilai['periode_default'] ? ' selected' : '') . '>' . html_escape($opsi_label) . '</option>';
			}
			$control_periode .= '</select>';
			echo settings_row(array(
				'id' => 'periode_default',
				'label' => 'Periode default',
				'control' => $control_periode,
				'helper' => 'Dipakai saat rekap dan dashboard dibuka. Default bulan berjalan.',
				'error' => $err_periode,
			));

			$control_tenggat = '<div class="input-suffix-row"><input id="tenggat_input_hari" name="tenggat_input_hari" type="number" min="1" max="15" step="1" inputmode="numeric" value="' . html_escape($nilai['tenggat_input_hari']) . '" required class="form-input input-narrow' . ($err_tenggat !== '' ? ' is-invalid' : '') . '" aria-describedby="tenggat_input_hari-help' . ($err_tenggat !== '' ? ' tenggat_input_hari-error' : '') . '"' . ($err_tenggat !== '' ? ' aria-invalid="true"' : '') . '><span class="input-suffix-text">hari setelah akhir bulan</span></div>';
			echo settings_row(array(
				'id' => 'tenggat_input_hari',
				'label' => 'Tenggat input',
				'control' => $control_tenggat,
				'helper' => 'Setelah tenggat, Kepala Cabang melihat pengingat di dashboard.',
				'error' => $err_tenggat,
				'required' => TRUE,
			));

			$control_switch = switch_control(array(
				'id' => 'pengingat_tenggat_aktif',
				'name' => 'pengingat_tenggat_aktif',
				'checked' => $switch_aktif,
				'value' => '1',
				'labelledby' => 'pengingat_tenggat_aktif-label',
			));
			echo settings_row(array(
				'id' => 'pengingat_tenggat_aktif',
				'label' => 'Tampilkan pengingat tenggat',
				'control' => $control_switch,
				'helper' => 'Pengingat tampil di dashboard Kepala Cabang selama masih ada karyawan yang belum punya realisasi.',
			));
			?>
		</div>
		<div class="settings-actions">
			<button type="submit" class="btn btn-primary">Simpan perubahan</button>
		</div>
	<?= form_close() ?>
	<?= unsaved_bar('form-pengaturan-periode') ?>

	<div class="card section">
		<div class="card-header">
			<div>
				<h2 class="card-title">Daftar periode</h2>
				<p class="card-subtitle">Tutup periode untuk mengunci input realisasi. Buka kembali dengan alasan bila perlu koreksi.</p>
			</div>
		</div>
		<?php if (empty($daftar_periode)): ?>
			<?= empty_state(array(
				'title' => 'Belum ada periode',
				'text' => 'Periode akan muncul setelah data realisasi tersedia.',
				'icon' => 'clock',
			)) ?>
		<?php else: ?>
			<div class="table-wrap">
				<table class="data-table">
					<thead>
						<tr>
							<th>Bulan</th>
							<th>Status</th>
							<th>Ditutup oleh</th>
							<th>Ditutup pada</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($daftar_periode as $p): ?>
							<?php
							$ditutup = $p['status'] === 'ditutup';
							$poin = array(
								$p['jumlah_entri'] . ' entri realisasi akan dikunci.',
								$p['jumlah_tanpa'] . ' karyawan belum punya realisasi.',
							);
							$waktu_tutup = $p['ditutup_pada'] !== '' ? date('d/m/Y H:i', strtotime($p['ditutup_pada'])) : '-';
							?>
							<tr>
								<td data-label="Bulan" class="cell-title"><?= html_escape($p['label']) ?><span class="cell-sub"><?= html_escape($p['bulan']) ?></span></td>
								<td data-label="Status">
									<?php if ($ditutup): ?>
										<?= badge_status('Ditutup', 'badge-warning') ?>
									<?php else: ?>
										<?= badge_status('Dibuka', 'badge-success') ?>
									<?php endif; ?>
								</td>
								<td data-label="Ditutup oleh" class="muted"><?= $p['ditutup_username'] !== '' ? html_escape($p['ditutup_username']) : '-' ?></td>
								<td data-label="Ditutup pada" class="muted"><?= html_escape($waktu_tutup) ?></td>
								<td data-label="" class="cell-actions">
									<div class="action-row">
										<?php if ($ditutup): ?>
											<?= form_open('pengaturan/periode/buka-kembali', array(
												'data-impact-trigger' => 'buka-kembali',
												'data-impact-title' => html_escape('Buka kembali periode ' . $p['label']),
												'data-impact-message' => html_escape('Buka kembali periode ' . $p['label'] . ' untuk koreksi?'),
												'data-impact-points' => html_escape(json_aman(array(
													'Kepala Cabang dapat mengubah realisasi periode ini lagi.',
													'Penutupan berikutnya dicatat ulang di log.',
													'Alasan wajib diisi dan tercatat di log.',
												))),
												'data-impact-ok' => 'Buka kembali',
												'data-impact-reason' => 'true',
											)) ?>
												<input type="hidden" name="bulan" value="<?= html_escape($p['bulan']) ?>">
												<input type="hidden" name="alasan" value="">
												<button type="submit" class="btn btn-secondary btn-sm">Buka kembali</button>
											<?= form_close() ?>
										<?php else: ?>
											<?= form_open('pengaturan/periode/tutup', array(
												'data-impact-trigger' => 'tutup-periode',
												'data-impact-title' => html_escape('Tutup periode ' . $p['label']),
												'data-impact-message' => html_escape('Tutup periode ' . $p['label'] . '?'),
												'data-impact-points' => html_escape(json_aman($poin)),
												'data-impact-ok' => 'Tutup periode',
												'data-impact-danger' => 'true',
											)) ?>
												<input type="hidden" name="bulan" value="<?= html_escape($p['bulan']) ?>">
												<button type="submit" class="btn btn-danger-outline btn-sm">Tutup periode</button>
											<?= form_close() ?>
										<?php endif; ?>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</div>
