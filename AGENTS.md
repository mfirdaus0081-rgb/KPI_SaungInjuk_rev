# AGENTS.md

## Project
- KPI Saung Injuk (Revisi 2): CodeIgniter 3.1.13 app for monthly employee KPI scoring at Rumah Makan Saung Injuk.
- 30 employees in 8 jabatan, 4 roles: `admin`, `kepala_cabang` (SI-030), `karyawan` (SI-001..SI-029), `pemilik`.
- `system/` is the vendored framework; keep it read-only. Application code lives in `application/`.
- `composer.json` belongs to the upstream CodeIgniter framework and is not an app dependency manifest. There are no app Composer packages. Frontend uses only pinned Tailwind CDN and Chart.js CDN.
- Work tracker and verification notes are in `TASKS.md`. KPI reference data is in `realisasi-contoh.md`. UI/behavior reference is `design-system.md` v0.5 (renamed from `design-system (2).md`).
- Incremental v0.5 work is tracked in `TASKS.md` under "Rencana v0.5 — Pengaturan Umum Admin". Baseline worktree from the previous revision is preserved.

## Local setup
- Database: `kpi_saunginjuk_rev` (separate from the old `kpi_saunginjuk` database).
- Import schema/seed with `mysql -u root < database.sql` (Laragon MySQL path in this environment is `C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe`). The script is re-runnable; it drops tables in FK-safe order first. Never run it over a live database that has data to preserve.
- Incremental migration for the v0.5 admin settings: `mysql -u root kpi_saunginjuk_rev < database/migrations/002_pengaturan_admin.sql`. It is additive and does not delete existing data; run it once on an existing baseline database.
- Old database backup: `C:\laragon\www\KPI_SaungInjuk_backup_2026-12-15.sql`. Do not modify or re-import the old `kpi_saunginjuk` database for this project.
- Initial temporary password for all seeded accounts is stored outside the repo at `C:\laragon\www\KPI_SaungInjuk_rev.credentials.txt`. Never commit it or copy it into documentation.
- All seeded accounts have `wajib_ganti_password = 1`; the first login must change the password.
- PHP 8.1.10 is the locally tested binary. The code targets PHP 8.2+; CodeIgniter 3.1.13 includes `#[\AllowDynamicProperties]` support. Final testing without a local 8.2 binary is a known limitation.
- Laragon/Apache: root `.htaccess` rewrites to `index.php/$1`; `index_page` is empty. Built-in server testing used `php -S 127.0.0.1:8091` and also works with the rewrite routes.
- `base_url` is built from the current request host/script path for local portability. For production, set a fixed URL and HTTPS; do not rely on the dynamic Host header.
- DB credentials default to Laragon root/empty and can be overridden with `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE`. Set `CI_ENCRYPTION_KEY` in production instead of using the starter fallback.
- Sessions use the CI3 files driver at `application/cache/sessions/`; the directory must exist and be writable. `.gitignore` keeps its `index.html` placeholder while ignoring session files.
- `ENVIRONMENT` defaults to `development` and can be set with `CI_ENV`. Timezone is fixed to `Asia/Jakarta` in `index.php`.

## KPI rules (single source of truth)
- `application/libraries/Kpi_calc.php` is the only KPI calculation implementation. Controllers/models fetch raw rows; views only format results.
- Bobot is stored as a percentage (total 100 per jabatan) and applied as `bobot / 100 * skor`. `Kpi_calc::hitungSemua()` validates total weight and positive targets for `turun` indicators before calculating.
- Capaian: `naik` = realisasi / target * 100; `turun` = (2 * target - realisasi) / target * 100, clamped to 0. No rounding before score thresholds.
- Score: >=100 => 5; >=90 => 4; >=80 => 3; >=70 => 2; otherwise 1.
- Final value = sum of weighted scores. It is rounded only to 2 decimals with `PHP_ROUND_HALF_UP` before category. Scale 100 = raw final value / 5 * 100.
- Category uses the rounded final value: >=4.50 Sangat Baik; >=3.75 Baik; >=3.00 Cukup; >=2.00 Kurang; otherwise Sangat Kurang.
- If any input KPI has no data in the period, the employee is incomplete: final value/category are `NULL` and the UI shows `Belum lengkap (x dari y KPI)`. Incomplete employees are excluded from regu, jabatan, cabang averages, and K4.
- Regu average includes its ketua and only active members. KC and admin are never in a regu; the library also guards against a KC row having a regu_id. Employees see a regu average only when the regu has at least `min_anggota_regu_tampil` active members (default 3, lower bound 3 locked in code).
- K4 Kepala Cabang is automatic: average scale-100 values of complete non-KC employees, computed before the KC. It is injected into the KC's K4 indicator; the KC is calculated last.
- Verification with the seed: all 30 individual final values/categories match `realisasi-contoh.md`; K4 exact average is 77.5517 (display 77.55; the doc's 77.6 is a rounded comparison); regu averages 3.81 / 4.07 / 3.95 / 3.40; cabang 3.89; 22 Baik + 8 Cukup.

## Realisasi rules
- One row per employee + indicator + date in `kpi_realisasi`, with numerator/denominator and audit `diubah_oleh`/`diubah_pada`.
- Date `YYYY-MM-01` means monthly summary; any other date means a daily entry. A month may use only one mode per employee-indicator: monthly summary OR daily entries, never both.
- `langsung` is a monthly value and is accepted only on date 1; it uses one entry per month. `persen` = sum(numerator)/sum(denominator)*100, `jumlah` = sum(numerator), `rata_rata` = sum(numerator)/sum(denominator).
- Denominator must be > 0 for `persen`/`rata_rata`; numerator/denominator must be finite non-negative values with a practical upper bound of 1,000,000. A numerator may exceed the denominator for `persen` (over-achievement is allowed).
- Missing input is different from zero. Zero is stored and scored; empty is incomplete.
- Changing the KC's realisasi in a period that is already approved deletes that approval, logs the reset, and requires re-approval. Saving identical values does not reset approval.
- A closed period (`periode.status = 'ditutup'`) rejects realisasi saves server-side, including from Kepala Cabang. Corrections require admin to reopen the period with a reason of at least 10 characters (A11), then the period is closed again.
- Daily views are cumulative from the start of the month to the selected date and are labelled `Sementara`, with the early-month caveat for complaint/cash-difference KPIs.

## Authorization and data rules (target v0.5)
- All role/ownership checks are server-side in `application/core/MY_Controller.php` and controller methods. Do not rely on hidden menus. Access denied shows a simple 403 page with a back-to-dashboard button.
- Admin can view dashboard, rekap, and detail penilaian read-only ("Mode baca" badge; no write buttons/forms/feedback replies). Admin manages general settings (`Pengaturan`), organization (employees/teams), accounts & security, and log. Admin must not access input realisasi, feedback, or pengesahan; direct URL gives 403.
- Kepala Cabang cannot access Pengaturan umum and receives the deadline reminder on the dashboard. Pemilik can access Keamanan (`pengaturan/keamanan`) to manage admin accounts. Karyawan sees only their own score, feedback, and change-password page.
- Admin settings navigation: one admin menu "Pengaturan" opens a hub with 7 link cards; each section uses breadcrumb "Pengaturan / …" with no tabs. Pemilik gets a direct "Keamanan" menu item to `pengaturan/keamanan`.
- Employee deletion is soft via `karyawan.dihapus_pada`; NIK stays unique and never reused. The Hapus action is only shown/allowed when the employee has no realisasi, feedback, or pengesahan history. `nik_arsip` is legacy and not used for the new soft-delete flow.
- Only one active Kepala Cabang is allowed; server-side checks cover both adding and reactivating a KC.
- Organization transfers (jabatan/regu) are stored in `riwayat_penugasan` with `berlaku_mulai` = next period (A13). Current `karyawan.jabatan_id`/`regu_id` is the present assignment; per-period history is resolved in model/controller before passing data to `Kpi_calc`. Seed history uses `2026-11` so seed scores stay unchanged.
- Ketua regu is determined by jabatan (`Ketua Regu Dapur`, `Ketua Regu Waiters`), not a separate picker. Regu Kebersihan dan Operasional and Regu Kasir have no ketua.
- Karyawan can see only their own detail and their regu average under the dynamic minimum active-member rule; they never see jabatan averages or other employees' values.
- Feedback is insert-only: KC creates `catatan`, the target employee creates `tanggapan`; there is no edit/delete endpoint.
- Pengesahan is per period + KC, owned by Pemilik, and records approver/time. It requires a complete KC score.
- Login: 5 failed attempts locks the username for 15 minutes; session ID regenerates on login; logout is POST with CSRF; temporary passwords force a password change before other pages. Inactive accounts (`pengguna.aktif = 0`) are rejected in `MY_Controller` and `Auth`.
- CSRF is enabled for all forms. Password hashes use `password_hash()`/`password_verify()`; no plaintext passwords are stored in the database.

## Admin settings v0.5 decisions (asumsi, perlu konfirmasi)
- `design-system (2).md` was renamed to `design-system.md` and is v0.5; it supersedes the old v0.1 reference.
- A11 period correction: admin reopens a closed period with a reason (min 10 chars), Kepala Cabang corrects, admin closes it again; every reopen is logged.
- A12 admin accounts: only Pemilik can manage admin accounts; admin cannot deactivate Pemilik or their own account. Pemilik has access to the Keamanan page.
- A13 assignment changes apply from the next period via `riwayat_penugasan`; already-closed/old period values do not change.
- Soft delete: `karyawan.dihapus_pada` marks deletion instead of deleting rows; NIK remains unique; Hapus only allowed with no realisasi/feedback/pengesahan history.
- System-locked settings are constants in code, not rows in `pengaturan`: KPI formulas, category thresholds, indicator bobot/target (remain data in `kpi_indikator` with no edit UI/endpoint, per existing KPI source of truth), role access rules, minimum team member lower bound 3, and minimum security policy (password 8 chars, lock 15 minutes after 5 failures).
- `pengaturan` is a key-value table with keys: `nama_rumah_makan`, `nama_cabang`, `alamat`, `nomor_telepon`, `periode_default`, `tenggat_input_hari` (3), `pengingat_tenggat_aktif` (1), `skala_nilai_utama` (100), `min_anggota_regu_tampil` (3).
- `pengaturan.periode_default` stores `'otomatis'` to mean the current month (no monthly manual update needed). Seed `periode` rows only from months already present in `kpi_realisasi` (`2026-11`); a missing period row is treated as `dibuka` by controllers.
- Deadline reminder (Tahap 3): shown only to `kepala_cabang` on the dashboard for the latest period whose deadline (`end of month + tenggat_input_hari`) has passed; hidden when `pengingat_tenggat_aktif = 0`, the period is `ditutup`, or no active non-deleted employee lacks realisasi in that period. Dismiss is stored per session per period (`dashboard/tutup-pengingat`, POST, KC only) so it returns on the next login. "No realisasi" means an active (`aktif = 1`, `dihapus_pada IS NULL`) employee without any `kpi_realisasi` row in that month.
- Closed-period UI: `views/realisasi/form.php` shows a closed alert + "Ditutup" badge and hides the save form while still listing saved entries; `Realisasi::simpan()` rejects the POST server-side without writing data or log. The period list merges `periode` rows, realisasi months, and the current month, showing entry count and active employees without realisasi.
- Change logs: profile field changes log `pengaturan_ubah` with `nilai_lama`/`nilai_baru` per changed field; period close/reopen log `periode_tutup`/`periode_buka_kembali`; announcement changes log `pengumuman_simpan` with summarized old/new values; unchanged settings write no log. `error_403.php` uses the same `pengaturan` branding (fallback defaults) as layout/login.
- `pengguna.aktif` was added for account deactivation (needed by A12); inactive accounts are rejected at login and on existing sessions.
- `pengumuman` stores one active announcement at a time (A15). Admin-only editor at `pengaturan/pengumuman` manages one "current" row (`aktif DESC, id DESC`; insert if none, otherwise update); saving with `aktif = 1` deactivates any other active row in the same transaction. No list/history/delete UI. Scheduled display uses inclusive `tampil_mulai`/`tampil_sampai` (`NULL` = no end); announcement alerts render via the shared `pratinjau_pengumuman` partial above dashboards for all roles. Saving while an active row exists uses the existing impact dialog with "Pengumuman saat ini akan diganti.".
- Profile defaults seeded to existing app identity: `Rumah Makan Saung Injuk`, cabang `Bojongsari`, alamat `Bojongsari, Cijeruk`, empty phone.

## Gotchas
- Root `.htaccess` denies dotfiles and `.sql`, `.md`, `.json`, `.yml`, `.log`, etc. over HTTP; `application/` and `system/` deny direct access. Docs/dumps cannot be fetched from the web root.
- `.editorconfig` requires tabs, LF, and a final newline in PHP files (not PSR-2 spaces).
- The dashboard/rekap default is the current month (`2026-12` at seed time). Historical seed verification uses period `2026-11`; use the period filter to see it.
- The app has no automated tests by requirement. Manual verification is documented in `TASKS.md`; do not add PHPUnit/Cypress/etc. without being asked.
- Tailwind and Chart.js are CDN-hosted, so charts/styles need network access. Both CDN URLs are version-pinned.
- UI components live in `assets/css/app.css` and behavior in `assets/js/app.js`; shared markup is in `application/views/partials/`. Use `badge_kategori()`, `badge_status()`, `stat_card()`, and `chart_card()` instead of adding one-off Tailwind component styles.
- After running destructive/manual tests, re-import `database.sql` to restore the clean seed state and initial temporary password hash.
