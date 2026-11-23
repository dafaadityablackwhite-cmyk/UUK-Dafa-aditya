<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$siswaModel = new Siswa($pdo);

if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    $nisn = trim($_POST['nisn'] ?? '');
    if ($siswaModel->find($nisn)) {
        $siswaModel->delete($nisn); // log presensi siswa ikut terhapus (ON DELETE CASCADE)
        flash('success', 'Siswa berhasil dihapus.');
    } else {
        flash('error', 'Siswa tidak ditemukan.');
    }
    redirect('siswa.php');
}

$q = trim($_GET['q'] ?? '');
$daftar = $siswaModel->getAll($q);
$pageTitle = 'Kelola Siswa';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="page-head">
  <h1>Kelola Siswa</h1>
  <a class="btn" href="siswa_form.php">+ Tambah Siswa</a>
</div>
<form method="get" class="filter">
  <input type="text" name="q" placeholder="Cari nama atau NISN..." value="<?= e($q) ?>">
  <button class="btn">Cari</button>
  <?php if ($q !== ''): ?><a class="btn btn-light" href="siswa.php">Reset</a><?php endif; ?>
</form>
<div class="table-wrap">
<table>
  <thead><tr><th>No</th><th>NISN</th><th>Nama</th><th>Kelas</th><th>Alamat</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($daftar as $i => $s): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($s['nisn']) ?></td>
      <td><?= e($s['nama']) ?></td>
      <td><?= e($s['nama_kelas']) ?></td>
      <td><?= e($s['alamat'] ?? '-') ?></td>
      <td class="aksi">
        <a class="btn btn-sm" href="siswa_form.php?nisn=<?= e($s['nisn']) ?>">Ubah</a>
        <form method="post" onsubmit="return confirm('Hapus siswa ini beserta log presensinya?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="nisn" value="<?= e($s['nisn']) ?>">
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$daftar): ?><tr><td colspan="6" class="empty">Data siswa tidak ditemukan.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include 'layout/footer.php'; ?>
