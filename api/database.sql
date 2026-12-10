CREATE DATABASE IF NOT EXISTS media_pembelajaran
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE media_pembelajaran;

-- 1. Tabel Profil, Capaian, Tujuan
CREATE TABLE IF NOT EXISTS konten_pembelajaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kunci VARCHAR(50) NOT NULL UNIQUE,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  poin TEXT NULL COMMENT 'Pisahkan tiap poin dengan karakter | (pipa)',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. Tabel 2 Kategori Materi
CREATE TABLE IF NOT EXISTS kategori_materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(50) NOT NULL UNIQUE,
  nama VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(255) NOT NULL,
  ikon VARCHAR(20) DEFAULT '📘',
  urutan INT NOT NULL DEFAULT 1
);

-- 3. Tabel Slide Materi (banyak slide per kategori)
CREATE TABLE IF NOT EXISTS slide_materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  urutan INT NOT NULL DEFAULT 1,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  gambar_url VARCHAR(500) NULL,
  audio_url VARCHAR(500) NULL,
  FOREIGN KEY (kategori_id) REFERENCES kategori_materi(id) ON DELETE CASCADE
);

-- 4. Tabel Soal Kuis Pilihan Ganda
CREATE TABLE IF NOT EXISTS soal_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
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

-- 5. Tabel Rekap Hasil / Nilai Kuis Siswa
CREATE TABLE IF NOT EXISTS hasil_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_siswa VARCHAR(80) NOT NULL,
  skor INT NOT NULL DEFAULT 0,
  benar INT NOT NULL DEFAULT 0,
  total_soal INT NOT NULL DEFAULT 10,
  sisa_nyawa INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================================
-- DATA CONTOH (Siap diganti dengan data dari klien)
-- ============================================================================

INSERT INTO konten_pembelajaran (kunci, judul, isi, poin) VALUES
(
  'profil',
  'Profil Aplikasi Belajar',
  'Halo Adik-Adik! Aplikasi ini dibuat khusus untuk membantu siswa SD belajar dengan cara yang seru, mudah, dan menyenangkan.\n\nPengembang: Nama Anda\nJenjang: Sekolah Dasar (SD)',
  'Belajar materi lewat slide bergambar yang mudah dibaca|Bermain kuis pilihan ganda sambil mengumpulkan bintang|Bisa dibuka di HP Android kapan saja'
),
(
  'capaian',
  'Capaian Pembelajaran',
  'Setelah belajar menggunakan aplikasi ini, siswa SD diharapkan mampu memahami materi dasar dengan gembira dan menerapkannya dalam kehidupan sehari-hari.',
  'Mengenal konsep dasar materi dengan bahasa sederhana|Memahami contoh nyata di sekitar kita|Berani mencoba latihan kuis dengan percaya diri'
),
(
  'tujuan',
  'Tujuan Pembelajaran',
  'Tujuan belajar kita hari ini adalah:',
  'Siswa dapat membaca dan memahami isi materi pada setiap slide|Siswa dapat membedakan dua kategori materi dengan tepat|Siswa dapat menjawab kuis permainan dengan skor terbaik'
)
ON DUPLICATE KEY UPDATE
  judul = VALUES(judul),
  isi = VALUES(isi),
  poin = VALUES(poin);

INSERT INTO kategori_materi (id, kode, nama, deskripsi, ikon, urutan) VALUES
(1, 'kategori_1', 'Kategori 1: Mengenal Dasar', 'Pelajari pengertian dan konsep dasar langkah demi langkah', '🌱', 1),
(2, 'kategori_2', 'Kategori 2: Contoh & Penerapan', 'Lihat contoh seru dan penerapannya di sekitar kita', '🚀', 2)
ON DUPLICATE KEY UPDATE
  nama = VALUES(nama),
  deskripsi = VALUES(deskripsi),
  ikon = VALUES(ikon),
  urutan = VALUES(urutan);

DELETE FROM slide_materi WHERE kategori_id IN (1, 2);
INSERT INTO slide_materi (kategori_id, urutan, judul, isi, gambar_url) VALUES
(1, 1, 'Selamat Datang!', 'Yuk kita mulai belajar bersama! Di bagian pertama ini, kita akan mengenal konsep dasar dengan cara yang santai dan mudah dipahami.\n\nGeser layar ke kiri atau tekan tombol Lanjut di bawah ya!', NULL),
(1, 2, 'Apa Itu Materi Ini?', 'Setiap hal di sekitar kita punya aturan dan bagian-bagian penting. Dengan memahami dasarnya, kita jadi lebih cepat mengerti pelajaran di sekolah.', NULL),
(1, 3, 'Poin Penting Pertama', 'Perhatikan baik-baik: selalu mulai dari hal yang paling sederhana. Jangan takut bertanya kepada guru atau orang tua jika ada kata yang belum dipahami.', NULL),
(1, 4, 'Hebat! Kamu Sudah Selesai', 'Keren sekali! Kamu sudah membaca semua slide di Kategori 1. Sekarang kamu bisa mencoba Kategori 2 atau langsung bermain Kuis!', NULL),
(2, 1, 'Ayo Lihat Contohnya!', 'Di Kategori 2 ini, kita akan melihat bagaimana pelajaran tadi dipakai dalam kegiatan sehari-hari di rumah dan di sekolah.', NULL),
(2, 2, 'Contoh di Sekolah', 'Saat belajar di kelas bersama teman-teman, kita bisa mempraktikkan langkah-langkah yang sudah dipelajari agar tugas cepat selesai.', NULL),
(2, 3, 'Contoh di Rumah', 'Di rumah, kamu juga bisa melatih kebiasaan baik ini setiap hari supaya makin pintar dan mandiri.', NULL),
(2, 4, 'Siap Bermain Kuis?', 'Wah, kamu hebat sudah menamatkan Kategori 2! Yuk uji kemampuanmu lewat permainan Kuis Pilihan Ganda!', NULL);

DELETE FROM soal_kuis;
INSERT INTO soal_kuis (pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan, urutan) VALUES
('Jika ingin mulai belajar materi atau bermain kuis dari halaman utama, tombol mana yang harus kita tekan?', 'Tombol Profil', 'Tombol Mulai Belajar', 'Tombol Kembali', 'Tombol Tutup', 'B', 'Tombol Mulai Belajar membawa kita ke menu pilihan Materi dan Kuis.', 1),
('Di dalam menu Materi, ada berapa kategori materi yang bisa kita pelajari?', '1 Kategori', '2 Kategori', '5 Kategori', '10 Kategori', 'B', 'Materi dibagi menjadi 2 kategori agar lebih rapi dan mudah dipelajari.', 2),
('Bagaimana cara berpindah ke slide materi berikutnya dengan cepat di HP?', 'Mematikan layar HP', 'Menggeser layar ke kiri atau tekan Lanjut', 'Menghapus aplikasi', 'Menutup mata', 'B', 'Kita bisa menggeser layar (swipe) atau menekan tombol Lanjut.', 3),
('Jika menemukan kata yang sulit saat belajar, apa yang sebaiknya dilakukan?', 'Langsung menyerah', 'Bertanya kepada guru atau orang tua', 'Membuang buku', 'Tidak usah belajar lagi', 'B', 'Bertanya kepada guru atau orang tua membantu kita memahami pelajaran.', 4),
('Setelah selesai membaca semua slide materi, kegiatan seru apa yang bisa kita coba?', 'Bermain Game Kuis', 'Tidur di kelas', 'Merusak HP', 'Marah-marah', 'A', 'Game Kuis membantu kita mengulang materi sambil mengumpulkan bintang!', 5),
('Berapa jumlah nyawa (hati) yang kita miliki saat memulai Game Kuis?', '1 Nyawa', '3 Nyawa', '5 Nyawa', '10 Nyawa', 'B', 'Kita punya 3 nyawa hati. Jawab dengan teliti agar nyawa tidak habis ya!', 6),
('Apa yang terjadi jika kita menjawab beberapa soal benar secara berturut-turut?', 'Skor berkurang', 'Mendapat bonus kombo', 'HP langsung mati', 'Kuis berhenti', 'B', 'Menjawab benar berturut-turut memberi kombo yang menambah skor lebih banyak!', 7),
('Menu apa yang berisi informasi tentang pengembang dan aplikasi belajar ini?', 'Menu Kuis', 'Menu Profil', 'Menu Slide', 'Menu Keluar', 'B', 'Menu Profil berisi informasi aplikasi dan pengembangnya.', 8),
('Menu apa yang menjelaskan target atau tujuan belajar kita hari ini?', 'Menu Tujuan', 'Menu Game', 'Menu Suara', 'Menu Refresh', 'A', 'Menu Tujuan menjelaskan tujuan pembelajaran yang ingin dicapai.', 9),
('Sikap yang baik saat belajar menggunakan aplikasi di HP adalah...', 'Fokus membaca dan tidak terburu-buru', 'Asal klik tanpa membaca soal', 'Bermain game lain saat jam belajar', 'Marah saat jawaban salah', 'A', 'Membaca dengan tenang membuat kita lebih paham dan mendapat nilai tinggi.', 10);
