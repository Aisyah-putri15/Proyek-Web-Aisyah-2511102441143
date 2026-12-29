<?php
require '../config/koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE username = ?', [trim($_POST['username'])])->fetch_assoc();
    if ($u && password_verify($_POST['password'], $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $u['username'];
        pindah('../pages/dashboard.php');
    }
    $pesan = 'Username atau password salah.';
}
$judul = 'Masuk';
require '../includes/header.php';
?>
<form method="post" class="kartu">
  <?= token() ?>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <button>Masuk</button>
  <a href="register.php">Daftar akun baru</a>
</form>
<?php require '../includes/footer.php'; ?>
