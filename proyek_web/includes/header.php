<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> | Perpustakaan</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
  <strong>Perpustakaan</strong>
  <?php if (!empty($_SESSION['user'])): ?>
  <nav>
    <a href="../pages/dashboard.php">Buku</a>
    <a href="../pages/kategori.php">Kategori</a>
    <a href="../pages/anggota.php">Anggota</a>
    <a href="../pages/peminjaman.php">Peminjaman</a>
    <a href="../auth/logout.php">Keluar (<?= e($_SESSION['user']) ?>)</a>
  </nav>
  <?php endif; ?>
</header>
<main>
<h1><?= e($judul) ?></h1>
<?php if (!empty($pesan)): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
