CREATE DATABASE IF NOT EXISTS media_pembelajaran
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE media_pembelajaran;

CREATE TABLE IF NOT EXISTS konten_pembelajaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kunci VARCHAR(50) NOT NULL UNIQUE,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL,
  poin TEXT NULL COMMENT 'Pisahkan tiap poin dengan karakter | (pipa)',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO konten_pembelajaran (kunci, judul, isi, poin) VALUES
(
  'profil',
  'Profil Media Pembelajaran',
  'Aplikasi ini adalah media pembelajaran interaktif berbasis HTML, CSS, JS yang terhubung dengan database MySQL.\n\nPengembang: Nama Anda\nMata Pelajaran: Informatika / IPA\nKelas: X / Fase E',
  'Materi dikelola terpusat di database MySQL|Ringan dan responsif untuk perangkat Android|Tetap bisa dibuka offline dengan data cache'
),
(
  'capaian',
  'Capaian Pembelajaran (CP)',
  'Pada akhir fase ini, peserta didik mampu memahami konsep dasar materi pembelajaran serta menerapkannya dalam penyelesaian masalah sehari-hari secara kreatif dan kolaboratif.',
  'Memahami konsep inti dan istilah penting pada materi|Menganalisis studi kasus sederhana secara sistematis|Menyajikan hasil pemahaman dengan jelas dan runtut'
),
(
  'tujuan',
  'Tujuan Pembelajaran (TP)',
  'Setelah mempelajari materi melalui aplikasi ini, peserta didik diharapkan mampu:',
  'Menjelaskan pengertian dan ruang lingkup materi dengan benar|Mengidentifikasi contoh penerapan materi dalam kehidupan sehari-hari|Menyelesaikan latihan soal atau evaluasi dengan baik'
)
ON DUPLICATE KEY UPDATE
  judul = VALUES(judul),
  isi = VALUES(isi),
  poin = VALUES(poin);
