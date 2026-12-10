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
    $stmt = $pdo->query('SELECT kunci, judul, isi, poin, updated_at FROM konten_pembelajaran ORDER BY id ASC');
    $rows = $stmt->fetchAll();

    $data = [];
    foreach ($rows as $row) {
        $kunci = strtolower(trim($row['kunci']));
        $poinRaw = trim((string) ($row['poin'] ?? ''));
        $poin = $poinRaw !== ''
            ? array_values(array_filter(array_map('trim', explode('|', $poinRaw)), static fn ($v) => $v !== ''))
            : [];

        $data[$kunci] = [
            'judul' => $row['judul'],
            'isi' => $row['isi'],
            'poin' => $poin,
            'updated_at' => $row['updated_at'],
        ];
    }

    echo json_encode([
        'status' => 'ok',
        'data' => $data,
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil data: ' . $e->getMessage(),
    ]);
}
