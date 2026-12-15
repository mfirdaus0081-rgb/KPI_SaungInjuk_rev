# AGENTS.md

## Project
- KPI Saung Injuk (Revisi 2): CodeIgniter 3.1.13 app for monthly employee KPI scoring at Rumah Makan Saung Injuk.
- 30 employees in 8 jabatan, 4 roles: `admin`, `kepala_cabang` (SI-030), `karyawan` (SI-001..SI-029), `pemilik`.
- `system/` is the vendored framework; keep it read-only. Application code lives in `application/`.
- `composer.json` belongs to the upstream CodeIgniter framework and is not an app dependency manifest. There are no app Composer packages. Frontend uses only pinned Tailwind CDN and Chart.js CDN.
- Work tracker and verification notes are in `TASKS.md`. KPI reference data is in `realisasi-contoh.md`.

## Local setup
- Database: `kpi_saunginjuk_rev` (separate from the old `kpi_saunginjuk` database).
- Import schema/seed with `mysql -u root < database.sql` (Laragon MySQL path in this environment is `C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe`). The script is re-runnable; it drops tables in FK-safe order first.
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
- Regu average includes its ketua and only active members. KC and admin are never in a regu; the library also guards against a KC row having a regu_id. Employees see a regu average only when the regu has at least 3 active members.
- K4 Kepala Cabang is automatic: average scale-100 values of complete non-KC employees, computed before the KC. It is injected into the KC's K4 indicator; the KC is calculated last.
- Verification with the seed: all 30 individual final values/categories match `realisasi-contoh.md`; K4 exact average is 77.5517 (display 77.55; the doc's 77.6 is a rounded comparison); regu averages 3.81 / 4.07 / 3.95 / 3.40; cabang 3.89; 22 Baik + 8 Cukup.

## Realisasi rules
- One row per employee + indicator + date in `kpi_realisasi`, with numerator/denominator and audit `diubah_oleh`/`diubah_pada`.
- Date `YYYY-MM-01` means monthly summary; any other date means a daily entry. A month may use only one mode per employee-indicator: monthly summary OR daily entries, never both.
- `langsung` is a monthly value and is accepted only on date 1; it uses one entry per month. `persen` = sum(numerator)/sum(denominator)*100, `jumlah` = sum(numerator), `rata_rata` = sum(numerator)/sum(denominator).
- Denominator must be > 0 for `persen`/`rata_rata`; numerator/denominator must be finite non-negative values with a practical upper bound of 1,000,000. A numerator may exceed the denominator for `persen` (over-achievement is allowed).
- Missing input is different from zero. Zero is stored and scored; empty is incomplete.
- Changing the KC's realisasi in a period that is already approved deletes that approval, logs the reset, and requires re-approval. Saving identical values does not reset approval.
- Daily views are cumulative from the start of the month to the selected date and are labelled `Sementara`, with the early-month caveat for complaint/cash-difference KPIs.

## Authorization and data rules
- All role/ownership checks are server-side in `application/core/MY_Controller.php` and controller methods. Do not rely on hidden menus.
- Admin can view/manage employees only. Admin must not see realisasi, scores, feedback, pengesahan, or KPI dashboards.
- Admin can add employees, edit nama/regu/aktif, reset passwords, nonaktifkan, and permanently delete only employees without realisasi/feedback/pengesahan history. Jabatan is fixed after creation.
- Only one active Kepala Cabang is allowed; server-side checks cover both adding and reactivating a KC.
- NIK is unique and never reused. Permanent delete archives the NIK in `nik_arsip`, and new/edited employees are checked against both `karyawan` and `nik_arsip`.
- Karyawan can see only their own detail and their regu average under the >=3 active-member rule; they never see jabatan averages or other employees' values.
- Feedback is insert-only: KC creates `catatan`, the target employee creates `tanggapan`; there is no edit/delete endpoint.
- Pengesahan is per period + KC, owned by Pemilik, and records approver/time. It requires a complete KC score.
- Login: 5 failed attempts locks the username for 15 minutes; session ID regenerates on login; logout is POST with CSRF; temporary passwords force a password change before other pages.
- CSRF is enabled for all forms. Password hashes use `password_hash()`/`password_verify()`; no plaintext passwords are stored in the database.

## Gotchas
- Root `.htaccess` denies dotfiles and `.sql`, `.md`, `.json`, `.yml`, `.log`, etc. over HTTP; `application/` and `system/` deny direct access. Docs/dumps cannot be fetched from the web root.
- `.editorconfig` requires tabs, LF, and a final newline in PHP files (not PSR-2 spaces).
- The dashboard/rekap default is the current month (`2026-12` at seed time). Historical seed verification uses period `2026-11`; use the period filter to see it.
- The app has no automated tests by requirement. Manual verification is documented in `TASKS.md`; do not add PHPUnit/Cypress/etc. without being asked.
- Tailwind and Chart.js are CDN-hosted, so charts/styles need network access. Both CDN URLs are version-pinned.
- After running destructive/manual tests, re-import `database.sql` to restore the clean seed state and initial temporary password hash.
