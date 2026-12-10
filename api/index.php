<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/config.php';

try {
    // 1. Profil, Capaian, Tujuan
    $stmtKonten = $pdo->query('SELECT kunci, judul, isi, poin FROM konten_pembelajaran ORDER BY id ASC');
    $konten = [];
    foreach ($stmtKonten->fetchAll() as $row) {
        $kunci = strtolower(trim($row['kunci']));
        $poinRaw = trim((string) ($row['poin'] ?? ''));
        $poin = $poinRaw !== ''
            ? array_values(array_filter(array_map('trim', explode('|', $poinRaw)), static fn ($v) => $v !== ''))
            : [];

        $konten[$kunci] = [
            'judul' => $row['judul'],
            'isi' => $row['isi'],
            'poin' => $poin,
        ];
    }

    // 2. Kategori Materi + Slide-slidenya
    $stmtKat = $pdo->query('SELECT id, kode, nama, deskripsi, ikon FROM kategori_materi ORDER BY urutan ASC, id ASC');
    $kategoriList = $stmtKat->fetchAll();

    $stmtSlide = $pdo->prepare('SELECT id, urutan, judul, isi, gambar_url FROM slide_materi WHERE kategori_id = ? ORDER BY urutan ASC, id ASC');
    $kategori = [];
    foreach ($kategoriList as $kat) {
        $stmtSlide->execute([$kat['id']]);
        $slides = $stmtSlide->fetchAll();
        $kategori[] = [
            'id' => (int) $kat['id'],
            'kode' => $kat['kode'],
            'nama' => $kat['nama'],
            'deskripsi' => $kat['deskripsi'],
            'ikon' => $kat['ikon'] ?: '📘',
            'slides' => $slides,
        ];
    }

    // 3. Soal Kuis Pilihan Ganda
    $stmtKuis = $pdo->query('SELECT id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan FROM soal_kuis ORDER BY urutan ASC, id ASC');
    $kuis = [];
    foreach ($stmtKuis->fetchAll() as $q) {
        $kuis[] = [
            'id' => (int) $q['id'],
            'pertanyaan' => $q['pertanyaan'],
            'pilihan' => [
                'A' => $q['pilihan_a'],
                'B' => $q['pilihan_b'],
                'C' => $q['pilihan_c'],
                'D' => $q['pilihan_d'],
            ],
            'kunci' => strtoupper(trim($q['kunci_jawaban'])),
            'pembahasan' => $q['pembahasan'] ?? '',
        ];
    }

    echo json_encode([
        'status' => 'ok',
        'data' => [
            'profil' => $konten['profil'] ?? null,
            'capaian' => $konten['capaian'] ?? null,
            'tujuan' => $konten['tujuan'] ?? null,
            'kategori' => $kategori,
            'kuis' => $kuis,
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil data: ' . $e->getMessage(),
    ]);
}
