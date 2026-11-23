<?php $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="navbar">
  <span class="brand">Presensi SMK TI Airlangga</span>
  <?php if (is_logged_in()): ?>
  <input type="checkbox" id="nav-toggle" class="nav-toggle">
  <label for="nav-toggle" class="nav-burger">&#9776;</label>
  <div class="nav-links">
    <a href="rekap.php" class="<?= $cur === 'rekap.php' ? 'active' : '' ?>">Rekap Presensi</a>
    <a href="tap.php" class="<?= $cur === 'tap.php' ? 'active' : '' ?>">Tap Kartu</a>
    <a href="siswa.php" class="<?= in_array($cur, ['siswa.php', 'siswa_form.php']) ? 'active' : '' ?>">Siswa</a>
    <a href="kelas.php" class="<?= in_array($cur, ['kelas.php', 'kelas_form.php']) ? 'active' : '' ?>">Kelas</a>
    <a href="logout.php">Logout (<?= e($_SESSION['username']) ?>)</a>
  </div>
  <?php endif; ?>
</nav>
<main class="container">
<?php if ($f = pull_flash()): ?>
  <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>
