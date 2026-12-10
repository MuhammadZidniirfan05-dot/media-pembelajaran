<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kredensial login Website Admin (ubah sebelum upload ke hosting online!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

function requireAdminLogin(): void
{
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function handleMediaUpload(string $fieldName, string $subDir, array $allowedExts, string &$errOut): ?string
{
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        $errOut = "Gagal mengupload file ($fieldName).";
        return null;
    }

    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $errOut = "Format file .$ext tidak didukung. Gunakan: " . implode(', ', $allowedExts);
        return null;
    }

    $targetDir = dirname(__DIR__) . '/uploads/' . $subDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $targetDir . '/' . $filename;
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $destPath)) {
        $errOut = "Tidak dapat menyimpan file ke folder uploads/$subDir.";
        return null;
    }

    return "uploads/$subDir/$filename";
}

function renderAdminHeader(string $title, string $activeMenu): void
{
    $menus = [
        'index' => ['label' => 'Dashboard', 'href' => 'index.php'],
        'konten' => ['label' => 'Profil, Capaian & Tujuan', 'href' => 'konten.php'],
        'materi' => ['label' => 'Materi & Slide (Audio)', 'href' => 'materi.php'],
        'kuis' => ['label' => 'Bank Soal Kuis', 'href' => 'kuis.php'],
        'nilai' => ['label' => 'Rekap Nilai Siswa', 'href' => 'nilai.php'],
    ];
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?= e($title) ?> - Admin Media Pembelajaran</title>
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <div class="admin-layout">
        <aside class="sidebar">
          <div class="brand">
            <span class="brand-icon">🎒</span>
            <div>
              <strong>Admin Belajar</strong>
              <small>Panel Konten &amp; MySQL</small>
            </div>
          </div>
          <nav class="nav-links">
            <?php foreach ($menus as $key => $menu): ?>
              <a href="<?= e($menu['href']) ?>" class="<?= $activeMenu === $key ? 'active' : '' ?>">
                <?= e($menu['label']) ?>
              </a>
            <?php endforeach; ?>
          </nav>
          <div class="sidebar-footer">
            <a href="../api/index.php" target="_blank" class="btn-outline">Lihat JSON API</a>
            <a href="logout.php" class="btn-danger-link">Keluar</a>
          </div>
        </aside>
        <main class="main-content">
          <header class="page-header">
            <h1><?= e($title) ?></h1>
          </header>
    <?php
}

function renderAdminFooter(): void
{
    ?>
        </main>
      </div>
    </body>
    </html>
    <?php
}
