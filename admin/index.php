<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

$countKonten = (int) $pdo->query('SELECT COUNT(*) FROM konten_pembelajaran')->fetchColumn();
$countKat = (int) $pdo->query('SELECT COUNT(*) FROM kategori_materi')->fetchColumn();
$countSlide = (int) $pdo->query('SELECT COUNT(*) FROM slide_materi')->fetchColumn();
$countKuis = (int) $pdo->query('SELECT COUNT(*) FROM soal_kuis')->fetchColumn();
$countNilai = (int) $pdo->query('SELECT COUNT(*) FROM hasil_kuis')->fetchColumn();

renderAdminHeader('Dashboard', 'index');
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
  <h2>Panduan Singkat Pengisian Konten</h2>
  <p style="margin-bottom: 10px; color: #475569;">
    Semua perubahan yang Anda simpan di website ini langsung tersimpan ke database <strong>MySQL</strong> dan otomatis terbaca oleh aplikasi APK melalui <code>api/index.php</code>.
  </p>
  <div class="actions-row" style="margin-top: 14px;">
    <a href="konten.php" class="btn btn-primary">Edit Profil / Capaian / Tujuan</a>
    <a href="materi.php" class="btn btn-primary">Kelola Slide &amp; Upload Suara</a>
    <a href="kuis.php" class="btn btn-primary">Kelola Soal Kuis</a>
    <a href="nilai.php" class="btn btn-secondary">Lihat Rekap Nilai</a>
  </div>
</div>
<?php renderAdminFooter(); ?>
