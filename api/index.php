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

$appKode = strtolower(trim((string) ($_GET['app'] ?? 'buah')));
$appKode = preg_replace('/[^a-z0-9_-]/', '', $appKode) ?: 'buah';

function resolveMediaUrl(?string $path): ?string
{
    $path = trim((string) $path);
    if ($path === '') {
        return null;
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $apiDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/api/index.php')), '/');
    $baseDir = preg_replace('#/api$#', '', $apiDir);

    return $scheme . '://' . $host . $baseDir . '/' . ltrim($path, '/');
}

try {
    // 1. Profil, Capaian, Tujuan
    $stmtKonten = $pdo->prepare('SELECT kunci, judul, isi, poin FROM konten_pembelajaran WHERE app_kode = ? ORDER BY id ASC');
    $stmtKonten->execute([$appKode]);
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
    $stmtKat = $pdo->prepare('SELECT id, kode, nama, deskripsi, ikon FROM kategori_materi WHERE app_kode = ? ORDER BY urutan ASC, id ASC');
    $stmtKat->execute([$appKode]);
    $kategoriList = $stmtKat->fetchAll();

    $stmtSlide = $pdo->prepare('SELECT id, urutan, judul, isi, gambar_url, audio_url FROM slide_materi WHERE app_kode = ? AND kategori_id = ? ORDER BY urutan ASC, id ASC');
    $kategori = [];
    foreach ($kategoriList as $kat) {
        $stmtSlide->execute([$appKode, $kat['id']]);
        $slides = array_map(static function ($slide) {
            return [
                'id' => (int) $slide['id'],
                'urutan' => (int) $slide['urutan'],
                'judul' => $slide['judul'],
                'isi' => $slide['isi'],
                'gambar_url' => resolveMediaUrl($slide['gambar_url'] ?? null),
                'audio_url' => resolveMediaUrl($slide['audio_url'] ?? null),
            ];
        }, $stmtSlide->fetchAll());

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
    $stmtKuis = $pdo->prepare('SELECT id, pertanyaan, gambar_url, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan FROM soal_kuis WHERE app_kode = ? ORDER BY urutan ASC, id ASC');
    $stmtKuis->execute([$appKode]);
    $kuis = [];
    foreach ($stmtKuis->fetchAll() as $q) {
        $kuis[] = [
            'id' => (int) $q['id'],
            'pertanyaan' => $q['pertanyaan'],
            'gambar_url' => resolveMediaUrl($q['gambar_url'] ?? null),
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
        'app' => $appKode,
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
