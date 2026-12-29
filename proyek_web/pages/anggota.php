<?php
require '../config/koneksi.php';
wajib_login();
$tabel = 'anggota';
$fields = ['nama' => 'Nama', 'telepon' => 'Telepon', 'alamat' => 'Alamat'];
$judul = 'Data Anggota';
require '../includes/crud.php';
