<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$presensi = new Presensi($pdo);

// Filter: bawaan = hari ini. Jika kolom tanggal dikosongkan -> semua tanggal.
$tanggal = isset($_GET['tanggal']) ? trim($_GET['tanggal']) : date('Y-m-d');
if ($tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
    $tanggal = date('Y-m-d');
}
$idKelas = ctype_digit($_GET['id_kelas'] ?? '') ? (int) $_GET['id_kelas'] : 0;
$q = trim($_GET['q'] ?? '');

// Hapus log (POST) lalu kembali ke filter yang sama
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($presensi->findDetail($id)) {
        $presensi->delete($id);
        flash('success', 'Log presensi berhasil dihapus.');
    } else {
        flash('error', 'Log presensi tidak ditemukan.');
    }
    redirect('rekap.php?' . http_build_query(['tanggal' => $tanggal, 'id_kelas' => $idKelas ?: '', 'q' => $q]));
}

$data = $presensi->search(['tanggal' => $tanggal, 'id_kelas' => $idKelas, 'q' => $q]);
$kelasList = (new Kelas($pdo))->getAll();

$pageTitle = 'Rekap Presensi';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="page-head">
  <h1>Rekap Presensi</h1>
  <span class="badge"><?= count($data) ?> data</span>
</div>
<form method="get" class="filter">
  <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
  <select name="id_kelas">
    <option value="">Semua kelas</option>
    <?php foreach ($kelasList as $k): ?>
      <option value="<?= e($k['id_kelas']) ?>" <?= $idKelas === (int) $k['id_kelas'] ? 'selected' : '' ?>><?= e($k['nama_kelas']) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="q" placeholder="Cari nama atau NISN..." value="<?= e($q) ?>">
  <button class="btn">Terapkan</button>
  <a class="btn btn-light" href="rekap.php">Hari ini</a>
</form>
<div class="table-wrap">
<table>
  <thead><tr><th>No</th><th>Nama</th><th>NISN</th><th>Kelas</th><th>Tanggal &amp; Waktu</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($data as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($r['nama']) ?></td>
      <td><?= e($r['nisn']) ?></td>
      <td><?= e($r['nama_kelas']) ?></td>
      <td><?= e(date('d-m-Y H:i:s', strtotime($r['tanggal_waktu']))) ?></td>
      <td class="aksi">
        <form method="post" onsubmit="return confirm('Hapus log presensi ini?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id" value="<?= e($r['id']) ?>">
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$data): ?><tr><td colspan="6" class="empty">Belum ada presensi untuk filter ini.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<p class="hint">Siswa yang tidak muncul pada rekap dianggap tidak hadir. Log presensi tidak dapat diubah, hanya dihapus bila salah catat.</p>
<?php include 'layout/footer.php'; ?>
