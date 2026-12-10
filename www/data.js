// ============================================================================
// DATA CADANGAN LOKAL (Digunakan jika server MySQL tidak terjangkau / offline)
// Data ini juga mencerminkan struktur data dari api/index.php
// ============================================================================
const APP_DATA = {
  profil: {
    judul: "Profil Aplikasi Belajar",
    isi: "Halo Adik-Adik! Aplikasi ini dibuat khusus untuk membantu siswa SD belajar dengan cara yang seru, mudah, dan menyenangkan.\n\nPengembang: Nama Anda\nJenjang: Sekolah Dasar (SD)",
    poin: [
      "Belajar materi lewat slide bergambar yang mudah dibaca",
      "Bermain kuis pilihan ganda sambil mengumpulkan bintang",
      "Bisa dibuka di HP Android kapan saja"
    ]
  },
  capaian: {
    judul: "Capaian Pembelajaran",
    isi: "Setelah belajar menggunakan aplikasi ini, siswa SD diharapkan mampu memahami materi dasar dengan gembira dan menerapkannya dalam kehidupan sehari-hari.",
    poin: [
      "Mengenal konsep dasar materi dengan bahasa sederhana",
      "Memahami contoh nyata di sekitar kita",
      "Berani mencoba latihan kuis dengan percaya diri"
    ]
  },
  tujuan: {
    judul: "Tujuan Pembelajaran",
    isi: "Tujuan belajar kita hari ini adalah:",
    poin: [
      "Siswa dapat membaca dan memahami isi materi pada setiap slide",
      "Siswa dapat membedakan dua kategori materi dengan tepat",
      "Siswa dapat menjawab kuis permainan dengan skor terbaik"
    ]
  },
  kategori: [
    {
      id: 1,
      kode: "kategori_1",
      nama: "Kategori 1: Mengenal Dasar",
      deskripsi: "Pelajari pengertian dan konsep dasar langkah demi langkah",
      ikon: "🌱",
      slides: [
        {
          id: 1,
          urutan: 1,
          judul: "Selamat Datang!",
          isi: "Yuk kita mulai belajar bersama! Di bagian pertama ini, kita akan mengenal konsep dasar dengan cara yang santai dan mudah dipahami.\n\nGeser layar ke kiri atau tekan tombol Lanjut di bawah ya!",
          gambar_url: null
        },
        {
          id: 2,
          urutan: 2,
          judul: "Apa Itu Materi Ini?",
          isi: "Setiap hal di sekitar kita punya aturan dan bagian-bagian penting. Dengan memahami dasarnya, kita jadi lebih cepat mengerti pelajaran di sekolah.",
          gambar_url: null
        },
        {
          id: 3,
          urutan: 3,
          judul: "Poin Penting Pertama",
          isi: "Perhatikan baik-baik: selalu mulai dari hal yang paling sederhana. Jangan takut bertanya kepada guru atau orang tua jika ada kata yang belum dipahami.",
          gambar_url: null
        },
        {
          id: 4,
          urutan: 4,
          judul: "Hebat! Kamu Sudah Selesai",
          isi: "Keren sekali! Kamu sudah membaca semua slide di Kategori 1. Sekarang kamu bisa mencoba Kategori 2 atau langsung bermain Kuis!",
          gambar_url: null
        }
      ]
    },
    {
      id: 2,
      kode: "kategori_2",
      nama: "Kategori 2: Contoh & Penerapan",
      deskripsi: "Lihat contoh seru dan penerapannya di sekitar kita",
      ikon: "🚀",
      slides: [
        {
          id: 5,
          urutan: 1,
          judul: "Ayo Lihat Contohnya!",
          isi: "Di Kategori 2 ini, kita akan melihat bagaimana pelajaran tadi dipakai dalam kegiatan sehari-hari di rumah dan di sekolah.",
          gambar_url: null
        },
        {
          id: 6,
          urutan: 2,
          judul: "Contoh di Sekolah",
          isi: "Saat belajar di kelas bersama teman-teman, kita bisa mempraktikkan langkah-langkah yang sudah dipelajari agar tugas cepat selesai.",
          gambar_url: null
        },
        {
          id: 7,
          urutan: 3,
          judul: "Contoh di Rumah",
          isi: "Di rumah, kamu juga bisa melatih kebiasaan baik ini setiap hari supaya makin pintar dan mandiri.",
          gambar_url: null
        },
        {
          id: 8,
          urutan: 4,
          judul: "Siap Bermain Kuis?",
          isi: "Wah, kamu hebat sudah menamatkan Kategori 2! Yuk uji kemampuanmu lewat permainan Kuis Pilihan Ganda!",
          gambar_url: null
        }
      ]
    }
  ],
  kuis: [
    {
      id: 1,
      pertanyaan: "Jika ingin mulai belajar materi atau bermain kuis dari halaman utama, tombol mana yang harus kita tekan?",
      pilihan: { A: "Tombol Profil", B: "Tombol Mulai Belajar", C: "Tombol Kembali", D: "Tombol Tutup" },
      kunci: "B",
      pembahasan: "Tombol Mulai Belajar membawa kita ke menu pilihan Materi dan Kuis."
    },
    {
      id: 2,
      pertanyaan: "Di dalam menu Materi, ada berapa kategori materi yang bisa kita pelajari?",
      pilihan: { A: "1 Kategori", B: "2 Kategori", C: "5 Kategori", D: "10 Kategori" },
      kunci: "B",
      pembahasan: "Materi dibagi menjadi 2 kategori agar lebih rapi dan mudah dipelajari."
    },
    {
      id: 3,
      pertanyaan: "Bagaimana cara berpindah ke slide materi berikutnya dengan cepat di HP?",
      pilihan: { A: "Mematikan layar HP", B: "Menggeser layar ke kiri atau tekan Lanjut", C: "Menghapus aplikasi", D: "Menutup mata" },
      kunci: "B",
      pembahasan: "Kita bisa menggeser layar (swipe) atau menekan tombol Lanjut."
    },
    {
      id: 4,
      pertanyaan: "Jika menemukan kata yang sulit saat belajar, apa yang sebaiknya dilakukan?",
      pilihan: { A: "Langsung menyerah", B: "Bertanya kepada guru atau orang tua", C: "Membuang buku", D: "Tidak usah belajar lagi" },
      kunci: "B",
      pembahasan: "Bertanya kepada guru atau orang tua membantu kita memahami pelajaran."
    },
    {
      id: 5,
      pertanyaan: "Setelah selesai membaca semua slide materi, kegiatan seru apa yang bisa kita coba?",
      pilihan: { A: "Bermain Game Kuis", B: "Tidur di kelas", C: "Merusak HP", D: "Marah-marah" },
      kunci: "A",
      pembahasan: "Game Kuis membantu kita mengulang materi sambil mengumpulkan bintang!"
    },
    {
      id: 6,
      pertanyaan: "Berapa jumlah nyawa (hati) yang kita miliki saat memulai Game Kuis?",
      pilihan: { A: "1 Nyawa", B: "3 Nyawa", C: "5 Nyawa", D: "10 Nyawa" },
      kunci: "B",
      pembahasan: "Kita punya 3 nyawa hati. Jawab dengan teliti agar nyawa tidak habis ya!"
    },
    {
      id: 7,
      pertanyaan: "Apa yang terjadi jika kita menjawab beberapa soal benar secara berturut-turut?",
      pilihan: { A: "Skor berkurang", B: "Mendapat bonus kombo", C: "HP langsung mati", D: "Kuis berhenti" },
      kunci: "B",
      pembahasan: "Menjawab benar berturut-turut memberi kombo yang menambah skor lebih banyak!"
    },
    {
      id: 8,
      pertanyaan: "Menu apa yang berisi informasi tentang pengembang dan aplikasi belajar ini?",
      pilihan: { A: "Menu Kuis", B: "Menu Profil", C: "Menu Slide", D: "Menu Keluar" },
      kunci: "B",
      pembahasan: "Menu Profil berisi informasi aplikasi dan pengembangnya."
    },
    {
      id: 9,
      pertanyaan: "Menu apa yang menjelaskan target atau tujuan belajar kita hari ini?",
      pilihan: { A: "Menu Tujuan", B: "Menu Game", C: "Menu Suara", D: "Menu Refresh" },
      kunci: "A",
      pembahasan: "Menu Tujuan menjelaskan tujuan pembelajaran yang ingin dicapai."
    },
    {
      id: 10,
      pertanyaan: "Sikap yang baik saat belajar menggunakan aplikasi di HP adalah...",
      pilihan: { A: "Fokus membaca dan tidak terburu-buru", B: "Asal klik tanpa membaca soal", C: "Bermain game lain saat jam belajar", D: "Marah saat jawaban salah" },
      kunci: "A",
      pembahasan: "Membaca dengan tenang membuat kita lebih paham dan mendapat nilai tinggi."
    }
  ]
};
