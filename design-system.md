# Design System: KPI Saung Injuk

**Versi:** 0.5 (draf)
**Referensi visual:** screenshot dashboard HR "Humaine" (desktop, mode terang)
**Catatan:** Screenshot dipakai sebagai referensi visual, bukan spesifikasi pixel-perfect. Nilai bertanda **(asumsi)** tidak terlihat langsung di gambar.

## Riwayat Perubahan

- **0.5:** Struktur menu admin dihapus. Bagian pengaturan difokuskan pada item yang bisa diatur admin: profil cabang, periode dan tenggat, pengingat, pengumuman, tampilan dan privasi, organisasi, keamanan, dan log. Tab pengaturan dihapus. Ditambahkan daftar pengaturan yang dikunci sistem.
- **0.4:** Peran admin difokuskan sebagai pengelola pengaturan umum. Ditambahkan pola baris pengaturan, komponen switch, pratinjau, breadcrumb, panduan teks UI, dan aturan pengaturan yang dikunci sistem.
- **0.3:** Peran admin diperluas: periode, akun dan keamanan, karyawan, regu, dan pengaturan umum. Badge "Mode baca" dibatasi pada halaman penilaian.
- **0.2:** Peran admin diubah menjadi read-only untuk nilai. Admin melihat semua nilai, tetapi tidak dapat membuat, mengubah, atau menghapus realisasi, feedback, atau pengesahan.
- **0.1:** Draf awal dari screenshot referensi dan aturan responsive mobile-first.

## 1. Prinsip Desain

1. **Mobile-first:** aturan dasar untuk layar kecil, lalu ditambah untuk layar lebih besar.
2. **Data dulu:** nilai akhir dan kategori KPI harus paling mudah dibaca.
3. **Nyaman untuk input:** form Realisasi dan Feedback dioptimalkan untuk jempol dan keyboard HP.
4. **Sesuai hak akses:** komponen tidak menampilkan data di luar hak role. Admin melihat nilai secara read-only, dan aksi tulis pada penilaian tidak dirender. Pengaturan yang memengaruhi perhitungan dikunci sistem atau dibatasi batas aman.
5. **Familiar:** pola SaaS admin yang umum (sidebar, kartu, tab, tabel) agar pengguna tidak perlu belajar ulang.
6. **Perubahan terlihat dan tercatat:** setiap perubahan pengaturan menampilkan dampaknya sebelum disimpan dan tercatat di log.

## 2. Design Direction

Gaya bersih, tenang, dan fungsional: latar putih dan abu terang, border tipis, satu warna aksen biru, dan warna semantik hanya untuk status. Tidak ada ilustrasi, gradien, atau dekorasi. Karena ini alat kerja harian, tidak ada elemen yang dibuat mencolok. Kekhasan aplikasi ada pada keterbacaan angka KPI.

Yang diambil dari referensi: hierarki kartu, sidebar dengan item aktif berlatar tint, angka besar untuk KPI, bar chart dengan satu batang disorot, dan badge pill.

Halaman pengaturan memakai gaya yang sama dengan halaman lain. Admin tidak mendapat tampilan berbeda secara visual, perbedaannya ada di aksi yang tersedia.

## 3. Color Palette

| Token | Nilai (perkiraan) | Pemakaian |
|---|---|---|
| primary-50 | #EEF2FF | Latar item aktif, bar chart default |
| primary-100 | #E0E7FF | Hover tint, bar sekunder |
| primary-500 | #4F6EF7 | Tombol utama, link, fokus, switch aktif |
| primary-600 | #3D5AF0 | Hover tombol utama |
| primary-700 | #2F46C9 | Teks aksen di latar terang, tab aktif |
| bg-page | #F7F8FA **(asumsi)** | Latar halaman |
| surface | #FFFFFF | Kartu, sidebar, modal |
| border | #E5E7EB | Border kartu, input, tabel |
| text-primary | #111827 | Judul dan angka |
| text-secondary | #6B7280 | Label, caption, helper text |
| text-muted | #9CA3AF | Placeholder, ikon kunci |
| success | teks #15803D, tint #DCFCE7 | Tren membaik, Disahkan, Dibuka |
| warning | teks #B45309, tint #FEF3C7 | Sementara, Belum disahkan, Terkunci |
| danger | teks #B91C1C, tint #FEE2E2 | Error, hapus, nonaktifkan |

**Warna kategori KPI** (ekstensi, tidak ada di screenshot):

| Kategori | Teks | Tint |
|---|---|---|
| Sangat Baik | #15803D | #DCFCE7 |
| Baik | #1D4ED8 | #DBEAFE |
| Cukup | #A16207 | #FEF9C3 |
| Kurang | #C2410C | #FFEDD5 |
| Sangat Kurang | #B91C1C | #FEE2E2 |

Aturan warna:
- Kategori selalu disertai teks, tidak hanya warna.
- Kontras teks minimal 4,5:1 (WCAG AA).
- Warna tren kartu statistik ditentukan dari baik/buruk, bukan dari tanda + atau −. Contoh: absensi turun berwarna hijau.
- Warna kategori KPI tidak dipakai untuk elemen lain, agar tidak tertukar dengan status pengaturan.

## 4. Typography

Font: Inter **(asumsi)**, fallback `ui-sans-serif, system-ui, sans-serif`. Satu keluarga font untuk semua elemen.

| Elemen | Mobile | Desktop | Weight | Line height |
|---|---|---|---|---|
| Angka KPI besar | 32px | 40px | 700 | 1.1 |
| Judul halaman (H1) | 20px | 24px | 600 | 1.3 |
| Judul kartu atau bagian (H2) | 16px | 16px | 600 | 1.4 |
| Body | 15px | 14px | 400 | 1.5 |
| Label form | 14px | 14px | 500 | 1.4 |
| Helper text | 13px | 13px | 400 | 1.4 |
| Teks input | 16px | 14px | 400 | — |
| Caption | 12px | 12px | 400 | 1.4 |
| Header tabel dan label grup | 12px | 12px | 500 | — |

Label dan judul memakai huruf kecil biasa (sentence case). Tidak memakai huruf kapital semua.

Teks input minimal 16px di mobile agar browser iOS tidak melakukan zoom saat kolom difokus.

## 5. Spacing

Basis 4px. Skala: 4, 8, 12, 16, 20, 24, 32, 40, 48.

| Konteks | Mobile | Tablet (md) | Desktop (lg) |
|---|---|---|---|
| Padding halaman | 16px | 24px | 32px |
| Padding kartu | 16px | 20px | 24px |
| Jarak antar kartu | 16px | 20px | 24px |
| Jarak antar field form | 16px | 20px | 20px |
| Jarak antar baris pengaturan | 16px | 20px | 24px |
| Jarak antar section | 24px | 32px | 32px |

Target sentuh minimal 44×44px di mobile. Jarak antar tombol minimal 8px.

## 6. Border Radius

| Elemen | Nilai | Tailwind |
|---|---|---|
| Kartu | 12px (mobile), 16px (desktop) | `rounded-xl md:rounded-2xl` |
| Modal / bottom sheet | 16px (sudut atas saja untuk sheet) | `rounded-2xl` |
| Tombol, input, select, textarea | 8px | `rounded-lg` |
| Badge, chip, switch, radio pill | pill | `rounded-full` |
| Checkbox | 4px | `rounded` |
| Avatar | lingkaran | `rounded-full` |

## 7. Shadow

Kartu tidak memakai shadow; cukup border.

| Elemen | Shadow |
|---|---|
| Kartu | tidak ada |
| Dropdown / popover | `shadow-lg` |
| Modal dan drawer | `shadow-xl` |
| Bar sticky bawah | border atas, bukan shadow |
| Fokus | `ring-2 ring-primary-500 ring-offset-2` |

## 8. Komponen

### 8.1 Button

| Varian | Tampilan | Pemakaian |
|---|---|---|
| Primary | latar primary-500, teks putih | Simpan perubahan, Masuk, Simpan pengumuman |
| Secondary | latar putih, border, teks abu gelap | Batal, Kembali |
| Ghost | tanpa border, teks primary-700 | Lihat detail, Tulis pengumuman, Input realisasi (dari pengingat) |
| Danger | latar danger, teks putih (konfirmasi); outline untuk aksi biasa | Tutup periode, Reset password, Nonaktifkan, Hapus permanen |
| Icon | 44×44px | Hamburger, bell, menu baris |

- Tinggi 44px (mobile) dan 40px (desktop). Padding horizontal 16px.
- Di mobile, tombol utama dalam form selebar penuh. Di desktop, rata kanan di footer form.
- Satu area hanya boleh punya satu tombol primary.
- State: hover (lebih gelap), focus ring, disabled (opacity 50%), loading (teks "Menyimpan…" dengan spinner kecil).
- Nama tombol sama dengan judul dialog dan isi toast (lihat 12. Panduan Teks UI).

### 8.2 Form

- Label di atas input.
- Tanda wajib: * merah.
- Input setinggi 48px (mobile) dan 44px (desktop), border abu, radius 8px.
- Fokus: border primary-500 dengan ring.
- Error: border merah dan teks error 13px di bawah field.
- Input angka memakai `inputmode="decimal"` (realisasi persen) atau `inputmode="numeric"` (jumlah, tenggat). Satuan ditampilkan di kanan input: "%", "kali", "orang", "hari", "skala 5".
- Select memakai `<select>` native. Tanggal memakai `<input type="date">` native.
- Textarea minimal 3 baris, dengan counter (lihat 8.24).

**Pola Input Realisasi:**
- Satu karyawan per layar. Pilih karyawan dan tanggal di bagian atas.
- Setiap KPI menjadi satu blok: nama KPI, target dan arah (↑ / ↓), lalu input pembilang dan penyebut (untuk persen dan rata-rata), atau satu input (untuk jumlah dan langsung).
- Preview capaian sementara di bawah input **(opsional)**.
- Tombol Simpan sticky di bawah layar.

### 8.3 Card

- Anatomi: header (judul di kiri, filter atau aksi di kanan), body, footer opsional.
- Di mobile, header menumpuk dan filter selebar penuh di bawah judul.
- **Stat card:** label kecil, angka besar, baris tren kecil.
- **Chart card:** header, chart, dan ringkasan angka di bawahnya.
- **List card:** untuk feedback dan aktivitas.
- **Kartu ringkasan (Organisasi):** judul, dua angka, dan satu tombol ke halaman detail.

### 8.4 Navigation

**Desktop (lg ke atas):** sidebar tetap selebar 256px dengan border kanan. Menu dikelompokkan dengan label kecil berhuruf biasa (sentence case). Item setinggi 40px, ikon 20px, teks 14px. Item aktif: latar primary-50, teks primary-700.

**Tablet dan mobile (di bawah lg):** sidebar berubah menjadi drawer dari kiri selebar 280px, dibuka lewat tombol hamburger. Drawer ditutup dengan overlay, tombol X, atau tombol Esc.

**Top bar:** 56px di mobile, 64px di desktop, sticky. Isi: hamburger (mobile), judul halaman, bell notifikasi, dan menu avatar.

**Breadcrumb:** dipakai di halaman kedalaman dua atau lebih, misalnya "Pengaturan / Organisasi / Karyawan". Di mobile, breadcrumb hanya menampilkan satu tingkat di atas dengan tanda panah kembali.

**Menu per role:**
- Karyawan: Dashboard, Nilai saya, Ganti password
- Kepala Cabang: Dashboard, Input realisasi, Rekap penilaian, Ganti password
- Pemilik: Dashboard, Rekap penilaian, Pengesahan, Ganti password

Bottom navigation tidak dipakai karena jumlah menu berbeda per role. Drawer lebih konsisten.

Tab hanya dipakai di halaman detail, misalnya Nilai | Feedback. Di mobile, tab digeser horizontal.

### 8.5 Table

**Desktop (lg ke atas):** header berlatar abu terang, teks 12px abu-abu. Baris setinggi 56px dengan border bawah dan hover abu terang. Angka rata kanan. Kategori ditampilkan sebagai badge.

**Tablet (md):** tabel tetap ada, kolom sekunder (regu, jabatan) disembunyikan. Tabel dibungkus `overflow-x-auto`. Kolom nama dibuat sticky jika tabel masih melebar.

**Mobile (di bawah md):** tabel diganti daftar kartu. Setiap kartu berisi peringkat, nama (tebal), jabatan dan regu (abu), nilai akhir (angka besar), dan badge kategori. Seluruh kartu bisa ditekan.

Pagination tidak diperlukan untuk 30 karyawan **(asumsi)**. Tabel log memakai 20 baris per halaman (lihat A10).

### 8.6 Modal / Dialog

- **md ke atas:** dialog terpusat. Lebar `max-w-md` untuk konfirmasi, `max-w-lg` untuk form. Overlay abu gelap transparan. Tombol close di kanan atas.
- **Di bawah md:** bottom sheet selebar penuh, tinggi maksimal 90vh, body bisa digulir, footer sticky.
- **Konfirmasi:** lihat 8.24 (dialog konfirmasi berdampak).
- Tutup dengan Esc, klik overlay, atau tombol close. Fokus kembali ke pemicu saat ditutup.

### 8.7 Badge / Status

- Bentuk pill, teks 12px medium, padding 2px 10px, dot 6px opsional.
- Dipakai untuk kategori KPI, status "Sementara", "Belum lengkap", "Disahkan" / "Belum disahkan", dan tag jabatan atau regu (abu).
- **Mode baca:** badge outline (border #CBD5E1, teks #334155, tanpa latar) dengan ikon mata bertuliskan "Mode baca". Hanya tampil untuk role admin di header halaman penilaian (dashboard, rekap, detail).
- **Status periode dan akun:** Dibuka (success), Ditutup (teks #334155, tint #E2E8F0, ikon gembok), Terkunci (warning), Nonaktif (teks #6B7280, tint #F3F4F6).
- **Ketua:** badge kecil untuk ketua regu (tint primary-50, teks primary-700).

### 8.8 Chart (Chart.js)

- **Bar (nilai per bulan):** batang default primary-100, batang tertinggi atau terpilih primary-500. Garis rata-rata putus-putus dengan label "Rata-rata".
- **Tooltip:** pill gelap (gray-900) dengan teks putih.
- **Donut (distribusi kategori):** pakai warna kategori KPI. Legenda di bawah chart berisi jumlah dan persen. Maksimal 5 segmen.
- **Sumbu:** label 12px abu. Grid horizontal tipis atau tidak ada. Sumbu Y boleh disembunyikan jika nilai sudah tampil di tooltip.
- **Tinggi:** 220px (mobile), 280px (desktop). Container relatif dengan `maintainAspectRatio: false`.
- Di bawah chart, tampilkan ringkasan angka (misalnya "Rata-rata 82") agar informasi tetap terbaca tanpa warna.

### 8.9 Alert / Toast

- **Alert inline** untuk catatan, misalnya "Nilai ini Sementara". Latar primary-50 atau warning tint, ikon info, teks 14px.
- **Toast** untuk sukses atau gagal singkat, tampil 3–4 detik. Di mobile muncul di atas bottom bar; di desktop di pojok kanan atas.
- Toast mengulang nama aksi yang diklik, misalnya tombol "Simpan perubahan" menghasilkan toast "Perubahan disimpan".

### 8.10 Empty dan Loading

- **Empty:** ikon kecil, satu kalimat yang mengajak bertindak, dan satu tombol bila relevan. Contoh: "Belum ada pengumuman. Tulis pengumuman agar tampil di dashboard semua pengguna."
- **Loading:** skeleton abu untuk kartu dan tabel. Spinner hanya di dalam tombol.

### 8.11 Komponen Read-only (Admin, Halaman Penilaian)

Admin melihat dashboard, rekap, dan detail penilaian yang sama dengan Kepala Cabang, tetapi tanpa elemen tulis.

- **Yang tidak dirender untuk admin:** tombol Simpan, Kirim feedback, Sahkan, tombol edit realisasi, form input, dan area balas feedback.
- **Yang tetap tampil:** angka, badge kategori, label "Sementara" dan "Belum lengkap", status pengesahan, dan daftar feedback (hanya baca).
- **Tombol aksi tidak dinonaktifkan (disabled).** Elemen yang tidak boleh dipakai dihapus dari halaman agar tidak membingungkan.
- **Badge "Mode baca"** ditampilkan di header halaman penilaian (dashboard, rekap, detail), bukan di halaman pengaturan.
- **Halaman tulis tidak dapat diakses.** Input realisasi, feedback, dan pengesahan tidak tampil untuk admin. Jika URL dibuka langsung, server menampilkan halaman "Akses ditolak" sederhana dengan tombol kembali ke dashboard.
- **Pengecekan di server.** Penyembunyian tampilan hanya kenyamanan; hak tulis tetap dicek di controller.

### 8.12 Pola Pengaturan (Admin)

Semua pengaturan admin memakai pola baris yang sama.

- **Baris pengaturan:** desktop: label dan helper text di kiri (sekitar sepertiga lebar), kontrol di kanan. Mobile: label di atas, kontrol di bawahnya, helper text di bawah kontrol.
- **Baris terkunci:** ikon gembok dan teks "Dikunci sistem". Tidak ada kontrol, hanya nilai (lihat 8.23).
- **Simpan per bagian:** setiap bagian punya tombol "Simpan perubahan". Saat ada perubahan yang belum disimpan, bar sticky di bawah muncul dengan tombol "Simpan perubahan" dan "Batalkan". Jika admin meninggalkan halaman, muncul konfirmasi "Ada perubahan yang belum disimpan."
- **Dialog berdampak:** perubahan yang memengaruhi penilaian menampilkan dialog sebelum disimpan (lihat 8.24).
- **Log:** setiap perubahan dicatat dengan nilai lama dan nilai baru (lihat 8.22).

### 8.13 Profil Cabang

| Baris | Kontrol | Aturan |
|---|---|---|
| Nama rumah makan | Input teks | Wajib, 3–100 karakter. Helper: "Tampil di judul aplikasi dan laporan." |
| Nama cabang | Input teks | Wajib, maksimal 60 karakter. Helper: "Tampil di bawah nama rumah makan." |
| Alamat | Textarea 2 baris | Opsional, maksimal 200 karakter. |
| Nomor telepon | Input tel | Opsional. |
| Zona waktu | Teks statis, dikunci | "WIB (dikunci sistem)". |

- **Pratinjau judul:** kartu kecil di atas form, menampilkan judul seperti di top bar, misalnya "Rumah Makan Saung Injuk, Cabang Bojongsari". Pratinjau berubah saat admin mengetik.
- **Logo cabang:** ditunda ke tahap lanjut (lihat A14).
- Tombol: "Simpan perubahan". Toast: "Profil cabang disimpan."

### 8.14 Periode dan Tenggat

**Pengaturan:**

| Baris | Kontrol | Aturan |
|---|---|---|
| Periode default | Select bulan | Dipakai saat rekap dan dashboard dibuka. Default bulan berjalan. |
| Tenggat input | Input angka + "hari setelah akhir bulan" | Rentang 1–15 hari, default 3. Helper: "Setelah tenggat, Kepala Cabang melihat pengingat di dashboard (lihat 8.15)." |

- Perubahan tenggat memunculkan dialog berdampak: "Tenggat diubah dari 3 menjadi 5 hari. Berlaku untuk periode yang belum ditutup."

**Tutup dan buka kembali periode:**
- Daftar periode urut dari yang terbaru. Kolom: bulan, status, ditutup oleh dan kapan, aksi.
- **Tutup periode:** dialog berdampak, misalnya "32 entri realisasi akan dikunci. 3 karyawan belum punya realisasi." Tombol Danger "Tutup periode", Batal di kiri.
- **Buka kembali untuk koreksi:** hanya untuk periode yang ditutup. Wajib isi alasan (minimal 10 karakter). Alasan tercatat di log (lihat A11).
- **Mobile:** kartu per periode, tombol aksi di bagian bawah kartu. **Desktop:** tabel, aksi di kolom kanan.
- **Input realisasi saat periode ditutup:** form disembunyikan dan diganti alert "Periode [bulan] sudah ditutup. Minta admin membuka kembali untuk koreksi." Form tidak ditampilkan dalam keadaan disabled.

### 8.15 Pengingat Tenggat

Pengingat hanya tampil untuk Kepala Cabang, sebagai alert di bagian atas dashboard.

- **Kapan tampil:** tenggat input periode berjalan sudah lewat dan masih ada karyawan yang belum punya realisasi.
- **Isi:** "Tenggat input periode [bulan] sudah lewat. [n] karyawan belum punya realisasi." Tombol ghost "Input realisasi" membuka halaman input.
- **Tutup:** alert bisa ditutup untuk sesi itu. Alert muncul lagi saat login berikutnya selama masih ada karyawan yang belum berdata.
- **Tidak tampil:** jika semua karyawan sudah berdata, atau periode sudah ditutup.
- **Pengaturan:** switch "Tampilkan pengingat tenggat", default aktif. Mematikan switch menyembunyikan pengingat untuk semua Kepala Cabang.

### 8.16 Pengumuman

Pengumuman tampil sebagai alert di atas dashboard semua role (karyawan, Kepala Cabang, Pemilik, dan admin).

| Baris | Kontrol | Aturan |
|---|---|---|
| Tampilkan | Switch | Mati secara default jika belum ada pengumuman. |
| Judul | Input teks | Opsional, maksimal 60 karakter. |
| Isi | Textarea 4 baris | Wajib jika switch aktif, maksimal 280 karakter, dengan counter. |
| Tipe | Radio pill: Info, Penting | "Penting" memakai warning tint. |
| Tampil mulai | Input date | Default hari ini. |
| Tampil sampai | Input date | Opsional. Kosong berarti tanpa batas. Harus sama atau setelah tanggal mulai. |

- **Pengumuman terjadwal:** tanggal tayang membuat pengumuman berhenti tampil otomatis setelah tanggal selesai. Pengumuman lama tidak tertinggal di dashboard.
- **Satu pengumuman aktif:** jika pengumuman baru disimpan saat ada yang aktif, dialog berdampak muncul: "Pengumuman saat ini akan diganti."
- **Pratinjau:** kartu alert dengan tampilan yang sama seperti di dashboard, di atas form.
- **Kosong:** "Belum ada pengumuman. Tulis pengumuman agar tampil di dashboard semua pengguna." Tombol ghost "Tulis pengumuman".
- Tombol: "Simpan pengumuman". Toast: "Pengumuman disimpan dan tampil di dashboard."

### 8.17 Tampilan dan Privasi

| Baris | Kontrol | Aturan |
|---|---|---|
| Skala nilai utama | Radio pill: Skala 5, Skala 100 | Default Skala 100. Helper: "Mengubah tampilan utama nilai. Rumus tidak berubah." |
| Minimal anggota untuk rata-rata regu | Input angka | Default 3, rentang 3–10. Helper: "Di bawah angka ini, rata-rata regu tidak ditampilkan ke karyawan agar nilai rekan tidak bisa dihitung." Batas bawah 3 dikunci sistem (lihat 8.23). |

- Perubahan minimal anggota memunculkan dialog berdampak: "Regu Kasir (2 anggota) akan ikut disembunyikan dari rata-rata regu."

### 8.18 Organisasi (Karyawan dan Regu)

Halaman ini berisi dua kartu ringkasan dan tautan ke halaman detail.

- **Kartu Karyawan:** "30 aktif, 0 nonaktif". Tombol ghost "Kelola karyawan".
- **Kartu Regu:** "4 regu". Tombol ghost "Kelola regu".
- Halaman detail memakai breadcrumb: "Pengaturan / Organisasi / Karyawan" dan "Pengaturan / Organisasi / Regu".

### 8.19 Karyawan

- **Daftar:** nama, NIK, jabatan, regu, status. Filter jabatan dan regu. Pencarian nama atau NIK.
- **Tambah dan ubah:** dialog `max-w-lg` di desktop, bottom sheet di mobile. Field: NIK (terkunci setelah dibuat), nama, jabatan, regu, status aktif.
- **Pindah jabatan atau regu:** dialog menampilkan perubahan sebelum disimpan, misalnya "Ujang Hidayat: Dapur ke Ketua Regu Dapur". Perubahan berlaku mulai periode berikutnya (lihat A13). Admin hanya mengubah penugasan, bukan definisi jabatan atau indikator KPI.
- **Nonaktifkan:** dialog konfirmasi dengan teks "Karyawan tidak bisa masuk. Riwayat nilai tetap tersimpan."
- **Hapus:** tombol hanya muncul jika karyawan belum punya realisasi, feedback, atau pengesahan. Jika tidak, tampilkan teks kecil "Punya riwayat. Nonaktifkan saja." sebagai pengganti.
- **Mobile:** kartu per karyawan, aksi di menu titik tiga. Tombol Tambah karyawan selebar penuh di atas daftar.

### 8.20 Regu

- **Tampilan:** satu kartu per regu: Regu Dapur, Regu Waiters, Kebersihan dan Operasional, dan Kasir. Kartu menampilkan jumlah anggota aktif dan daftar anggota. Ketua regu diberi badge "Ketua".
- **Ubah anggota:** member picker (checkbox, pencarian, jumlah terpilih di atas). Ketua regu dipilih dari anggota regu tersebut.
- **Peringatan privasi:** jika anggota aktif kurang dari batas minimal (lihat 8.17), tampilkan alert warning: "Regu dengan kurang dari 3 anggota. Rata-rata regu tidak ditampilkan ke karyawan." Contoh saat ini: Kasir (2 orang).
- **Konfirmasi:** dialog menampilkan selisih anggota sebelum disimpan, misalnya "Tambah Ani Rahayu, keluarkan Tini Haryati".
- **Responsive:** mobile satu kartu per baris; tablet dan desktop dua kartu per baris.

### 8.21 Keamanan (Akun)

**Daftar akun:**
- Kolom: username, nama, role, status (Aktif, Terkunci, Nonaktif). Status Terkunci menampilkan sisa waktu, misalnya "Terkunci, 12 menit lagi".
- **Reset password:** membuat password sementara baru yang ditampilkan sekali di dialog. Akun wajib mengganti password saat login berikutnya.
- **Buka kunci:** hanya aktif untuk status Terkunci. Setelah dibuka, jumlah gagal login direset.
- **Nonaktifkan dan aktifkan kembali:** dengan dialog konfirmasi.
- **Batasan (lihat A12):** admin tidak bisa menonaktifkan akunnya sendiri atau akun Pemilik. Baris tersebut tidak menampilkan aksi itu.
- **Mobile:** kartu dengan aksi di menu titik tiga. **Desktop:** tabel dengan aksi berupa tombol teks kecil di kolom kanan.

**Kebijakan keamanan (dikunci sistem):** kartu baca saja yang menampilkan:
- Password minimal 8 karakter.
- Akun wajib mengganti password saat login pertama.
- Login terkunci 15 menit setelah 5 kali gagal.

**Dialog password sementara:**
- Teks monospace di kotak abu, tombol Salin, dan peringatan "Password hanya tampil sekali. Berikan ke karyawan dan minta segera diganti."
- Checkbox "Saya sudah mencatat password ini" harus dicentang sebelum tombol Tutup aktif.

### 8.22 Log

- **Kolom:** waktu, pengguna, aksi, dan detail. Detail menampilkan nilai lama dan nilai baru untuk perubahan pengaturan, misalnya "Tenggat: 3 menjadi 5 hari".
- **Filter:** rentang tanggal dan jenis aksi (select).
- **Pagination:** 20 baris per halaman (lihat A10).
- **Read-only:** tidak ada aksi ubah atau hapus di log.
- **Mobile:** daftar kartu. **Desktop:** tabel lengkap.

### 8.23 Pengaturan yang Dikunci Sistem

Admin tidak bisa mengubah hal berikut. Semua ditampilkan sebagai baris baca saja dengan ikon gembok, agar batas kewenangan jelas.

- **Rumus KPI:** capaian, skor, nilai akhir, dan nilai skala 100.
- **Ambang kategori:** Sangat Baik, Baik, Cukup, Kurang, dan Sangat Kurang.
- **Bobot dan target** setiap indikator KPI.
- **Aturan hak akses** per role.
- **Batas bawah minimal anggota regu:** 3. Admin hanya bisa menaikkan batas ini (lihat 8.17).
- **Kebijakan keamanan minimum:** password 8 karakter, dan login terkunci 15 menit setelah 5 kali gagal (lihat 8.21).

### 8.24 Komponen Pendukung

- **Dialog konfirmasi berdampak:** judul aksi, penjelasan singkat, daftar dampak (1–3 poin), dan input alasan jika diperlukan. Tombol Danger atau Primary di kanan, Batal di kiri. Di mobile, tombol ditumpuk dengan tombol utama di atas.
- **Switch:** pill 40×24px, lingkaran putih, warna primary-500 saat aktif. Memakai `role="switch"` dan `aria-checked`. Label dan status ("Aktif" atau "Nonaktif") selalu tampil di samping switch, tidak hanya warna.
- **Textarea dengan counter:** counter di kanan bawah (misalnya 42/280). Warna berubah ke warning saat tersisa 10%. Batas tidak boleh dilampaui; ketik lebih ditolak dengan pesan.
- **Radio pill:** untuk pilihan tunggal yang singkat (Info/Penting, Skala 5/Skala 100).
- **Menu aksi baris:** ikon titik tiga. Di mobile membuka bottom sheet. Aksi berbahaya di paling bawah dengan teks merah.
- **Member picker:** daftar checkbox dengan pencarian. Target sentuh 44px.
- **Password sementara box:** lihat 8.21.
- **Pratinjau:** kartu tiruan yang menampilkan hasil pengaturan seperti di tampilan akhir.

## 9. Layout

- **App shell:** sidebar (lg ke atas) dan area konten (`flex-1 min-w-0`). Konten maksimal 1280px (`max-w-7xl`), di tengah.
- **Dashboard:** baris stat, lalu grid chart (bar 2 kolom dan donut 1 kolom di lg), lalu baris berikutnya (tabel atau list 2 kolom dan aktivitas 1 kolom). Proporsinya mengikuti screenshot.
- **Form (Input Realisasi, Ganti Password):** satu kolom, lebar maksimal 672px di desktop.
- **Detail penilaian:** ringkasan (nilai akhir, skala 100, kategori, status pengesahan) di atas. Di lg, tabel KPI (2/3) dan feedback (1/3) berdampingan. Di mobile, urutannya ringkasan, KPI, lalu feedback. Untuk admin, layout sama dan daftar feedback tampil hanya baca.
- **Pengaturan:** baris pengaturan dalam satu kolom, lebar konten maksimal 800px di desktop agar mudah dibaca. Baris memakai pola dua kolom di desktop (lihat 8.12).
- **Halaman kelola (karyawan, regu, akun, log):** daftar memakai kartu di mobile dan tabel dari md ke atas.
- **Login:** kartu terpusat, lebar maksimal 400px, tanpa sidebar.

## 10. Responsive Behavior

### 10.1 Breakpoint

| Nama | Lebar | Tailwind | Fokus |
|---|---|---|---|
| Mobile | < 640px | default | Input, nilai sendiri, kategori |
| Mobile besar | 640–767px | `sm:` | Penyesuaian kecil, misalnya stat 2 kolom |
| Tablet | 768–1023px | `md:` | Tabel dengan kolom dikurangi, drawer tetap |
| Desktop | ≥ 1024px | `lg:` | Sidebar tetap, grid penuh |
| Lebar | ≥ 1280px | `xl:` | Konten maksimal 1280px |

**Keputusan:** tablet memakai drawer, bukan sidebar tetap, karena lebar 768–1023px masih terlalu sempit untuk sidebar dan tabel sekaligus.

### 10.2 Prinsip Keputusan

1. **Mobile-first:** gaya dasar untuk mobile, breakpoint hanya menambah.
2. **Fungsi menentukan layout:** Input Realisasi dan Feedback utama di HP. Pengaturan cukup nyaman di HP, tetapi lebih cepat diisi di desktop.
3. **Layout desktop tidak dipertahankan di mobile:** sidebar menjadi drawer, tabel menjadi kartu, pola dua kolom pengaturan menjadi satu kolom.
4. **Informasi kunci selalu tampil:** nilai akhir, kategori, dan status pengesahan tidak boleh disembunyikan di ukuran mana pun.
5. **Tidak ada horizontal scroll di halaman.** Pengecualian: tabel di tablet dan tab di mobile, keduanya dengan `overflow-x-auto`.
6. **Aksi utama mudah dijangkau jempol:** tombol Simpan sticky di bawah pada form panjang.

### 10.3 Perilaku per Komponen

| Komponen | Mobile (< 768px) | Tablet (768–1023px) | Desktop (≥ 1024px) |
|---|---|---|---|
| Sidebar | Drawer dari hamburger | Drawer dari hamburger | Sidebar tetap 256px |
| Top bar | 56px: hamburger, judul, bell, avatar | 64px: judul, bell, avatar | 64px: judul, bell, avatar |
| Judul dan aksi halaman | Judul di atas, aksi selebar penuh di bawahnya | Judul di kiri, aksi di kanan | Sama seperti tablet |
| Breadcrumb | Satu tingkat di atas dengan panah kembali | Lengkap | Lengkap |
| Stat card | 2 kolom (label boleh 2 baris) | 2 kolom | 3–4 kolom |
| Bar chart | Selebar penuh, tinggi 220px | Selebar penuh, tinggi 260px | 2/3 grid, tinggi 280px |
| Donut | Di bawah bar, legenda di bawah | Selebar penuh | 1/3 grid, legenda di bawah |
| Baris pengaturan | Label di atas, kontrol di bawah | Label di atas, kontrol di bawah | Label dan helper di kiri, kontrol di kanan |
| Pratinjau judul profil | Kartu di atas form | Kartu di atas form | Kartu di atas form |
| Pengumuman (editor dan pratinjau) | Pratinjau di bawah form | Pratinjau di bawah form | Form di kiri, pratinjau di kanan |
| Pengingat tenggat | Alert lebar penuh di atas dashboard | Alert lebar penuh | Alert lebar penuh |
| Daftar periode | Kartu, aksi di bawah kartu | Tabel, aksi di kolom kanan | Tabel, aksi di kolom kanan |
| Tabel Rekap | Daftar kartu | Tabel, kolom sekunder disembunyikan | Tabel lengkap |
| Tabel KPI detail | Kartu per KPI (nama, bobot, skor, kontribusi) | Tabel tanpa kolom target | Tabel lengkap |
| Filter bar | Menumpuk, selebar penuh | Satu baris, bisa wrap | Satu baris |
| Pencarian | Di atas daftar, selebar penuh | Di kanan filter | Di kanan filter |
| Form | 1 kolom, input 48px, tombol selebar penuh | 1 kolom, maksimal 560px | 1 kolom, maksimal 672px, tombol di kanan |
| Input Realisasi | Satu KPI per blok, Simpan sticky di bawah | Dua KPI per baris jika muat | Dua kolom jika muat, Simpan di footer |
| Kartu organisasi | Tumpuk | Dua kolom | Dua kolom |
| Karyawan (daftar) | Kartu, aksi di menu titik tiga | Tabel, kolom regu disembunyikan | Tabel lengkap |
| Regu (daftar) | Satu kartu per baris | Dua kartu per baris | Dua kartu per baris, anggota dalam daftar |
| Akun dan keamanan | Kartu, aksi di menu titik tiga | Tabel, aksi teks di kolom kanan | Tabel lengkap, aksi teks di kolom kanan |
| Log | Daftar kartu | Tabel, kolom detail disembunyikan | Tabel lengkap, 20 baris per halaman |
| Modal | Bottom sheet selebar penuh | Dialog terpusat (`max-w-md` / `max-w-lg`) | Dialog terpusat |
| Daftar feedback | Kartu, isi di bawah | Kartu | Kartu di kolom samping |

### 10.4 Halaman Prioritas

- **Input Realisasi (mobile-first):** satu karyawan per layar, bagian pilih karyawan dan tanggal tetap di atas, lalu daftar KPI, dengan tombol Simpan sticky.
- **Nilai saya (karyawan):** ringkasan, KPI sebagai kartu, tren bulanan, lalu feedback di bawah.
- **Rekap penilaian:** daftar kartu di mobile (dengan peringkat dan nilai), tabel di desktop.
- **Dashboard:** di mobile, urutannya alert pengumuman (jika ada), pengingat tenggat (untuk Kepala Cabang, jika ada), stat, bar chart, donut, lalu daftar teratas atau aktivitas.
- **Pengumuman (admin):** di mobile, editor tampil dulu, lalu pratinjau.
- **Aksi berisiko (admin):** tutup periode, reset password, nonaktifkan, ubah anggota regu, dan ubah tenggat selalu lewat dialog konfirmasi yang menjelaskan dampaknya.

## 11. Aksesibilitas

- Kontras teks minimal 4,5:1. Teks besar (≥18px, atau bold ≥14px) minimal 3:1.
- Fokus terlihat di semua elemen interaktif.
- Setiap input punya label. Pesan error dihubungkan dengan `aria-describedby`.
- Switch memakai `role="switch"` dan `aria-checked`, dengan label teks yang selalu terlihat.
- Ikon gembok selalu disertai teks "Dikunci sistem", tidak hanya ikon.
- Drawer dan modal memakai `role="dialog"` dan `aria-modal`. Fokus tetap di dalam komponen dan Esc menutupnya.
- Chart selalu disertai ringkasan teks dan legenda berisi angka.
- Hormati `prefers-reduced-motion` untuk animasi drawer, modal, dan switch.

## 12. Panduan Teks UI

Aturan penulisan ini menjaga nama aksi tetap konsisten dari tombol sampai toast.

- **Kata kerja aktif.** Tombol berbunyi "Simpan perubahan", "Tutup periode", "Reset password", bukan "Kirim" atau "Submit".
- **Nama aksi tetap sama di seluruh alur.** Tombol "Tutup periode" menghasilkan toast "Periode Juni ditutup." Dialog memakai judul yang sama.
- **Huruf kecil biasa (sentence case).** Tidak memakai huruf kapital semua untuk label, grup menu, atau judul kolom.
- **Error jelas dan tidak meminta maaf.** Contoh: "Nama cabang wajib diisi." atau "Tenggat harus antara 1 dan 15 hari." Hindari "Maaf, terjadi kesalahan."
- **Helper text menjelaskan dampak.** Contoh: "Berlaku untuk periode yang belum ditutup."
- **Empty state mengajak bertindak.** Contoh: "Belum ada pengumuman. Tulis pengumuman agar tampil di dashboard."
- **Dialog konfirmasi menyebut angka nyata.** Contoh: "32 entri realisasi akan dikunci." Bukan "Anda yakin?"
- **Bahasa sehari-hari.** "Karyawan tidak bisa masuk" lebih jelas daripada "Akun dinonaktifkan oleh sistem."

## 13. Yang Tidak Diadopsi dari Referensi

- Kartu promo "Upgrade to Premium".
- Tombol "Invite People" dan "Edit Layout" (tidak ada kustomisasi dashboard).
- Pemilih perusahaan (hanya satu cabang).
- Tab "Recruitment Dashboard" dan menu Recruitment, Payroll, Attendance (di luar cakupan).
- Logo, nama, avatar, dan ikon contoh.
- Donut "Employee Type". Diganti dengan donut distribusi kategori KPI.
- Label grup menu berhuruf kapital semua. Diganti dengan huruf kecil biasa (lihat 12).

## 14. Asumsi

- **A1.** Nilai hex diperkirakan dari screenshot. Verifikasi dengan color picker sebelum dipakai final.
- **A2.** Font Inter. Jika tidak tersedia, gunakan fallback system-ui.
- **A3.** Hanya mode terang.
- **A4.** Screenshot hanya desktop. Spesifikasi mobile, drawer, modal, dan state kosong dibuat dari prinsip UX, bukan dari gambar.
- **A5.** Biru sebagai warna aksen default. Brand Saung Injuk belum ditentukan. Jika diganti, cukup ubah satu tempat (konfigurasi Tailwind).
- **A6.** Ikon memakai SVG inline bergaya outline (seperti Heroicons) tanpa library tambahan, sesuai aturan proyek.
- **A7.** Jumlah karyawan 30, sehingga pagination daftar karyawan tidak diperlukan.
- **A8.** Donut maksimal 5 segmen, sesuai jumlah kategori KPI.
- **A9.** Badge "Mode baca" memakai gaya outline dengan warna netral, bukan warna kategori, agar tidak tertukar dengan status KPI.
- **A10.** Log memakai pagination 20 baris karena data log terus bertambah.
- **A11.** Koreksi realisasi pada periode tertutup dilakukan dengan cara admin membuka kembali periode dengan alasan, Kepala Cabang melakukan koreksi, lalu admin menutup periode lagi. Alternatifnya, Pemilik menyetujui koreksi. **Belum final.**
- **A12.** Akun admin hanya dapat diubah oleh Pemilik. Admin tidak dapat menonaktifkan akun Pemilik maupun akunnya sendiri. **Belum final.**
- **A13.** Perubahan jabatan atau regu karyawan berlaku mulai periode berikutnya, sehingga nilai periode yang sudah berjalan tidak berubah. **Belum final.**
- **A14.** Pengaturan hanya untuk satu cabang. Logo cabang ditunda ke tahap lanjut.
- **A15.** Hanya satu pengumuman aktif pada satu waktu.
- **A16.** Batas bawah minimal anggota regu untuk rata-rata adalah 3, dikunci sistem demi privasi. Admin hanya bisa menaikkan batas ini.
- **A17.** Tenggat input default 3 hari setelah akhir bulan, rentang 1–15 hari.

## 15. Konfigurasi Tailwind (CDN)

Letakkan setelah script Tailwind CDN:

```html
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: {
            50: '#EEF2FF',
            100: '#E0E7FF',
            500: '#4F6EF7',
            600: '#3D5AF0',
            700: '#2F46C9'
          }
        },
        fontFamily: {
          sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
        }
      }
    }
  }
</script>
```

## 16. Catatan Implementasi (CI3)

- Buat komponen berulang sebagai partial view di `application/views/partials/`: `button`, `card`, `badge-kategori`, `badge-mode-baca`, `badge-status`, `stat-card`, `form-field`, `settings-row`, `switch`, `breadcrumb`, `pengingat-tenggat`, `pratinjau-pengumuman`, `modal`, `dialog-konfirmasi`, `password-sementara`, `member-picker`, `menu-aksi`, dan `table-row-card`.
- Kategori KPI dipetakan ke badge di satu tempat (helper atau model), agar warna dan label konsisten di semua halaman.
- Hak tulis dicek di controller, bukan hanya di view. Partial dengan aksi tulis menerima kondisi role dan tidak dirender untuk admin di halaman penilaian.
- Pengaturan disimpan di satu tabel key-value (`pengaturan`: kunci, nilai, diubah_oleh, diubah_pada) dan satu tabel pengumuman (`pengumuman`: judul, isi, tipe, tampil_mulai, tampil_sampai, aktif). Keduanya perlu ditambahkan ke struktur database.
- Setiap perubahan pengaturan menulis satu baris ke `log_aktivitas` dengan nilai lama dan nilai baru.
- Nilai yang dikunci sistem disimpan sebagai konstanta di kode, bukan di tabel `pengaturan`, agar tidak bisa diubah lewat antarmuka.
