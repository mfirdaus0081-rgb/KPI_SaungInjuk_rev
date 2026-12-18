<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$nama_rumah_makan = (string) pengaturan_nilai('nama_rumah_makan', 'Rumah Makan Saung Injuk');
$nama_cabang = (string) pengaturan_nilai('nama_cabang', 'Bojongsari');
$alamat = (string) pengaturan_nilai('alamat', 'Bojongsari, Cijeruk');
$nomor_telepon = (string) pengaturan_nilai('nomor_telepon', '');
$toast = $this->session->flashdata('toast');
?>
		</main>

		<footer class="app-footer">
			<?= html_escape($nama_rumah_makan) ?> &middot; <?= html_escape($alamat !== '' ? $alamat : 'Cabang ' . $nama_cabang) ?><?php if ($nomor_telepon !== ''): ?> &middot; Telp <?= html_escape($nomor_telepon) ?><?php endif; ?>
		</footer>
	</div>
</div>

<?php if ($toast !== NULL && $toast !== ''): ?>
	<div class="toast-region" id="toast-region" aria-live="polite" data-toast="<?= html_escape($toast) ?>"></div>
<?php else: ?>
	<div class="toast-region" id="toast-region" aria-live="polite"></div>
<?php endif; ?>

<dialog id="confirm-dialog" class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
	<form method="dialog" class="confirm-panel">
		<h2 id="confirm-title" class="confirm-title">Konfirmasi</h2>
		<p id="confirm-message" class="confirm-message">Lanjutkan aksi ini?</p>
		<div class="confirm-actions">
			<button type="submit" value="cancel" class="btn btn-secondary">Batal</button>
			<button type="submit" value="confirm" id="confirm-ok" class="btn btn-danger">Ya, lanjutkan</button>
		</div>
	</form>
</dialog>

<dialog id="impact-dialog" class="confirm-dialog impact-dialog" role="dialog" aria-modal="true" aria-labelledby="impact-title">
	<form method="dialog" class="confirm-panel" id="impact-form">
		<h2 id="impact-title" class="confirm-title">Konfirmasi</h2>
		<p id="impact-message" class="confirm-message"></p>
		<ul id="impact-list" class="impact-list"></ul>
		<div class="form-group impact-reason" id="impact-reason-wrap" hidden>
			<label for="impact-reason" class="form-label">Alasan buka kembali</label>
			<textarea id="impact-reason" class="form-textarea" rows="3" maxlength="500" placeholder="Tulis alasan minimal 10 karakter"></textarea>
			<p class="form-help">Alasan tercatat di log aktivitas.</p>
			<p class="form-error" id="impact-reason-error" role="alert" hidden></p>
		</div>
		<div class="confirm-actions">
			<button type="submit" value="cancel" class="btn btn-secondary">Batal</button>
			<button type="submit" value="confirm" id="impact-ok" class="btn btn-primary">Lanjutkan</button>
		</div>
	</form>
</dialog>

<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
