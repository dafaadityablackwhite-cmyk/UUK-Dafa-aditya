-- Aplikasi Presensi Siswa - SMK TI Airlangga Samarinda
CREATE DATABASE IF NOT EXISTS presensi_siswa
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE presensi_siswa;

DROP TABLE IF EXISTS presensi;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS kelas;
DROP TABLE IF EXISTS users;

-- Urutan: tabel yang dirujuk dibuat lebih dulu
CREATE TABLE kelas (
  id_kelas   INT AUTO_INCREMENT PRIMARY KEY,
  nama_kelas VARCHAR(20) NOT NULL UNIQUE,
  jurusan    VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE siswa (
  nisn     CHAR(10) PRIMARY KEY,
  nama     VARCHAR(100) NOT NULL,
  alamat   VARCHAR(255) NULL,
  id_kelas INT NOT NULL,
  CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE presensi (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nisn          CHAR(10) NOT NULL,
  tanggal_waktu DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_presensi_siswa FOREIGN KEY (nisn)
    REFERENCES siswa(nisn) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE users (
  id_user  INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- SEEDER
INSERT INTO kelas (nama_kelas, jurusan) VALUES
 ('X PPLG 1',  'Pengembangan Perangkat Lunak dan Gim'),
 ('X PPLG 2',  'Pengembangan Perangkat Lunak dan Gim'),
 ('XI PPLG 1', 'Pengembangan Perangkat Lunak dan Gim'),
 ('XII PPLG 1','Pengembangan Perangkat Lunak dan Gim'),
 ('X TJKT 1',  'Teknik Jaringan Komputer dan Telekomunikasi');

-- Akun demo: admin / admin123 (hash bcrypt dari password_hash)
INSERT INTO users (username, password) VALUES
 ('admin', '$2y$12$MgIlUqiJZJNUkLaf1fvbfesgsMUMpuJ1P5Uxnl6UhV78bGdsOaLkK');

-- Contoh siswa (opsional, untuk memudahkan pengujian)
INSERT INTO siswa (nisn, nama, alamat, id_kelas) VALUES
 ('0012345678', 'Andi Pratama',  'Jl. Juanda, Samarinda', 1),
 ('0023456789', 'Siti Rahma',    'Jl. PM Noor, Samarinda', 1),
 ('0034567890', 'Budi Santoso',  NULL, 3);
