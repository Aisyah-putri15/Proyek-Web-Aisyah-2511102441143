<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost', 'root', '', 'perpustakaan');
$conn->set_charset('utf8mb4');

// Semua query lewat prepared statement
function q(string $sql, array $p = []) {
    global $conn;
    $st = $conn->prepare($sql);
    if ($p) $st->bind_param(str_repeat('s', count($p)), ...$p);
    $st->execute();
    return $st->get_result();
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function pindah($url) { header("Location: $url"); exit; }
function wajib_login() { if (empty($_SESSION['user'])) pindah('../auth/login.php'); }

// Token CSRF untuk semua form POST
$_SESSION['token'] ??= bin2hex(random_bytes(16));
function token() { return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    exit('Sesi formulir tidak valid. Muat ulang halaman.');
}
