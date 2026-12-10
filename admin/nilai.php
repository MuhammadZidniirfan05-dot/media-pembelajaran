<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

$appKode = currentAppKode();

// Export CSV untuk dibuka di Excel (harus sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $stmt = $pdo->prepare('SELECT nama_siswa, skor, benar, total_soal, sisa_nyawa, created_at FROM hasil_kuis WHERE app_kode = ? ORDER BY created_at DESC');
    $stmt->execute([$appKode]);
    $rows = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rekap-nilai-' . $appKode . '.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Aplikasi', 'Nama Siswa', 'Skor', 'Benar', 'Total Soal', 'Sisa Nyawa', 'Waktu Selesai']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $appKode,
            $r['nama_siswa'],
            $r['skor'],
            $r['benar'],
            $r['total_soal'],
            $r['sisa_nyawa'],
            $r['created_at'],
        ]);
    }
    fclose($out);
    exit;
}

renderAdminHeader('Rekap Nilai Siswa', 'nilai', $pdo);
$appKode = currentAppKode();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete_one') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM hasil_kuis WHERE id = ? AND app_kode = ?');
            $stmt->execute([$id, $appKode]);
            $message = 'Data nilai berhasil dihapus.';
        }
    } elseif ($action === 'clear_all') {
        $stmt = $pdo->prepare('DELETE FROM hasil_kuis WHERE app_kode = ?');
        $stmt->execute([$appKode]);
        $message = "Seluruh rekap nilai untuk aplikasi '$appKode' berhasil dikosongkan.";
    }
}

$stmtHasil = $pdo->prepare('SELECT * FROM hasil_kuis WHERE app_kode = ? ORDER BY created_at DESC');
$stmtHasil->execute([$appKode]);
$hasilList = $stmtHasil->fetchAll();
?>

<?php if ($message !== ''): ?>
  <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>

<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
    <h2 style="margin-bottom:0;">Daftar Nilai Masuk (<?= count($hasilList) ?>)</h2>
    <div class="actions-row">
      <a href="nilai.php?export=csv" class="btn btn-primary btn-sm">Download CSV (Excel)</a>
      <?php if (count($hasilList) > 0): ?>
        <form method="post" onsubmit="return confirm('Hapus seluruh rekap nilai siswa untuk aplikasi ini?')">
          <input type="hidden" name="action" value="clear_all">
          <button type="submit" class="btn btn-danger btn-sm">Kosongkan Semua</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama Siswa</th>
          <th>Skor</th>
          <th>Benar</th>
          <th>Sisa Nyawa</th>
          <th>Waktu</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($hasilList) === 0): ?>
          <tr>
            <td colspan="6" style="text-align:center; color:#64748b; padding:24px;">
              Belum ada nilai siswa yang masuk.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($hasilList as $h): ?>
            <tr>
              <td><strong><?= e($h['nama_siswa']) ?></strong></td>
              <td><?= (int) $h['skor'] ?></td>
              <td><?= (int) $h['benar'] ?> / <?= (int) $h['total_soal'] ?></td>
              <td><?= str_repeat('❤️', max(0, (int) $h['sisa_nyawa'])) ?: 'Habis' ?></td>
              <td><small style="color:#64748b;"><?= e($h['created_at']) ?></small></td>
              <td>
                <form method="post" onsubmit="return confirm('Hapus data nilai ini?')">
                  <input type="hidden" name="action" value="delete_one">
                  <input type="hidden" name="id" value="<?= (int) $h['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php renderAdminFooter(); ?>
