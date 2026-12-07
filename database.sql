CREATE DATABASE IF NOT EXISTS db_ekstrakurikuler CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ekstrakurikuler;

CREATE TABLE IF NOT EXISTS ekstrakurikuler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  deskripsi TEXT,
  jadwal VARCHAR(150),
  nama_pembina VARCHAR(100),
  foto VARCHAR(200),
  aktif TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS pendaftaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  nis_nisn VARCHAR(20) NOT NULL,
  kelas VARCHAR(20) NOT NULL,
  id_ekskul INT NOT NULL,
  no_hp VARCHAR(15),
  alasan TEXT,
  tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
  FOREIGN KEY (id_ekskul) REFERENCES ekstrakurikuler(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS berita (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  isi TEXT,
  gambar VARCHAR(200),
  tanggal DATE
);

CREATE TABLE IF NOT EXISTS galeri (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100),
  gambar VARCHAR(200) NOT NULL
);

-- Data contoh ekstrakurikuler. Kolom id dibuat otomatis oleh MySQL.
INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Futsal', 'Olahraga', 'Latihan teknik dasar, kerja sama tim, dan strategi bermain futsal.', 'kamis dan sabtu, sore', 'bang madai', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Futsal');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'PMR', 'Kesehatan', 'Belajar pertolongan pertama, kesehatan, dan kegiatan kemanusiaan.', 'Siang, tidak tentu', 'miss vivi', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'PMR');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Paskibra', 'Organisasi', 'Latihan baris-berbaris, kedisiplinan, kepemimpinan, dan tugas upacara.', 'sabtu dan rabu, Sore', 'pak arman', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Paskibra');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Bahasa Jepang', 'Bahasa', 'Belajar kosakata, percakapan dasar, dan budaya Jepang.', 'sabtu pagi', 'sensei atikoh', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Bahasa Jepang');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Bahasa Jerman', 'Bahasa', 'Belajar kosakata, percakapan dasar, dan budaya Jerman.', 'sabtu Siang', 'her ibrahim', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Bahasa Jerman');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Bahasa Inggris', 'Bahasa', 'Berlatih percakapan, kosakata, dan kemampuan bahasa Inggris.', 'sabtu pagi', 'sir seno', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Bahasa Inggris');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Basket', 'Olahraga', 'Latihan teknik dasar, strategi, dan kerja sama dalam permainan basket.', 'rabu dan sabtu, siang', 'her reyhan', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Basket');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Baspala', 'Organisasi', 'Belajar kegiatan alam, kerja sama, dan kepedulian terhadap lingkungan.', 'sore', 'pak arman', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Baspala');

INSERT INTO ekstrakurikuler (nama, kategori, deskripsi, jadwal, nama_pembina, foto, aktif)
SELECT 'Handball', 'Olahraga', 'Latihan teknik dasar, strategi, dan kerja sama dalam permainan bola tangan.', 'kamis, jumat dan sabtu, Sore', 'kak nanda', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM ekstrakurikuler WHERE nama = 'Handball');

INSERT INTO berita (judul, isi, gambar, tanggal)
SELECT 'Pendaftaran Ekstrakurikuler Dibuka', 'SMK Cibitung 1 membuka pendaftaran kegiatan ekstrakurikuler untuk tahun ajaran baru.', 'img/berita-1.jpg', CURDATE()
WHERE NOT EXISTS (SELECT 1 FROM berita WHERE judul = 'Pendaftaran Ekstrakurikuler Dibuka');
INSERT INTO berita (judul, isi, gambar, tanggal)
SELECT 'Siswa Raih Prestasi Lomba Sekolah', 'Tim ekstrakurikuler sekolah kembali mengukir prestasi pada kegiatan lomba daerah.', 'img/berita-2.jpg', CURDATE()
WHERE NOT EXISTS (SELECT 1 FROM berita WHERE judul = 'Siswa Raih Prestasi Lomba Sekolah');

INSERT INTO admin (username, password)
SELECT 'admin', '$2y$10$NZbagLw7ZzUxNbwMrJIpmuRU6AmcB.cg3WAprpRB/roOj29OYx9XC'
WHERE NOT EXISTS (SELECT 1 FROM admin WHERE username = 'admin');
