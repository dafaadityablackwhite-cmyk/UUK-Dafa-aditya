<?php
require_once __DIR__ . '/includes/init.php';
if (is_logged_in()) redirect('rekap.php');

$error = '';
$username = '';
if (is_post()) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = (new User($pdo))->attempt($username, $password);
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['id_user']  = (int) $user['id_user'];
        $_SESSION['username'] = $user['username'];
        redirect('rekap.php');
    }
    // pesan umum: tidak menyebutkan bagian mana yang salah
    $error = 'Username atau password salah.';
}
$pageTitle = 'Login';
include 'layout/header.php';
include 'layout/navbar.php';
?>
<div class="card card-narrow">
  <h1>Login Administrator</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <label>Username
      <input type="text" name="username" value="<?= e($username) ?>" required autofocus>
    </label>
    <label>Password
      <input type="password" name="password" required>
    </label>
    <button type="submit" class="btn">Masuk</button>
  </form>
</div>
<?php include 'layout/footer.php'; ?>
