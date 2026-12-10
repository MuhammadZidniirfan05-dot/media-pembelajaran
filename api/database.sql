CREATE DATABASE IF NOT EXISTS media_pembelajaran
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE media_pembelajaran;

-- 1. Daftar Aplikasi (buah, hewan, dll.)
CREATE TABLE IF NOT EXISTS aplikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Akun Admin per Aplikasi (+ superadmin)
CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('superadmin', 'admin') NOT NULL DEFAULT 'admin',
  app_kode VARCHAR(50) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (app_kode) REFERENCES aplikasi(kode) ON DELETE SET NULL
);

-- 3. Tabel Profil, Capaian, Tujuan (per app_kode)
CREATE TABLE IF NOT EXISTS konten_pembelajaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_kode VARCHAR(50) NOT NULL DEFAULT 'buah',
  kunci VARCHAR(50) NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  poin TEXT NULL COMMENT 'Pisahkan tiap poin dengan karakter | (pipa)',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_app_kunci (app_kode, kunci)
);

-- 4. Tabel 2 Kategori Materi (per app_kode)
CREATE TABLE IF NOT EXISTS kategori_materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_kode VARCHAR(50) NOT NULL DEFAULT 'buah',
  kode VARCHAR(50) NOT NULL,
  nama VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  ikon VARCHAR(20) DEFAULT '📘',
  urutan INT NOT NULL DEFAULT 1,
  UNIQUE KEY uniq_app_kat (app_kode, kode)
);

-- 5. Tabel Slide Materi (per app_kode & kategori)
CREATE TABLE IF NOT EXISTS slide_materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_kode VARCHAR(50) NOT NULL DEFAULT 'buah',
  kategori_id INT NOT NULL,
  urutan INT NOT NULL DEFAULT 1,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  gambar_url VARCHAR(500) NULL,
  audio_url VARCHAR(500) NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori_materi(id) ON DELETE CASCADE
);

-- 6. Tabel Soal Kuis Pilihan Ganda (per app_kode)
CREATE TABLE IF NOT EXISTS soal_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_kode VARCHAR(50) NOT NULL DEFAULT 'buah',
  pertanyaan TEXT NOT NULL,
  gambar_url VARCHAR(500) NULL,
  pilihan_a VARCHAR(255) NOT NULL,
  pilihan_b VARCHAR(255) NOT NULL,
  pilihan_c VARCHAR(255) NOT NULL,
  pilihan_d VARCHAR(255) NOT NULL,
  kunci_jawaban ENUM('A','B','C','D') NOT NULL,
  pembahasan VARCHAR(255) NULL,
  urutan INT NOT NULL DEFAULT 1
);

-- 7. Tabel Rekap Hasil / Nilai Kuis Siswa (per app_kode)
CREATE TABLE IF NOT EXISTS hasil_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  app_kode VARCHAR(50) NOT NULL DEFAULT 'buah',
  nama_siswa VARCHAR(80) NOT NULL,
  skor INT NOT NULL DEFAULT 0,
  benar INT NOT NULL DEFAULT 0,
  total_soal INT NOT NULL DEFAULT 10,
  sisa_nyawa INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================================
-- DATA AWAL: 2 CONTOH APLIKASI (buah & hewan) + AKUN ADMIN
-- Password default:
-- - superadmin : admin123
-- - admin_buah : buah123
-- - admin_hewan: hewan123
-- ============================================================================

INSERT INTO aplikasi (kode, nama) VALUES
('buah', 'Media Belajar Buah'),
('hewan', 'Media Belajar Hewan')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);

INSERT INTO admin_users (username, password_hash, role, app_kode) VALUES
('superadmin', '$2y$12$okRFQbXGIuz8D5ttVjncZOsFl5hJKQkZOqms7t8aczOcwDkzsKfea', 'superadmin', 'buah'),
('admin_buah', '$2y$12$Vgv3D0THO/d5buGPEf/HXO4OFPdyL4Cx7vFDa8WlfYVDZELU7r1fW', 'admin', 'buah'),
('admin_hewan', '$2y$12$dYVDq7fd.NnD/FA0Jg5t3uPtGBvQKrz9EKr5jgk6wYBt96Yw2Yhqe', 'admin', 'hewan')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = VALUES(role), app_kode = VALUES(app_kode);

INSERT INTO konten_pembelajaran (app_kode, kunci, judul, isi, poin) VALUES
('buah', 'profil', 'Profil Media Belajar Buah', 'Halo Adik-Adik! Aplikasi ini membantu siswa SD mengenal berbagai macam buah-buahan dengan cara seru.', 'Mengenal buah lokal & tropis|Mendengarkan suara penjelasan|Bermain kuis buah-buahan'),
('buah', 'capaian', 'Capaian Pembelajaran', 'Siswa mampu mengenali nama, warna, dan manfaat buah-buahan bagi kesehatan tubuh.', 'Mengidentifikasi nama buah|Mengetahui manfaat vitamin buah|Menjawab kuis dengan ceria'),
('buah', 'tujuan', 'Tujuan Pembelajaran', 'Setelah belajar, siswa diharapkan mampu:', 'Menyebutkan minimal 5 jenis buah|Membedakan rasa dan warna buah|Menyelesaikan game kuis buah'),
('hewan', 'profil', 'Profil Media Belajar Hewan', 'Halo Adik-Adik! Aplikasi ini mengajak siswa SD mengenal berbagai jenis hewan di darat dan di laut.', 'Mengenal hewan jinak & liar|Mendengarkan suara penjelasan|Bermain kuis tebak hewan'),
('hewan', 'capaian', 'Capaian Pembelajaran', 'Siswa mampu mengenali nama hewan, tempat hidupnya, dan makanannya.', 'Membedakan hewan darat dan air|Mengenal makanan hewan|Menjawab kuis dengan percaya diri'),
('hewan', 'tujuan', 'Tujuan Pembelajaran', 'Setelah belajar, siswa diharapkan mampu:', 'Menyebutkan contoh hewan darat dan air|Menjelaskan ciri khas hewan|Menyelesaikan game kuis hewan')
ON DUPLICATE KEY UPDATE judul = VALUES(judul), isi = VALUES(isi), poin = VALUES(poin);

INSERT INTO kategori_materi (app_kode, kode, nama, deskripsi, ikon, urutan) VALUES
('buah', 'kategori_1', 'Kategori 1: Buah Tropis', 'Mengenal buah-buahan yang tumbuh di Indonesia', '🍌', 1),
('buah', 'kategori_2', 'Kategori 2: Manfaat Buah', 'Manfaat vitamin buah untuk kesehatan tubuh kita', '🍎', 2),
('hewan', 'kategori_1', 'Kategori 1: Hewan Darat', 'Mengenal hewan-hewan yang hidup di darat', '🐘', 1),
('hewan', 'kategori_2', 'Kategori 2: Hewan Air', 'Mengenal hewan-hewan yang hidup di laut dan sungai', '🐬', 2)
ON DUPLICATE KEY UPDATE nama = VALUES(nama), deskripsi = VALUES(deskripsi), ikon = VALUES(ikon);

INSERT INTO slide_materi (app_kode, kategori_id, urutan, judul, isi)
SELECT 'buah', id, 1, 'Mengenal Buah Pisang', 'Pisang berwarna kuning saat matang dan rasanya manis. Pisang memberi energi agar kita semangat belajar!'
FROM kategori_materi WHERE app_kode = 'buah' AND kode = 'kategori_1'
AND NOT EXISTS (SELECT 1 FROM slide_materi WHERE app_kode = 'buah' AND judul = 'Mengenal Buah Pisang');

INSERT INTO slide_materi (app_kode, kategori_id, urutan, judul, isi)
SELECT 'buah', id, 1, 'Manfaat Vitamin C pada Jeruk', 'Buah jeruk kaya akan vitamin C yang membantu menjaga daya tahan tubuh agar tidak mudah sakit.'
FROM kategori_materi WHERE app_kode = 'buah' AND kode = 'kategori_2'
AND NOT EXISTS (SELECT 1 FROM slide_materi WHERE app_kode = 'buah' AND judul = 'Manfaat Vitamin C pada Jeruk');

INSERT INTO slide_materi (app_kode, kategori_id, urutan, judul, isi)
SELECT 'hewan', id, 1, 'Mengenal Gajah', 'Gajah adalah hewan darat bertubuh besar yang memiliki belalai panjang dan telinga lebar.'
FROM kategori_materi WHERE app_kode = 'hewan' AND kode = 'kategori_1'
AND NOT EXISTS (SELECT 1 FROM slide_materi WHERE app_kode = 'hewan' AND judul = 'Mengenal Gajah');

INSERT INTO slide_materi (app_kode, kategori_id, urutan, judul, isi)
SELECT 'hewan', id, 1, 'Mengenal Lumba-Lumba', 'Lumba-lumba hidup di laut, sangat pintar, dan suka melompat di permukaan air.'
FROM kategori_materi WHERE app_kode = 'hewan' AND kode = 'kategori_2'
AND NOT EXISTS (SELECT 1 FROM slide_materi WHERE app_kode = 'hewan' AND judul = 'Mengenal Lumba-Lumba');

INSERT INTO soal_kuis (app_kode, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan, urutan)
SELECT 'buah', 'Buah apakah yang berwarna kuning saat matang dan rasanya manis?', 'Pisang', 'Pare', 'Cabai', 'Bawang', 'A', 'Pisang berwarna kuning saat matang dan rasanya manis.', 1
WHERE NOT EXISTS (SELECT 1 FROM soal_kuis WHERE app_kode = 'buah');

INSERT INTO soal_kuis (app_kode, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan, urutan)
SELECT 'hewan', 'Hewan darat bertubuh besar yang memiliki belalai panjang adalah...', 'Kucing', 'Gajah', 'Ikan', 'Burung', 'B', 'Gajah memiliki belalai panjang yang berguna untuk mengambil makanan.', 1
WHERE NOT EXISTS (SELECT 1 FROM soal_kuis WHERE app_kode = 'hewan');
