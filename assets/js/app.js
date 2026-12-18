(function () {
	'use strict';

	var body = document.body;
	var sidebar = document.getElementById('app-sidebar');
	var overlay = document.getElementById('sidebar-overlay');
	var toggles = document.querySelectorAll('[data-sidebar-toggle]');
	var closeButtons = document.querySelectorAll('[data-sidebar-close]');
	var desktop = window.matchMedia('(min-width: 1024px)');

	function setSidebar(open) {
		if (!sidebar) return;
		body.classList.toggle('sidebar-open', open);
		toggles.forEach(function (button) {
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		if (open) {
			var first = sidebar.querySelector('a, button, [tabindex]:not([tabindex="-1"])');
			if (first) first.focus();
		}
	}

	toggles.forEach(function (button) {
		button.addEventListener('click', function () {
			setSidebar(!body.classList.contains('sidebar-open'));
		});
	});

	closeButtons.forEach(function (button) {
		button.addEventListener('click', function () {
			setSidebar(false);
		});
	});

	if (overlay) {
		overlay.addEventListener('click', function () {
			setSidebar(false);
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key !== 'Escape') return;
		if (body.classList.contains('sidebar-open')) {
			setSidebar(false);
			return;
		}
		document.querySelectorAll('details[open]').forEach(function (details) {
			details.removeAttribute('open');
		});
	});

	if (desktop.addEventListener) {
		desktop.addEventListener('change', function (event) {
			if (event.matches) setSidebar(false);
		});
	}

	// Focus trap for the mobile drawer.
	if (sidebar) {
		sidebar.addEventListener('keydown', function (event) {
			if (event.key !== 'Tab' || !body.classList.contains('sidebar-open')) return;
			var focusable = sidebar.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])');
			if (!focusable.length) return;
			var first = focusable[0];
			var last = focusable[focusable.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		});
	}

	// Close the topbar user menu when clicking outside it.
	document.addEventListener('click', function (event) {
		document.querySelectorAll('details.user-menu[open]').forEach(function (details) {
			if (!details.contains(event.target)) details.removeAttribute('open');
		});
	});

	// ------------------------------------------------------------------
	// Toast
	// ------------------------------------------------------------------
	function showToast(message) {
		var region = document.getElementById('toast-region');
		if (!region || !message) return;
		var item = document.createElement('div');
		item.className = 'toast-item';
		item.setAttribute('role', 'status');

		var icon = document.createElement('span');
		icon.className = 'toast-icon';
		icon.setAttribute('aria-hidden', 'true');
		icon.textContent = '\u2713';

		var text = document.createElement('p');
		text.className = 'toast-message';
		text.textContent = message;

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'toast-close';
		close.setAttribute('aria-label', 'Tutup notifikasi');
		close.textContent = '\u00d7';
		close.addEventListener('click', function () {
			remove();
		});

		item.appendChild(icon);
		item.appendChild(text);
		item.appendChild(close);
		region.appendChild(item);

		var timer = window.setTimeout(remove, 4500);
		function remove() {
			window.clearTimeout(timer);
			if (item.parentNode) item.parentNode.removeChild(item);
		}

		window.requestAnimationFrame(function () {
			item.classList.add('is-visible');
		});
	}

	window.showToast = showToast;

	var toastRegion = document.getElementById('toast-region');
	if (toastRegion && toastRegion.getAttribute('data-toast')) {
		showToast(toastRegion.getAttribute('data-toast'));
		toastRegion.removeAttribute('data-toast');
	}

	// ------------------------------------------------------------------
	// Switch controls
	// ------------------------------------------------------------------
	function syncSwitch(input) {
		input.setAttribute('aria-checked', input.checked ? 'true' : 'false');
		var wrap = input.closest('.switch-control');
		if (!wrap) return;
		var state = wrap.querySelector('[data-switch-state]');
		if (state) state.textContent = input.checked ? 'Aktif' : 'Nonaktif';
	}

	document.querySelectorAll('.switch-input').forEach(function (input) {
		syncSwitch(input);
		input.addEventListener('change', function () {
			syncSwitch(input);
		});
	});

	// ------------------------------------------------------------------
	// Profile live preview
	// ------------------------------------------------------------------
	var preview = document.querySelector('[data-profil-preview]');
	var inputNama = document.getElementById('nama_rumah_makan');
	var inputCabang = document.getElementById('nama_cabang');

	if (preview && inputNama && inputCabang) {
		var updatePreview = function () {
			var nama = inputNama.value.trim();
			var cabang = inputCabang.value.trim();
			var teks = '';
			if (nama !== '' && cabang !== '') {
				teks = nama + ', Cabang ' + cabang;
			} else if (nama !== '') {
				teks = nama;
			} else if (cabang !== '') {
				teks = 'Cabang ' + cabang;
			} else {
				teks = 'Rumah Makan Saung Injuk, Cabang Bojongsari';
			}
			preview.textContent = teks;
		};
		inputNama.addEventListener('input', updatePreview);
		inputCabang.addEventListener('input', updatePreview);
		updatePreview();
	}

	// ------------------------------------------------------------------
	// Pengumuman: date validation, character counter, live preview
	// ------------------------------------------------------------------
	var pengumumanForm = document.querySelector('form[data-pengumuman-form="true"]');
	var updatePengumumanPreview = null;

	if (pengumumanForm) {
		var pJudul = pengumumanForm.querySelector('#judul');
		var pIsi = pengumumanForm.querySelector('#isi');
		var pTipeInputs = pengumumanForm.querySelectorAll('input[name="tipe"]');
		var pMulai = pengumumanForm.querySelector('#tampil_mulai');
		var pSampai = pengumumanForm.querySelector('#tampil_sampai');
		var pAktif = pengumumanForm.querySelector('#aktif');
		var pCounter = pengumumanForm.querySelector('[data-char-counter="isi"]');
		var pLimit = pengumumanForm.querySelector('[data-char-limit]');
		var pPreview = document.querySelector('[data-pengumuman-preview]');
		var pPreviewWrap = document.querySelector('[data-pengumuman-preview-alert]');
		var pPreviewAlert = pPreview ? pPreview.querySelector('[data-pengumuman-alert]') : null;
		var pPreviewEmpty = document.querySelector('[data-pengumuman-preview-empty]');
		var pPreviewNote = document.querySelector('[data-pengumuman-preview-note]');
		var pPreviewJudul = pPreviewAlert ? pPreviewAlert.querySelector('[data-pengumuman-judul]') : null;
		var pPreviewIsi = pPreviewAlert ? pPreviewAlert.querySelector('[data-pengumuman-isi]') : null;
		var pPreviewTipe = pPreviewAlert ? pPreviewAlert.querySelector('[data-pengumuman-tipe]') : null;
		var pIconInfo = pPreviewAlert ? pPreviewAlert.querySelector('[data-pengumuman-icon="info"]') : null;
		var pIconPenting = pPreviewAlert ? pPreviewAlert.querySelector('[data-pengumuman-icon="penting"]') : null;
		var pHariIni = pPreview ? (pPreview.getAttribute('data-hari-ini') || '') : '';
		var pMaxIsi = pIsi ? parseInt(pIsi.getAttribute('maxlength') || '280', 10) : 280;
		var pBatasWarning = pMaxIsi - Math.round(pMaxIsi * 0.1);

		function tanggalPengumumanValid(nilai) {
			var cocok = /^(\d{4})-(\d{2})-(\d{2})$/.exec(nilai || '');
			if (!cocok) return false;
			var tahun = parseInt(cocok[1], 10);
			var bulan = parseInt(cocok[2], 10);
			var hari = parseInt(cocok[3], 10);
			var d = new Date(Date.UTC(tahun, bulan - 1, hari));
			return d.getUTCFullYear() === tahun && d.getUTCMonth() === bulan - 1 && d.getUTCDate() === hari;
		}

		function formatTanggalPengumuman(nilai) {
			var bagian = String(nilai).split('-');
			if (bagian.length !== 3) return nilai;
			return bagian[2] + '/' + bagian[1] + '/' + bagian[0];
		}

		function tipePengumumanTerpilih() {
			var tipe = 'info';
			Array.prototype.forEach.call(pTipeInputs, function (input) {
				if (input.checked && input.value === 'penting') tipe = 'penting';
			});
			return tipe;
		}

		function catatanPengumuman(aktif, mulai, sampai) {
			if (!aktif) return 'Pratinjau tidak ditampilkan karena switch Tampilkan nonaktif.';
			if (!tanggalPengumumanValid(mulai)) return 'Periksa tanggal tampil mulai.';
			if (sampai !== '' && !tanggalPengumumanValid(sampai)) return 'Periksa tanggal tampil sampai.';
			if (sampai !== '' && sampai < mulai) return 'Tanggal tampil sampai harus sama atau setelah tanggal mulai.';
			if (pHariIni !== '' && pHariIni < mulai) return 'Akan tampil di dashboard mulai ' + formatTanggalPengumuman(mulai) + '.';
			if (sampai !== '' && pHariIni > sampai) return 'Sudah lewat tanggal tayang dan tidak tampil di dashboard.';
			if (sampai !== '') return 'Tampil di dashboard sampai ' + formatTanggalPengumuman(sampai) + '.';
			return 'Tampil di dashboard tanpa batas tanggal.';
		}

		function perbaruiCounterPengumuman(terlampaui) {
			if (!pIsi || !pCounter) return;
			var nilai = pIsi.value;
			if (terlampaui === undefined) {
				terlampaui = nilai.length > pMaxIsi;
			}
			if (nilai.length > pMaxIsi) {
				pIsi.value = nilai.slice(0, pMaxIsi);
				nilai = pIsi.value;
				terlampaui = true;
			}
			if (pLimit) pLimit.hidden = !terlampaui;
			pCounter.textContent = nilai.length + '/' + pMaxIsi;
			pCounter.classList.toggle('is-warning', nilai.length >= pBatasWarning);
		}

		function tolakKelebihanIsi(tambahan) {
			if (!pIsi) return false;
			var awal = pIsi.selectionStart !== null && pIsi.selectionStart !== undefined ? pIsi.selectionStart : pIsi.value.length;
			var akhir = pIsi.selectionEnd !== null && pIsi.selectionEnd !== undefined ? pIsi.selectionEnd : pIsi.value.length;
			var panjangBaru = pIsi.value.length - (akhir - awal) + tambahan.length;
			if (panjangBaru > pMaxIsi) {
				if (pLimit) pLimit.hidden = false;
				return true;
			}
			return false;
		}

		if (pIsi) {
			pIsi.addEventListener('beforeinput', function (event) {
				if (!event.inputType || event.inputType.indexOf('delete') === 0) return;
				if (event.data === null || event.data === undefined) return;
				if (tolakKelebihanIsi(event.data)) {
					event.preventDefault();
				}
			});
			pIsi.addEventListener('paste', function (event) {
				if (!event.clipboardData) return;
				var teks = event.clipboardData.getData('text');
				if (tolakKelebihanIsi(teks)) {
					event.preventDefault();
				}
			});
		}

		updatePengumumanPreview = function () {
			var aktif = !!(pAktif && pAktif.checked);
			var tipe = tipePengumumanTerpilih();
			var judul = pJudul ? pJudul.value.trim() : '';
			var isi = pIsi ? pIsi.value : '';
			var mulai = pMulai ? pMulai.value : '';
			var sampai = pSampai ? pSampai.value : '';

			perbaruiCounterPengumuman();

			if (pIsi) {
				pIsi.required = aktif;
				pIsi.setAttribute('aria-required', aktif ? 'true' : 'false');
			}

			if (pSampai) {
				if (mulai !== '') {
					pSampai.setAttribute('min', mulai);
				} else {
					pSampai.removeAttribute('min');
				}
				if (sampai !== '' && mulai !== '' && sampai < mulai) {
					pSampai.setCustomValidity('Tanggal tampil sampai harus sama atau setelah tanggal mulai.');
				} else {
					pSampai.setCustomValidity('');
				}
			}

			if (pPreviewAlert) {
				pPreviewAlert.classList.toggle('alert-warning', tipe === 'penting');
				pPreviewAlert.classList.toggle('alert-info', tipe !== 'penting');
				pPreviewAlert.setAttribute('data-tipe', tipe);
			}

			if (pPreviewJudul) {
				pPreviewJudul.hidden = judul === '';
				var strong = pPreviewJudul.querySelector('strong');
				if (strong) strong.textContent = judul;
			}

			if (pPreviewIsi) {
				var placeholder = isi === '';
				pPreviewIsi.classList.toggle('is-placeholder', placeholder);
				pPreviewIsi.textContent = placeholder ? 'Isi pengumuman akan tampil di sini.' : isi;
			}

			if (pIconInfo) pIconInfo.hidden = tipe === 'penting';
			if (pIconPenting) pIconPenting.hidden = tipe !== 'penting';
			if (pPreviewTipe) pPreviewTipe.hidden = tipe !== 'penting';
			if (pPreviewWrap) pPreviewWrap.hidden = !aktif;
			if (pPreviewEmpty) pPreviewEmpty.hidden = aktif;
			if (pPreviewNote) pPreviewNote.textContent = catatanPengumuman(aktif, mulai, sampai);
		};

		pengumumanForm.addEventListener('input', updatePengumumanPreview);
		pengumumanForm.addEventListener('change', updatePengumumanPreview);
		updatePengumumanPreview();
	}

	// ------------------------------------------------------------------
	// Unsaved-changes bar
	// ------------------------------------------------------------------
	var unsavedForms = Array.prototype.slice.call(document.querySelectorAll('form[data-unsaved-form]'));
	var allowUnload = false;

	function serializeForm(form) {
		var data = new FormData(form);
		var parts = [];
		data.forEach(function (value, key) {
			parts.push(key + '=' + value);
		});
		return parts.join('&');
	}

	unsavedForms.forEach(function (form) {
		var id = form.getAttribute('data-unsaved-form');
		var bar = document.querySelector('[data-unsaved-bar="' + id + '"]');
		var initial = serializeForm(form);
		var dirty = false;

		function checkDirty() {
			dirty = serializeForm(form) !== initial;
			if (bar) bar.hidden = !dirty;
			return dirty;
		}

		form.__isDirty = function () {
			return dirty;
		};

		form.addEventListener('input', checkDirty);
		form.addEventListener('change', checkDirty);

		if (bar) {
			var cancel = bar.querySelector('[data-unsaved-cancel]');
			if (cancel) {
				cancel.addEventListener('click', function () {
					form.reset();
					form.querySelectorAll('.switch-input').forEach(syncSwitch);
					if (typeof updatePreview === 'function') {
						updatePreview();
					}
					if (typeof updatePengumumanPreview === 'function') {
						updatePengumumanPreview();
					}
					checkDirty();
					var first = form.querySelector('input, select, textarea');
					if (first) first.focus();
				});
			}
		}

		checkDirty();
	});

	function hasUnsavedChanges() {
		return unsavedForms.some(function (form) {
			return form.__isDirty && form.__isDirty();
		});
	}

	window.addEventListener('beforeunload', function (event) {
		if (!allowUnload && hasUnsavedChanges()) {
			event.preventDefault();
			event.returnValue = 'Ada perubahan yang belum disimpan.';
			return event.returnValue;
		}
	});

	document.addEventListener('click', function (event) {
		var link = event.target.closest ? event.target.closest('a[href]') : null;
		if (!link || allowUnload || !hasUnsavedChanges()) return;
		var href = link.getAttribute('href');
		if (!href || href.charAt(0) === '#' || link.target === '_blank') return;
		if (!window.confirm('Ada perubahan yang belum disimpan.')) {
			event.preventDefault();
		}
	});

	// ------------------------------------------------------------------
	// Generic confirmation dialog
	// ------------------------------------------------------------------
	var dialog = document.getElementById('confirm-dialog');
	var pendingForm = null;

	function openConfirm(form) {
		var message = form.getAttribute('data-confirm') || 'Lanjutkan aksi ini?';
		var title = form.getAttribute('data-confirm-title') || 'Konfirmasi';
		var ok = form.getAttribute('data-confirm-ok') || 'Ya, lanjutkan';
		var titleEl = document.getElementById('confirm-title');
		var messageEl = document.getElementById('confirm-message');
		var okEl = document.getElementById('confirm-ok');
		if (!dialog || typeof dialog.showModal !== 'function') {
			if (window.confirm(message)) {
				form.dataset.confirmed = '1';
				form.requestSubmit ? form.requestSubmit() : form.submit();
			}
			return;
		}
		if (titleEl) titleEl.textContent = title;
		if (messageEl) messageEl.textContent = message;
		if (okEl) okEl.textContent = ok;
		pendingForm = form;
		dialog.returnValue = '';
		dialog.showModal();
	}

	if (dialog) {
		dialog.addEventListener('close', function () {
			if (!pendingForm) return;
			var form = pendingForm;
			pendingForm = null;
			if (dialog.returnValue === 'confirm') {
				form.dataset.confirmed = '1';
				if (form.requestSubmit) {
					form.requestSubmit();
				} else {
					form.submit();
				}
			}
		});
	}

	// ------------------------------------------------------------------
	// Impact dialog (danger/primary action with impact list and reason)
	// ------------------------------------------------------------------
	var impactDialog = document.getElementById('impact-dialog');
	var impactForm = document.getElementById('impact-form');
	var impactTitle = document.getElementById('impact-title');
	var impactMessage = document.getElementById('impact-message');
	var impactList = document.getElementById('impact-list');
	var impactOk = document.getElementById('impact-ok');
	var impactReasonWrap = document.getElementById('impact-reason-wrap');
	var impactReason = document.getElementById('impact-reason');
	var impactReasonError = document.getElementById('impact-reason-error');
	var impactPending = null;
	var impactNeedsReason = false;

	function openImpact(options) {
		if (!impactDialog || typeof impactDialog.showModal !== 'function') {
			if (options.requiresReason) {
				var alasan = window.prompt(options.message + '\n\nAlasan (minimal 10 karakter):', '');
				if (alasan !== null && alasan.trim().length >= 10) {
					options.onConfirm(alasan.trim());
				}
				return;
			}
			if (window.confirm(options.message)) {
				options.onConfirm('');
			}
			return;
		}

		impactTitle.textContent = options.title || 'Konfirmasi';
		impactMessage.textContent = options.message || '';
		impactList.innerHTML = '';
		(options.points || []).forEach(function (poin) {
			var li = document.createElement('li');
			li.textContent = poin;
			impactList.appendChild(li);
		});
		impactList.hidden = !(options.points && options.points.length);
		impactOk.textContent = options.okLabel || 'Lanjutkan';
		impactOk.className = 'btn ' + (options.danger ? 'btn-danger' : 'btn-primary');

		impactNeedsReason = !!options.requiresReason;
		if (impactReasonWrap) impactReasonWrap.hidden = !impactNeedsReason;
		if (impactReason) {
			impactReason.value = '';
			impactReason.removeAttribute('aria-invalid');
		}
		if (impactReasonError) {
			impactReasonError.textContent = '';
			impactReasonError.hidden = true;
		}
		impactPending = options.onConfirm;
		impactDialog.returnValue = '';
		impactDialog.showModal();
		if (impactNeedsReason && impactReason) {
			impactReason.focus();
		}
	}

	if (impactForm) {
		impactForm.addEventListener('submit', function (event) {
			var submitter = event.submitter;
			var value = submitter ? submitter.value : 'cancel';
			if (value !== 'confirm' || !impactNeedsReason) return;
			var reason = impactReason ? impactReason.value.trim() : '';
			if (reason.length < 10) {
				event.preventDefault();
				if (impactReason) {
					impactReason.setAttribute('aria-invalid', 'true');
					impactReason.focus();
				}
				if (impactReasonError) {
					impactReasonError.textContent = 'Alasan buka kembali minimal 10 karakter.';
					impactReasonError.hidden = false;
				}
			}
		});
	}

	if (impactDialog) {
		impactDialog.addEventListener('close', function () {
			if (!impactPending) return;
			var callback = impactPending;
			impactPending = null;
			if (impactDialog.returnValue === 'confirm') {
				callback(impactReason ? impactReason.value.trim() : '');
			}
		});
	}

	// ------------------------------------------------------------------
	// Form submission: impact dialog, confirm dialog, loading state
	// ------------------------------------------------------------------
	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (!(form instanceof HTMLFormElement)) return;

		// Form with impact metadata (tutup periode / buka kembali).
		if (form.hasAttribute('data-impact-trigger') && form.dataset.impactDone !== '1') {
			event.preventDefault();
			var points = [];
			try {
				points = JSON.parse(form.getAttribute('data-impact-points') || '[]');
			} catch (err) {
				points = [];
			}
			var trigger = form.getAttribute('data-impact-trigger');
			openImpact({
				title: form.getAttribute('data-impact-title') || 'Konfirmasi',
				message: form.getAttribute('data-impact-message') || '',
				points: points,
				okLabel: form.getAttribute('data-impact-ok') || 'Lanjutkan',
				danger: form.getAttribute('data-impact-danger') === 'true',
				requiresReason: form.getAttribute('data-impact-reason') === 'true',
				onConfirm: function (reason) {
					if (trigger === 'buka-kembali') {
						var alasan = form.querySelector('input[name="alasan"]');
						if (alasan) alasan.value = reason;
					}
					form.dataset.impactDone = '1';
					if (form.requestSubmit) {
						form.requestSubmit();
					} else {
						form.submit();
					}
				}
			});
			return;
		}
		delete form.dataset.impactDone;

		// Deadline change warning on the period settings form.
		if (form.getAttribute('data-deadline-form') === 'true' && form.dataset.deadlineConfirmed !== '1') {
			var input = form.querySelector('#tenggat_input_hari');
			var oldValue = form.getAttribute('data-deadline-old');
			if (input && oldValue !== null && input.value !== '' && input.value !== oldValue) {
				event.preventDefault();
				openImpact({
					title: 'Ubah tenggat input',
					message: 'Tenggat diubah dari ' + oldValue + ' menjadi ' + input.value + ' hari.',
					points: ['Berlaku untuk periode yang belum ditutup.'],
					okLabel: 'Simpan perubahan',
					danger: false,
					requiresReason: false,
					onConfirm: function () {
						form.dataset.deadlineConfirmed = '1';
						allowUnload = true;
						if (form.requestSubmit) {
							form.requestSubmit();
						} else {
							form.submit();
						}
					}
				});
				return;
			}
		}
		delete form.dataset.deadlineConfirmed;

		// Minimal team member threshold warning on the display & privacy form.
		if (form.getAttribute('data-min-anggota-form') === 'true' && form.dataset.minAnggotaConfirmed !== '1') {
			var minInput = form.querySelector('#min_anggota_regu_tampil');
			var oldMinRaw = form.getAttribute('data-min-anggota-old');
			if (minInput && oldMinRaw !== null && minInput.value !== '') {
				var newMin = parseInt(minInput.value, 10);
				var oldMin = parseInt(oldMinRaw, 10);
				if (!isNaN(newMin) && !isNaN(oldMin) && newMin !== oldMin && newMin >= 3 && newMin <= 10) {
					var reguList = [];
					try {
						reguList = JSON.parse(form.getAttribute('data-min-anggota-regus') || '[]');
					} catch (err) {
						reguList = [];
					}
					var minPoints = [];
					reguList.forEach(function (regu) {
						var jumlah = parseInt(regu.jumlah, 10) || 0;
						if (jumlah < newMin) {
							minPoints.push(regu.nama + ' (' + jumlah + ' anggota) akan ikut disembunyikan dari rata-rata regu.');
						}
					});
					if (!minPoints.length) {
						minPoints.push('Tidak ada regu aktif dengan anggota di bawah ' + newMin + ' orang saat ini.');
					}
					event.preventDefault();
					openImpact({
						title: 'Ubah minimal anggota regu',
						message: 'Minimal anggota untuk rata-rata regu diubah dari ' + oldMin + ' menjadi ' + newMin + ' anggota.',
						points: minPoints,
						okLabel: 'Simpan perubahan',
						danger: false,
						requiresReason: false,
						onConfirm: function () {
							form.dataset.minAnggotaConfirmed = '1';
							allowUnload = true;
							if (form.requestSubmit) {
								form.requestSubmit();
							} else {
								form.submit();
							}
						}
					});
					return;
				}
			}
		}
		delete form.dataset.minAnggotaConfirmed;

		if (form.getAttribute('data-confirm') && form.dataset.confirmed !== '1') {
			event.preventDefault();
			openConfirm(form);
			return;
		}
		delete form.dataset.confirmed;

		if (form.hasAttribute('data-unsaved-form')) {
			allowUnload = true;
		}

		if (form.getAttribute('data-loading') !== 'true') return;
		var button = event.submitter || form.querySelector('button[type="submit"]');
		if (!button || button.classList.contains('is-loading')) return;
		window.setTimeout(function () {
			if (!button.dataset.original) button.dataset.original = button.innerHTML;
			button.classList.add('is-loading');
			button.innerHTML = '<span class="spinner" aria-hidden="true"></span><span>Menyimpan&hellip;</span>';
		}, 20);
	});
})();
