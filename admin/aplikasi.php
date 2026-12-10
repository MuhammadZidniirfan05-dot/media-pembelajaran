<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

if (!isSuperAdmin()) {
    header('Location: index.php');
    exit;
}

renderAdminHeader('Kelola Aplikasi & User Admin', 'aplikasi', $pdo);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_app') {
        $kode = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($_POST['kode'] ?? '')));
        $nama = trim($_POST['nama'] ?? '');

        if ($kode === '' || $nama === '') {
            $error = 'Kode aplikasi (huruf kecil/angka) dan nama wajib diisi.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO aplikasi (kode, nama) VALUES (?, ?)');
                $stmt->execute([$kode, $nama]);

                // Buat template awal Profil, Capaian, Tujuan + 2 Kategori
                $stmtKonten = $pdo->prepare(
                    'INSERT IGNORE INTO konten_pembelajaran (app_kode, kunci, judul, isi, poin) VALUES (?, ?, ?, ?, ?)'
                );
                $stmtKonten->execute([$kode, 'profil', "Profil $nama", "Deskripsi profil untuk $nama.", 'Poin 1|Poin 2']);
                $stmtKonten->execute([$kode, 'capaian', 'Capaian Pembelajaran', "Capaian pembelajaran untuk $nama.", 'Capaian 1|Capaian 2']);
                $stmtKonten->execute([$kode, 'tujuan', 'Tujuan Pembelajaran', "Tujuan pembelajaran untuk $nama:", 'Tujuan 1|Tujuan 2']);

                $stmtKat = $pdo->prepare(
                    'INSERT IGNORE INTO kategori_materi (app_kode, kode, nama, deskripsi, ikon, urutan) VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmtKat->execute([$kode, 'kategori_1', 'Kategori 1', 'Materi bagian pertama', '📘', 1]);
                $stmtKat->execute([$kode, 'kategori_2', 'Kategori 2', 'Materi bagian kedua', '🚀', 2]);

                $message = "Aplikasi '$nama' (kode: $kode) berhasil dibuat beserta template awalnya.";
            } catch (PDOException $e) {
                $error = 'Gagal membuat aplikasi (mungkin kode sudah ada): ' . $e->getMessage();
            }
        }
    } elseif ($action === 'create_user') {
        $username = preg_replace('/[^a-zA-Z0-9_.-]/', '', trim($_POST['username'] ?? ''));
        $password = trim($_POST['password'] ?? '');
        $role = ($_POST['role'] ?? 'admin') === 'superadmin' ? 'superadmin' : 'admin';
        $appKode = trim($_POST['app_kode'] ?? '');

        if ($username === '' || $password === '' || $appKode === '') {
            $error = 'Username, password, dan aplikasi wajib diisi.';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare(
                    'INSERT INTO admin_users (username, password_hash, role, app_kode)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = VALUES(role), app_kode = VALUES(app_kode)'
                );
                $stmt->execute([$username, $hash, $role, $appKode]);
                $message = "Akun admin '$username' untuk aplikasi '$appKode' berhasil disimpan.";
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan user: ' . $e->getMessage();
            }
        }
    } elseif ($action === 'delete_user') {
        $id = (int) ($_POST['id'] ?? 0);
        $uname = $_POST['username'] ?? '';
        if ($id > 0 && $uname !== ($_SESSION['admin_user'] ?? '')) {
            $stmt = $pdo->prepare('DELETE FROM admin_users WHERE id = ?');
            $stmt->execute([$id]);
            $message = 'Akun admin berhasil dihapus.';
        }
    }
}

$apps = $pdo->query('SELECT * FROM aplikasi ORDER BY id ASC')->fetchAll();
$users = $pdo->query('SELECT id, username, role, app_kode, created_at FROM admin_users ORDER BY id ASC')->fetchAll();
?>

<?php if ($message !== ''): ?>
  <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
  <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
  <h2>Tambah Aplikasi Baru</h2>
  <form method="post" class="form-stack">
    <input type="hidden" name="action" value="create_app">
    <div class="form-grid">
      <label>
        <span>Kode Aplikasi (unik, tanpa spasi, misal: tumbuhan)</span>
        <input type="text" name="kode" required placeholder="tumbuhan">
      </label>
      <label>
        <span>Nama Aplikasi</span>
        <input type="text" name="nama" required placeholder="Media Belajar Tumbuhan">
      </label>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Buat Aplikasi Baru</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>Tambah / Ubah Password Akun Admin</h2>
  <form method="post" class="form-stack">
    <input type="hidden" name="action" value="create_user">
    <div class="form-grid">
      <label>
        <span>Username</span>
        <input type="text" name="username" required placeholder="admin_tumbuhan">
      </label>
      <label>
        <span>Password</span>
        <input type="password" name="password" required placeholder="Password baru">
      </label>
      <label>
        <span>Aplikasi yang Dikelola</span>
        <select name="app_kode" required>
          <?php foreach ($apps as $a): ?>
            <option value="<?= e($a['kode']) ?>"><?= e($a['nama']) ?> (<?= e($a['kode']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        <span>Hak Akses</span>
        <select name="role">
          <option value="admin">Admin Aplikasi (1 App saja)</option>
          <option value="superadmin">Superadmin (Semua App)</option>
        </select>
      </label>
    </div>
    <div>
      <button type="submit" class="btn btn-primary">Simpan Akun Admin</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>Daftar Aplikasi (<?= count($apps) ?>)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Kode (`app_kode`)</th>
          <th>Nama Aplikasi</th>
          <th>Endpoint API untuk `www/app.js`</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($apps as $a): ?>
          <tr>
            <td><code><?= e($a['kode']) ?></code></td>
            <td><strong><?= e($a['nama']) ?></strong></td>
            <td><code>api/index.php?app=<?= e($a['kode']) ?></code></td>
            <td>
              <a href="index.php?switch_app=<?= e($a['kode']) ?>" class="btn btn-secondary btn-sm">Kelola Konten</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>Daftar Akun Admin (<?= count($users) ?>)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Username</th>
          <th>Role</th>
          <th>Aplikasi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= e($u['username']) ?></strong></td>
            <td><?= e($u['role']) ?></td>
            <td><code><?= e((string) $u['app_kode']) ?></code></td>
            <td>
              <?php if ($u['username'] !== ($_SESSION['admin_user'] ?? '')): ?>
                <form method="post" onsubmit="return confirm('Hapus akun ini?')">
                  <input type="hidden" name="action" value="delete_user">
                  <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                  <input type="hidden" name="username" value="<?= e($u['username']) ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              <?php else: ?>
                <small style="color:#64748b;">Sedang login</small>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php renderAdminFooter(); ?>
