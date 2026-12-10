<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

renderAdminHeader('Materi & Slide (Gambar + Suara Klien)', 'materi', $pdo);
$appKode = currentAppKode();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_kategori') {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $ikon = trim($_POST['ikon'] ?? '📘');
        if ($id > 0 && $nama !== '') {
            $stmt = $pdo->prepare('UPDATE kategori_materi SET nama = ?, deskripsi = ?, ikon = ? WHERE id = ? AND app_kode = ?');
            $stmt->execute([$nama, $deskripsi, $ikon, $id, $appKode]);
            $message = 'Kategori berhasil diperbarui.';
        }
    } elseif ($action === 'save_slide') {
        $slideId = (int) ($_POST['slide_id'] ?? 0);
        $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
        $urutan = (int) ($_POST['urutan'] ?? 1);
        $judul = trim($_POST['judul'] ?? '');
        $isi = trim($_POST['isi'] ?? '');

        $gambarUrl = trim($_POST['existing_gambar'] ?? '');
        $audioUrl = trim($_POST['existing_audio'] ?? '');

        if (!empty($_POST['remove_gambar'])) {
            $gambarUrl = '';
        }
        if (!empty($_POST['remove_audio'])) {
            $audioUrl = '';
        }

        $uploadedImg = handleMediaUpload('gambar_file', 'images', ['jpg', 'jpeg', 'png', 'webp', 'gif'], $error);
        if ($uploadedImg !== null) {
            $gambarUrl = $uploadedImg;
        }

        $uploadedAudio = handleMediaUpload('audio_file', 'audio', ['mp3', 'm4a', 'wav', 'ogg'], $error);
        if ($uploadedAudio !== null) {
            $audioUrl = $uploadedAudio;
        }

        if ($error === '' && $judul !== '' && $kategoriId > 0) {
            if ($slideId > 0) {
                $stmt = $pdo->prepare(
                    'UPDATE slide_materi SET kategori_id = ?, urutan = ?, judul = ?, isi = ?, gambar_url = ?, audio_url = ?
                     WHERE id = ? AND app_kode = ?'
                );
                $stmt->execute([$kategoriId, $urutan, $judul, $isi, $gambarUrl ?: null, $audioUrl ?: null, $slideId, $appKode]);
                $message = 'Slide materi berhasil diperbarui.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO slide_materi (app_kode, kategori_id, urutan, judul, isi, gambar_url, audio_url)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$appKode, $kategoriId, $urutan, $judul, $isi, $gambarUrl ?: null, $audioUrl ?: null]);
                $message = 'Slide materi baru berhasil ditambahkan.';
            }
        }
    } elseif ($action === 'delete_slide') {
        $slideId = (int) ($_POST['slide_id'] ?? 0);
        if ($slideId > 0) {
            $stmt = $pdo->prepare('DELETE FROM slide_materi WHERE id = ? AND app_kode = ?');
            $stmt->execute([$slideId, $appKode]);
            $message = 'Slide berhasil dihapus.';
        }
    }
}

$stmtKat = $pdo->prepare('SELECT * FROM kategori_materi WHERE app_kode = ? ORDER BY urutan ASC, id ASC');
$stmtKat->execute([$appKode]);
$kategoriList = $stmtKat->fetchAll();

$stmtSlides = $pdo->prepare(
    'SELECT s.*, k.nama AS kategori_nama
     FROM slide_materi s
     JOIN kategori_materi k ON k.id = s.kategori_id
     WHERE s.app_kode = ?
     ORDER BY s.kategori_id ASC, s.urutan ASC, s.id ASC'
);
$stmtSlides->execute([$appKode]);
$slides = $stmtSlides->fetchAll();

$editSlide = null;
if (!empty($_GET['edit_slide'])) {
    $editId = (int) $_GET['edit_slide'];
    foreach ($slides as $s) {
        if ((int) $s['id'] === $editId) {
            $editSlide = $s;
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
  <h2>Kelola 2 Kategori Materi</h2>
  <div class="form-grid">
    <?php foreach ($kategoriList as $kat): ?>
      <form method="post" class="form-stack" style="padding: 14px; border: 1px solid #e2e8f0; border-radius: 12px;">
        <input type="hidden" name="action" value="update_kategori">
        <input type="hidden" name="id" value="<?= (int) $kat['id'] ?>">
        <label>
          <span>Nama Kategori</span>
          <input type="text" name="nama" value="<?= e($kat['nama']) ?>" required>
        </label>
        <label>
          <span>Ikon Emoji</span>
          <input type="text" name="ikon" value="<?= e($kat['ikon']) ?>">
        </label>
        <label>
          <span>Deskripsi Singkat</span>
          <input type="text" name="deskripsi" value="<?= e($kat['deskripsi']) ?>" required>
        </label>
        <button type="submit" class="btn btn-secondary btn-sm">Simpan Kategori</button>
      </form>
    <?php endforeach; ?>
  </div>
</div>

<div class="card">
  <h2><?= $editSlide ? 'Edit Slide #' . (int) $editSlide['id'] : 'Tambah Slide Materi Baru' ?></h2>
  <form method="post" enctype="multipart/form-data" class="form-stack">
    <input type="hidden" name="action" value="save_slide">
    <input type="hidden" name="slide_id" value="<?= $editSlide ? (int) $editSlide['id'] : 0 ?>">
    <input type="hidden" name="existing_gambar" value="<?= e((string) ($editSlide['gambar_url'] ?? '')) ?>">
    <input type="hidden" name="existing_audio" value="<?= e((string) ($editSlide['audio_url'] ?? '')) ?>">

    <div class="form-grid">
      <label>
        <span>Kategori</span>
        <select name="kategori_id" required>
          <?php foreach ($kategoriList as $kat): ?>
            <option value="<?= (int) $kat['id'] ?>" <?= ($editSlide && (int) $editSlide['kategori_id'] === (int) $kat['id']) ? 'selected' : '' ?>>
              <?= e($kat['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        <span>Urutan Slide</span>
        <input type="number" name="urutan" min="1" value="<?= $editSlide ? (int) $editSlide['urutan'] : (count($slides) + 1) ?>" required>
      </label>
    </div>

    <label>
      <span>Judul Slide</span>
      <input type="text" name="judul" value="<?= e((string) ($editSlide['judul'] ?? '')) ?>" required>
    </label>

    <label>
      <span>Isi Teks Slide</span>
      <textarea name="isi" required><?= e((string) ($editSlide['isi'] ?? '')) ?></textarea>
    </label>

    <div class="form-grid">
      <label>
        <span>Upload Gambar Ilustrasi (opsional: jpg, png, webp)</span>
        <input type="file" name="gambar_file" accept=".jpg,.jpeg,.png,.webp,.gif">
        <?php if (!empty($editSlide['gambar_url'])): ?>
          <small style="display:block; margin-top:6px;">Saat ini: <code><?= e($editSlide['gambar_url']) ?></code></small>
          <label style="display:flex; align-items:center; gap:6px; margin-top:4px;">
            <input type="checkbox" name="remove_gambar" value="1"> Hapus gambar saat ini
          </label>
        <?php endif; ?>
      </label>

      <label>
        <span>Upload Suara Rekaman Klien (opsional: mp3, m4a, wav, ogg)</span>
        <input type="file" name="audio_file" accept=".mp3,.m4a,.wav,.ogg">
        <?php if (!empty($editSlide['audio_url'])): ?>
          <small style="display:block; margin-top:6px;">Saat ini: <code><?= e($editSlide['audio_url']) ?></code></small>
          <label style="display:flex; align-items:center; gap:6px; margin-top:4px;">
            <input type="checkbox" name="remove_audio" value="1"> Hapus audio saat ini
          </label>
        <?php endif; ?>
      </label>
    </div>

    <div class="actions-row">
      <button type="submit" class="btn btn-primary"><?= $editSlide ? 'Simpan Perubahan Slide' : 'Tambah Slide' ?></button>
      <?php if ($editSlide): ?>
        <a href="materi.php" class="btn btn-secondary">Batal Edit</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <h2>Daftar Slide Materi (<?= count($slides) ?>)</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Kategori</th>
          <th>Urutan</th>
          <th>Judul &amp; Isi</th>
          <th>Gambar</th>
          <th>Suara (Bacakan)</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($slides as $s): ?>
          <tr>
            <td><?= e($s['kategori_nama']) ?></td>
            <td>#<?= (int) $s['urutan'] ?></td>
            <td>
              <strong><?= e($s['judul']) ?></strong><br>
              <small style="color:#64748b;"><?= e(mb_strimwidth($s['isi'], 0, 90, '...')) ?></small>
            </td>
            <td>
              <?php if (!empty($s['gambar_url'])): ?>
                <img src="../<?= e($s['gambar_url']) ?>" alt="Gambar slide" class="thumb-img">
              <?php else: ?>
                <small style="color:#94a3b8;">-</small>
              <?php endif; ?>
            </td>
            <td>
              <?php if (!empty($s['audio_url'])): ?>
                <audio controls preload="none" style="height:32px; width:190px;">
                  <source src="../<?= e($s['audio_url']) ?>">
                </audio>
              <?php else: ?>
                <small style="color:#94a3b8;">Belum ada</small>
              <?php endif; ?>
            </td>
            <td>
              <div class="actions-row">
                <a href="materi.php?edit_slide=<?= (int) $s['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                <form method="post" onsubmit="return confirm('Hapus slide ini?')">
                  <input type="hidden" name="action" value="delete_slide">
                  <input type="hidden" name="slide_id" value="<?= (int) $s['id'] ?>">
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
