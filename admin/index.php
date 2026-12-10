<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

renderAdminHeader('Dashboard', 'index', $pdo);
$appKode = currentAppKode();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM konten_pembelajaran WHERE app_kode = ?');
$stmt->execute([$appKode]);
$countKonten = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM kategori_materi WHERE app_kode = ?');
$stmt->execute([$appKode]);
$countKat = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM slide_materi WHERE app_kode = ?');
$stmt->execute([$appKode]);
$countSlide = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM soal_kuis WHERE app_kode = ?');
$stmt->execute([$appKode]);
$countKuis = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare('SELECT COUNT(*) FROM hasil_kuis WHERE app_kode = ?');
$stmt->execute([$appKode]);
$countNilai = (int) $stmt->fetchColumn();
?>
<div class="stats-grid">
  <div class="stat-card">
    <span>Profil, Capaian &amp; Tujuan</span>
    <strong><?= $countKonten ?></strong>
  </div>
  <div class="stat-card">
    <span>Kategori Materi</span>
    <strong><?= $countKat ?></strong>
  </div>
  <div class="stat-card">
    <span>Total Slide Materi</span>
    <strong><?= $countSlide ?></strong>
  </div>
  <div class="stat-card">
    <span>Soal Kuis</span>
    <strong><?= $countKuis ?></strong>
  </div>
  <div class="stat-card">
    <span>Rekap Nilai Masuk</span>
    <strong><?= $countNilai ?></strong>
  </div>
</div>

<div class="card">
  <h2>Koneksi APK untuk Aplikasi: <code><?= e($appKode) ?></code></h2>
  <p style="margin-bottom: 10px; color: #475569;">
    Di file <code>www/app.js</code> milik APK ini, atur:
    <br><code>const APP_KODE = "<?= e($appKode) ?>";</code>
    <br>Endpoint API yang dipanggil APK: <code>api/index.php?app=<?= e($appKode) ?></code>
  </p>
  <div class="actions-row" style="margin-top: 14px;">
    <a href="konten.php" class="btn btn-primary">Edit Profil / Capaian / Tujuan</a>
    <a href="materi.php" class="btn btn-primary">Kelola Slide &amp; Upload Suara</a>
    <a href="kuis.php" class="btn btn-primary">Kelola Soal Kuis</a>
    <a href="nilai.php" class="btn btn-secondary">Lihat Rekap Nilai</a>
  </div>
</div>
<?php renderAdminFooter(); ?>
