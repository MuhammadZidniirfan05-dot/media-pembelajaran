<?php
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/auth.php';
requireAdminLogin();

// Export CSV untuk dibuka di Excel
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $rows = $pdo->query('SELECT nama_siswa, skor, benar, total_soal, sisa_nyawa, created_at FROM hasil_kuis ORDER BY created_at DESC')->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rekap-nilai-siswa.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nama Siswa', 'Skor', 'Benar', 'Total Soal', 'Sisa Nyawa', 'Waktu Selesai']);
    foreach ($rows as $r) {
        fputcsv($out, [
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

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete_one') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('DELETE FROM hasil_kuis WHERE id = ?');
            $stmt->execute([$id]);
            $message = 'Data nilai berhasil dihapus.';
        }
    } elseif ($action === 'clear_all') {
        $pdo->exec('TRUNCATE TABLE hasil_kuis');
        $message = 'Seluruh rekap nilai berhasil dikosongkan.';
    }
}

$hasilList = $pdo->query('SELECT * FROM hasil_kuis ORDER BY created_at DESC')->fetchAll();

renderAdminHeader('Rekap Nilai Siswa', 'nilai');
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
        <form method="post" onsubmit="return confirm('Hapus seluruh rekap nilai siswa?')">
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
