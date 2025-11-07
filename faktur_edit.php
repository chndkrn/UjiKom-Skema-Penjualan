<?php
require 'auth.php';
$page_title="Ubah Faktur";
$no = $_GET['no'] ?? '';
$no_esc = $mysqli->real_escape_string($no);
$h = $mysqli->query("SELECT * FROM faktur WHERE no_faktur='$no_esc'")->fetch_assoc();
if(!$h){ die("Faktur tidak ditemukan."); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $due_date = $_POST['due_date']; $metode_bayar = $_POST['metode_bayar']; $ppn = floatval($_POST['ppn']); $dp = floatval($_POST['dp']);
  $stmt = $mysqli->prepare("UPDATE faktur SET due_date=?, metode_bayar=?, ppn=?, dp=? WHERE no_faktur=?");
  $stmt->bind_param("ssdds",$due_date,$metode_bayar,$ppn,$dp,$no); $stmt->execute();
  $mysqli->query("UPDATE faktur f JOIN (SELECT no_faktur, SUM(subtotal) AS total_sub FROM detail_faktur WHERE no_faktur='".$mysqli->real_escape_string($no)."' GROUP BY no_faktur) d ON d.no_faktur=f.no_faktur SET f.grand_total = ROUND( (IFNULL(d.total_sub,0) - f.dp) * (1 + (f.ppn/100)), 2 ) WHERE f.no_faktur='".$mysqli->real_escape_string($no)."'");
  header("Location: faktur_list.php"); exit;
}
include 'header.php';
?>
<div class="card"><h2>Ubah Faktur: <?= htmlspecialchars($no); ?></h2>
<form method="post" class="form">
  <div class="form-row">
    <div><label>Jatuh Tempo<br><input type="date" name="due_date" value="<?= htmlspecialchars($h['due_date']); ?>"></label></div>
    <div><label>Metode Bayar<br><select name="metode_bayar"><?php foreach (['TUNAI','TRANSFER','KARTU'] as $m): ?><option <?= $h['metode_bayar']===$m?'selected':''; ?>><?= $m; ?></option><?php endforeach; ?></select></label></div>
    <div><label>PPN (%)<br><input type="number" step="0.01" name="ppn" value="<?= htmlspecialchars($h['ppn']); ?>"></label></div>
    <div><label>DP<br><input type="number" step="0.01" name="dp" value="<?= htmlspecialchars($h['dp']); ?>"></label></div>
  </div><br>
  <button class="btn" type="submit">Simpan Perubahan</button>
  <a class="btn-secondary btn" href="faktur_list.php">Batal</a>
</form></div>
<?php include 'footer.php'; ?>