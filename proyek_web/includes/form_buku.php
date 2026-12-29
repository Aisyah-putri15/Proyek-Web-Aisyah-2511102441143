<?php
// Dipakai oleh tambah.php dan edit.php
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'judul' => trim($_POST['judul']), 'penulis' => trim($_POST['penulis']),
        'kategori_id' => (int)$_POST['kategori_id'], 'stok' => (int)$_POST['stok'],
        'sampul' => $data['sampul'],
    ];
    $lama = $data['sampul'];
    $f = $_FILES['sampul'] ?? null;

    if ($data['judul'] === '' || $data['penulis'] === '' || $data['stok'] < 0) {
        $pesan = 'Lengkapi data dengan benar.';
    } elseif ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $info = $f['error'] === UPLOAD_ERR_OK ? getimagesize($f['tmp_name']) : false;
        if (!in_array($ext, ['jpg','jpeg','png']) || !$info
            || !in_array($info['mime'], ['image/jpeg','image/png']) || $f['size'] > 2 * 1024 * 1024) {
            $pesan = 'Sampul harus JPG/PNG dengan ukuran maksimal 2 MB.';
        } else {
            $baru = bin2hex(random_bytes(8)) . ".$ext";
            if (move_uploaded_file($f['tmp_name'], "../assets/uploads/$baru")) $data['sampul'] = $baru;
            else $pesan = 'Gagal menyimpan gambar.';
        }
    }

    if (!$pesan) {
        $p = [$data['kategori_id'], $data['judul'], $data['penulis'], $data['stok'], $data['sampul']];
        if ($id) {
            $p[] = $id;
            q('UPDATE buku SET kategori_id=?, judul=?, penulis=?, stok=?, sampul=? WHERE id=?', $p);
            if ($lama && $lama !== $data['sampul']) @unlink("../assets/uploads/$lama");
        } else {
            q('INSERT INTO buku (kategori_id, judul, penulis, stok, sampul) VALUES (?,?,?,?,?)', $p);
        }
        pindah('dashboard.php');
    }
}
require '../includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="kartu">
  <?= token() ?>
  <label>Judul <input name="judul" maxlength="150" value="<?= e($data['judul']) ?>" required></label>
  <label>Penulis <input name="penulis" maxlength="100" value="<?= e($data['penulis']) ?>" required></label>
  <label>Kategori
    <select name="kategori_id" required>
    <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
      <option value="<?= $k['id'] ?>" <?= $data['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
    <?php endforeach; ?>
    </select>
  </label>
  <label>Stok tersedia <input type="number" name="stok" min="0" value="<?= e($data['stok']) ?>" required></label>
  <label>Sampul (JPG/PNG, maks. 2 MB) <input type="file" name="sampul" accept=".jpg,.jpeg,.png"></label>
  <button>Simpan</button>
</form>
<?php require '../includes/footer.php'; ?>
