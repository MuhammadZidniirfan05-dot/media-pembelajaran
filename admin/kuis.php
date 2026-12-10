<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

renderAdminHeader('Bank Soal Kuis', 'kuis', $pdo);
$appKode = currentAppKode();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_kuis') {
        $id = (int) ($_POST['id'] ?? 0);
        $pertanyaan = trim($_POST['pertanyaan'] ?? '');
        $a = trim($_POST['pilihan_a'] ?? '');
        $b = trim($_POST['pilihan_b'] ?? '');
        $c = trim($_POST['pilihan_c'] ?? '');
        $d = trim($_POST['pilihan_d'] ?? '');
        $kunci = strtoupper(trim($_POST['kunci_jawaban'] ?? 'A'));
        $pembahasan = trim($_POST['pembahasan'] ?? '');
        $urutan = (int) ($_POST['urutan'] ?? 1);

        $gambarUrl = trim($_POST['existing_gambar'] ?? '');
        if (!empty($_POST['remove_gambar'])) {
            $gambarUrl = '';
        }
        $uploadedImg = handleMediaUpload('gambar_file', 'images', ['jpg', 'jpeg', 'png', 'webp', 'gif'], $error);
        if ($uploadedImg !== null) {
            $gambarUrl = $uploadedImg;
        }

        if ($error === '' && $pertanyaan !== '' && $a !== '' && $b !== '' && $c !== '' && $d !== '') {
            if ($id > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE soal_kuis
                     SET pertanyaan = ?, gambar_url = ?, pilihan_a = ?, pilihan_b = ?, pilihan_c = ?, pilihan_d = ?, kunci_jawaban = ?, pembahasan = ?, urutan = ?
                     WHERE id = ? AND app_kode = ?'
                );
                $stmt->execute([$pertanyaan, $gambarUrl ?: null, $a, $b, $c, $d, $kunci, $pembahasan, $urutan, $id, $appKode]);
                $message = 'Soal kuis berhasil diperbarui.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO soal_kuis (app_kode, pertanyaan, gambar_url, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, pembahasan, urutan)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$appKode, $pertanyaan, $gambarUrl ?: null, $a, $b, $c, $d, $kunci, $pembahasan, $urutan]);
                $message = 'Soal kuis baru berhasil ditambahkan.';
            }
        }
    } elseif ($action === 'delete_kuis') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM soal_kuis WHERE id = ? AND app_kode = ?');
            $stmt->execute([$id, $appKode]);
            $message = 'Soal kuis berhasil dihapus.';
        }
    }
}

$stmtSoal = $pdo->prepare('SELECT * FROM soal_kuis WHERE app_kode = ? ORDER BY urutan ASC, id ASC');
$stmtSoal->execute([$appKode]);
$soalList = $stmtSoal->fetchAll();

$editSoal = null;
if (!empty($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    foreach ($soalList as $row) {
        if ((int) $row['id'] === $editId) {
            $editSoal = $row;
            break;
        }
    }
}
?>

<?php if ($message !== ''): ?>
  <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
  <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<div class="card">
  <h2><?= $editSoal ? 'Edit Soal #' . (int) $editSoal['id'] : 'Tambah Soal Kuis Baru' ?></h2>
  <form method="post" enctype="multipart/form-data" class="form-stack">
    <input type="hidden" name="action" value="save_kuis">
    <input type="hidden" name="id" value="<?= $editSoal ? (int) $editSoal['id'] : 0 ?>">
    <input type="hidden" name="existing_gambar" value="<?= e((string) ($editSoal['gambar_url'] ?? '')) ?>">

    <label>
      <span>Pertanyaan</span>
      <textarea name="pertanyaan" required><?= e((string) ($editSoal['pertanyaan'] ?? '')) ?></textarea>
    </label>

    <label>
      <span>Upload Gambar Soal (opsional: jpg, png, webp)</span>
      <input type="file" name="gambar_file" accept=".jpg,.jpeg,.png,.webp,.gif">
      <?php if (!empty($editSoal['gambar_url'])): ?>
        <small style="display:block; margin-top:6px;">Saat ini: <code><?= e($editSoal['gambar_url']) ?></code></small>
        <label style="display:flex; align-items:center; gap:6px; margin-top:4px;">
          <input type="checkbox" name="remove_gambar" value="1"> Hapus gambar saat ini
        </label>
      <?php endif; ?>
    </label>

    <div class="form-grid">
      <label><span>Pilihan A</span><input type="text" name="pilihan_a" value="<?= e((string) ($editSoal['pilihan_a'] ?? '')) ?>" required></label>
      <label><span>Pilihan B</span><input type="text" name="pilihan_b" value="<?= e((string) ($editSoal['pilihan_b'] ?? '')) ?>" required></label>
      <label><span>Pilihan C</span><input type="text" name="pilihan_c" value="<?= e((string) ($editSoal['pilihan_c'] ?? '')) ?>" required></label>
      <label><span>Pilihan D</span><input type="text" name="pilihan_d" value="<?= e((string) ($editSoal['pilihan_d'] ?? '')) ?>" required></label>
    </div>

    <div class="form-grid">
      <label>
        <span>Kunci Jawaban</span>
        <select name="kunci_jawaban">
          <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
            <option value="<?= $opt ?>" <?= (($editSoal['kunci_jawaban'] ?? 'A') === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        <span>Urutan</span>
        <input type="number" name="urutan" min="1" value="<?= $editSoal ? (int) $editSoal['urutan'] : (count($soalList) + 1) ?>" required>
      </label>
    </div>

    <label>
      <span>Pembahasan Singkat (muncul setelah siswa menjawab)</span>
      <input type="text" name="pembahasan" value="<?= e((string) ($editSoal['pembahasan'] ?? '')) ?>">
    </label>

    <div class="actions-row">
      <button type="submit" class="btn btn-primary"><?= $editSoal ? 'Simpan Perubahan Soal' : 'Tambah Soal' ?></button>
      <?php if ($editSoal): ?>
        <a href="kuis.php" class="btn btn-secondary">Batal Edit</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <h2>Daftar Soal Kuis (<?= count($soalList) ?>)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Pertanyaan</th>
          <th>Gambar</th>
          <th>Kunci</th>
          <th>Pembahasan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($soalList as $q): ?>
          <tr>
            <td><?= (int) $q['urutan'] ?></td>
            <td><?= e($q['pertanyaan']) ?></td>
            <td>
              <?php if (!empty($q['gambar_url'])): ?>
                <img src="../<?= e($q['gambar_url']) ?>" alt="Gambar soal" class="thumb-img">
              <?php else: ?>
                <small style="color:#94a3b8;">-</small>
              <?php endif; ?>
            </td>
            <td><strong><?= e($q['kunci_jawaban']) ?></strong></td>
            <td><small style="color:#64748b;"><?= e((string) $q['pembahasan']) ?></small></td>
            <td>
              <div class="actions-row">
                <a href="kuis.php?edit=<?= (int) $q['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                <form method="post" onsubmit="return confirm('Hapus soal ini?')">
                  <input type="hidden" name="action" value="delete_kuis">
                  <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php renderAdminFooter(); ?>
