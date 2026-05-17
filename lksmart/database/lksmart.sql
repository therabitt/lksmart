-- Skema Database LKS Mart 2026
-- Berdasarkan dokumen ERD dan Struktur Database

CREATE DATABASE IF NOT EXISTS lksmart;
USE lksmart;

-- 1. Tabel User
CREATE TABLE IF NOT EXISTS tbl_user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  tipe_user VARCHAR(50) NOT NULL, -- Admin, Gudang, Kasir
  nama VARCHAR(50) NOT NULL,
  alamat VARCHAR(150) NOT NULL,
  username VARCHAR(50) NOT NULL,
  telepon VARCHAR(50) NOT NULL,
  password VARCHAR(50) NOT NULL
);

-- 2. Tabel Barang
CREATE TABLE IF NOT EXISTS tbl_barang (
  id_barang INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(50) NOT NULL,
  nama_barang VARCHAR(50) NOT NULL,
  expired_date DATE NOT NULL,
  jumlah_barang BIGINT NOT NULL,
  satuan VARCHAR(50) NOT NULL,
  harga_satuan BIGINT NOT NULL
);

-- 3. Tabel Pelanggan
CREATE TABLE IF NOT EXISTS tbl_pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  telepon VARCHAR(50) NOT NULL
);

-- 4. Tabel Transaksi
CREATE TABLE IF NOT EXISTS tbl_transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  no_transaksi VARCHAR(50) NOT NULL,
  tgl_transaksi DATE NOT NULL,
  nama_kasir VARCHAR(50),
  total_bayar BIGINT NOT NULL,
  id_user INT NOT NULL,
  id_pelanggan INT NOT NULL,
  id_barang INT NOT NULL,
  FOREIGN KEY (id_user) REFERENCES tbl_user(id_user) ON DELETE CASCADE,
  FOREIGN KEY (id_pelanggan) REFERENCES tbl_pelanggan(id_pelanggan) ON DELETE CASCADE,
  FOREIGN KEY (id_barang) REFERENCES tbl_barang(id_barang) ON DELETE CASCADE
);

-- 5. Tabel Log
CREATE TABLE IF NOT EXISTS tbl_log (
  id_log INT AUTO_INCREMENT PRIMARY KEY,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  aktivitas VARCHAR(50) NOT NULL,
  id_user INT NOT NULL,
  FOREIGN KEY (id_user) REFERENCES tbl_user(id_user) ON DELETE CASCADE
);

-- DUMMY DATA UNTUK TESTING
INSERT INTO tbl_user (tipe_user, nama, alamat, username, telepon, password) VALUES
('Admin', 'Administrator', 'Jl. Pusat', 'admin', '08111111', MD5('admin')),
('Gudang', 'Staff Gudang 1', 'Jl. Gudang', 'gudang1', '08222222', MD5('gudang')),
('Kasir', 'Staff Kasir 1', 'Jl. Kasir', 'kasir1', '08333333', MD5('kasir'));

INSERT INTO tbl_pelanggan (nama, telepon) VALUES
('Pelanggan Umum', '0'),
('Raditya', '08123456789');

INSERT INTO tbl_barang (kode_barang, nama_barang, expired_date, jumlah_barang, satuan, harga_satuan) VALUES
('BRG001', 'Fanta Strawberry', '2026-12-14', 100, 'Botol', 7000),
('BRG002', 'Fanta Melon', '2026-12-14', 100, 'Botol', 7000),
('BRG003', 'Milo', '2026-12-14', 50, 'Kotak', 6000);
