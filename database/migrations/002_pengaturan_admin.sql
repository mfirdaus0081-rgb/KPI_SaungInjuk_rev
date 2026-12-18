-- Migration 002: Pengaturan Umum Admin (design-system v0.5)
-- Apply: mysql -u root kpi_saunginjuk_rev < database/migrations/002_pengaturan_admin.sql
-- Additive only: tidak menghapus atau mereset data yang sudah ada.
-- Jalankan satu kali pada database yang sudah berisi skema Tahap 0-8 (Revisi 2).

SET NAMES utf8mb4;

-- ===== KOLOM TAMBAHAN =====
ALTER TABLE karyawan
  ADD COLUMN dihapus_pada DATETIME NULL AFTER aktif,
  ADD KEY idx_karyawan_dihapus (dihapus_pada);

ALTER TABLE pengguna
  ADD COLUMN aktif TINYINT(1) NOT NULL DEFAULT 1 AFTER wajib_ganti_password;

ALTER TABLE log_aktivitas
  ADD COLUMN nilai_lama TEXT NULL AFTER detail,
  ADD COLUMN nilai_baru TEXT NULL AFTER nilai_lama;

-- ===== TABEL BARU =====
CREATE TABLE pengaturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kunci VARCHAR(100) NOT NULL,
  nilai TEXT NOT NULL,
  diubah_oleh INT NULL,
  diubah_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pengaturan_kunci (kunci),
  KEY idx_pengaturan_pengubah (diubah_oleh),
  CONSTRAINT fk_pengaturan_pengubah FOREIGN KEY (diubah_oleh) REFERENCES pengguna(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE periode (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bulan CHAR(7) NOT NULL,
  status ENUM('dibuka','ditutup') NOT NULL DEFAULT 'dibuka',
  ditutup_oleh INT NULL,
  ditutup_pada DATETIME NULL,
  dibuka_ulang_oleh INT NULL,
  dibuka_ulang_pada DATETIME NULL,
  alasan_buka_ulang TEXT NULL,
  UNIQUE KEY uq_periode_bulan (bulan),
  KEY idx_periode_status (status),
  KEY idx_periode_ditutup_oleh (ditutup_oleh),
  KEY idx_periode_dibuka_ulang_oleh (dibuka_ulang_oleh),
  CONSTRAINT fk_periode_ditutup_oleh FOREIGN KEY (ditutup_oleh) REFERENCES pengguna(id) ON DELETE SET NULL,
  CONSTRAINT fk_periode_dibuka_ulang_oleh FOREIGN KEY (dibuka_ulang_oleh) REFERENCES pengguna(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengumuman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(60) NULL,
  isi VARCHAR(280) NOT NULL,
  tipe ENUM('info','penting') NOT NULL DEFAULT 'info',
  tampil_mulai DATE NOT NULL,
  tampil_sampai DATE NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 0,
  dibuat_oleh INT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  diubah_oleh INT NULL,
  diubah_pada DATETIME NULL,
  KEY idx_pengumuman_aktif (aktif, tampil_mulai, tampil_sampai),
  KEY idx_pengumuman_dibuat_oleh (dibuat_oleh),
  KEY idx_pengumuman_diubah_oleh (diubah_oleh),
  CONSTRAINT fk_pengumuman_dibuat_oleh FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id) ON DELETE SET NULL,
  CONSTRAINT fk_pengumuman_diubah_oleh FOREIGN KEY (diubah_oleh) REFERENCES pengguna(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE riwayat_penugasan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NOT NULL,
  jabatan_id INT NOT NULL,
  regu_id INT NULL,
  berlaku_mulai CHAR(7) NOT NULL,
  dibuat_oleh INT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_riwayat_karyawan_berlaku (karyawan_id, berlaku_mulai),
  KEY idx_riwayat_karyawan (karyawan_id, berlaku_mulai),
  KEY idx_riwayat_jabatan (jabatan_id),
  KEY idx_riwayat_regu (regu_id),
  KEY idx_riwayat_dibuat_oleh (dibuat_oleh),
  CONSTRAINT fk_riwayat_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id),
  CONSTRAINT fk_riwayat_jabatan FOREIGN KEY (jabatan_id) REFERENCES jabatan(id),
  CONSTRAINT fk_riwayat_regu FOREIGN KEY (regu_id) REFERENCES regu(id),
  CONSTRAINT fk_riwayat_dibuat_oleh FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== SEED AMAN (tidak menimpa nilai yang sudah diubah) =====
INSERT IGNORE INTO pengaturan (kunci, nilai, diubah_oleh, diubah_pada) VALUES
('nama_rumah_makan', 'Rumah Makan Saung Injuk', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('nama_cabang', 'Bojongsari', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('alamat', 'Bojongsari, Cijeruk', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('nomor_telepon', '', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('periode_default', 'otomatis', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('tenggat_input_hari', '3', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('pengingat_tenggat_aktif', '1', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('skala_nilai_utama', '100', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('min_anggota_regu_tampil', '3', (SELECT id FROM pengguna WHERE username = 'admin'), NOW());

INSERT IGNORE INTO periode (bulan, status)
SELECT DISTINCT DATE_FORMAT(tanggal, '%Y-%m'), 'dibuka'
FROM kpi_realisasi;

-- Penugasan awal berlaku mulai bulan data realisasi pertama agar nilai periode lama tidak berubah.
INSERT IGNORE INTO riwayat_penugasan (karyawan_id, jabatan_id, regu_id, berlaku_mulai, dibuat_oleh, dibuat_pada)
SELECT
  k.id,
  k.jabatan_id,
  k.regu_id,
  COALESCE((SELECT DATE_FORMAT(MIN(r.tanggal), '%Y-%m') FROM kpi_realisasi r), DATE_FORMAT(CURDATE(), '%Y-%m')),
  (SELECT id FROM pengguna WHERE username = 'admin'),
  NOW()
FROM karyawan k;
