# TASKS.md — KPI Saung Injuk (Revisi 2)

Status akhir: **Tahap 0–7 selesai**. Tidak ada automated test (sesuai requirement); verifikasi dilakukan manual dan dengan pengecekan library.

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

## Verifikasi akhir & kebersihan
- [x] Semua file PHP di `application/` lolos `php -l`.
- [x] Database diimpor ulang dari `database.sql` untuk mengembalikan seed bersih dan hash password sementara awal.
- [x] Smoke test pada database bersih: login `admin`, `pemilik`, `SI-001`, `SI-030` dengan password sementara awal berhasil dan semuanya diarahkan ke halaman ganti password.
- [x] Bersihkan file session hasil pengujian dan hentikan server uji.
- [x] Tidak ada perubahan pada database lama `kpi_saunginjuk` dan tidak ada password sementara yang ditulis di AGENTS.md.

## Catatan / batasan
- Lingkungan lokal hanya menyediakan PHP 8.1.10; kode ditulis untuk PHP 8.2+ dan CI 3.1.13 mendukung atribut `AllowDynamicProperties`, tetapi eksekusi langsung di binary 8.2 belum diuji di mesin ini.
- Tailwind dan Chart.js membutuhkan akses internet karena CDN.
- Tidak ada automated test sesuai instruksi; pengecekan manual diulang dengan mengimpor ulang `database.sql`.
- Referensi hasil KPI ada di `realisasi-contoh.md` (root repo).
