<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$kelasModel = new Kelas($pdo);

if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = (int) ($_POST['id_kelas'] ?? 0);
    $data = $kelasModel->find($id);
    if (!$data) {
        flash('error', 'Kelas tidak ditemukan.');
    } else {
        $jml = $kelasModel->countSiswa($id);
        if ($jml > 0) {
            flash('error', "Kelas {$data['nama_kelas']} tidak dapat dihapus karena masih memiliki $jml siswa. Pindahkan atau hapus siswanya terlebih dahulu.");
        } else {
            try {
                $kelasModel->delete($id);
                flash('success', 'Kelas berhasil dihapus.');
            } catch (PDOException $e) {
                flash('error', 'Kelas tidak dapat dihapus karena masih digunakan data lain.');
            }
        }
    }
    redirect('kelas.php');
}

$daftar = $kelasModel->getAll();
$pageTitle = 'Kelola Kelas';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="page-head">
  <h1>Kelola Kelas</h1>
  <a class="btn" href="kelas_form.php">+ Tambah Kelas</a>
</div>
<div class="table-wrap">
<table>
  <thead><tr><th>No</th><th>Nama Kelas</th><th>Jurusan</th><th>Jumlah Siswa</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($daftar as $i => $k): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($k['nama_kelas']) ?></td>
      <td><?= e($k['jurusan']) ?></td>
      <td><?= e($k['jumlah_siswa']) ?></td>
      <td class="aksi">
        <a class="btn btn-sm" href="kelas_form.php?id=<?= e($k['id_kelas']) ?>">Ubah</a>
        <form method="post" onsubmit="return confirm('Hapus kelas ini?')">
          <input type="hidden" name="aksi" value="hapus">
          <input type="hidden" name="id_kelas" value="<?= e($k['id_kelas']) ?>">
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$daftar): ?><tr><td colspan="5" class="empty">Belum ada kelas.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<?php include 'layout/footer.php'; ?>
