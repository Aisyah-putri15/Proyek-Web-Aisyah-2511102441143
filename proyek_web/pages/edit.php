<?php
require '../config/koneksi.php';
wajib_login();
$id = (int)($_GET['id'] ?? 0);
$data = q('SELECT * FROM buku WHERE id = ?', [$id])->fetch_assoc();
if (!$data) pindah('dashboard.php');
$judul = 'Ubah Buku';
require '../includes/form_buku.php';
