<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Gunakan metode POST.']);
    exit;
}

require_once __DIR__ . '/config.php';

$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$appKode = strtolower(trim((string) ($payload['app_kode'] ?? $_GET['app'] ?? 'buah')));
$appKode = preg_replace('/[^a-z0-9_-]/', '', $appKode) ?: 'buah';

$nama = trim((string) ($payload['nama_siswa'] ?? ''));
$skor = (int) ($payload['skor'] ?? 0);
$benar = (int) ($payload['benar'] ?? 0);
$totalSoal = max(1, (int) ($payload['total_soal'] ?? 10));
$sisaNyawa = max(0, min(3, (int) ($payload['sisa_nyawa'] ?? 0)));

if ($nama === '') {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Nama siswa wajib diisi.']);
    exit;
}

$nama = mb_substr($nama, 0, 80);

try {
    $stmt = $pdo->prepare(
        'INSERT INTO hasil_kuis (app_kode, nama_siswa, skor, benar, total_soal, sisa_nyawa) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$appKode, $nama, $skor, $benar, $totalSoal, $sisaNyawa]);

    echo json_encode([
        'status' => 'ok',
        'app' => $appKode,
        'id' => (int) $pdo->lastInsertId(),
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal menyimpan nilai: ' . $e->getMessage(),
    ]);
}
