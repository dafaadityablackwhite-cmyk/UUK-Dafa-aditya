<?php
require_once __DIR__ . '/includes/init.php';
require_login();

$nisn = '';
$error = '';
$hasil = null;

if (is_post()) {
    $nisn = trim($_POST['nisn'] ?? '');
    if ($nisn === '') {
        $error = 'NISN wajib diisi.';
    } elseif (!preg_match('/^\d{10}$/', $nisn)) {
        $error = 'Format NISN tidak valid (harus 10 digit angka).';
    } elseif (!(new Siswa($pdo))->nisnExists($nisn)) {
        $error = "Kartu ditolak: NISN $nisn tidak terdaftar.";
    } else {
        $presensi = new Presensi($pdo);
        $presensi->setNisn($nisn); // hanya NISN yang dikirim
        $id = $presensi->tap();
        $hasil = $presensi->findDetail($id);
        $nisn = '';
    }
}

$pageTitle = 'Simulasi Tap Kartu';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="card card-narrow">
  <h1>Simulasi Tap Kartu RFID</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <?php if ($hasil): ?>
    <div class="alert alert-success">
      Presensi tercatat: <strong><?= e($hasil['nama']) ?></strong> (<?= e($hasil['nama_kelas']) ?>)
      pada <?= e(date('d-m-Y H:i:s', strtotime($hasil['tanggal_waktu']))) ?>.
    </div>
  <?php endif; ?>
  <form method="post" autocomplete="off">
    <label>NISN dari kartu
      <input type="text" name="nisn" maxlength="10" inputmode="numeric" value="<?= e($nisn) ?>" autofocus>
    </label>
    <button class="btn" type="submit">Tap Kartu</button>
  </form>
</div>
<?php include 'layout/footer.php'; ?>
