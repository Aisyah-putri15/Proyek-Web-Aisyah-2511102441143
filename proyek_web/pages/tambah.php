<?php
require '../config/koneksi.php';
wajib_login();
$id = 0;
$data = ['judul'=>'', 'penulis'=>'', 'kategori_id'=>0, 'stok'=>1, 'sampul'=>null];
$judul = 'Tambah Buku';
require '../includes/form_buku.php';
