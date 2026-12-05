
-- ==========================================
-- DATABASE MEDASSET
-- Medical Asset Management System
-- Kelompok 15
-- ==========================================

CREATE DATABASE IF NOT EXISTS medasset;
USE medasset;

-- 1. TABEL KATEGORI
CREATE TABLE kategori (
    id_kategori VARCHAR(10) PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi_singkat TEXT
) ENGINE=InnoDB;

-- 2. TABEL LOKASI
CREATE TABLE lokasi (
    id_lokasi VARCHAR(10) PRIMARY KEY,
    nama_lokasi VARCHAR(100) NOT NULL,
    gedung VARCHAR(100),
    lantai VARCHAR(20),
    keterangan TEXT
) ENGINE=InnoDB;

-- 3. TABEL SUPPLIER
CREATE TABLE supplier (
    id_supplier VARCHAR(10) PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_telp VARCHAR(20),
    email VARCHAR(100)
) ENGINE=InnoDB;

-- 4. TABEL PETUGAS
CREATE TABLE petugas (
    id_petugas VARCHAR(10) PRIMARY KEY,
    nama_petugas VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_telp VARCHAR(20),
    role ENUM('admin', 'petugas') NOT NULL,
    status TINYINT DEFAULT 1
) ENGINE=InnoDB;

-- 5. TABEL ALAT MEDIS
CREATE TABLE alat_medis (
    id_alat VARCHAR(10) PRIMARY KEY,
    id_kategori VARCHAR(10) NOT NULL,
    id_lokasi VARCHAR(10) NOT NULL,
    kode_alat VARCHAR(30) NOT NULL UNIQUE,
    nama_alat VARCHAR(100) NOT NULL,
    merek VARCHAR(100),
    spesifikasi TEXT,
    satuan VARCHAR(30),

    FOREIGN KEY (id_kategori)
        REFERENCES kategori(id_kategori),

    FOREIGN KEY (id_lokasi)
        REFERENCES lokasi(id_lokasi)
) ENGINE=InnoDB;

-- 6. TABEL PENGADAAN
CREATE TABLE pengadaan (
    id_pengadaan VARCHAR(10) PRIMARY KEY,
    id_supplier VARCHAR(10) NOT NULL,
    id_petugas VARCHAR(10) NOT NULL,
    tanggal_pengadaan DATE NOT NULL,
    no_faktur VARCHAR(50),
    status_pengadaan ENUM(
        'draft',
        'diterima',
        'dibatalkan'
    ) DEFAULT 'draft',

    FOREIGN KEY (id_supplier)
        REFERENCES supplier(id_supplier),

    FOREIGN KEY (id_petugas)
        REFERENCES petugas(id_petugas)
) ENGINE=InnoDB;

-- 7. TABEL DETAIL PENGADAAN
CREATE TABLE detail_pengadaan (
    id_detail VARCHAR(10) PRIMARY KEY,
    id_pengadaan VARCHAR(10) NOT NULL,
    id_alat VARCHAR(10) NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (id_pengadaan)
        REFERENCES pengadaan(id_pengadaan),

    FOREIGN KEY (id_alat)
        REFERENCES alat_medis(id_alat)
) ENGINE=InnoDB;

-- 8. TABEL PEMINJAMAN
CREATE TABLE peminjaman (
    id_peminjaman VARCHAR(10) PRIMARY KEY,
    id_alat VARCHAR(10) NOT NULL,
    id_petugas VARCHAR(10) NOT NULL,
    nama_peminjam VARCHAR(100) NOT NULL,
    unit_peminjam VARCHAR(100),
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    jumlah_pinjam INT NOT NULL,
    jumlah_kembali INT DEFAULT 0,
    status_peminjaman ENUM(
        'dipinjam',
        'sebagian kembali',
        'selesai'
    ) DEFAULT 'dipinjam',

    FOREIGN KEY (id_alat)
        REFERENCES alat_medis(id_alat),

    FOREIGN KEY (id_petugas)
        REFERENCES petugas(id_petugas)
) ENGINE=InnoDB;

-- 9. TABEL PEMELIHARAAN
CREATE TABLE pemeliharaan (
    id_pemeliharaan VARCHAR(10) PRIMARY KEY,
    id_alat VARCHAR(10) NOT NULL,
    id_petugas VARCHAR(10) NOT NULL,
    tanggal_pemeliharaan DATE NOT NULL,
    jenis_pemeliharaan ENUM(
        'preventif',
        'korektif'
    ) NOT NULL,
    deskripsi_singkat TEXT,
    biaya DECIMAL(12,2) DEFAULT 0,
    status_pemeliharaan ENUM(
        'dijadwalkan',
        'proses',
        'selesai'
    ) DEFAULT 'dijadwalkan',

    FOREIGN KEY (id_alat)
        REFERENCES alat_medis(id_alat),

    FOREIGN KEY (id_petugas)
        REFERENCES petugas(id_petugas)
) ENGINE=InnoDB;
