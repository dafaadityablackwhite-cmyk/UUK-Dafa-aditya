<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$siswa = new Siswa($pdo);
$kelasList = (new Kelas($pdo))->getAll();
$nisnParam = $_GET['nisn'] ?? null;
$isNew = $nisnParam === null;
$errors = [];
$old = ['nisn' => '', 'nama' => '', 'alamat' => '', 'id_kelas' => ''];

if (!$isNew) {
    $row = $siswa->find($nisnParam);
    if (!$row) { flash('error', 'Siswa tidak ditemukan.'); redirect('siswa.php'); }
    $old = ['nisn' => $row['nisn'], 'nama' => $row['nama'], 'alamat' => (string) $row['alamat'], 'id_kelas' => (string) $row['id_kelas']];
}

if (is_post()) {
    $old = [
        'nisn'     => $isNew ? trim($_POST['nisn'] ?? '') : $nisnParam, // NISN (PK) tidak diubah saat edit
        'nama'     => $_POST['nama'] ?? '',
        'alamat'   => $_POST['alamat'] ?? '',
        'id_kelas' => $_POST['id_kelas'] ?? '',
    ];
    $siswa->setNisn($old['nisn']);
    $siswa->setNama($old['nama']);
    $siswa->setAlamat($old['alamat']);
    $siswa->setIdKelas(ctype_digit($old['id_kelas']) ? (int) $old['id_kelas'] : null);
    $errors = $siswa->validate($isNew);
    if (!$errors) {
        try {
            $isNew ? $siswa->create() : $siswa->update();
            flash('success', $isNew ? 'Siswa berhasil ditambahkan.' : 'Siswa berhasil diubah.');
            redirect('siswa.php');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // duplikat (race condition)
                $errors['nisn'] = 'NISN sudah terdaftar.';
            } else {
                throw $e;
            }
        }
    }
}

$pageTitle = $isNew ? 'Tambah Siswa' : 'Ubah Siswa';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="card card-narrow">
  <h1><?= e($pageTitle) ?></h1>
  <form method="post" novalidate>
    <label>NISN (10 digit)
      <input type="text" name="nisn" maxlength="10" inputmode="numeric" value="<?= e($old['nisn']) ?>" <?= $isNew ? '' : 'readonly' ?>>
      <?php if (isset($errors['nisn'])): ?><small class="err"><?= e($errors['nisn']) ?></small><?php endif; ?>
    </label>
    <label>Nama
      <input type="text" name="nama" maxlength="100" value="<?= e($old['nama']) ?>">
      <?php if (isset($errors['nama'])): ?><small class="err"><?= e($errors['nama']) ?></small><?php endif; ?>
    </label>
    <label>Alamat (boleh kosong)
      <input type="text" name="alamat" maxlength="255" value="<?= e($old['alamat']) ?>">
      <?php if (isset($errors['alamat'])): ?><small class="err"><?= e($errors['alamat']) ?></small><?php endif; ?>
    </label>
    <label>Kelas
      <select name="id_kelas">
        <option value="">-- Pilih kelas --</option>
        <?php foreach ($kelasList as $k): ?>
          <option value="<?= e($k['id_kelas']) ?>" <?= (string) $k['id_kelas'] === (string) $old['id_kelas'] ? 'selected' : '' ?>>
            <?= e($k['nama_kelas']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['id_kelas'])): ?><small class="err"><?= e($errors['id_kelas']) ?></small><?php endif; ?>
    </label>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn btn-light" href="siswa.php">Batal</a>
  </form>
</div>
<?php include 'layout/footer.php'; ?>
