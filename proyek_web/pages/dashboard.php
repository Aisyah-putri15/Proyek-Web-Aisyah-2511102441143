<?php
require '../config/koneksi.php';
wajib_login();
$cari = trim($_GET['cari'] ?? '');
$kat  = $_GET['kategori'] ?? '';

$sql = 'SELECT b.*, k.nama AS kategori FROM buku b JOIN kategori k ON k.id = b.kategori_id
        WHERE (b.judul LIKE ? OR b.penulis LIKE ?)';
$p = ["%$cari%", "%$cari%"];
if ($kat !== '') { $sql .= ' AND b.kategori_id = ?'; $p[] = $kat; }
$buku = q($sql . ' ORDER BY b.judul', $p);

$judul = 'Data Buku';
require '../includes/header.php';
?>
<a class="tombol" href="tambah.php">Tambah buku</a>
<form class="baris">
  <input name="cari" value="<?= e($cari) ?>" placeholder="Cari judul atau penulis">
  <select name="kategori">
    <option value="">Semua kategori</option>
    <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
    <option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
    <?php endforeach; ?>
  </select>
  <button>Cari</button>
</form>
<section class="rak">
<?php foreach ($buku as $b): ?>
  <article>
    <?php if ($b['sampul']): ?>
      <img src="../assets/uploads/<?= e($b['sampul']) ?>" alt="Sampul <?= e($b['judul']) ?>">
    <?php else: ?><div class="kosong">Tanpa sampul</div><?php endif; ?>
    <h2><?= e($b['judul']) ?></h2>
    <p><?= e($b['penulis']) ?><br><?= e($b['kategori']) ?><br>
       <?= $b['stok'] > 0 ? 'Tersedia: ' . e($b['stok']) : 'Sedang habis' ?></p>
    <a href="edit.php?id=<?= $b['id'] ?>">Ubah</a>
    <form method="post" action="hapus.php" onsubmit="return confirm('Hapus buku ini?')">
      <?= token() ?><input type="hidden" name="id" value="<?= $b['id'] ?>">
      <button class="bahaya">Hapus</button>
    </form>
  </article>
<?php endforeach; ?>
</section>
<?php if (!$buku->num_rows): ?><p>Buku tidak ditemukan.</p><?php endif; ?>
<?php require '../includes/footer.php'; ?>
