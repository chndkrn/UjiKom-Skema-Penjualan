<?php
require 'auth.php';
$page_title = "Penjualan";
if (isset($_GET['delete'])) {
  $no = $mysqli->real_escape_string($_GET['delete']);
  $mysqli->query("DELETE FROM faktur WHERE no_faktur='$no'");
  header("Location: faktur_list.php"); exit;
}
include 'header.php';
?>
<div class="card"><h2>Daftar Penjualan</h2>
<a class="btn" href="faktur_new.php">+ Tambah Penjualan</a><br><br>
<table>
  <tr><th>No Faktur</th><th>Tanggal</th><th>Customer</th><th>Perusahaan</th><th>Grand Total</th><th style="width:220px">Aksi</th></tr>
  <?php
  $sql = "SELECT f.no_faktur, f.tgl_faktur, c.nama_customer, p.nama_perusahaan, f.grand_total
          FROM faktur f
          JOIN customer c ON c.id_customer=f.id_customer
          JOIN perusahaan p ON p.id_perusahaan=f.id_perusahaan
          ORDER BY f.tgl_faktur DESC";
  $res = $mysqli->query($sql);
  while($r=$res->fetch_assoc()):
  ?>
  <tr>
    <td><?= htmlspecialchars($r['no_faktur']); ?></td>
    <td><?= htmlspecialchars($r['tgl_faktur']); ?></td>
    <td><?= htmlspecialchars($r['nama_customer']); ?></td>
    <td><?= htmlspecialchars($r['nama_perusahaan']); ?></td>
    <td><?= number_format($r['grand_total'],2,',','.'); ?></td>
    <td>
      <a class="btn" href="faktur_edit.php?no=<?= urlencode($r['no_faktur']); ?>">Ubah</a>
      <a class="btn-secondary btn" target="_blank" href="faktur_print.php?no=<?= urlencode($r['no_faktur']); ?>">Cetak</a>
      <a class="btn-danger btn" onclick="return confirm('Hapus faktur ini?')" href="faktur_list.php?delete=<?= urlencode($r['no_faktur']); ?>">Hapus</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>
</div>
<?php include 'footer.php'; ?>