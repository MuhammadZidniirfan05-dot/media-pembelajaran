<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireAdminLogin(): void
{
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function isSuperAdmin(): bool
{
    return ($_SESSION['admin_role'] ?? '') === 'superadmin';
}

function currentAppKode(): string
{
    return $_SESSION['admin_app_kode'] ?? 'buah';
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

function renderAdminHeader(string $title, string $activeMenu, ?PDO $pdo = null): void
{
    $appKode = currentAppKode();

    // Superadmin dapat berpindah aplikasi aktif via ?switch_app=kode
    if ($pdo && isSuperAdmin() && !empty($_GET['switch_app'])) {
        $reqKode = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($_GET['switch_app'])));
        $chk = $pdo->prepare('SELECT kode FROM aplikasi WHERE kode = ?');
        $chk->execute([$reqKode]);
        if ($chk->fetchColumn()) {
            $_SESSION['admin_app_kode'] = $reqKode;
            $appKode = $reqKode;
        }
    }

    $menus = [
        'index' => ['label' => 'Dashboard', 'href' => 'index.php'],
        'konten' => ['label' => 'Profil, Capaian & Tujuan', 'href' => 'konten.php'],
        'materi' => ['label' => 'Materi & Slide (Audio)', 'href' => 'materi.php'],
        'kuis' => ['label' => 'Bank Soal Kuis', 'href' => 'kuis.php'],
        'nilai' => ['label' => 'Rekap Nilai Siswa', 'href' => 'nilai.php'],
    ];
    if (isSuperAdmin()) {
        $menus['aplikasi'] = ['label' => 'Kelola Aplikasi & User', 'href' => 'aplikasi.php'];
    }

    $allApps = ($pdo && isSuperAdmin())
        ? $pdo->query('SELECT kode, nama FROM aplikasi ORDER BY id ASC')->fetchAll()
        : [];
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
              <small>App: <b><?= e($appKode) ?></b> (<?= e($_SESSION['admin_user'] ?? '') ?>)</small>
            </div>
          </div>

          <?php if (isSuperAdmin() && count($allApps) > 0): ?>
            <form method="get" style="display:flex; flex-direction:column; gap:6px;">
              <span style="font-size:11px; color:#94a3b8; font-weight:600;">PILIH APLIKASI AKTIF:</span>
              <select name="switch_app" onchange="this.form.submit()" style="background:#1e293b; color:#f8fafc; border-color:#334155;">
                <?php foreach ($allApps as $a): ?>
                  <option value="<?= e($a['kode']) ?>" <?= $a['kode'] === $appKode ? 'selected' : '' ?>>
                    <?= e($a['nama']) ?> (<?= e($a['kode']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </form>
          <?php endif; ?>

          <nav class="nav-links">
            <?php foreach ($menus as $key => $menu): ?>
              <a href="<?= e($menu['href']) ?>" class="<?= $activeMenu === $key ? 'active' : '' ?>">
                <?= e($menu['label']) ?>
              </a>
            <?php endforeach; ?>
          </nav>
          <div class="sidebar-footer">
            <a href="../api/index.php?app=<?= e($appKode) ?>" target="_blank" class="btn-outline">Lihat JSON API (<?= e($appKode) ?>)</a>
            <a href="logout.php" class="btn-danger-link">Keluar</a>
          </div>
        </aside>
        <main class="main-content">
          <header class="page-header">
            <h1><?= e($title) ?> <span style="font-size:14px; font-weight:600; color:#2563eb; background:#dbeafe; padding:4px 10px; border-radius:999px; vertical-align:middle;">app: <?= e($appKode) ?></span></h1>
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
