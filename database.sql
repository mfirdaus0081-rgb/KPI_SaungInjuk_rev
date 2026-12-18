-- KPI Saung Injuk (Revisi 2) - schema + seed data
-- Import: mysql -u root -p < database.sql
-- Database terpisah dari aplikasi versi sebelumnya agar data lama tidak tertimpa.
CREATE DATABASE IF NOT EXISTS kpi_saunginjuk_rev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kpi_saunginjuk_rev;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS riwayat_penugasan;
DROP TABLE IF EXISTS pengumuman;
DROP TABLE IF EXISTS periode;
DROP TABLE IF EXISTS pengaturan;
DROP TABLE IF EXISTS log_aktivitas;
DROP TABLE IF EXISTS login_percobaan;
DROP TABLE IF EXISTS pengesahan;
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS kpi_realisasi;
DROP TABLE IF EXISTS kpi_indikator;
DROP TABLE IF EXISTS pengguna;
DROP TABLE IF EXISTS nik_arsip;
DROP TABLE IF EXISTS karyawan;
DROP TABLE IF EXISTS regu;
DROP TABLE IF EXISTS jabatan;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE jabatan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE regu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jabatan_id INT NOT NULL,
  regu_id INT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  dihapus_pada DATETIME NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_karyawan_jabatan FOREIGN KEY (jabatan_id) REFERENCES jabatan(id),
  CONSTRAINT fk_karyawan_regu FOREIGN KEY (regu_id) REFERENCES regu(id),
  KEY idx_karyawan_jabatan (jabatan_id),
  KEY idx_karyawan_regu (regu_id),
  KEY idx_karyawan_aktif (aktif),
  KEY idx_karyawan_dihapus (dihapus_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- NIK yang pernah dipakai disimpan agar tidak bisa dipakai ulang setelah hapus permanen.
CREATE TABLE nik_arsip (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  dihapus_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('karyawan','kepala_cabang','pemilik','admin') NOT NULL,
  karyawan_id INT NULL,
  wajib_ganti_password TINYINT(1) NOT NULL DEFAULT 1,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pengguna_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE SET NULL,
  UNIQUE KEY uq_pengguna_karyawan (karyawan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kpi_indikator (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jabatan_id INT NOT NULL,
  kode VARCHAR(10) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  arah ENUM('naik','turun') NOT NULL,
  bobot DECIMAL(5,2) NOT NULL,
  target DECIMAL(10,2) NOT NULL,
  satuan VARCHAR(30) NOT NULL,
  tipe_data ENUM('persen','jumlah','rata_rata','langsung') NOT NULL,
  sumber ENUM('input','otomatis') NOT NULL DEFAULT 'input',
  CONSTRAINT fk_indikator_jabatan FOREIGN KEY (jabatan_id) REFERENCES jabatan(id),
  UNIQUE KEY uq_indikator (jabatan_id, kode),
  KEY idx_indikator_jabatan (jabatan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kpi_realisasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NOT NULL,
  indikator_id INT NOT NULL,
  tanggal DATE NOT NULL,
  pembilang DECIMAL(12,4) NOT NULL,
  penyebut DECIMAL(12,4) NULL,
  diubah_oleh INT NOT NULL,
  diubah_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_real_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id),
  CONSTRAINT fk_real_indikator FOREIGN KEY (indikator_id) REFERENCES kpi_indikator(id),
  CONSTRAINT fk_real_pengubah FOREIGN KEY (diubah_oleh) REFERENCES pengguna(id),
  UNIQUE KEY uq_real_karyawan_indikator_tanggal (karyawan_id, indikator_id, tanggal),
  KEY idx_real_karyawan_tanggal (karyawan_id, tanggal),
  KEY idx_real_indikator_tanggal (indikator_id, tanggal),
  KEY idx_real_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NOT NULL,
  periode CHAR(7) NOT NULL,
  pengirim_id INT NOT NULL,
  tipe ENUM('catatan','tanggapan') NOT NULL,
  isi TEXT NOT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fb_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id),
  CONSTRAINT fk_fb_pengirim FOREIGN KEY (pengirim_id) REFERENCES pengguna(id),
  KEY idx_fb_karyawan_periode (karyawan_id, periode, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pengesahan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  periode CHAR(7) NOT NULL,
  karyawan_id INT NOT NULL,
  disahkan_oleh INT NOT NULL,
  catatan TEXT NULL,
  disahkan_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sah_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id),
  CONSTRAINT fk_sah_oleh FOREIGN KEY (disahkan_oleh) REFERENCES pengguna(id),
  UNIQUE KEY uq_sah_periode_karyawan (periode, karyawan_id),
  KEY idx_sah_periode (periode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_percobaan (
  username VARCHAR(50) NOT NULL PRIMARY KEY,
  jumlah_gagal TINYINT UNSIGNED NOT NULL DEFAULT 0,
  terkunci_sampai DATETIME NULL,
  diperbarui_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE log_aktivitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pengguna_id INT NULL,
  aksi VARCHAR(50) NOT NULL,
  detail TEXT NULL,
  nilai_lama TEXT NULL,
  nilai_baru TEXT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_pengguna FOREIGN KEY (pengguna_id) REFERENCES pengguna(id) ON DELETE SET NULL,
  KEY idx_log_aksi (aksi, id),
  KEY idx_log_pengguna (pengguna_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- ===== MASTER DATA =====
INSERT INTO jabatan (id, nama) VALUES
(1,'Kasir'),(2,'Dapur'),(3,'Ketua Regu Dapur'),(4,'Waiters'),
(5,'Ketua Regu Waiters'),(6,'Kebersihan dan Operasional'),(7,'Admin dan Creative'),(8,'Kepala Cabang');

INSERT INTO regu (id, nama) VALUES
(1,'Regu Dapur'),(2,'Regu Waiters'),(3,'Kebersihan dan Operasional'),(4,'Kasir');

INSERT INTO karyawan (id, nik, nama, jabatan_id, regu_id, aktif) VALUES
(1,'SI-001','Asep Ramdani',1,4,1),
(2,'SI-002','Lilis Suryani',1,4,1),
(3,'SI-003','Ujang Hidayat',2,1,1),
(4,'SI-004','Dedi Supriadi',2,1,1),
(5,'SI-005','Yayan Nurjaman',2,1,1),
(6,'SI-006','Entin Kartini',2,1,1),
(7,'SI-007','Iwan Setiawan',2,1,1),
(8,'SI-008','Neneng Rosdiana',2,1,1),
(9,'SI-009','Cecep Gunawan',2,1,1),
(10,'SI-010','Rina Marlina',2,1,1),
(11,'SI-011','Dadang Permana',2,1,1),
(12,'SI-012','Siti Aisyah',2,1,1),
(13,'SI-013','Agus Salim',2,1,1),
(14,'SI-014','Euis Komalasari',2,1,1),
(15,'SI-015','Hendra Kusumah',3,1,1),
(16,'SI-016','Rizki Maulana',4,2,1),
(17,'SI-017','Dewi Lestari',4,2,1),
(18,'SI-018','Fajar Nugraha',4,2,1),
(19,'SI-019','Tini Haryati',4,2,1),
(20,'SI-020','Bayu Prasetyo',4,2,1),
(21,'SI-021','Santi Wulandari',4,2,1),
(22,'SI-022','Gilang Ramadhan',4,2,1),
(23,'SI-023','Ani Rahayu',4,2,1),
(24,'SI-024','Yusuf Maulidi',5,2,1),
(25,'SI-025','Maman Sulaeman',6,3,1),
(26,'SI-026','Ade Rohmat',6,3,1),
(27,'SI-027','Nurhasanah',6,3,1),
(28,'SI-028','Tatang Sutisna',6,3,1),
(29,'SI-029','Putri Andini',7,NULL,1),
(30,'SI-030','Budi Santoso',8,NULL,1);

-- ===== KPI INDIKATOR (bobot dalam %, target sesuai satuan) =====
INSERT INTO kpi_indikator (jabatan_id,kode,nama,arah,bobot,target,satuan,tipe_data,sumber) VALUES
(1,'K1','Akurasi transaksi','naik',30,99,'%','persen','input'),
(1,'K2','Selisih kas','turun',25,2,'kali','jumlah','input'),
(1,'K3','Pelayanan sesuai SOP','naik',20,90,'%','persen','input'),
(1,'K4','Kehadiran tepat waktu','naik',15,100,'%','persen','input'),
(1,'K5','Laporan tutup kasir tepat waktu','naik',10,100,'%','persen','input'),
(2,'K1','Rasa dan porsi sesuai standar','naik',30,95,'%','persen','input'),
(2,'K2','Pesanan tersaji <=20 menit','naik',25,90,'%','persen','input'),
(2,'K3','Kebersihan dan keamanan pangan','naik',20,95,'%','persen','input'),
(2,'K4','Bahan terbuang','turun',15,5,'%','persen','input'),
(2,'K5','Kehadiran tepat waktu','naik',10,100,'%','persen','input'),
(3,'K1','Pesanan regu tersaji <=20 menit','naik',25,90,'%','persen','input'),
(3,'K2','Komplain makanan','turun',25,5,'kali','jumlah','input'),
(3,'K3','Bahan terbuang regu','turun',20,5,'%','persen','input'),
(3,'K4','Kepatuhan SOP regu','naik',20,95,'%','persen','input'),
(3,'K5','Briefing harian terlaksana','naik',10,100,'%','persen','input'),
(4,'K1','Kepuasan pelanggan (skala 5)','naik',30,4.5,'skala 5','rata_rata','input'),
(4,'K2','Ketepatan pesanan','naik',25,98,'%','persen','input'),
(4,'K3','Pelayanan sesuai SOP','naik',20,90,'%','persen','input'),
(4,'K4','Meja dibersihkan <=5 menit','naik',15,90,'%','persen','input'),
(4,'K5','Kehadiran tepat waktu','naik',10,100,'%','persen','input'),
(5,'K1','Kepuasan pelanggan regu (skala 5)','naik',30,4.5,'skala 5','rata_rata','input'),
(5,'K2','Komplain pelayanan','turun',25,5,'kali','jumlah','input'),
(5,'K3','Kepatuhan SOP regu','naik',20,90,'%','persen','input'),
(5,'K4','Briefing harian terlaksana','naik',15,100,'%','persen','input'),
(5,'K5','Kehadiran tepat waktu','naik',10,100,'%','persen','input'),
(6,'K1','Checklist kebersihan area dan toilet','naik',35,95,'%','persen','input'),
(6,'K2','Komplain kebersihan','turun',25,4,'kali','jumlah','input'),
(6,'K3','Tugas operasional tepat waktu','naik',25,90,'%','persen','input'),
(6,'K4','Kehadiran tepat waktu','naik',15,100,'%','persen','input'),
(7,'K1','Akurasi data dan laporan','naik',25,98,'%','persen','input'),
(7,'K2','Laporan tepat waktu','naik',20,100,'%','persen','input'),
(7,'K3','Konten terbit','naik',25,20,'konten','jumlah','input'),
(7,'K4','Engagement media sosial','naik',20,5,'%','langsung','input'),
(7,'K5','Kehadiran tepat waktu','naik',10,100,'%','persen','input'),
(8,'K1','Pencapaian target omzet','naik',35,100,'%','langsung','input'),
(8,'K2','Food cost terhadap penjualan','turun',20,35,'%','langsung','input'),
(8,'K3','Kepuasan pelanggan cabang (skala 5)','naik',20,4.5,'skala 5','langsung','input'),
(8,'K4','Rata-rata nilai KPI karyawan (skala 100)','naik',15,80,'poin','langsung','otomatis'),
(8,'K5','Pergantian karyawan per bulan','turun',10,1,'orang','langsung','input');

-- ===== AKUN PENGGUNA =====
-- Password sementara awal dibuat acak dan disimpan di luar repo.
-- Semua akun wajib mengganti password pada login pertama.
INSERT INTO pengguna (username,password_hash,role,karyawan_id,wajib_ganti_password) VALUES
('SI-001','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',1,1),
('SI-002','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',2,1),
('SI-003','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',3,1),
('SI-004','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',4,1),
('SI-005','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',5,1),
('SI-006','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',6,1),
('SI-007','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',7,1),
('SI-008','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',8,1),
('SI-009','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',9,1),
('SI-010','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',10,1),
('SI-011','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',11,1),
('SI-012','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',12,1),
('SI-013','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',13,1),
('SI-014','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',14,1),
('SI-015','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',15,1),
('SI-016','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',16,1),
('SI-017','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',17,1),
('SI-018','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',18,1),
('SI-019','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',19,1),
('SI-020','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',20,1),
('SI-021','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',21,1),
('SI-022','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',22,1),
('SI-023','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',23,1),
('SI-024','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',24,1),
('SI-025','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',25,1),
('SI-026','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',26,1),
('SI-027','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',27,1),
('SI-028','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',28,1),
('SI-029','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','karyawan',29,1),
('SI-030','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','kepala_cabang',30,1),
('pemilik','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','pemilik',NULL,1),
('admin','$2y$10$.ei96OOvGbbMJBoW9Oxdiem6liIRPECMNS9TDoGqfmmZbK4YXPS0C','admin',NULL,1);

-- ===== DATA REALISASI CONTOH (periode 2026-11, ringkasan bulanan) =====
-- K4 Kepala Cabang (SI-030) TIDAK diseed: dihitung otomatis dari 29 karyawan lain.
INSERT INTO kpi_realisasi (karyawan_id,indikator_id,tanggal,pembilang,penyebut,diubah_oleh,diubah_pada) VALUES
((SELECT id FROM karyawan WHERE nik='SI-001'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-001' AND i.kode='K1'), '2026-11-01', 85.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-001'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-001' AND i.kode='K2'), '2026-11-01', 4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-001'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-001' AND i.kode='K3'), '2026-11-01', 91.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-001'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-001' AND i.kode='K4'), '2026-11-01', 96.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-001'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-001' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-002'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-002' AND i.kode='K1'), '2026-11-01', 99.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-002'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-002' AND i.kode='K2'), '2026-11-01', 5, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-002'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-002' AND i.kode='K3'), '2026-11-01', 86.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-002'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-002' AND i.kode='K4'), '2026-11-01', 92, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-002'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-002' AND i.kode='K5'), '2026-11-01', 94.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-003'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-003' AND i.kode='K1'), '2026-11-01', 95, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-003'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-003' AND i.kode='K2'), '2026-11-01', 88.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-003'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-003' AND i.kode='K3'), '2026-11-01', 88.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-003'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-003' AND i.kode='K4'), '2026-11-01', 6.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-003'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-003' AND i.kode='K5'), '2026-11-01', 92.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-004'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-004' AND i.kode='K1'), '2026-11-01', 79.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-004'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-004' AND i.kode='K2'), '2026-11-01', 77, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-004'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-004' AND i.kode='K3'), '2026-11-01', 85, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-004'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-004' AND i.kode='K4'), '2026-11-01', 3.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-004'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-004' AND i.kode='K5'), '2026-11-01', 84.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-005'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-005' AND i.kode='K1'), '2026-11-01', 95.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-005'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-005' AND i.kode='K2'), '2026-11-01', 84, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-005'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-005' AND i.kode='K3'), '2026-11-01', 85.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-005'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-005' AND i.kode='K4'), '2026-11-01', 5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-005'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-005' AND i.kode='K5'), '2026-11-01', 90.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-006'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-006' AND i.kode='K1'), '2026-11-01', 97.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-006'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-006' AND i.kode='K2'), '2026-11-01', 81.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-006'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-006' AND i.kode='K3'), '2026-11-01', 86.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-006'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-006' AND i.kode='K4'), '2026-11-01', 6.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-006'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-006' AND i.kode='K5'), '2026-11-01', 96.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-007'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-007' AND i.kode='K1'), '2026-11-01', 92.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-007'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-007' AND i.kode='K2'), '2026-11-01', 77.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-007'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-007' AND i.kode='K3'), '2026-11-01', 89.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-007'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-007' AND i.kode='K4'), '2026-11-01', 4.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-007'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-007' AND i.kode='K5'), '2026-11-01', 86.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-008'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-008' AND i.kode='K1'), '2026-11-01', 91.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-008'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-008' AND i.kode='K2'), '2026-11-01', 87.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-008'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-008' AND i.kode='K3'), '2026-11-01', 85.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-008'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-008' AND i.kode='K4'), '2026-11-01', 6.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-008'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-008' AND i.kode='K5'), '2026-11-01', 91, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-009'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-009' AND i.kode='K1'), '2026-11-01', 88.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-009'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-009' AND i.kode='K2'), '2026-11-01', 77.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-009'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-009' AND i.kode='K3'), '2026-11-01', 95.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-009'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-009' AND i.kode='K4'), '2026-11-01', 5.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-009'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-009' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-010'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-010' AND i.kode='K1'), '2026-11-01', 87.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-010'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-010' AND i.kode='K2'), '2026-11-01', 89.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-010'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-010' AND i.kode='K3'), '2026-11-01', 95.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-010'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-010' AND i.kode='K4'), '2026-11-01', 6.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-010'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-010' AND i.kode='K5'), '2026-11-01', 91.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-011'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-011' AND i.kode='K1'), '2026-11-01', 89.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-011'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-011' AND i.kode='K2'), '2026-11-01', 90, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-011'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-011' AND i.kode='K3'), '2026-11-01', 90, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-011'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-011' AND i.kode='K4'), '2026-11-01', 7.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-011'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-011' AND i.kode='K5'), '2026-11-01', 93.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-012'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-012' AND i.kode='K1'), '2026-11-01', 94.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-012'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-012' AND i.kode='K2'), '2026-11-01', 85.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-012'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-012' AND i.kode='K3'), '2026-11-01', 93.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-012'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-012' AND i.kode='K4'), '2026-11-01', 6.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-012'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-012' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-013'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-013' AND i.kode='K1'), '2026-11-01', 89.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-013'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-013' AND i.kode='K2'), '2026-11-01', 87.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-013'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-013' AND i.kode='K3'), '2026-11-01', 92.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-013'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-013' AND i.kode='K4'), '2026-11-01', 5.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-013'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-013' AND i.kode='K5'), '2026-11-01', 86.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-014'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-014' AND i.kode='K1'), '2026-11-01', 95.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-014'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-014' AND i.kode='K2'), '2026-11-01', 90.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-014'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-014' AND i.kode='K3'), '2026-11-01', 82, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-014'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-014' AND i.kode='K4'), '2026-11-01', 6.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-014'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-014' AND i.kode='K5'), '2026-11-01', 96.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-015'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-015' AND i.kode='K1'), '2026-11-01', 87.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-015'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-015' AND i.kode='K2'), '2026-11-01', 7, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-015'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-015' AND i.kode='K3'), '2026-11-01', 4.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-015'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-015' AND i.kode='K4'), '2026-11-01', 87.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-015'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-015' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-016'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-016' AND i.kode='K1'), '2026-11-01', 4.3, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-016'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-016' AND i.kode='K2'), '2026-11-01', 94.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-016'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-016' AND i.kode='K3'), '2026-11-01', 87.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-016'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-016' AND i.kode='K4'), '2026-11-01', 89.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-016'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-016' AND i.kode='K5'), '2026-11-01', 91.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-017'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-017' AND i.kode='K1'), '2026-11-01', 4.2, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-017'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-017' AND i.kode='K2'), '2026-11-01', 97.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-017'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-017' AND i.kode='K3'), '2026-11-01', 75.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-017'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-017' AND i.kode='K4'), '2026-11-01', 78.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-017'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-017' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-018'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-018' AND i.kode='K1'), '2026-11-01', 4.6, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-018'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-018' AND i.kode='K2'), '2026-11-01', 97.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-018'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-018' AND i.kode='K3'), '2026-11-01', 91.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-018'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-018' AND i.kode='K4'), '2026-11-01', 81.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-018'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-018' AND i.kode='K5'), '2026-11-01', 87.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-019'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-019' AND i.kode='K1'), '2026-11-01', 4.4, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-019'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-019' AND i.kode='K2'), '2026-11-01', 91, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-019'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-019' AND i.kode='K3'), '2026-11-01', 88.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-019'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-019' AND i.kode='K4'), '2026-11-01', 84.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-019'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-019' AND i.kode='K5'), '2026-11-01', 92.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-020'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-020' AND i.kode='K1'), '2026-11-01', 4.4, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-020'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-020' AND i.kode='K2'), '2026-11-01', 82.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-020'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-020' AND i.kode='K3'), '2026-11-01', 80.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-020'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-020' AND i.kode='K4'), '2026-11-01', 83.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-020'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-020' AND i.kode='K5'), '2026-11-01', 99.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-021'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-021' AND i.kode='K1'), '2026-11-01', 4.3, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-021'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-021' AND i.kode='K2'), '2026-11-01', 95.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-021'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-021' AND i.kode='K3'), '2026-11-01', 92.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-021'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-021' AND i.kode='K4'), '2026-11-01', 80, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-021'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-021' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-022'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-022' AND i.kode='K1'), '2026-11-01', 4.1, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-022'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-022' AND i.kode='K2'), '2026-11-01', 90.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-022'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-022' AND i.kode='K3'), '2026-11-01', 88, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-022'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-022' AND i.kode='K4'), '2026-11-01', 91.7, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-022'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-022' AND i.kode='K5'), '2026-11-01', 96.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-023'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-023' AND i.kode='K1'), '2026-11-01', 4.5, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-023'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-023' AND i.kode='K2'), '2026-11-01', 89.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-023'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-023' AND i.kode='K3'), '2026-11-01', 78.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-023'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-023' AND i.kode='K4'), '2026-11-01', 90.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-023'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-023' AND i.kode='K5'), '2026-11-01', 86.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-024'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-024' AND i.kode='K1'), '2026-11-01', 4.5, 1, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-024'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-024' AND i.kode='K2'), '2026-11-01', 4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-024'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-024' AND i.kode='K3'), '2026-11-01', 75.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-024'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-024' AND i.kode='K4'), '2026-11-01', 95, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-024'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-024' AND i.kode='K5'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-025'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-025' AND i.kode='K1'), '2026-11-01', 81.3, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-025'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-025' AND i.kode='K2'), '2026-11-01', 4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-025'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-025' AND i.kode='K3'), '2026-11-01', 79.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-025'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-025' AND i.kode='K4'), '2026-11-01', 95.8, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-026'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-026' AND i.kode='K1'), '2026-11-01', 93.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-026'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-026' AND i.kode='K2'), '2026-11-01', 4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-026'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-026' AND i.kode='K3'), '2026-11-01', 87, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-026'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-026' AND i.kode='K4'), '2026-11-01', 96.1, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-027'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-027' AND i.kode='K1'), '2026-11-01', 82.6, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-027'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-027' AND i.kode='K2'), '2026-11-01', 4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-027'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-027' AND i.kode='K3'), '2026-11-01', 87, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-027'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-027' AND i.kode='K4'), '2026-11-01', 94.9, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-028'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-028' AND i.kode='K1'), '2026-11-01', 96.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-028'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-028' AND i.kode='K2'), '2026-11-01', 5, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-028'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-028' AND i.kode='K3'), '2026-11-01', 87.4, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-028'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-028' AND i.kode='K4'), '2026-11-01', 100, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-029'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-029' AND i.kode='K1'), '2026-11-01', 92.5, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-029'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-029' AND i.kode='K2'), '2026-11-01', 93, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-029'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-029' AND i.kode='K3'), '2026-11-01', 16, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-029'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-029' AND i.kode='K4'), '2026-11-01', 4.5, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-029'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-029' AND i.kode='K5'), '2026-11-01', 97.2, 100, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-030'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-030' AND i.kode='K1'), '2026-11-01', 94.4, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-030'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-030' AND i.kode='K2'), '2026-11-01', 36, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-030'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-030' AND i.kode='K3'), '2026-11-01', 4.3, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00'),
((SELECT id FROM karyawan WHERE nik='SI-030'), (SELECT i.id FROM kpi_indikator i JOIN karyawan k ON k.jabatan_id=i.jabatan_id WHERE k.nik='SI-030' AND i.kode='K5'), '2026-11-01', 1, NULL, (SELECT id FROM pengguna WHERE username='SI-030'), '2026-11-30 10:00:00');

-- ===== PENGATURAN AWAL (design-system v0.5) =====
INSERT INTO pengaturan (kunci, nilai, diubah_oleh, diubah_pada) VALUES
('nama_rumah_makan', 'Rumah Makan Saung Injuk', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('nama_cabang', 'Bojongsari', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('alamat', 'Bojongsari, Cijeruk', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('nomor_telepon', '', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('periode_default', 'otomatis', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('tenggat_input_hari', '3', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('pengingat_tenggat_aktif', '1', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('skala_nilai_utama', '100', (SELECT id FROM pengguna WHERE username = 'admin'), NOW()),
('min_anggota_regu_tampil', '3', (SELECT id FROM pengguna WHERE username = 'admin'), NOW());

-- ===== PERIODE AWAL DARI DATA REALISASI =====
INSERT INTO periode (bulan, status)
SELECT DISTINCT DATE_FORMAT(tanggal, '%Y-%m'), 'dibuka'
FROM kpi_realisasi;

-- ===== RIWAYAT PENUGASAN AWAL =====
-- Penugasan awal berlaku mulai bulan data realisasi pertama agar nilai periode lama tidak berubah.
INSERT INTO riwayat_penugasan (karyawan_id, jabatan_id, regu_id, berlaku_mulai, dibuat_oleh, dibuat_pada)
SELECT
  k.id,
  k.jabatan_id,
  k.regu_id,
  COALESCE((SELECT DATE_FORMAT(MIN(r.tanggal), '%Y-%m') FROM kpi_realisasi r), DATE_FORMAT(CURDATE(), '%Y-%m')),
  (SELECT id FROM pengguna WHERE username = 'admin'),
  NOW()
FROM karyawan k;
