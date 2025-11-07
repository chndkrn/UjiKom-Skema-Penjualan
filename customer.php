<?php
require 'auth.php';
$page_title = "Customer";
$action = $_GET['action'] ?? '';

// ====== ACTIONS ======
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $mysqli->prepare("INSERT INTO customer (nama_customer,no_telp,alamat) VALUES (?,?,?)");
  $stmt->bind_param("sss", $_POST['nama_customer'], $_POST['no_telp'], $_POST['alamat']);
  $stmt->execute();
  header('Location: customer.php'); exit;
}

if ($action === 'delete') {
  $id = intval($_GET['id'] ?? 0);
  $mysqli->query("DELETE FROM customer WHERE id_customer={$id}");
  header('Location: customer.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_GET['id'] ?? 0);
  $stmt = $mysqli->prepare("UPDATE customer SET nama_customer=?, no_telp=?, alamat=? WHERE id_customer=?");
  $stmt->bind_param("sssi", $_POST['nama_customer'], $_POST['no_telp'], $_POST['alamat'], $id);
  $stmt->execute();
  header('Location: customer.php'); exit;
}

include 'header.php';
?>
<div class="card">

<?php if ($action === 'add'): ?>

  <h2>Tambah Customer</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Customer<br><input name="nama_customer" required></label></div>
      <div><label>No. Telpon<br><input name="no_telp" pattern="[0-9+\- ]{6,}" title="Masukkan nomor telpon yang valid"></label></div>
      <div><label>Alamat<br><input name="alamat"></label></div>
    </div>
    <br>
    <button class="btn">Simpan</button>
    <a class="btn-secondary btn" href="customer.php">Batal</a>
  </form>

<?php elseif ($action === 'edit'):
  $id  = intval($_GET['id'] ?? 0);
  $data = $mysqli->query("SELECT * FROM customer WHERE id_customer=".$id)->fetch_assoc();
?>

  <h2>Ubah Customer</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Customer<br>
        <input name="nama_customer" value="<?php echo htmlspecialchars($data['nama_customer'] ?? ''); ?>" required>
      </label></div>
      <div><label>No. Telpon<br>
        <input name="no_telp" value="<?php echo htmlspecialchars($data['no_telp'] ?? ''); ?>">
      </label></div>
      <div><label>Alamat<br>
        <input name="alamat" value="<?php echo htmlspecialchars($data['alamat'] ?? ''); ?>">
      </label></div>
    </div>
    <br>
    <button class="btn">Update</button>
    <a class="btn-secondary btn" href="customer.php">Batal</a>
  </form>

<?php else: ?>

  <h2>Daftar Customer</h2>
  <a class="btn" href="customer.php?action=add">+ Tambah</a>
  <a class="btn-secondary btn" target="_blank" href="customer_print.php">Preview/Cetak</a>
  <br><br>

  <!-- Form Cari -->
  <form method="get" style="margin-bottom:12px; display:flex; gap:8px; align-items:center;">
    <input type="text" name="q" placeholder="Cari nama / telpon / alamat..." 
           value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"
           style="padding:8px 10px; border:1px solid #ccc; border-radius:8px; min-width:260px;">
    <button type="submit" class="btn">Cari</button>
    <?php if (!empty($_GET['q'])): ?>
      <a class="btn-secondary btn" href="customer.php">Reset</a>
    <?php endif; ?>
  </form>

  <table>
    <tr>
      <th>Nama</th>
      <th>No. Telpon</th>
      <th>Alamat</th>
      <th style="width:160px">Aksi</th>
    </tr>
    <?php
      // Query dengan/ tanpa pencarian
      $q = trim($_GET['q'] ?? '');
      $where = '';
      if ($q !== '') {
        $like = "%" . $mysqli->real_escape_string($q) . "%";
        $where = " WHERE nama_customer LIKE '$like' OR no_telp LIKE '$like' OR alamat LIKE '$like'";
      }
      $res = $mysqli->query("SELECT * FROM customer $where ORDER BY id_customer DESC");
      if ($res && $res->num_rows > 0):
        while($row = $res->fetch_assoc()):
    ?>
      <tr>
        <td><?php echo htmlspecialchars($row['nama_customer']); ?></td>
        <td><?php echo htmlspecialchars($row['no_telp']); ?></td>
        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
        <td>
          <a class="btn-secondary btn" href="customer.php?action=edit&id=<?php echo $row['id_customer']; ?>">Ubah</a>
          <a class="btn-danger btn" onclick="return confirm('Hapus data ini?')" href="customer.php?action=delete&id=<?php echo $row['id_customer']; ?>">Hapus</a>
        </td>
      </tr>
    <?php
        endwhile;
      else:
    ?>
      <tr><td colspan="4" style="text-align:center;">Data tidak ditemukan<?php echo $q ? " untuk '".htmlspecialchars($q)."'" : ''; ?>.</td></tr>
    <?php endif; ?>
  </table>

<?php endif; ?>

</div>
<?php include 'footer.php'; ?>
