CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    sampul VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    alamat VARCHAR(255) NOT NULL
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buku_id INT NOT NULL,
    anggota_id INT NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE DEFAULT NULL,
    FOREIGN KEY (buku_id) REFERENCES buku(id),
    FOREIGN KEY (anggota_id) REFERENCES anggota(id)
);

INSERT INTO users (username, password) VALUES
    ('admin', '$2y$10$R5qtjMj.Xd/eq/h05bvX7OdB7pTir4zXkiSRvy72XVY38zewknpZO');

INSERT INTO kategori (nama) VALUES
    ('Fiksi'),
    ('Teknologi'),
    ('Sejarah');

INSERT INTO buku (kategori_id, judul, penulis, stok) VALUES
    (1, 'Laskar Pelangi', 'Andrea Hirata', 3),
    (2, 'Dasar Pemrograman Web', 'Tim Dosen', 5);

INSERT INTO anggota (nama, telepon, alamat) VALUES
    ('Budi Santoso', '081200000000', 'Samarinda');
