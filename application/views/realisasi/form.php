<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="page-header">
	<div class="page-heading">
		<h1 class="page-title">Input Realisasi KPI</h1>
		<p class="page-subtitle">Satu karyawan per layar. Tanggal 1 = ringkasan bulanan; tanggal lain = entri harian. Jangan campur kedua mode dalam satu bulan.</p>
	</div>
</div>

<div class="card">
	<div class="card-body">
		<form method="get" action="<?= site_url('realisasi') ?>" class="filter-bar">
			<div class="filter-field" style="flex:1;min-width:220px">
				<label for="karyawan_id" class="filter-label">Karyawan</label>
				<select id="karyawan_id" name="karyawan_id" class="form-select">
					<?php foreach ($karyawan_list as $row): ?>
						<option value="<?= (int) $row['id'] ?>" <?= (int) $row['id'] === (int) $karyawan_id ? 'selected' : '' ?>>
							<?= html_escape($row['nik'] . ' - ' . $row['nama'] . ' (' . $row['jabatan_nama'] . ')') ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="filter-field">
				<label for="tanggal" class="filter-label">Tanggal</label>
				<input id="tanggal" name="tanggal" type="date" value="<?= html_escape($tanggal) ?>" max="<?= date('Y-m-d') ?>" required class="form-input">
			</div>
			<button type="submit" class="btn btn-primary">Tampilkan Form</button>
		</form>
	</div>
</div>

<?php if (!$karyawan): ?>
	<div class="card section">
		<?= empty_state(array(
			'title' => 'Karyawan tidak ditemukan',
			'text' => 'Karyawan tidak ditemukan atau sudah nonaktif.',
			'icon' => 'user',
		)) ?>
	</div>
<?php else: ?>
	<div class="card section">
		<div class="card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
			<div>
				<p class="strong" style="margin:0;font-size:16px"><?= html_escape($karyawan['nama']) ?> <span class="text-muted" style="font-weight:400">(<?= html_escape($karyawan['nik']) ?>)</span></p>
				<p class="form-help" style="margin-top:2px"><?= html_escape($karyawan['jabatan_nama']) ?><?= !empty($karyawan['regu_nama']) ? ' &middot; ' . html_escape($karyawan['regu_nama']) : '' ?></p>
			</div>
			<div class="action-row">
				<span class="badge badge-outline">Periode <?= html_escape(periode_label($periode)) ?></span>
				<?php if (!empty($periode_ditutup)): ?>
					<?= badge_status('Ditutup', 'badge-warning') ?>
				<?php endif; ?>
				<?php if (!empty($pengesahan)): ?>
					<?= badge_status('Disahkan', 'badge-success') ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php if (!empty($pengesahan)): ?>
		<div class="alert alert-success section">
			<?= ikon_svg('check') ?>
			<p>Nilai Kepala Cabang periode ini sudah disahkan. Menyimpan perubahan realisasi Kepala Cabang akan membatalkan pengesahan dan wajib disahkan ulang.</p>
		</div>
	<?php endif; ?>

	<?php if (!empty($errors)): ?>
		<div class="alert alert-danger section" role="alert">
			<?= ikon_svg('warning') ?>
			<div>
				<p><strong>Periksa kembali input berikut:</strong></p>
				<ul>
					<?php foreach ($errors as $err): ?>
						<li><?= $err ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endif; ?>

	<?php if (!empty($periode_ditutup)): ?>
		<div class="alert alert-warning section" role="alert">
			<?= ikon_svg('lock') ?>
			<p>Periode <?= html_escape(periode_label($periode)) ?> sudah ditutup. Minta admin membuka kembali untuk koreksi.</p>
		</div>
	<?php elseif (empty($indikator)): ?>
		<div class="card section">
			<?= empty_state(array(
				'title' => 'Belum ada indikator KPI',
				'text' => 'Jabatan ini belum memiliki indikator KPI.',
				'icon' => 'penilaian',
			)) ?>
		</div>
	<?php else: ?>
		<?= form_open('realisasi/simpan', array('class' => 'section', 'data-loading' => 'true')) ?>
			<input type="hidden" name="karyawan_id" value="<?= (int) $karyawan_id ?>">
			<input type="hidden" name="tanggal" value="<?= html_escape($tanggal) ?>">

			<div class="note" style="margin-bottom:16px">
				Isi nilai realisasi sesuai data periode. <strong>Kosongkan input jika belum ada data</strong>; isi <strong>0</strong> jika nilainya benar-benar nol. Penyebut wajib lebih dari 0 untuk KPI persen dan rata-rata.
			</div>

			<div class="grid grid-2">
				<?php foreach ($indikator as $ind): ?>
					<?php
					$iid = (int) $ind['id'];
					$butuhPenyebut = in_array($ind['tipe_data'], array('persen', 'rata_rata'), TRUE);
					$existingRow = isset($existing[$iid][$tanggal]) ? $existing[$iid][$tanggal] : NULL;
					$valP = isset($old['pembilang_' . $iid]) ? $old['pembilang_' . $iid] : ($existingRow ? $existingRow['pembilang'] : '');
					$valD = isset($old['penyebut_' . $iid]) ? $old['penyebut_' . $iid] : ($existingRow ? $existingRow['penyebut'] : '');
					$satuan = trim((string) $ind['satuan']);
					?>
					<div class="kpi-block">
						<div class="kpi-block-head">
							<div>
								<p class="kpi-name"><span class="kpi-code"><?= html_escape($ind['kode']) ?></span> <?= html_escape($ind['nama']) ?></p>
								<div class="kpi-meta">
									<span class="badge badge-outline">Bobot <?= format_angka($ind['bobot'], 0) ?>%</span>
									<span class="badge badge-outline">Target <?= format_angka($ind['target'], 2) ?> <?= html_escape($ind['satuan']) ?></span>
									<span class="badge badge-outline">Arah <?= html_escape($ind['arah']) ?></span>
									<span class="badge badge-outline"><?= html_escape($ind['tipe_data']) ?></span>
								</div>
							</div>
							<?php if ($ind['sumber'] === 'otomatis'): ?>
								<span class="badge badge-info">Otomatis</span>
							<?php endif; ?>
						</div>

						<?php if ($ind['sumber'] === 'otomatis'): ?>
							<p class="note" style="margin-top:12px">Nilai dihitung otomatis dari rata-rata nilai skala 100 karyawan lain. Tidak perlu diinput.</p>
						<?php elseif ($butuhPenyebut): ?>
							<div class="input-pair">
								<div class="form-group">
									<label for="pembilang_<?= $iid ?>" class="form-label">Pembilang</label>
									<input id="pembilang_<?= $iid ?>" name="pembilang_<?= $iid ?>" type="number" step="any" min="0" inputmode="decimal" value="<?= html_escape($valP) ?>" class="form-input">
								</div>
								<div class="form-group">
									<label for="penyebut_<?= $iid ?>" class="form-label">Penyebut</label>
									<input id="penyebut_<?= $iid ?>" name="penyebut_<?= $iid ?>" type="number" step="any" min="0.0001" inputmode="decimal" value="<?= html_escape($valD) ?>" class="form-input">
								</div>
							</div>
							<p class="form-help" style="margin-top:6px">Capaian = jumlah pembilang / jumlah penyebut x 100.</p>
						<?php else: ?>
							<div class="form-group" style="margin-top:12px">
								<label for="pembilang_<?= $iid ?>" class="form-label"><?= $ind['tipe_data'] === 'jumlah' ? 'Jumlah / nilai' : 'Nilai' ?></label>
								<div class="input-group">
									<input id="pembilang_<?= $iid ?>" name="pembilang_<?= $iid ?>" type="number" step="any" min="0" inputmode="<?= $ind['tipe_data'] === 'jumlah' ? 'numeric' : 'decimal' ?>" value="<?= html_escape($valP) ?>" class="form-input">
									<?php if ($satuan !== ''): ?>
										<span class="input-suffix"><?= html_escape($satuan) ?></span>
									<?php endif; ?>
								</div>
							</div>
							<?php if ($ind['tipe_data'] === 'langsung' && $tanggal !== $periode . '-01'): ?>
								<p class="form-help" style="margin-top:6px">Tipe langsung hanya satu entri per bulan: gunakan tanggal 1 sebagai ringkasan bulanan.</p>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="sticky-save">
				<button type="submit" class="btn btn-primary btn-block">Simpan Realisasi <?= html_escape($karyawan['nama']) ?></button>
				<p class="form-help" style="margin-top:8px;text-align:center">Data disimpan per KPI. Menyimpan ulang pada tanggal yang sama akan memperbarui nilai.</p>
			</div>
		<?= form_close() ?>
	<?php endif; ?>

	<?php
	$adaEntri = FALSE;
	foreach ($existing as $rows) {
		if (!empty($rows)) { $adaEntri = TRUE; break; }
	}
	?>
	<?php if ($adaEntri): ?>
		<div class="card section">
			<div class="card-header">
				<div>
					<h2 class="card-title">Entri realisasi periode <?= html_escape(periode_label($periode)) ?></h2>
					<p class="card-subtitle">Ringkasan data yang sudah tersimpan untuk karyawan ini.</p>
				</div>
			</div>
			<div class="table-wrap">
				<table class="data-table">
					<thead>
						<tr>
							<th>Tanggal</th>
							<th>KPI</th>
							<th class="num">Pembilang</th>
							<th class="num">Penyebut</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($indikator as $ind): ?>
							<?php if (empty($existing[(int) $ind['id']])) continue; ?>
							<?php foreach ($existing[(int) $ind['id']] as $tgl => $row): ?>
								<tr>
									<td data-label="Tanggal" class="muted">
										<?= html_escape($tgl) ?>
										<span class="cell-sub"><?= $tgl === $periode . '-01' ? 'Ringkasan bulanan' : 'Entri harian' ?></span>
									</td>
									<td data-label="KPI" class="strong"><?= html_escape($ind['kode'] . ' ' . $ind['nama']) ?></td>
									<td data-label="Pembilang" class="num"><?= format_angka($row['pembilang'], 2) ?></td>
									<td data-label="Penyebut" class="num"><?= $row['penyebut'] === NULL ? '-' : format_angka($row['penyebut'], 2) ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
<?php endif; ?>
