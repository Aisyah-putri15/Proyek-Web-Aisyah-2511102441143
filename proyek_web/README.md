# Aplikasi Perpustakaan Sederhana

**Nama:** Nabila Alyassa Putri  
**NIM:** 2511102441114  
**Mata Kuliah:** Pemrograman Web Dasar

## Deskripsi
Aplikasi web sederhana untuk mengelola data perpustakaan. Admin dapat mengelola buku, kategori, anggota, serta transaksi peminjaman dan pengembalian buku.

## Teknologi
- HTML5 semantik
- CSS3 native (Flexbox, Grid, dan media queries)
- PHP Native dengan MySQLi
- MySQL

## Fitur
- Registrasi, login, dan logout menggunakan session.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- CRUD data buku, kategori, dan anggota.
- Pencarian buku berdasarkan judul/penulis dan filter kategori.
- Unggah sampul buku JPG/PNG dengan batas ukuran 2 MB.
- Pencatatan peminjaman dan pengembalian dengan penyesuaian stok.
- Prepared statements, `htmlspecialchars()`, dan token CSRF pada formulir POST.
- Tampilan responsif untuk desktop dan perangkat mobile.

## Instalasi di XAMPP
1. Ekstrak folder `proyek_web` ke dalam folder `htdocs`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin, pilih menu **Import**, lalu impor file `database.sql`.
4. Pastikan pengaturan database pada `config/koneksi.php` sesuai dengan konfigurasi MySQL lokal. Pengaturan bawaan: host `localhost`, user `root`, password kosong, database `perpustakaan`.
5. Buka `http://localhost/proyek_web` melalui browser.
6. Jika belum memiliki akun, pilih **Daftar akun baru**. Akun demo yang disediakan pada database:

   - Username: `admin`
   - Password: `admin123`

## Instalasi di Laragon
1. Ekstrak folder `proyek_web` ke dalam folder `www`.
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` melalui phpMyAdmin.
4. Sesuaikan konfigurasi database jika diperlukan.
5. Buka `http://localhost/proyek_web`.

## Struktur Direktori
```text
proyek_web/
├── assets/
│   ├── css/style.css
│   └── uploads/
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── config/koneksi.php
├── includes/
│   ├── crud.php
│   ├── footer.php
│   ├── form_buku.php
│   └── header.php
├── pages/
│   ├── anggota.php
│   ├── dashboard.php
│   ├── edit.php
│   ├── hapus.php
│   ├── kategori.php
│   ├── peminjaman.php
│   └── tambah.php
├── database.sql
├── index.php
└── README.md
```
