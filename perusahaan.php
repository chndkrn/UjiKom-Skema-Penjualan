<?php
// perusahaan.php
require 'auth.php';
$page_title = "Perusahaan";
$action = $_GET['action'] ?? '';

// ====== ACTIONS ======
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $mysqli->prepare("INSERT INTO perusahaan (nama_perusahaan, no_telp, alamat) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $_POST['nama_perusahaan'], $_POST['no_telp'], $_POST['alamat']);
  $stmt->execute();
  header('Location: perusahaan.php'); exit;
}

if ($action === 'delete') {
  $id = intval($_GET['id'] ?? 0);
  // Jika ada foreign key dari faktur, boleh hapus setelah pastikan aman
  $mysqli->query("DELETE FROM perusahaan WHERE id_perusahaan={$id}");
  header('Location: perusahaan.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = intval($_GET['id'] ?? 0);
  $stmt = $mysqli->prepare("UPDATE perusahaan SET nama_perusahaan=?, no_telp=?, alamat=? WHERE id_perusahaan=?");
  $stmt->bind_param("sssi", $_POST['nama_perusahaan'], $_POST['no_telp'], $_POST['alamat'], $id);
  $stmt->execute();
  header('Location: perusahaan.php'); exit;
}

include 'header.php';
?>
<div class="card">

<?php if ($action === 'add'): ?>

  <h2>Tambah Perusahaan</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Perusahaan<br><input name="nama_perusahaan" required></label></div>
      <div><label>No. Telpon<br><input name="no_telp" pattern="[0-9+\- ]{6,}" title="Masukkan nomor telpon yang valid"></label></div>
      <div><label>Alamat<br><input name="alamat"></label></div>
    </div>
    <br>
    <button class="btn">Simpan</button>
    <a class="btn-secondary btn" href="perusahaan.php">Batal</a>
  </form>

<?php elseif ($action === 'edit'):
  $id   = intval($_GET['id'] ?? 0);
  $data = $mysqli->query("SELECT * FROM perusahaan WHERE id_perusahaan=".$id)->fetch_assoc();
?>

  <h2>Ubah Perusahaan</h2>
  <form method="post">
    <div class="form-row">
      <div><label>Nama Perusahaan<br>
        <input name="nama_perusahaan" value="<?php echo htmlspecialchars($data['nama_perusahaan'] ?? ''); ?>" required>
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
    <a class="btn-secondary btn" href="perusahaan.php">Batal</a>
  </form>

<?php else: ?>

  <h2>Daftar Perusahaan</h2>
  <a class="btn" href="perusahaan.php?action=add">+ Tambah</a>
  <br><br>

  <!-- Form Cari -->
  <form method="get" style="margin-bottom:12px; display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
    <input type="text" name="q" placeholder="Cari nama / telpon / alamat..."
           value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>"
           style="padding:8px 10px; border:1px solid #ccc; border-radius:8px; min-width:260px;">
    <button type="submit" class="btn">Cari</button>
    <?php if (!empty($_GET['q'])): ?>
      <a class="btn-secondary btn" href="perusahaan.php">Reset</a>
    <?php endif; ?>
  </form>

  <table>
    <tr>
      <th>Nama Perusahaan</th>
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
        $where = " WHERE nama_perusahaan LIKE '$like' OR no_telp LIKE '$like' OR alamat LIKE '$like'";
      }
      $res = $mysqli->query("SELECT * FROM perusahaan $where ORDER BY id_perusahaan DESC");
      if ($res && $res->num_rows > 0):
        while($row = $res->fetch_assoc()):
    ?>
      <tr>
        <td><?php echo htmlspecialchars($row['nama_perusahaan']); ?></td>
        <td><?php echo htmlspecialchars($row['no_telp']); ?></td>
        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
        <td>
          <a class="btn-secondary btn" href="perusahaan.php?action=edit&id=<?php echo $row['id_perusahaan']; ?>">Ubah</a>
          <a class="btn-danger btn"
             onclick="return confirm('Hapus data ini?')"
             href="perusahaan.php?action=delete&id=<?php echo $row['id_perusahaan']; ?>">Hapus</a>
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
