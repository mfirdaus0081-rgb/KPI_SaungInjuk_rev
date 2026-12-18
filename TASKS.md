# TASKS.md — KPI Saung Injuk (Revisi 2)

Status: Baseline Revisi 2 **Tahap 0–8 selesai**; lanjutan design-system v0.5 **Tahap 0–5 selesai** (lihat bagian "Rencana v0.5 — Pengaturan Umum Admin" di bawah). Tidak ada automated test (sesuai requirement); verifikasi dilakukan manual dan dengan pengecekan library.

## Tahap 0 — Persiapan
- [x] Konfirmasi penggunaan database baru `kpi_saunginjuk_rev` agar database lama tidak tertimpa.
- [x] Backup database lama `kpi_saunginjuk` ke `C:\laragon\www\KPI_SaungInjuk_backup_2026-12-15.sql`.
- [x] Tidak menghapus/menimpa database lama; database baru dipakai untuk aplikasi revisi.
- [x] Membuat password sementara acak untuk seluruh akun seed dan menyimpannya di luar repo: `C:\laragon\www\KPI_SaungInjuk_rev.credentials.txt` (tidak dicantumkan di AGENTS.md).
- [x] Mencatat keputusan arsitektur di `AGENTS.md`.

## Tahap 1 — Skema & seed (`database.sql`)
- [x] Membuat skema snake_case: `jabatan`, `regu`, `karyawan`, `nik_arsip`, `pengguna`, `kpi_indikator`, `kpi_realisasi`, `feedback`, `pengesahan`, `login_percobaan`, `log_aktivitas`.
- [x] FK, unique constraint, index periode, dan audit `diubah_oleh`/`diubah_pada` tersedia.
- [x] Script re-runnable: `DROP TABLE IF EXISTS` dalam urutan aman FK sebelum `CREATE`.
- [x] Seed 8 jabatan, 4 regu, 30 karyawan, 39 indikator, 32 pengguna (admin, pemilik, SI-001..SI-030), dan 145 baris realisasi contoh periode 2026-11.
- [x] Semua akun seed memakai `wajib_ganti_password = 1`; password disimpan sebagai hash bcrypt.
- [x] Import ke MySQL berhasil; total bobot tiap jabatan = 100%; target indikator arah turun > 0.

## Tahap 2 — Login, rate limit, ganti password, session
- [x] Login satu kolom NIK/username; `admin` dan `pemilik` memakai username, karyawan/KC memakai NIK.
- [x] Password diverifikasi dengan `password_hash()`/`password_verify()`.
- [x] Rate limit: 5 percobaan gagal mengunci username 15 menit; pesan sisa waktu tampil server-side.
- [x] Session ID diregenerasi saat login dan saat ganti password; logout hanya POST + CSRF dan menghancurkan session.
- [x] Password sementara wajib diganti di login pertama; semua halaman lain dialihkan ke `ganti-password`.
- [x] CSRF aktif di seluruh form; cookie `httponly`; session disimpan di `application/cache/sessions/`.
- [x] Role guard server-side di `MY_Controller` dan controller; akun nonaktif langsung ditolak.
- [x] Verifikasi: login awal keempat peran diarahkan ke ganti password; 5x gagal mengunci akun; akses GET logout = 405; akses lintas peran = 403.

## Tahap 3 — Library hitung KPI
- [x] `application/libraries/Kpi_calc.php` sebagai satu-satunya sumber rumus.
- [x] Capaian naik/turun, skor threshold tanpa pembulatan, nilai akhir Σ(bobot% × skor), skala 100, kategori dari nilai final yang dibulatkan 2 desimal half-up.
- [x] Nilai tidak lengkap = `NULL` + label `Belum lengkap (x dari y KPI)`; tidak masuk rata-rata regu/jabatan/cabang/K4.
- [x] Rata-rata regu/jabatan/cabang memakai anggota lengkap; regu memasukkan ketua; KC dan admin tidak masuk regu.
- [x] K4 KC otomatis dari rata-rata skala 100 karyawan non-KC yang lengkap; KC dihitung paling akhir.
- [x] Validasi invariant master di server: total bobot per jabatan = 100% dan target arah turun > 0.
- [x] Normalisasi array input berdasarkan `karyawan.id` untuk mencegah pergeseran kunci numerik.
- [x] Verifikasi terhadap `realisasi-contoh.md`:
  - 30 dari 30 nilai akhir dan kategori karyawan cocok.
  - K4 KC rata-rata eksak 77.5517 (tampil 77.55); angka 77.6 di dokumen acuan adalah pembanding terbulat.
  - Regu Dapur 3.81; Regu Waiters 4.07; Kebersihan dan Operasional 3.95; Kasir 3.40.
  - Rata-rata cabang 3.89; 22 karyawan Baik + 8 Cukup.
  - Jumlah kegagalan pengecekan: 0.

## Tahap 4 — Input realisasi (Kepala Cabang)
- [x] Pilih karyawan + tanggal via reload GET (tanpa AJAX); satu karyawan per layar; form mobile-friendly dengan `inputmode="decimal"` dan tombol simpan besar.
- [x] Indikator otomatis (K4 KC) ditampilkan sebagai otomatis dan tidak bisa diinput manual.
- [x] Tanggal 1 = ringkasan bulanan; tanggal lain = entri harian. Satu mode per karyawan-indikator-bulan; campuran ditolak server-side.
- [x] Tipe `langsung` hanya diterima sebagai ringkasan bulanan tanggal 1.
- [x] Validasi server: angka valid, non-negatif, batas wajar, penyebut wajib > 0 untuk `persen`/`rata_rata`, pembilang `persen` boleh melebihi penyebut (capaian >100% diperbolehkan), tanggal valid dan tidak di masa depan.
- [x] Upsert memakai Query Builder dan selalu memperbarui `diubah_oleh`/`diubah_pada`; log aktivitas dicatat.
- [x] Perubahan realisasi KC pada periode yang sudah disahkan menghapus pengesahan dan menampilkan pesan wajib sahkan ulang; menyimpan nilai yang sama tidak membatalkan pengesahan.
- [x] Verifikasi: penyebut 0 ditolak; campur mode ditolak; tipe `langsung` di tanggal selain 1 ditolak; persen >100% diterima; reset pengesahan hanya saat nilai berubah; entri harian kumulatif dan label Sementara tampil.

## Tahap 5 — Dashboard & rekap
- [x] Dashboard KC/Pemilik: ringkasan cabang, K4, status pengesahan, kartu regu, grafik Chart.js per karyawan/regu/jabatan/tren cabang, filter bulan dan tanggal opsional, tabel rincian.
- [x] Dashboard Karyawan: nilai sendiri, skala 100, kategori, kelengkapan, tren 6 periode, rata-rata regu hanya jika >=3 anggota aktif; tanpa rata-rata jabatan.
- [x] Dashboard Admin: jumlah karyawan aktif/nonaktif dan jumlah aktif per jabatan saja.
- [x] Halaman Rekap Penilaian (KC/Pemilik): urut nilai tertinggi, tie-break nama A-Z, nilai tidak lengkap di bawah, filter bulan default bulan berjalan.
- [x] Chart.js dan Tailwind memakai CDN dengan versi pinned (Chart.js 4.4.7, Tailwind 3.4.16).
- [x] Verifikasi: keempat peran memuat dashboard tanpa PHP warning/error; filter periode 2026-11 menampilkan hasil seed; akses karyawan ke halaman manajemen = 403.

## Tahap 6 — Detail penilaian, feedback, pengesahan
- [x] Detail per karyawan: realisasi, capaian, skor, bobot, kontribusi, nilai akhir, kategori, label Sementara/Belum lengkap, catatan awal bulan, rata-rata regu (aturan privasi), feedback.
- [x] Karyawan hanya dapat membuka detail miliknya sendiri; KC/Pemilik dapat membuka semua; admin ditolak.
- [x] Feedback insert-only: KC membuat `catatan`; karyawan membuat `tanggapan` hanya untuk dirinya; tidak ada endpoint edit/hapus.
- [x] Pengesahan Pemilik per periode: status, pengesah, waktu, catatan; tombol hanya aktif jika nilai KC lengkap; server menolak pengesahan jika belum lengkap.
- [x] Hook pembatalan pengesahan dari Tahap 4 berjalan; pengesahan ulang berhasil.
- [x] Verifikasi: detail lengkap dan belum lengkap tampil benar; kategori kosong untuk belum lengkap; karyawan tidak bisa mengirim tanggapan ke ID lain (403); pengesahan 2026-11 berhasil, lalu ter-reset saat realisasi KC berubah, dan dapat disahkan ulang; pengesahan periode belum lengkap ditolak.

## Tahap 7 — Kelola karyawan (Admin)
- [x] Daftar karyawan aktif/nonaktif; tambah karyawan + akun login otomatis dengan password sementara acak tampil sekali.
- [x] Ubah data: nama, regu, status aktif. NIK dan jabatan tidak dapat diubah; server mengabaikan `jabatan_id` pada edit.
- [x] Cegah dua Kepala Cabang aktif, termasuk saat mengaktifkan kembali KC lama.
- [x] Regu untuk KC dipaksa kosong di server dan KC dilewati dari perhitungan regu.
- [x] Nonaktifkan (`aktif = 0`) sebagai hapus default; akun nonaktif tidak bisa login dan session aktif ditolak.
- [x] Hapus permanen hanya jika belum punya realisasi/feedback/pengesahan; akun terkait dihapus; NIK diarsipkan di `nik_arsip` dan tidak bisa dipakai ulang.
- [x] Reset password: password acak baru, tampil sekali sebagai flashdata, `wajib_ganti_password = 1`.
- [x] Verifikasi: tambah/edit/reset/nonaktif/hapus berhasil; NIK duplikat (aktif atau arsip) ditolak; hapus permanen dengan riwayat ditolak; login akun nonaktif ditolak; password sementara tampil sekali.

## Tahap 8 — Implementasi design system UI
- [x] `design-system.md` v0.1 dijadikan acuan visual; tidak mengubah aturan KPI, controller/model, atau otorisasi server-side.
- [x] Aset UI baru: `assets/css/app.css` (token warna, app shell, kartu, form, tabel, badge, chart, auth, dialog) dan `assets/js/app.js` (drawer, focus trap, user menu, dialog konfirmasi, loading state form).
- [x] App shell: sidebar tetap 256px di desktop, drawer 280px + overlay di tablet/mobile, topbar sticky, menu avatar, footer; menu per role dipertahankan.
- [x] Auth: halaman login dan ganti password memakai layout auth terpusat; ganti password tetap halaman mandiri dan menampilkan tautan kembali hanya saat tidak dipaksa.
- [x] Partial view baru di `application/views/partials/`: `stat_card`, `chart_card`, `empty_state`; helper `stat_card()`, `chart_card()`, `empty_state()`.
- [x] Helper `app_helper.php`: `badge_kategori()`, `badge_status()`, `kategori_class()`, `inisial_nama()`, `ikon_svg()` (SVG inline), `nilai_status_label()` memakai token badge baru.
- [x] Dashboard KC/Pemilik: filter periode/tanggal, 4 stat card, kartu regu, chart karyawan + donut kategori (legenda jumlah/persen), chart regu/jabatan/tren, tabel rincian dengan kartu di mobile.
- [x] Dashboard Karyawan: 4 stat card, tren 6 periode, kartu rata-rata regu, alert Sementara, empty state.
- [x] Dashboard Admin: 2 stat card dan tabel jumlah aktif per jabatan; tetap tanpa data KPI.
- [x] Rekap Penilaian: stat card, filter, tabel peringkat dengan badge kategori/status dan kartu mobile.
- [x] Detail Penilaian: ringkasan, kartu regu + pengesahan, tabel KPI responsif, feedback list dan form catatan/tanggapan, empty state.
- [x] Input Realisasi: selector karyawan/tanggal, blok KPI dengan satuan di kanan input, inputmode decimal/numeric, catatan tipe langsung, tombol simpan sticky, tabel entri tersimpan.
- [x] Kelola Karyawan: daftar dengan aksi konfirmasi (dialog kustom), form tambah/ubah, password sementara tampil sekali, empty state.
- [x] Pengesahan: status, ringkasan nilai KC, form sahkan dengan konfirmasi, tabel KPI, catatan pembatalan pengesahan.
- [x] Tailwind Play CDN tetap 3.4.16 dan Chart.js 4.4.7; Inter dari Google Fonts; tidak ada library UI tambahan.
- [x] Verifikasi UI: seluruh halaman per peran (admin, pemilik, KC, karyawan) mengembalikan 200 tanpa PHP warning/notice; admin tetap 403 ke realisasi/penilaian; feedback KC + tanggapan karyawan tersimpan; pengesahan dan pembatalan pengesahan berfungsi; form realisasi menampilkan error validasi dan mempertahankan nilai; edit karyawan berhasil; `node --check assets/js/app.js` lolos.

## Verifikasi akhir & kebersihan
- [x] Semua file PHP di `application/` lolos `php -l`.
- [x] Database diimpor ulang dari `database.sql` untuk mengembalikan seed bersih dan hash password sementara awal.
- [x] Smoke test pada database bersih: login `admin`, `pemilik`, `SI-001`, `SI-030` dengan password sementara awal berhasil dan semuanya diarahkan ke halaman ganti password.
- [x] Smoke test UI memakai database uji terpisah `kpi_saunginjuk_rev_test` (salinan `database.sql`); setelah pengujian database uji dihapus.
- [x] Bersihkan file session hasil pengujian dan hentikan server uji.
- [x] Tidak ada perubahan pada database lama `kpi_saunginjuk` dan tidak ada password sementara yang ditulis di AGENTS.md.

## Catatan / batasan
- Lingkungan lokal hanya menyediakan PHP 8.1.10; kode ditulis untuk PHP 8.2+ dan CI 3.1.13 mendukung atribut `AllowDynamicProperties`, tetapi eksekusi langsung di binary 8.2 belum diuji di mesin ini.
- Tailwind dan Chart.js membutuhkan akses internet karena CDN.
- Tidak ada automated test sesuai instruksi; pengecekan manual diulang dengan mengimpor ulang `database.sql`.
- Referensi hasil KPI ada di `realisasi-contoh.md` (root repo).

---

# Rencana v0.5 — Pengaturan Umum Admin

Sumber acuan: `design-system.md` v0.5 (sebelumnya `design-system (2).md`). Semua pekerjaan bersifat inkremental; baseline Tahap 0–8 di atas tidak ditimpa.

## Tahap 0 — Audit awal dan catatan temuan

### Temuan audit
- `design-system.md` v0.5 sudah diganti nama dari `design-system (2).md`; menggantikan acuan lama v0.1 di `TASKS.md`.
- **Database baseline sudah memiliki:** role `admin` + akun seed `admin` (hash bcrypt, `wajib_ganti_password = 1`), kolom `pengguna.wajib_ganti_password`, tabel `login_percobaan`, tabel `log_aktivitas`, audit `diubah_oleh`/`diubah_pada` dan unique `(karyawan_id, indikator_id, tanggal)` di `kpi_realisasi`, serta validasi satu mode input per bulan di controller.
- **Database baseline belum memiliki:** tabel `pengaturan`, `periode`, `pengumuman`, `riwayat_penugasan`; kolom `karyawan.dihapus_pada`, `pengguna.aktif`, `log_aktivitas.nilai_lama`/`nilai_baru`; direktori `database/migrations/`.
- **Kode baseline:** `MY_Controller` punya guard peran, tetapi halaman 403 masih `show_error()` generik; dashboard admin hanya kartu jumlah karyawan dan `Penilaian` menolak admin; `periode_default` keras di `app_helper.php`; batas regu `3` keras di `Dashboard.php` dan `Penilaian.php`; skala tampilan keras skala 5; `Karyawan.php` masih hard delete + `nik_arsip` dan jabatan tidak bisa diubah; partial UI v0.5 (button, settings-row, switch, breadcrumb, dialog berdampak, member-picker, dll.) belum ada; `assets/js/app.js` belum punya toast/switch/pratinjau/unsaved bar.
- **Perbedaan kode vs design-system v0.5 yang memengaruhi desain data:**
  1. A13 (perubahan jabatan/regu berlaku periode berikutnya) → ditangani lewat `riwayat_penugasan` yang di-resolve per periode sebelum masuk `Kpi_calc`; `karyawan` tetap menyimpan penugasan saat ini. Seed `berlaku_mulai = '2026-11'` agar 30 nilai seed tidak berubah.
  2. Soft delete → `karyawan.dihapus_pada`; query model/auth/perhitungan harus menyaring `dihapus_pada IS NULL`; `nik_arsip` menjadi legacy.
  3. Bobot/target disebut "dikunci sistem" di design-system §8.23, tetapi tetap data di `kpi_indikator` sesuai AGENTS.md; tidak ada UI/endpoint untuk mengubahnya (ditafsirkan sebagai terkunci sistem).
  4. `periode_default` disimpan sebagai `'otomatis'` (resolve ke bulan berjalan).
  5. Seed `periode` hanya dari bulan di `kpi_realisasi` (`2026-11`); periode tanpa baris diperlakukan `dibuka`.
  6. `pengguna.aktif` ditambahkan (tidak ada di daftar kolom awal, tetapi dibutuhkan A12 untuk menonaktifkan akun non-karyawan).

### Keputusan default (asumsi, perlu konfirmasi)
Tercatat di `AGENTS.md` bagian "Admin settings v0.5 decisions (asumsi, perlu konfirmasi)":
A11 alur koreksi periode tertutup; A12 hak akun admin hanya Pemilik dan admin tidak bisa menonaktifkan Pemilik/diri sendiri; A13 `riwayat_penugasan`; ketua regu mengikuti jabatan; soft delete `dihapus_pada`; pengaturan terkunci sebagai konstanta kode; `periode_default = 'otomatis'`; `pengguna.aktif`; satu pengumuman aktif; navigasi satu menu "Pengaturan" berbentuk hub 7 kartu + breadcrumb tanpa tab, menu "Keamanan" langsung untuk Pemilik; nilai default profil cabang.

### Rencana per tahap
- [x] Tahap 0: audit dan catatan temuan (`TASKS.md`, `AGENTS.md`).
- [x] Tahap 1: skema, migrasi, dan seed (`database/migrations/002_pengaturan_admin.sql`, `database.sql`).
- [x] Tahap 2: role admin, hak akses, halaman 403, dan mode baca.
- [x] Tahap 3: profil cabang, periode dan tenggat, pengingat KC.
- [x] Tahap 4: pengumuman dan tampilan di dashboard.
- [x] Tahap 5: tampilan dan privasi (skala nilai utama, batas minimal regu dinamis).
- [ ] Tahap 6: organisasi (karyawan dan regu) dan `riwayat_penugasan`.
- [ ] Tahap 7: akun dan keamanan, lalu log.
- [ ] Tahap 8: cek konsistensi dengan `design-system.md`, perbarui AGENTS.md/TASKS.md.

## Tahap 1 — Skema, migrasi, dan seed

- [x] Menambahkan migrasi aditif `database/migrations/002_pengaturan_admin.sql` (tanpa `DROP`/`TRUNCATE`/`DELETE` data).
- [x] Kolom tambahan: `karyawan.dihapus_pada`, `pengguna.aktif`, `log_aktivitas.nilai_lama` + `nilai_baru`.
- [x] Tabel baru: `pengaturan` (kunci unik), `periode` (bulan unik), `pengumuman`, `riwayat_penugasan`; FK ke `pengguna`/`karyawan`/`jabatan`/`regu`.
- [x] Seed `pengaturan`: 9 kunci awal (`nama_rumah_makan`, `nama_cabang`, `alamat`, `nomor_telepon`, `periode_default = otomatis`, `tenggat_input_hari = 3`, `pengingat_tenggat_aktif = 1`, `skala_nilai_utama = 100`, `min_anggota_regu_tampil = 3`).
- [x] Seed `periode` dari bulan data realisasi (`2026-11`, status `dibuka`).
- [x] Seed `riwayat_penugasan` dari 30 karyawan dengan `berlaku_mulai = '2026-11'`.
- [x] `database.sql` diperbarui agar impor dari nol menghasilkan skema + seed yang sama dan tetap re-runnable (drop urutan aman FK).
- [x] Akun `admin` sudah ada di seed baseline dengan role `admin`, hash bcrypt, dan `wajib_ganti_password = 1`; tidak ada password plaintext yang ditulis di repo/dokumen.
- [x] Migrasi diterapkan ke database lokal `kpi_saunginjuk_rev` yang sudah berisi data tanpa menghapus data.
- [x] Verifikasi database existing: jumlah karyawan (30), realisasi (145), pengguna (32), pengesahan, log, dan data lain tidak berubah; seed `pengaturan` 9 baris, `periode` 1 baris, `riwayat_penugasan` 30 baris; `pengguna.aktif = 1` untuk semua akun existing.
- [x] Verifikasi impor dari nol: `database.sql` diimpor ke database uji terpisah, seluruh tabel/kolom/seed baru lengkap, lalu database uji dihapus.

### Checklist uji manual Tahap 1 (browser/phpMyAdmin)
1. Buka phpMyAdmin database `kpi_saunginjuk_rev`, pastikan tabel `pengaturan`, `periode`, `pengumuman`, `riwayat_penugasan` muncul di samping tabel lama.
2. Cek `karyawan` punya kolom `dihapus_pada` (semua `NULL`), `pengguna` punya kolom `aktif` (semua `1`), `log_aktivitas` punya `nilai_lama` dan `nilai_baru`.
3. Cek `SELECT * FROM pengaturan;` berisi 9 kunci dengan nilai awal (tenggat 3, pengingat 1, skala 100, minimal regu 3, periode default `otomatis`).
4. Cek `SELECT * FROM periode;` berisi `2026-11` status `dibuka`.
5. Cek `SELECT COUNT(*) FROM riwayat_penugasan;` = 30 dan semuanya `berlaku_mulai = '2026-11'`.
6. Buka aplikasi di browser, login dengan akun yang sudah ada, pastikan dashboard/rekap/detail periode `2026-11` masih menampilkan nilai yang sama seperti sebelumnya (belum ada perubahan perilaku UI di Tahap 1).
7. Untuk menguji dari nol tanpa merusak data lokal: impor `database.sql` ke database kosong lain (ganti nama database di salinan file), lalu ulangi poin 1–5.

## Tahap 2 — Role admin, hak akses, halaman 403, dan mode baca

- [x] Halaman 403 kustom (`application/views/errors/html/error_403.php` lewat cabang status 403 di `error_general.php`) berisi judul "Akses ditolak", pesan, dan tombol "Kembali ke dashboard"; status HTTP tetap 403.
- [x] Badge "Mode baca" outline netral dengan ikon mata (`badge_mode_baca()` + `ikon_svg('eye')`, kelas `.badge-mode-baca`) hanya dirender untuk role admin di header dashboard, rekap, dan detail penilaian.
- [x] Admin kini melihat Dashboard KPI yang sama dengan Kepala Cabang/Pemilik (read-only) dan mendapat menu "Rekap Penilaian"; view `dashboard/admin.php` dan cabang dashboard admin lama dihapus.
- [x] Admin dapat membuka `penilaian` (rekap) dan `penilaian/detail/{id}` untuk semua karyawan; badge Mode baca tampil, angka/badge/status/feedback tetap tampil.
- [x] Form/aksi tulis tidak dirender untuk admin di detail: catatan Kepala Cabang, tanggapan karyawan, dan footer area balas feedback tidak ditampilkan; daftar feedback tetap hanya baca.
- [x] Akses tulis tetap ditolak server-side: admin ke `realisasi`, `pengesahan`, dan `penilaian/feedback` (GET maupun POST) mendapat 403; role guard `feedback` dicek sebelum cek metode sehingga URL langsung admin = 403.
- [x] Matriks akses dipertahankan: Pemilik `pengesahan` 200 tetapi `realisasi`/`karyawan` 403; Kepala Cabang `realisasi` 200 tetapi `pengesahan`/`karyawan` 403; Karyawan hanya detail miliknya (detail karyawan lain 403) dan tidak bisa membuka rekap/manajemen.
- [x] Akun nonaktif (`pengguna.aktif = 0`) ditolak di `Auth::login` dan sesi aktif ditolak di `MY_Controller` (diarahkan kembali ke login).
- [x] Verifikasi: lint seluruh 61 file PHP `application/` lolos; uji browser/curl memakai database uji terpisah `kpi_saunginjuk_rev_stage2_test` (lalu dihapus) dan server uji dihentikan; dashboard admin periode 2026-11 menampilkan data seed (rata-rata cabang 3,89; regu 3,81/4,07/3,95/3,40), semua halaman per peran 200 tanpa PHP warning; halaman 403 kustom menampilkan tombol kembali dashboard; file session uji dibersihkan.

### Checklist uji manual Tahap 2 (browser)
1. Login sebagai `admin` (setelah ganti password sementara), buka Dashboard: tampil Dashboard KPI lengkap dengan badge "Mode baca" di samping judul; menu samping menampilkan Dashboard, Rekap Penilaian, dan Kelola Karyawan.
2. Buka Rekap Penilaian dan Detail salah satu karyawan sebagai admin: badge "Mode baca" tampil, tidak ada form catatan/tanggapan maupun tombol simpan/sahkan.
3. Sebagai admin, buka langsung `/realisasi`, `/pengesahan`, dan `/penilaian/feedback/1`: tampil halaman "Akses ditolak" 403 dengan tombol "Kembali ke dashboard".
4. Login sebagai Kepala Cabang: tidak ada badge "Mode baca"; `/realisasi` bisa dibuka; `/pengesahan` dan `/karyawan` menghasilkan 403 kustom.
5. Login sebagai Pemilik: `/pengesahan` bisa dibuka; `/realisasi` dan `/karyawan` menghasilkan 403 kustom.
6. Login sebagai Karyawan: detail milik sendiri bisa dibuka; detail karyawan lain, rekap, realisasi, pengesahan, dan kelola karyawan menghasilkan 403 kustom.
7. (Opsional di DB uji) Set `pengguna.aktif = 0` untuk satu akun, lalu coba login atau buka halaman dengan sesi akun tersebut: ditolak dan diarahkan ke login dengan pesan akun dinonaktifkan.

## Tahap 3 — Profil Cabang, Periode & Tenggat, Pengingat KC

- [x] Route & controller `Pengaturan` khusus admin (`require_role('admin')`): `pengaturan` menjadi hub 7 kartu (2 aktif: Profil cabang, Periode & tenggat; 5 kartu placeholder "Segera hadir"); setiap bagian memakai breadcrumb "Pengaturan / …" tanpa tab.
- [x] Profil cabang (`pengaturan/profil-cabang`): input nama rumah makan (wajib, 3–100), nama cabang (wajib, maks 60), alamat (opsional, maks 200), nomor telepon (opsional, maks 30, hanya angka/spasi/`+`/`-`/`()`), baris zona waktu terkunci "WIB (dikunci sistem)", kartu pratinjau judul live, tombol "Simpan perubahan", unsaved bar; validasi server-side; simpan hanya field yang berubah; toast "Profil cabang disimpan." / "Tidak ada perubahan untuk disimpan."
- [x] Branding dari `pengaturan` (`nama_rumah_makan`, `nama_cabang`, `alamat`, `nomor_telepon`) dipakai di sidebar, top bar, footer, halaman login, ganti password, dan halaman 403 dengan fallback default.
- [x] Periode & tenggat (`pengaturan/periode`): select `periode_default` (`otomatis` atau bulan valid), input `tenggat_input_hari` (1–15), switch `pengingat_tenggat_aktif`; validasi server-side; dialog dampak saat tenggat berubah ("Tenggat diubah dari X menjadi Y hari. Berlaku untuk periode yang belum ditutup."); toast "Periode dan tenggat disimpan."; tidak ada log bila nilai tidak berubah.
- [x] Daftar periode urut terbaru (gabungan baris `periode`, bulan data realisasi, dan bulan berjalan): bulan, status, ditutup oleh/pada, aksi; menampilkan jumlah entri realisasi dan jumlah karyawan aktif (`aktif = 1`, `dihapus_pada IS NULL`) yang belum punya baris `kpi_realisasi` pada bulan itu; tabel di desktop, kartu di mobile.
- [x] Tutup periode: POST admin, dialog dampak berisi poin jumlah entri & jumlah karyawan tanpa realisasi, tombol danger; tolak periode tidak valid dan tutup ganda; audit `ditutup_oleh`/`ditutup_pada`; log `periode_tutup` dengan `nilai_lama = dibuka`, `nilai_baru = ditutup`.
- [x] Buka kembali periode: hanya untuk periode berstatus `ditutup`; alasan wajib setelah trim minimal 10 karakter dan maksimal 500; textarea alasan di dialog dampak (validasi klien + server); audit `dibuka_ulang_oleh`/`dibuka_ulang_pada`/`alasan_buka_ulang`; log `periode_buka_kembali` (`ditutup` → `dibuka`, alasan di detail).
- [x] Input realisasi saat periode ditutup: `Realisasi::simpan()` menolak server-side dengan pesan "Periode [bulan] sudah ditutup. Minta admin membuka kembali untuk koreksi."; halaman form menampilkan alert + badge "Ditutup" dan menyembunyikan form simpan tanpa menampilkan form disabled; entri tersimpan tetap terlihat; setelah dibuka kembali form tampil dan simpan berhasil.
- [x] Pengingat tenggat Kepala Cabang: memilih periode terbaru yang tenggatnya (`akhir bulan + tenggat_input_hari`) sudah lewat; hanya dihitung/dirender untuk role `kepala_cabang`; hanya tampil bila switch aktif, periode belum ditutup, dan masih ada karyawan aktif tanpa realisasi; alert memuat label bulan, jumlah karyawan, tombol ghost "Input realisasi" ke `realisasi?tanggal=<periode>-01`; tombol tutup POST `/dashboard/tutup-pengingat` menyimpan dismiss per sesi per periode (role lain 403, non-POST 405) dan pengingat muncul lagi saat login berikutnya.
- [x] Log perubahan pengaturan: setiap field yang berubah menulis satu baris `pengaturan_ubah` dengan `nilai_lama` dan `nilai_baru`; `Log_model::insert` menerima kedua kolom tersebut; perubahan tidak nyata tidak menulis log.
- [x] Aset UI: `assets/js/app.js` (toast, sinkronisasi switch, pratinjau profil live, unsaved bar + beforeunload/konfirmasi navigasi, dialog konfirmasi generik, dialog dampak dengan poin/reason validation, peringatan tenggat, loading state); `assets/css/app.css` (settings-row, preview, switch 40×24, breadcrumb, hub card, pengingat, unsaved bar, toast, dialog dampak, input suffix/invalid); partial baru `settings_row`, `switch`, `breadcrumb`, `pengingat_tenggat`, `unsaved_bar`; dialog global di footer.
- [x] Verifikasi: lint seluruh file PHP `application/` lolos dan `node --check assets/js/app.js` lolos; uji HTTP end-to-end dengan skrip sementara di luar repo pada DB uji terpisah `kpi_saunginjuk_rev_stage3_test` menghasilkan **241 PASS, 0 FAIL**, tanpa entri error/warning di `application/logs`: login/ganti password 4 peran, guard 403 (admin ke realisasi/pengesahan/feedback; KC/pemilik/karyawan ke pengaturan; direct URL), hub 2 aktif + 5 placeholder, profil valid/invalid/nochange + log nilai lama/baru + branding di halaman login/403/footer, periode/tenggat valid/invalid + switch + atribut dialog, tutup/buka kembali + alasan <10/kosong/trim 9 + audit & log, tolak simpan realisasi periode ditutup tanpa mengubah data, simpan realisasi setelah dibuka, pengingat hanya KC + isi/tautan/dismiss sesi/muncul lagi saat login berikutnya + switch off + periode ditutup, POST tanpa CSRF 403, default `otomatis` vs bulan eksplisit, dan detail penilaian admin tetap read-only.
- [x] Bug ditemukan & diperbaiki saat verifikasi: `Periode_model::count_karyawan_tanpa_realisasi()` memakai `select('DISTINCT karyawan_id')` yang di-escape Query Builder (dashboard/daftar periode 500); diganti `distinct()->select('karyawan_id')`.
- [x] Pembersihan: DB uji `kpi_saunginjuk_rev_stage3_test` dihapus, server uji dihentikan, file session dan log uji dibersihkan; database lokal `kpi_saunginjuk_rev` diimpor ulang dari `database.sql` ke kondisi seed bersih (32 akun dengan `wajib_ganti_password = 1`, hash cocok dengan password sementara di file kredensial, 0 log).

### Checklist uji manual Tahap 3 (browser)
1. Login `admin` lalu buka menu **Pengaturan**: tampil hub 7 kartu; Profil cabang & Periode & tenggat aktif, 5 kartu lain berlabel "Segera hadir"; tidak ada tab.
2. Buka **Profil cabang**: ketik perubahan nama/cabang → pratinjau judul di kartu atas berubah langsung; unsaved bar sticky muncul; coba pindah halaman → konfirmasi "Ada perubahan yang belum disimpan."; tombol Batalkan mengembalikan nilai awal; Simpan perubahan → toast "Profil cabang disimpan."; cek sidebar/topbar/footer dan halaman login memakai identitas baru. Coba nama kosong/2 karakter/101 karakter, cabang >60, alamat >200, telepon berisi huruf → error server per field; simpan tanpa perubahan → toast "Tidak ada perubahan untuk disimpan."; cek `log_aktivitas` berisi baris `pengaturan_ubah` dengan `nilai_lama`/`nilai_baru` per field berubah.
3. Buka **Periode & tenggat**: ubah tenggat 3 → 5 lalu simpan → dialog dampak "Tenggat diubah dari 3 menjadi 5 hari." + poin "Berlaku untuk periode yang belum ditutup."; Batal mempertahankan form, Simpan perubahan melanjutkan; coba nilai 0/16/`abc` dan periode `2026-13` → error validasi; matikan switch "Tampilkan pengingat tenggat" → label berubah "Nonaktif"; simpan → toast. Cek daftar periode (November & Desember 2026) tampil di tabel desktop dan kartu di mobile.
4. Kembalikan tenggat 3 dan aktifkan switch; klik **Tutup periode** November 2026 → dialog dampak memuat "145 entri realisasi akan dikunci." dan "0 karyawan belum punya realisasi." (angka sesuai data); konfirmasi → toast "Periode November 2026 ditutup." dan badge berubah "Ditutup". Login Kepala Cabang, buka `/realisasi?karyawan_id=1&tanggal=2026-11-01`: tampil alert "Periode November 2026 sudah ditutup. Minta admin membuka kembali untuk koreksi.", badge "Ditutup", tanpa form simpan; POST langsung tetap ditolak dan data tidak berubah.
5. Sebagai admin klik **Buka kembali** pada November 2026: dialog meminta alasan; isi <10 karakter → error validasi di dialog dan server menolak; isi alasan valid → toast "Periode November 2026 dibuka kembali untuk koreksi.", status "Dibuka", audit terbuka kembali terisi, log `periode_tutup`/`periode_buka_kembali` memuat nilai lama/baru dan alasan. KC dapat menyimpan realisasi lagi.
6. Pada DB uji, hapus semua baris `kpi_realisasi` satu karyawan aktif untuk `2026-11` lalu login ulang KC: alert pengingat muncul di atas dashboard ("Tenggat input periode November 2026 sudah lewat. 1 karyawan belum punya realisasi.") dengan tautan "Input realisasi" ke periode `2026-11`; klik tombol tutup X → alert hilang dan tetap hilang pada refresh berikutnya di sesi itu; logout/login lagi → muncul lagi. Matikan switch pengingat → hilang; aktifkan lagi → muncul; tutup periode → hilang; buka kembali → muncul. Login admin/pemilik/karyawan → pengingat tidak pernah tampil, dan POST `/dashboard/tutup-pengingat` oleh non-KC = 403.
7. Cek guard: KC membuka `/pengaturan`, `/pengaturan/profil-cabang`, `/pengaturan/periode` → 403; admin membuka `/realisasi`, `/pengesahan`, `/penilaian/feedback/1` → 403; halaman 403 memakai nama/cabang dari profil dan tombol "Kembali ke dashboard".
8. Setelah pengujian, bersihkan session uji dan (bila memakai DB uji) hapus DB uji; pastikan `application/logs` tidak berisi error PHP.

## Tahap 4 — Pengumuman, pratinjau, alert lintas role

- [x] Route `pengaturan/pengumuman` dan method `Pengaturan::pengumuman()` khusus admin; GET/POST role lain (KC, Pemilik, Karyawan) menghasilkan 403 kustom. Kartu "Pengumuman" di hub `pengaturan` aktif menuju halaman ini.
- [x] Editor satu pengumuman "saat ini" (`Pengumuman_model::get_current()` urut `aktif DESC, id DESC`): switch "Tampilkan" (default mati), Judul opsional maks 60, Isi textarea 4 baris (wajib jika aktif, maks 280, counter `n/280`), Tipe radio pill Info/Penting, Tampil mulai date (default hari ini), Tampil sampai date opsional (harus sama atau setelah tanggal mulai); tombol "Simpan pengumuman" dan unsaved bar.
- [x] Validasi server-side: trim semua input; judul >60; isi kosong saat aktif; isi >280 (termasuk hitungan karakter Unicode via `mb_strlen`); tipe selain `info`/`penting`; `tampil_mulai` wajib dan valid; `tampil_sampai` valid dan >= mulai. Form mempertahankan nilai dan menampilkan error per field saat gagal; POST tanpa CSRF 403.
- [x] Penyimpanan dalam transaksi: insert bila belum ada baris atau update baris saat ini; jika `aktif = 1`, baris aktif lain dinonaktifkan sehingga hanya satu pengumuman aktif (A15); menyimpan nilai identik menampilkan toast "Tidak ada perubahan untuk disimpan." tanpa menulis log; perubahan menulis `log_aktivitas` dengan aksi `pengumuman_simpan`, detail, `nilai_lama`/`nilai_baru` ringkasan (`judul | tipe | mulai s/d sampai | Aktif/Nonaktif | isi`). Toast: aktif "Pengumuman disimpan dan tampil di dashboard."; nonaktif "Pengumuman disimpan sebagai nonaktif.".
- [x] Empty state saat belum ada pengumuman: "Belum ada pengumuman" + "Tulis pengumuman agar tampil di dashboard semua pengguna." + tombol ghost "Tulis pengumuman" ke `pengaturan/pengumuman?tulis=1`; form langsung tampil bila baris sudah pernah ada.
- [x] Dialog dampak saat menyimpan ketika ada pengumuman aktif: atribut `data-impact-trigger="pengumuman"`, judul "Simpan pengumuman", pesan "Pengumuman saat ini akan diganti.", tombol "Simpan pengumuman" memakai dialog dampak global yang sudah ada.
- [x] Pratinjau memakai partial `pratinjau_pengumuman` yang sama dengan alert dashboard (`.alert .alert-info` untuk Info, `.alert .alert-warning` untuk Penting, ikon info/warning, badge "Penting", judul opsional, isi mempertahankan baris baru). Layout mobile/tablet: editor dulu lalu pratinjau di bawah; desktop `>= 1024px`: form di kiri dan pratinjau di kanan. Catatan pratinjau menjelaskan switch nonaktif, mulai di masa depan, sudah lewat tanggal tayang, tampil sampai tanggal tertentu, atau tanpa batas.
- [x] `assets/js/app.js`: live preview judul/isi/tipe/ikon/badge/alert dan catatan jadwal; counter karakter `n/280` dengan peringatan mulai 252 karakter, menolak input/paste melebihi 280 dan menampilkan pesan "Maksimal 280 karakter."; sinkronisasi `required` isi, `min` dan validasi kustom `tampil_sampai >= tampil_mulai`; pemulihan preview/counter/switch saat tombol Batalkan unsaved bar; dialog dampak dan loading state memakai handler yang ada.
- [x] `assets/css/app.css`: komponen `.pengumuman-wrap`, `.pengumuman-alert`/`.pengumuman-*`, `.pengumuman-layout` (1 kolom, 2 kolom `>= 1024px`), `.pengumuman-preview*`, `.textarea-counter*`, `.radio-pill*` (target sentuh 44px, state checked primary/warning tint, focus-visible).
- [x] Alert dashboard semua role: `Dashboard` memuat `Pengumuman_model` dan mengirim `get_aktif_hari_ini()` ke dashboard manajemen (admin, Pemilik, KC) dan dashboard karyawan; alert dirender lewat `pengumuman_alert()` di atas pengingat tenggat/catatan harian. Batas tanggal inklusif; pengumuman aktif yang mulai di masa depan atau sudah melewati `tampil_sampai` tidak tampil dan tidak tertinggal.
- [x] Verifikasi: seluruh file PHP `application/` lolos `php -l`, `node --check assets/js/app.js` lolos; uji HTTP end-to-end dengan skrip sementara di luar repo pada DB uji terpisah `kpi_saunginjuk_rev_stage4_test` menghasilkan **164 PASS, 0 FAIL**, tanpa entri error/warning di `application/logs`: login admin, tautan hub, empty state, form default, role lain 403 GET/POST tanpa menulis data, POST tanpa CSRF 403, validasi server (judul >60, isi kosong saat aktif, isi >280 termasuk Unicode 281, tipe invalid, `tampil_mulai` kosong/tidak valid, `tampil_sampai` tidak valid/terbalik), batas tepat 60/280 + trim, judul whitespace tersimpan `NULL`, nonaktif boleh isi kosong, simpan tanpa perubahan tanpa log, simpan aktif/nonaktif + toast, log `pengumuman_simpan` dengan nilai lama/baru, penggantian pengumuman aktif (hanya satu baris aktif), jadwal mulai depan/lewat/batas hari ini, alert Info/Penting di dashboard admin/Pemilik/KC/Karyawan beserta posisinya, dan nonaktif menyembunyikan alert dari semua role.
- [x] Bug ditemukan & diperbaiki: tidak ada bug aplikasi pada Tahap 4; kegagalan awal skrip uji berasal dari asumsi hitungan log yang ikut menghitung baris `login` dan pencocokan label yang mengabaikan tanda wajib `*`, lalu skrip uji disesuaikan.
- [x] Pembersihan: server uji dihentikan, DB uji `kpi_saunginjuk_rev_stage4_test` dihapus, skrip sementara dihapus, file session uji dan log uji dibersihkan; database lokal `kpi_saunginjuk_rev` diimpor ulang dari `database.sql` ke kondisi seed bersih (15 tabel, 32 pengguna dengan `wajib_ganti_password = 1` dan `aktif = 1`, 30 karyawan, 145 realisasi, 9 pengaturan, 0 pengumuman, 0 log); database lama `kpi_saunginjuk` tidak disentuh.

### Checklist uji manual Tahap 4 (browser)
1. Login `admin`, buka **Pengaturan**: kartu Pengumuman aktif (bukan "Segera hadir") dengan tautan ke `/pengaturan/pengumuman`. Halaman awal menampilkan empty state "Belum ada pengumuman" + teks "Tulis pengumuman agar tampil di dashboard semua pengguna." + tombol ghost "Tulis pengumuman"; tombol membuka form.
2. Di form kosong: switch Tampilkan mati, Tampil mulai terisi tanggal hari ini, radio Info terpilih, counter `0/280`, pratinjau menampilkan pesan "Aktifkan Tampilkan untuk melihat pratinjau." dan catatan switch nonaktif. Ketik Judul/Isi → pratinjau berubah langsung; pilih Penting → kartu pratinjau berubah warning tint, ikon warning, badge "Penting"; isi mendekati 280 karakter → counter berubah warna mulai 252, ketik/paste melebihi 280 dicegah dan muncul "Maksimal 280 karakter."; Tampil sampai lebih awal dari Tampil mulai → validasi browser/server menolak; Batalkan di unsaved bar mengembalikan form, counter, dan pratinjau ke nilai awal.
3. Simpan nonaktif → toast "Pengumuman disimpan sebagai nonaktif."; aktifkan Tampilkan lalu simpan → toast "Pengumuman disimpan dan tampil di dashboard."; buka dashboard sebagai admin, Pemilik, KC, dan Karyawan → alert pengumuman tampil di atas konten dashboard (di atas pengingat tenggat KC bila ada) dengan warna sesuai tipe; kalimat baru di Isi tampil sebagai baris baru.
4. Saat ada pengumuman aktif, ubah Judul/Isi lalu klik Simpan pengumuman → dialog dampak muncul dengan judul "Simpan pengumuman", pesan "Pengumuman saat ini akan diganti.", tombol "Simpan pengumuman"; Batal tidak mengubah data, konfirmasi mengganti pengumuman (hanya satu alert yang tampil di dashboard).
5. Uji jadwal: isi Tampil mulai besok → catatan pratinjau "Akan tampil di dashboard mulai dd/mm/yyyy." dan alert tidak tampil di dashboard; isi Tampil mulai & Tampil sampai hari ini → alert tampil; isi rentang yang sudah lewat → catatan "Sudah lewat tanggal tayang dan tidak tampil di dashboard." dan alert hilang otomatis dari dashboard. Matikan Tampilkan lalu simpan → alert hilang dari semua dashboard.
6. Login KC/Pemilik/Karyawan lalu buka `/pengaturan/pengumuman` dan POST langsung → 403 kustom; coba kosongkan Isi saat Tampilkan aktif, Judul 61 karakter, Isi 281 karakter, atau tanggal tidak valid → error server per field tanpa menyimpan; simpan tanpa perubahan → toast "Tidak ada perubahan untuk disimpan." tanpa baris log baru; cek `log_aktivitas` berisi `pengumuman_simpan` dengan `nilai_lama`/`nilai_baru`.
7. Cek responsif: di mobile editor tampil dulu dan pratinjau di bawah form tanpa scroll horizontal; di desktop `>= 1024px` form di kiri dan pratinjau di kanan. Setelah pengujian, bersihkan session uji, hapus DB uji bila dipakai, dan pastikan `application/logs` tidak berisi error PHP.

## Tahap 5 — Tampilan dan privasi

- [x] Route `pengaturan/tampilan-privasi` + `Pengaturan::tampilanPrivasi()` khusus admin; kartu hub "Tampilan & privasi" aktif menuju halaman ini; breadcrumb "Pengaturan / Tampilan & privasi" tanpa tab; role KC, Pemilik, dan Karyawan ditolak 403 (GET/POST), POST tanpa CSRF 403.
- [x] Form pengaturan: radio pill Skala 5 / Skala 100 (default Skala 100) dengan helper "Mengubah tampilan utama nilai. Rumus tidak berubah."; input angka minimal anggota regu default 3, rentang 3–10, suffix "anggota", helper "Di bawah angka ini, rata-rata regu tidak ditampilkan ke karyawan agar nilai rekan tidak bisa dihitung."; tombol "Simpan perubahan" + unsaved bar.
- [x] Validasi server-side: `skala_nilai_utama` hanya `5` atau `100`; `min_anggota_regu_tampil` wajib bilangan bulat 3–10; nilai `< 3` ditolak dengan pesan "Minimal anggota regu tidak boleh kurang dari 3 karena dikunci sistem.", nilai `> 10` ditolak dengan pesan maksimal 10; error tampil per field dan form mempertahankan nilai.
- [x] Kartu "Dikunci sistem" berisi baris terkunci (ikon gembok) untuk Rumus KPI, Ambang kategori, dan Batas bawah minimal anggota regu (3 anggota) sesuai §8.23; A16 batas bawah 3 dikunci sistem dan admin hanya dapat menaikkan sampai 10.
- [x] Penyimpanan transaksi hanya field berubah: log `pengaturan_ubah` per field dengan `nilai_lama`/`nilai_baru` dan detail "Skala nilai utama: Skala 100 menjadi Skala 5" / "Minimal anggota regu: 3 anggota menjadi 10 anggota"; dua field berubah menghasilkan dua log; nilai identik menampilkan toast "Tidak ada perubahan untuk disimpan." tanpa log; toast sukses "Tampilan dan privasi disimpan."; cache `pengaturan_semua(TRUE)` diperbarui.
- [x] Dialog berdampak perubahan minimal anggota: `Regu_model::get_dengan_jumlah_aktif()` menyuplai nama + jumlah anggota aktif (aktif = 1, belum dihapus); nama tanpa awalan "Regu" diberi prefix agar contoh "Regu Kasir (2 anggota) akan ikut disembunyikan dari rata-rata regu." tampil; `assets/js/app.js` menampilkan dialog `openImpact` dengan judul "Ubah minimal anggota regu", pesan perubahan batas, poin regu di bawah ambang baru (atau pesan fallback bila tidak ada), tombol "Simpan perubahan"; Batal tidak menyimpan, konfirmasi mengirim ulang form; dialog hanya dipicu saat minimal anggota berubah (bukan saat skala saja berubah).
- [x] Helper tampilan di `application/helpers/app_helper.php`: `skala_nilai_utama()` (5/100, fallback 100), `skala_nilai_label()`, `min_anggota_regu_tampil()` (clamp 3–10), `nilai_utama_dari_hasil()` (pilih `nilai_akhir` atau `nilai_skala_100`), `nilai_utama_dari_rata()` (konversi rata-rata skala 5 ×20 untuk Skala 100, `round(..., 2, PHP_ROUND_HALF_UP)`), `format_nilai_utama()`, `format_nilai_utama_rata()`, serta format log `pengaturan_nilai_tampilan()` ("Skala 100", "3 anggota"). `Kpi_calc` tidak diubah; perhitungan, kategori, dan K4 tetap memakai rumus semula.
- [x] Penerapan skala utama ke seluruh tampilan: dashboard manajemen/KC/Pemilik (stat, kartu regu, tabel rincian, header "Nilai (Skala X)", chart), rekap penilaian, detail penilaian, dashboard karyawan, dan pengesahan nilai KC. Dashboard karyawan & detail menampilkan kartu pembanding skala lain (Skala 5 ↔ Skala 100). Nilai K4 selalu ditampilkan Skala 100 dengan label "Skala 100". Chart memakai sumbu dinamis (`skalaMax` 5 → step 1; 100 → step 20) dan data JSON yang dikonversi ke skala utama. Subtitle/helper skala dan "minimal X anggota aktif" mengikuti pengaturan.
- [x] Privasi rata-rata regu dinamis: cek `min_anggota_regu_tampil()` hanya untuk role `karyawan` di `Dashboard` dan `Penilaian::detail()`; teks "Rata-rata regu belum dapat ditampilkan untuk periode ini." / "Tidak ditampilkan untuk periode ini." saat regu di bawah ambang; admin, KC, dan Pemilik tetap melihat rata-rata regu.
- [x] Verifikasi: seluruh file PHP `application/` lolos `php -l`, `node --check assets/js/app.js` lolos; uji HTTP end-to-end dengan skrip sementara di luar repo pada DB uji terpisah `kpi_saunginjuk_rev_stage5_test` menghasilkan **78 PASS, 0 FAIL**, tanpa error/warning PHP pada respons maupun log server: GET halaman admin 200 (radio default 100, input 3, helper, baris terkunci, JSON regu 13/9/4/2), validasi server (skala 50, min 2, min 11) tanpa mengubah DB/log, simpan identik tanpa log, CSRF 403, guard 403 tiga role lain, Skala 100 & Skala 5 pada dashboard KC/rekap/pengesahan/dashboard karyawan/detail admin read-only (termasuk K4 tetap 77,55, pembanding, chart axis/data), perubahan minimal anggota ke 10/4/5 beserta efek privasi pada dashboard & detail karyawan, manajemen tetap melihat, dua field berubah menghasilkan dua log, serta 5 baris log `pengaturan_ubah` sesuai format.
- [x] Bug ditemukan & diperbaiki saat verifikasi: radio pill tidak tercentang karena key array numerik PHP (`'5'`/`'100'` menjadi int) dibandingkan strict dengan `$skala_terpilih` (string); diperbaiki dengan cast `(string) $opsi_nilai` di `application/views/pengaturan/tampilan_privasi.php`. Beberapa asumsi skrip uji juga disesuaikan (jumlah anggota regu seed 13/9/4/2 termasuk ketua regu, dan assertion data chart tren yang memuat `null`).
- [x] Pembersihan: server uji dihentikan, DB uji `kpi_saunginjuk_rev_stage5_test` dihapus, skrip/data debug sementara dihapus, file session uji dibersihkan; database lokal `kpi_saunginjuk_rev` diimpor ulang dari `database.sql` ke kondisi seed bersih (15 tabel, 30 karyawan, 32 pengguna dengan `wajib_ganti_password = 1` dan `aktif = 1`, 145 realisasi, 9 pengaturan dengan skala 100 dan minimal regu 3, 1 periode, 30 riwayat penugasan, 0 pengumuman, 0 log); database lama `kpi_saunginjuk` tidak disentuh.

### Checklist uji manual Tahap 5 (browser)
1. Login `admin`, buka **Pengaturan** → kartu "Tampilan & privasi" aktif dan membuka `/pengaturan/tampilan-privasi` dengan breadcrumb "Pengaturan / Tampilan & privasi" tanpa tab. Pastikan radio pill Skala 5 / Skala 100 tercentang **Skala 100**, input minimal anggota bernilai **3** (min 3, max 10, suffix "anggota"), kedua teks helper tampil persis, dan kartu "Dikunci sistem" menampilkan baris terkunci Rumus KPI, Ambang kategori, serta Batas bawah minimal anggota regu "3 anggota".
2. Pilih **Skala 5** lalu simpan → toast "Tampilan dan privasi disimpan."; buka dashboard manajemen/KC, rekap penilaian, detail, dan pengesahan periode `2026-11` → nilai memakai Skala 5 (mis. SI-003 `4,00`, rata-rata cabang `3,89`, KC `4,10`), kartu K4 tetap `77,55` Skala 100. Login `SI-003` → kartu utama `4,00` (Skala 5), kartu pembanding `80,00` (Skala 100), rata-rata Regu Dapur `3,81`, sumbu chart 0–5 step 1. Kembalikan ke **Skala 100** → nilai SI-003 `80,00` dengan pembanding `4,00`, rata-rata cabang `77,80`, Regu Dapur `76,20`, sumbu chart 0–100 step 20.
3. Ubah minimal anggota dari 3 → 5 lalu klik Simpan perubahan → dialog dampak "Ubah minimal anggota regu" muncul dengan poin "Regu Kasir (2 anggota) akan ikut disembunyikan dari rata-rata regu." dan "Regu Kebersihan dan Operasional (4 anggota) akan ikut disembunyikan dari rata-rata regu."; Batal tidak mengubah data, konfirmasi menyimpan dan menampilkan toast. Login `SI-001` (Kasir) dan `SI-025` (Kebersihan) → kartu rata-rata regu menampilkan "Rata-rata regu belum dapat ditampilkan untuk periode ini." dan subtitle "minimal 5 anggota aktif"; detail keduanya juga menyembunyikan rata-rata regu, sedangkan detail admin/KC/Pemilik tetap menampilkan. `SI-003` (Regu Dapur, 13) dan `SI-016` (Regu Waiters, 9) tetap melihat rata-rata regu. Naikkan ke 10 → SI-016 ikut tersembunyi (dialog menyebut Waiters, Kebersihan, Kasir), sedangkan Regu Dapur (13) tetap tampil.
4. Coba isi minimal anggota 2 atau 11 dan manipulasi nilai skala lewat devtools → error validasi per field, DB dan log tidak berubah. Simpan nilai yang sama → toast "Tidak ada perubahan untuk disimpan." tanpa baris log baru. Ubah skala dan minimal anggota sekaligus → dua baris `log_aktivitas` beraksi `pengaturan_ubah` dengan `nilai_lama`/`nilai_baru` dan detail sesuai format; cek log tidak bertambah saat nilai identik.
5. Login sebagai KC, Pemilik, dan Karyawan → GET `/pengaturan/tampilan-privasi` dan POST langsung → 403 kustom; POST tanpa CSRF → 403. Pastikan tampilan mobile tidak scroll horizontal dan baris pengaturan tetap terbaca satu kolom.
6. Setelah pengujian, bersihkan session uji, hapus DB uji bila dipakai, dan pastikan `application/logs` tidak berisi error PHP.
