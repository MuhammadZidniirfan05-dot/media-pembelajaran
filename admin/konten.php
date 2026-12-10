<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunci = trim($_POST['kunci'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $poin = trim($_POST['poin'] ?? '');

    if ($kunci !== '' && $judul !== '') {
        $stmt = $pdo->prepare(
            'INSERT INTO konten_pembelajaran (kunci, judul, isi, poin)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE judul = VALUES(judul), isi = VALUES(isi), poin = VALUES(poin)'
        );
        $stmt->execute([$kunci, $judul, $isi, $poin]);
        $message = "Konten '" . strtoupper($kunci) . "' berhasil disimpan.";
    }
}

$rows = $pdo->query('SELECT * FROM konten_pembelajaran ORDER BY id ASC')->fetchAll();

renderAdminHeader('Profil, Capaian & Tujuan', 'konten');
?>

<?php if ($message !== ''): ?>
  <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>

<?php foreach ($rows as $row): ?>
  <div class="card">
    <h2>Edit <?= e(ucfirst($row['kunci'])) ?></h2>
    <form method="post" class="form-stack">
      <input type="hidden" name="kunci" value="<?= e($row['kunci']) ?>">
      <label>
        <span>Judul</span>
        <input type="text" name="judul" value="<?= e($row['judul']) ?>" required>
      </label>
      <label>
        <span>Isi Teks</span>
        <textarea name="isi" required><?= e($row['isi']) ?></textarea>
      </label>
      <label>
        <span>Daftar Poin (pisahkan tiap poin dengan tanda <code>|</code>)</span>
        <textarea name="poin"><?= e((string) $row['poin']) ?></textarea>
      </label>
      <div>
        <button type="submit" class="btn btn-primary">Simpan <?= e(ucfirst($row['kunci'])) ?></button>
      </div>
    </form>
  </div>
<?php endforeach; ?>

<?php renderAdminFooter(); ?>
