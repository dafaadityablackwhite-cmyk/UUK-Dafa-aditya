<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$kelas = new Kelas($pdo);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isNew = $id === null;
$errors = [];
$old = ['nama_kelas' => '', 'jurusan' => ''];

if (!$isNew) {
    $row = $kelas->find($id);
    if (!$row) { flash('error', 'Kelas tidak ditemukan.'); redirect('kelas.php'); }
    $old = ['nama_kelas' => $row['nama_kelas'], 'jurusan' => $row['jurusan']];
}

if (is_post()) {
    $old = ['nama_kelas' => $_POST['nama_kelas'] ?? '', 'jurusan' => $_POST['jurusan'] ?? ''];
    $kelas->setIdKelas($id);
    $kelas->setNamaKelas($old['nama_kelas']);
    $kelas->setJurusan($old['jurusan']);
    $errors = $kelas->validate();
    if (!$errors) {
        $isNew ? $kelas->create() : $kelas->update();
        flash('success', $isNew ? 'Kelas berhasil ditambahkan.' : 'Kelas berhasil diubah.');
        redirect('kelas.php');
    }
}

$pageTitle = $isNew ? 'Tambah Kelas' : 'Ubah Kelas';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="card card-narrow">
  <h1><?= e($pageTitle) ?></h1>
  <form method="post" novalidate>
    <label>Nama Kelas
      <input type="text" name="nama_kelas" maxlength="20" value="<?= e($old['nama_kelas']) ?>">
      <?php if (isset($errors['nama_kelas'])): ?><small class="err"><?= e($errors['nama_kelas']) ?></small><?php endif; ?>
    </label>
    <label>Jurusan
      <input type="text" name="jurusan" maxlength="50" value="<?= e($old['jurusan']) ?>">
      <?php if (isset($errors['jurusan'])): ?><small class="err"><?= e($errors['jurusan']) ?></small><?php endif; ?>
    </label>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-light" href="kelas.php">Batal</a>
  </form>
</div>
<?php include 'layout/footer.php'; ?>
