<?php
require 'auth.php';
$page_title="Faktur Baru";

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['buat'])) {
  $user = $_SESSION['user_name'] ?? 'kasir';
  $stmt = $mysqli->prepare("INSERT INTO faktur (no_faktur,tgl_faktur,due_date,metode_bayar,ppn,dp,grand_total,user,id_customer,id_perusahaan) VALUES (?,?,?,?,?,?,?,?,?,?)");
  $zero = 0.0;
  $stmt->bind_param("ssssdddsii",
    $_POST['no_faktur'], $_POST['tgl_faktur'], $_POST['due_date'], $_POST['metode_bayar'],
    $_POST['ppn'], $_POST['dp'], $zero, $user, $_POST['id_customer'], $_POST['id_perusahaan']);
  $stmt->execute();
  header("Location: faktur_new.php?no=".$_POST['no_faktur']); exit;
}

if (isset($_GET['no']) && $_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['tambah_item'])) {
  $no = $_GET['no'];
  $id = intval($_POST['id_produk']); $qty = intval($_POST['qty']);
  $p = $mysqli->query("SELECT price FROM produk WHERE id_produk=".$id)->fetch_assoc();
  $harga = $p ? floatval($p['price']) : 0;
  $stmt = $mysqli->prepare("INSERT INTO detail_faktur (no_faktur,id_produk,qty,price) VALUES (?,?,?,?)");
  $stmt->bind_param("siid", $no, $id, $qty, $harga);
  $stmt->execute();
  $mysqli->query("UPDATE faktur f
    JOIN (SELECT no_faktur, SUM(subtotal) AS total_sub FROM detail_faktur WHERE no_faktur='".$mysqli->real_escape_string($no)."' GROUP BY no_faktur) d
    ON d.no_faktur=f.no_faktur
    SET f.grand_total=ROUND((d.total_sub - f.dp) * (1 + (f.ppn/100)),2)");
  header("Location: faktur_new.php?no=".$no); exit;
}

include 'header.php';
?>
<div class="card">
<h2>Buat Faktur</h2>
<form method="post">
  <div class="form-row">
    <div><label>No Faktur<br><input name="no_faktur" required value="F-<?php echo date('Ymd-His'); ?>"></label></div>
    <div><label>Tanggal Faktur<br><input type="datetime-local" name="tgl_faktur" required value="<?php echo date('Y-m-d\TH:i'); ?>"></label></div>
    <div><label>Jatuh Tempo<br><input type="date" name="due_date" required value="<?php echo date('Y-m-d',strtotime('+30 days')); ?>"></label></div>
    <div><label>Metode Bayar<br><select name="metode_bayar"><option>TUNAI</option><option>TRANSFER</option><option>KARTU</option></select></label></div>
    <div><label>PPN (%)<br><input type="number" step="0.01" name="ppn" value="11.00"></label></div>
    <div><label>DP<br><input type="number" step="0.01" name="dp" value="0"></label></div>
    <div><label>Customer<br><select name="id_customer"><?php $rc=$mysqli->query("SELECT id_customer,nama_customer FROM customer ORDER BY nama_customer"); while($c=$rc->fetch_assoc()): ?><option value="<?php echo $c['id_customer']; ?>"><?php echo htmlspecialchars($c['nama_customer']); ?></option><?php endwhile; ?></select></label></div>
    <div><label>Perusahaan<br><select name="id_perusahaan"><?php $rp=$mysqli->query("SELECT id_perusahaan,nama_perusahaan FROM perusahaan ORDER BY nama_perusahaan"); while($p=$rp->fetch_assoc()): ?><option value="<?php echo $p['id_perusahaan']; ?>"><?php echo htmlspecialchars($p['nama_perusahaan']); ?></option><?php endwhile; ?></select></label></div>
  </div><br>
  <button class="btn" type="submit" name="buat">Buat & Lanjutkan</button>
</form>
</div>
<?php if (isset($_GET['no'])): $no = $_GET['no']; $head = $mysqli->query("SELECT * FROM faktur WHERE no_faktur='".$mysqli->real_escape_string($no)."'")->fetch_assoc(); ?>
<div class="card">
  <h3>Faktur: <?php echo htmlspecialchars($no); ?></h3>
  <p>Grand Total: <strong>Rp <?php echo number_format($head['grand_total'],2,',','.'); ?></strong></p>
  <form method="post" class="form">
    <div class="form-row">
      <div><label>Produk<br><select name="id_produk"><?php $r=$mysqli->query("SELECT id_produk,nama_produk,price FROM produk ORDER BY nama_produk"); while($p=$r->fetch_assoc()): ?><option value="<?php echo $p['id_produk']; ?>"><?php echo htmlspecialchars($p['nama_produk']).' - Rp '.number_format($p['price'],0,',','.'); ?></option><?php endwhile; ?></select></label></div>
      <div><label>Qty<br><input type="number" name="qty" value="1" min="1"></label></div>
    </div><br>
    <button class="btn" type="submit" name="tambah_item">+ Tambah Item</button>
  </form><br>
  <table><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
    <?php $sql = "SELECT d.*, pr.nama_produk FROM detail_faktur d JOIN produk pr ON pr.id_produk=d.id_produk WHERE d.no_faktur='".$mysqli->real_escape_string($no)."'"; $res = $mysqli->query($sql); $sum = 0;
    while($row=$res->fetch_assoc()): $sum += $row['subtotal']; ?>
      <tr><td><?php echo htmlspecialchars($row['nama_produk']); ?></td><td><?php echo intval($row['qty']); ?></td><td><?php echo number_format($row['price'],0,',','.'); ?></td><td><?php echo number_format($row['subtotal'],0,',','.'); ?></td></tr>
    <?php endwhile; ?>
    <tr><th colspan="3" style="text-align:right">Total (sebelum DP & PPN)</th><th><?php echo number_format($sum,0,',','.'); ?></th></tr>
  </table><br>
  <a class="btn" href="faktur_print.php?no=<?php echo urlencode($no); ?>" target="_blank">Cetak</a>
</div><?php endif; ?>
<?php include 'footer.php'; ?>