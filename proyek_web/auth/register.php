<?php
require '../config/koneksi.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['username']);
    $pass = $_POST['password'];
    if ($nama === '' || strlen($pass) < 6) {
        $pesan = 'Username wajib diisi dan password minimal 6 karakter.';
    } elseif (q('SELECT id FROM users WHERE username = ?', [$nama])->num_rows) {
        $pesan = 'Username sudah dipakai.';
    } else {
        q('INSERT INTO users (username, password) VALUES (?, ?)', [$nama, password_hash($pass, PASSWORD_DEFAULT)]);
        pindah('login.php');
    }
}
$judul = 'Daftar';
require '../includes/header.php';
?>
<form method="post" class="kartu">
  <?= token() ?>
  <label>Username <input name="username" maxlength="50" required></label>
  <label>Password <input type="password" name="password" minlength="6" required></label>
  <button>Daftar</button>
  <a href="login.php">Sudah punya akun</a>
</form>
<?php require '../includes/footer.php'; ?>
