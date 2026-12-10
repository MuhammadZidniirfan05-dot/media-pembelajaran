<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT username, password_hash, role, app_kode FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $user['username'];
        $_SESSION['admin_role'] = $user['role'];
        $_SESSION['admin_app_kode'] = $user['app_kode'] ?: 'buah';
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Media Pembelajaran</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-icon">🎒</div>
    <h1>Admin Media Pembelajaran</h1>
    <p>Masuk sesuai akun aplikasi untuk mengelola materi, suara, dan soal kuis.</p>

    <?php if ($error !== ''): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-stack">
      <label>
        <span>Username</span>
        <input type="text" name="username" required autofocus placeholder="contoh: admin_buah">
      </label>
      <label>
        <span>Password</span>
        <input type="password" name="password" required placeholder="••••••••">
      </label>
      <button type="submit" class="btn btn-primary">Masuk</button>
    </form>

    <p class="login-hint">
      Contoh akun: <code>superadmin</code> / <code>admin123</code>,<br>
      <code>admin_buah</code> / <code>buah123</code>, <code>admin_hewan</code> / <code>hewan123</code>
    </p>
  </div>
</body>
</html>
