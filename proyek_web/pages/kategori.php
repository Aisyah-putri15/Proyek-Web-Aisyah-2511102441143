<?php
require '../config/koneksi.php';
wajib_login();
$tabel = 'kategori';
$fields = ['nama' => 'Nama kategori'];
$judul = 'Data Kategori';
require '../includes/crud.php';
