<?php
// CRUD sederhana. Nama tabel dan kolom berasal dari kode, bukan dari input pengguna.
$pesan = '';
$kolom = array_keys($fields);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    try {
        if (isset($_POST['hapus'])) {
            q("DELETE FROM $tabel WHERE id = ?", [$id]);
        } else {
            $v = array_map(fn($k) => trim($_POST[$k] ?? ''), $kolom);
            if (in_array('', $v, true)) throw new InvalidArgumentException();
            if ($id) {
                q("UPDATE $tabel SET " . implode('=?, ', $kolom) . "=? WHERE id=?", [...$v, $id]);
            } else {
                q("INSERT INTO $tabel (" . implode(',', $kolom) . ") VALUES ("
                  . implode(',', array_fill(0, count($v), '?')) . ")", $v);
            }
        }
        pindah("$tabel.php");
    } catch (InvalidArgumentException $x) {
        $pesan = 'Semua kolom wajib diisi.';
    } catch (mysqli_sql_exception $x) {
        $pesan = 'Gagal: data kembar atau masih dipakai di tabel lain.';
    }
}
$edit = q("SELECT * FROM $tabel WHERE id = ?", [(int)($_GET['edit'] ?? 0)])->fetch_assoc();
$cari = trim($_GET['cari'] ?? '');
$rows = q("SELECT * FROM $tabel WHERE nama LIKE ? ORDER BY nama", ["%$cari%"]);
require '../includes/header.php';
?>
<form method="post" action="<?= $tabel ?>.php" class="kartu">
  <?= token() ?><input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">
  <?php foreach ($fields as $k => $label): ?>
  <label><?= $label ?> <input name="<?= $k ?>" value="<?= e($edit[$k] ?? '') ?>" required></label>
  <?php endforeach; ?>
  <button><?= $edit ? 'Simpan perubahan' : 'Tambah' ?></button>
</form>
<form class="baris"><input name="cari" value="<?= e($cari) ?>" placeholder="Cari nama"><button>Cari</button></form>
<div class="geser"><table>
  <tr><?php foreach ($fields as $label): ?><th><?= $label ?></th><?php endforeach; ?><th>Aksi</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <?php foreach ($kolom as $k): ?><td><?= e($r[$k]) ?></td><?php endforeach; ?>
    <td>
      <a href="?edit=<?= $r['id'] ?>">Ubah</a>
      <form method="post" onsubmit="return confirm('Hapus data ini?')">
        <?= token() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="bahaya" name="hapus">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table></div>
<?php require '../includes/footer.php'; ?>
