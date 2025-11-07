<?php
require 'auth.php';
$page_title = "Produk";
$action = $_GET['action'] ?? '';

// ====== KONFIG (UBAH JIKA PERLU) ======
$T_PRODUK       = 'produk';
$PK_PRODUK      = 'id_produk';
$T_DETAIL       = 'detail_faktur'; // di DB kamu namanya "detail_faktur" (bukan faktur_detail)
$FK_PROD_DETAIL = 'id_produk';

// ====== ACTIONS ======
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $mysqli->prepare("INSERT INTO $T_PRODUK (nama_produk, price, jenis, stock) VALUES (?,?,?,?)");
  $stmt->bind_param("sdsi", $_POST['nama_produk'], $_POST['price'], $_POST['jenis'], $_POST['stock']);
  $stmt->execute();
  header('Location: produk.php'); exit;
}

if ($action === 'delete') {
  $id = intval($_GET['id'] ?? 0);

  // Cek apakah produk dipakai di detail_faktur
  $chk = $mysqli->prepare("SELECT COUNT(*) FROM $T_DETAIL WHERE $FK_PROD_DETAIL=?");
  $chk->bind_param("i", $id);
  $chk->execute();
  $chk->bind_result($used);
  $chk->fetch();
  $chk->close();

  if ($used > 0) {
    // Blokir hapus (opsi paling aman). Jika mau auto-hapus anaknya, lihat catatan di bawah.
    echo "<script>alert('Tidak bisa hapus: produk masih dipakai di $used detail faktur. Hapus/ubah faktur terkait dulu.');location.href='produk.php';</script>";
    exit;
  }

  // Hapus produk pakai prepared statement
  $del = $mysqli->prepare("DELETE FROM $T_PRODUK WHERE $PK_PRODUK=?");
  $del->bind_param("i", $id);
  $del->execute();
  header('Location: produk.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_GET['id'] ?? 0);
  $stmt = $mysqli->prepare("UPDATE $T_PRODUK SET nama_produk=?, price=?, jenis=?, stock=? WHERE $PK_PRODUK=?");
  $stmt->bind_param("sdsii", $_POST['nama_produk'], $_POST['price'], $_POST['jenis'], $_POST['stock'], $id);
  $stmt->execute();
  header('Location: produk.php'); exit;
}

include 'header.php';

// Ambil kata kunci (untuk list)
$q = trim($_GET['q'] ?? '');
?>
<div class="card">

<?php if ($action==='add'): ?>

  <h2>Tambah Produk</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Produk<br><input name="nama_produk" required></label></div>
      <div><label>Harga<br><input type="number" step="0.01" min="0" name="price" required></label></div>
      <div><label>Jenis<br><input name="jenis"></label></div>
      <div><label>Stok<br><input type="number" name="stock" value="0" min="0"></label></div>
    </div>
    <br>
    <button class="btn">Simpan</button>
    <a class="btn-secondary btn" href="produk.php">Batal</a>
  </form>

<?php elseif ($action==='edit'):
  $id = intval($_GET['id'] ?? 0);
  $stmt = $mysqli->prepare("SELECT * FROM $T_PRODUK WHERE $PK_PRODUK=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $data = $stmt->get_result()->fetch_assoc();
?>

  <h2>Ubah Produk</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Produk<br>
        <input name="nama_produk" value="<?php echo htmlspecialchars($data['nama_produk'] ?? ''); ?>" required>
      </label></div>
      <div><label>Harga<br>
        <input type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars($data['price'] ?? '0'); ?>" required>
      </label></div>
      <div><label>Jenis<br>
        <input name="jenis" value="<?php echo htmlspecialchars($data['jenis'] ?? ''); ?>">
      </label></div>
      <div><label>Stok<br>
        <input type="number" name="stock" min="0" value="<?php echo htmlspecialchars($data['stock'] ?? '0'); ?>">
      </label></div>
    </div>
    <br>
    <button class="btn">Update</button>
    <a class="btn-secondary btn" href="produk.php">Batal</a>
  </form>

<?php else: ?>

  <h2>Daftar Produk</h2>
  <a class="btn" href="produk.php?action=add">+ Tambah</a>
  <br><br>

  <!-- Form Cari -->
  <form method="get" style="margin-bottom:12px; display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
    <input type="text" name="q" placeholder="Cari nama / jenis ..."
           value="<?php echo htmlspecialchars($q); ?>"
           style="padding:8px 10px; border:1px solid #ccc; border-radius:8px; min-width:260px;">
    <button type="submit" class="btn">Cari</button>
    <?php if ($q !== ''): ?>
      <a class="btn-secondary btn" href="produk.php">Reset</a>
    <?php endif; ?>
  </form>

  <table>
    <tr>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Jenis</th>
      <th>Stok</th>
      <th style="width:160px">Aksi</th>
    </tr>
    <?php
      // Query list + pencarian (pakai prepared untuk aman)
      if ($q !== '') {
        $like = "%".$q."%";
        $stmt = $mysqli->prepare("SELECT * FROM $T_PRODUK WHERE nama_produk LIKE ? OR jenis LIKE ? ORDER BY $PK_PRODUK DESC");
        $stmt->bind_param("ss", $like, $like);
      } else {
        $stmt = $mysqli->prepare("SELECT * FROM $T_PRODUK ORDER BY $PK_PRODUK DESC");
      }
      $stmt->execute();
      $res = $stmt->get_result();

      if ($res && $res->num_rows > 0):
        while($row = $res->fetch_assoc()):
    ?>
      <tr>
        <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
        <td><?php echo number_format((float)$row['price'],0,',','.'); ?></td>
        <td><?php echo htmlspecialchars($row['jenis']); ?></td>
        <td><?php echo (int)$row['stock']; ?></td>
        <td>
          <a class="btn-secondary btn" href="produk.php?action=edit&id=<?php echo $row[$PK_PRODUK]; ?>">Ubah</a>
          <a class="btn-danger btn"
             onclick="return confirm('Hapus data ini?')"
             href="produk.php?action=delete&id=<?php echo $row[$PK_PRODUK]; ?>">Hapus</a>
        </td>
      </tr>
    <?php
        endwhile;
      else:
    ?>
      <tr><td colspan="5" style="text-align:center;">Data tidak ditemukan<?php echo $q ? " untuk '".htmlspecialchars($q)."'" : ''; ?>.</td></tr>
    <?php endif; ?>
  </table>

<?php endif; ?>

</div>
<?php include 'footer.php'; ?>
