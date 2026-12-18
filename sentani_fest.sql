-- ============================================================
-- Sentani Fest: Sistem Informasi Festival Danau Sentani
-- Basis data MariaDB/MySQL (InnoDB, utf8mb4)
-- Impor berkas ini melalui phpMyAdmin/HeidiSQL atau perintah:
--   mysql -u root < sentani_fest.sql
-- Seluruh data awal adalah DATA CONTOH untuk demonstrasi.
-- Tanggal acara dibuat relatif terhadap tanggal impor (CURDATE()).
-- ============================================================

CREATE DATABASE IF NOT EXISTS sentani_fest CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sentani_fest;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS tiket_terbit;
DROP TABLE IF EXISTS detail_pemesanan;
DROP TABLE IF EXISTS pemesanan;
DROP TABLE IF EXISTS jenis_tiket;
DROP TABLE IF EXISTS acara;
DROP TABLE IF EXISTS lokasi;
DROP TABLE IF EXISTS kategori_acara;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- 1. users
-- ------------------------------------------------------------
CREATE TABLE users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username   VARCHAR(50)  NOT NULL,
    email      VARCHAR(100) NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin','panitia','petugas') NOT NULL DEFAULT 'petugas',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 2. kategori_acara
-- ------------------------------------------------------------
CREATE TABLE kategori_acara (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_kategori VARCHAR(60)  NOT NULL,
    keterangan    VARCHAR(255) NULL,
    created_at    DATETIME NULL,
    updated_at    DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 3. lokasi
-- ------------------------------------------------------------
CREATE TABLE lokasi (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_lokasi VARCHAR(100) NOT NULL,
    kampung     VARCHAR(100) NOT NULL,
    kapasitas   INT UNSIGNED NOT NULL DEFAULT 100,
    keterangan  VARCHAR(255) NULL,
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_lokasi_nama (nama_lokasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 4. acara
-- ------------------------------------------------------------
CREATE TABLE acara (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_acara  VARCHAR(30)  NOT NULL,
    nama_acara  VARCHAR(150) NOT NULL,
    kategori_id INT UNSIGNED NOT NULL,
    lokasi_id   INT UNSIGNED NOT NULL,
    tanggal     DATE NOT NULL,
    jam_mulai   TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    deskripsi   TEXT NULL,
    status      ENUM('draf','dibuka','selesai') NOT NULL DEFAULT 'draf',
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_acara_kode (kode_acara),
    KEY idx_acara_tanggal (tanggal),
    CONSTRAINT fk_acara_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_acara (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_acara_lokasi   FOREIGN KEY (lokasi_id)   REFERENCES lokasi (id)         ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 5. jenis_tiket
-- ------------------------------------------------------------
CREATE TABLE jenis_tiket (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    acara_id   INT UNSIGNED NOT NULL,
    nama_tiket VARCHAR(60)  NOT NULL,
    harga      DECIMAL(12,2) NOT NULL DEFAULT 0,
    kuota      INT NOT NULL DEFAULT 0,
    terjual    INT NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tiket_acara_nama (acara_id, nama_tiket),
    CONSTRAINT fk_tiket_acara FOREIGN KEY (acara_id) REFERENCES acara (id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 6. pemesanan
-- ------------------------------------------------------------
CREATE TABLE pemesanan (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_pesanan    VARCHAR(30)  NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    nama_pengunjung VARCHAR(100) NOT NULL,
    no_hp           VARCHAR(20)  NOT NULL,
    asal_daerah     VARCHAR(80)  NULL,
    total           DECIMAL(14,2) NOT NULL DEFAULT 0,
    jumlah_bayar    DECIMAL(14,2) NOT NULL DEFAULT 0,
    kembalian       DECIMAL(14,2) NOT NULL DEFAULT 0,
    metode          ENUM('tunai','qris','transfer') NOT NULL DEFAULT 'tunai',
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pemesanan_kode (kode_pesanan),
    CONSTRAINT fk_pemesanan_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 7. detail_pemesanan
-- ------------------------------------------------------------
CREATE TABLE detail_pemesanan (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pemesanan_id   INT UNSIGNED NOT NULL,
    jenis_tiket_id INT UNSIGNED NOT NULL,
    jumlah         INT NOT NULL,
    harga_satuan   DECIMAL(12,2) NOT NULL,
    subtotal       DECIMAL(14,2) NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_dp_pemesanan FOREIGN KEY (pemesanan_id)   REFERENCES pemesanan (id)   ON DELETE CASCADE  ON UPDATE CASCADE,
    CONSTRAINT fk_dp_tiket     FOREIGN KEY (jenis_tiket_id) REFERENCES jenis_tiket (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 8. tiket_terbit (satu baris untuk setiap lembar tiket)
-- ------------------------------------------------------------
CREATE TABLE tiket_terbit (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pemesanan_id   INT UNSIGNED NOT NULL,
    jenis_tiket_id INT UNSIGNED NOT NULL,
    kode_tiket     VARCHAR(30)  NOT NULL,
    checkin_at     DATETIME NULL,
    checkin_by     INT UNSIGNED NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tiket_kode (kode_tiket),
    CONSTRAINT fk_tt_pemesanan FOREIGN KEY (pemesanan_id)   REFERENCES pemesanan (id)   ON DELETE CASCADE  ON UPDATE CASCADE,
    CONSTRAINT fk_tt_jenis     FOREIGN KEY (jenis_tiket_id) REFERENCES jenis_tiket (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_tt_user      FOREIGN KEY (checkin_by)     REFERENCES users (id)       ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATA AWAL
-- ============================================================

-- Akun: admin/admin123, panitia/panitia123, petugas/petugas123
INSERT INTO users (id, username, email, password, role, created_at, updated_at) VALUES
(1, 'admin',   'admin@sentanifest.test',   '$2y$10$ggf9PGaoVD0H491h38w5OOPVyndT89wJwhl3E0C45ACxPG89E3Yc2', 'admin',   NOW(), NOW()),
(2, 'panitia', 'panitia@sentanifest.test', '$2y$10$UUU5tw046OKWJ8.AMMMp0.DcYR8gmcx35VT5SlhUoPjA7y3ug0DxC', 'panitia', NOW(), NOW()),
(3, 'petugas', 'petugas@sentanifest.test', '$2y$10$zM3OoijEix/8GDUACeBwlOHbr.S/zBoyvR8AmPeXajDHf6piEH1Vq', 'petugas', NOW(), NOW());

INSERT INTO kategori_acara (id, nama_kategori, keterangan, created_at, updated_at) VALUES
(1, 'Tari Adat',              'Tarian tradisional, termasuk tari di atas perahu.', NOW(), NOW()),
(2, 'Musik dan Lagu Daerah',  'Pagelaran musik, tifa, dan lagu daerah Papua.',      NOW(), NOW()),
(3, 'Lomba Perahu',           'Perlombaan perahu dayung di perairan danau.',        NOW(), NOW()),
(4, 'Kuliner dan Kerajinan',  'Bazar makanan khas dan kerajinan tangan.',           NOW(), NOW()),
(5, 'Upacara Adat',           'Rangkaian upacara adat masyarakat Sentani.',         NOW(), NOW()),
(6, 'Pameran Budaya',         'Pameran seni rupa, termasuk lukisan kulit kayu.',    NOW(), NOW());

INSERT INTO lokasi (id, nama_lokasi, kampung, kapasitas, keterangan, created_at, updated_at) VALUES
(1, 'Panggung Utama Khalkote',   'Khalkote, Distrik Sentani Timur', 2000, 'Panggung pertunjukan utama di tepi danau.',        NOW(), NOW()),
(2, 'Dermaga Khalkote',          'Khalkote, Distrik Sentani Timur',  800, 'Titik berangkat dan finis perahu festival.',       NOW(), NOW()),
(3, 'Pelataran Kuliner Khalkote','Khalkote, Distrik Sentani Timur',  600, 'Area bazar makanan khas dan kerajinan.',           NOW(), NOW()),
(4, 'Galeri Kampung Asei Besar', 'Asei Besar, Distrik Sentani Timur',150, 'Galeri lukisan kulit kayu di Pulau Asei.',        NOW(), NOW()),
(5, 'Balai Kampung Ayapo',       'Ayapo, Distrik Sentani Timur',     200, 'Balai pertemuan untuk pentas dan lokakarya.',      NOW(), NOW());

INSERT INTO acara (id, kode_acara, nama_acara, kategori_id, lokasi_id, tanggal, jam_mulai, jam_selesai, deskripsi, status, created_at, updated_at) VALUES
(1, 'FDS-001', 'Pembukaan Festival dan Tari Isosolo',        1, 2, CURDATE() + INTERVAL 3 DAY, '09:00', '12:00', 'Upacara pembukaan dan pertunjukan tari isosolo yang dibawakan di atas perahu besar khas Sentani.', 'dibuka', NOW(), NOW()),
(2, 'FDS-002', 'Lomba Perahu Dayung Antarkampung',           3, 2, CURDATE() + INTERVAL 4 DAY, '08:00', '15:00', 'Perlombaan perahu dayung yang diikuti perwakilan kampung di sekitar Danau Sentani.',            'dibuka', NOW(), NOW()),
(3, 'FDS-003', 'Pagelaran Musik dan Lagu Daerah Papua',      2, 1, CURDATE() + INTERVAL 4 DAY, '19:00', '22:30', 'Malam pentas musik, tifa, dan lagu daerah dari berbagai sanggar.',                             'dibuka', NOW(), NOW()),
(4, 'FDS-004', 'Pameran Lukisan Kulit Kayu Asei',            6, 4, CURDATE() + INTERVAL 3 DAY, '10:00', '16:00', 'Pameran dan demonstrasi pembuatan lukisan kulit kayu oleh pengrajin Kampung Asei.',                'dibuka', NOW(), NOW()),
(5, 'FDS-005', 'Bazar Kuliner Papeda dan Ikan Gabus',        4, 3, CURDATE() + INTERVAL 5 DAY, '10:00', '21:00', 'Bazar makanan khas, hasil kebun, dan kerajinan tangan masyarakat sekitar danau.',                 'dibuka', NOW(), NOW()),
(6, 'FDS-006', 'Upacara Adat Penyambutan Tamu',              5, 1, CURDATE() + INTERVAL 6 DAY, '09:00', '11:00', 'Upacara penyambutan tamu festival. Masih disusun panitia (draf).',                              'draf',   NOW(), NOW()),
(7, 'FDS-007', 'Malam Penutupan dan Tari Kolosal',           1, 1, CURDATE() + INTERVAL 7 DAY, '19:00', '23:00', 'Penutupan festival dengan tari kolosal dan pertunjukan kembang api.',                          'dibuka', NOW(), NOW()),
(8, 'FDS-008', 'Pentas Seni Pembuka Festival',               2, 1, CURDATE(),                  '16:00', '21:00', 'Pentas seni pembuka yang berlangsung hari ini (untuk uji check-in).',                           'dibuka', NOW(), NOW()),
(9, 'FDS-009', 'Gladi Bersih Tari Isosolo',                  1, 2, CURDATE() - INTERVAL 30 DAY,'09:00', '12:00', 'Gladi bersih tari isosolo (acara sudah selesai).',                                             'selesai',NOW(), NOW());

INSERT INTO jenis_tiket (id, acara_id, nama_tiket, harga, kuota, terjual, created_at, updated_at) VALUES
(1,  1, 'Umum',                  25000, 400, 2, NOW(), NOW()),
(2,  1, 'Pelajar/Mahasiswa',     15000, 200, 1, NOW(), NOW()),
(3,  1, 'Wisatawan Mancanegara', 75000,  50, 0, NOW(), NOW()),
(4,  2, 'Umum',                  20000, 300, 4, NOW(), NOW()),
(5,  2, 'Pelajar/Mahasiswa',     10000, 150, 0, NOW(), NOW()),
(6,  3, 'Umum',                  30000, 600, 0, NOW(), NOW()),
(7,  3, 'VIP Depan Panggung',   100000,  40, 0, NOW(), NOW()),
(8,  4, 'Umum',                  10000,  90, 2, NOW(), NOW()),
(9,  4, 'Pelajar/Mahasiswa',      5000,  50, 0, NOW(), NOW()),
(10, 5, 'Gratis',                    0, 500, 2, NOW(), NOW()),
(11, 6, 'Umum',                  20000, 300, 0, NOW(), NOW()),
(12, 7, 'Umum',                  25000, 500, 0, NOW(), NOW()),
(13, 8, 'Umum',                  15000, 200, 2, NOW(), NOW()),
(14, 8, 'Pelajar/Mahasiswa',     10000, 100, 0, NOW(), NOW());

-- Contoh pemesanan (dicatat oleh petugas, id 3)
INSERT INTO pemesanan (id, kode_pesanan, user_id, nama_pengunjung, no_hp, asal_daerah, total, jumlah_bayar, kembalian, metode, created_at, updated_at) VALUES
(1, CONCAT('PSN-', DATE_FORMAT(NOW() - INTERVAL 3 DAY, '%Y%m%d'), '-001'), 3, 'Maria Latuheru',  '081234567801', 'Kota Jayapura',     65000, 100000, 35000, 'tunai',    NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 3 DAY),
(2, CONCAT('PSN-', DATE_FORMAT(NOW() - INTERVAL 2 DAY, '%Y%m%d'), '-001'), 3, 'Yosua Mandowen',  '081234567802', 'Kabupaten Jayapura',80000,  80000,     0, 'qris',     NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 2 DAY),
(3, CONCAT('PSN-', DATE_FORMAT(NOW() - INTERVAL 1 DAY, '%Y%m%d'), '-001'), 3, 'Rina Setiawati',  '081234567803', 'Makassar',          20000,  20000,     0, 'transfer', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 1 DAY),
(4, CONCAT('PSN-', DATE_FORMAT(NOW(), '%Y%m%d'), '-001'),                  3, 'Dewi Anggraini',  '081234567804', 'Kota Jayapura',     30000,  50000, 20000, 'tunai',    NOW() - INTERVAL 1 HOUR, NOW() - INTERVAL 1 HOUR);

INSERT INTO detail_pemesanan (id, pemesanan_id, jenis_tiket_id, jumlah, harga_satuan, subtotal) VALUES
(1, 1, 1,  2, 25000, 50000),
(2, 1, 2,  1, 15000, 15000),
(3, 2, 4,  4, 20000, 80000),
(4, 3, 8,  2, 10000, 20000),
(5, 3, 10, 2,     0,     0),
(6, 4, 13, 2, 15000, 30000);

INSERT INTO tiket_terbit (id, pemesanan_id, jenis_tiket_id, kode_tiket, checkin_at, checkin_by) VALUES
(1,  1, 1,  'TKT-A1B2C3D4', NULL, NULL),
(2,  1, 1,  'TKT-A1B2C3D5', NULL, NULL),
(3,  1, 2,  'TKT-A1B2C3D6', NULL, NULL),
(4,  2, 4,  'TKT-B7C8D9E1', NULL, NULL),
(5,  2, 4,  'TKT-B7C8D9E2', NULL, NULL),
(6,  2, 4,  'TKT-B7C8D9E3', NULL, NULL),
(7,  2, 4,  'TKT-B7C8D9E4', NULL, NULL),
(8,  3, 8,  'TKT-C1D2E3F1', NULL, NULL),
(9,  3, 8,  'TKT-C1D2E3F2', NULL, NULL),
(10, 3, 10, 'TKT-C1D2E3F3', NULL, NULL),
(11, 3, 10, 'TKT-C1D2E3F4', NULL, NULL),
(12, 4, 13, 'TKT-D4E5F6A1', NOW() - INTERVAL 30 MINUTE, 3),
(13, 4, 13, 'TKT-D4E5F6A2', NULL, NULL);
