<?php
require '../config/koneksi.php';
wajib_login();
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $conn->begin_transaction();
    if ($aksi === 'pinjam') {
        $buku = (int)$_POST['buku_id'];
        q('UPDATE buku SET stok = stok - 1 WHERE id = ? AND stok > 0', [$buku]);
        if ($conn->affected_rows) {
            q('INSERT INTO peminjaman (buku_id, anggota_id, tgl_pinjam) VALUES (?, ?, CURDATE())',
              [$buku, (int)$_POST['anggota_id']]);
        } else $pesan = 'Stok buku habis.';
    } else {
        $p = q('SELECT * FROM peminjaman WHERE id = ? FOR UPDATE', [$id])->fetch_assoc();
        if ($p && !$p['tgl_kembali']) q('UPDATE buku SET stok = stok + 1 WHERE id = ?', [$p['buku_id']]);
        if ($aksi === 'kembali') q('UPDATE peminjaman SET tgl_kembali = CURDATE() WHERE id = ? AND tgl_kembali IS NULL', [$id]);
        if ($aksi === 'hapus') q('DELETE FROM peminjaman WHERE id = ?', [$id]);
    }
    $conn->commit();
    if (!$pesan) pindah('peminjaman.php');
}
$status = $_GET['status'] ?? '';
$where = ['dipinjam' => 'WHERE p.tgl_kembali IS NULL', 'kembali' => 'WHERE p.tgl_kembali IS NOT NULL'][$status] ?? '';
$rows = q("SELECT p.*, b.judul, a.nama FROM peminjaman p
           JOIN buku b ON b.id = p.buku_id JOIN anggota a ON a.id = p.anggota_id
           $where ORDER BY p.id DESC");
$judul = 'Peminjaman';
require '../includes/header.php';
?>
<form method="post" class="kartu">
  <?= token() ?><input type="hidden" name="aksi" value="pinjam">
  <label>Anggota <select name="anggota_id" required>
    <?php foreach (q('SELECT * FROM anggota ORDER BY nama') as $a): ?>
    <option value="<?= $a['id'] ?>"><?= e($a['nama']) ?></option>
    <?php endforeach; ?></select></label>
  <label>Buku <select name="buku_id" required>
    <?php foreach (q('SELECT * FROM buku WHERE stok > 0 ORDER BY judul') as $b): ?>
    <option value="<?= $b['id'] ?>"><?= e($b['judul']) ?> (<?= $b['stok'] ?>)</option>
    <?php endforeach; ?></select></label>
  <button>Catat peminjaman</button>
</form>
<p><a href="peminjaman.php">Semua</a> | <a href="?status=dipinjam">Dipinjam</a> | <a href="?status=kembali">Sudah kembali</a></p>
<div class="geser"><table>
  <tr><th>Anggota</th><th>Buku</th><th>Tgl pinjam</th><th>Tgl kembali</th><th>Aksi</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td>
    <td><?= e($r['tgl_pinjam']) ?></td><td><?= e($r['tgl_kembali'] ?? 'Belum') ?></td>
    <td>
      <form method="post">
        <?= token() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <?php if (!$r['tgl_kembali']): ?><button name="aksi" value="kembali">Kembalikan</button><?php endif; ?>
        <button class="bahaya" name="aksi" value="hapus" onclick="return confirm('Hapus catatan ini?')">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>
