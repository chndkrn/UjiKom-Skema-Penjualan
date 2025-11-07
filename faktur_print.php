<?php
require 'auth.php';
$page_title="Cetak Faktur";
$no = $_GET['no'] ?? '';
$no_esc = $mysqli->real_escape_string($no);
$h = $mysqli->query("SELECT f.*, 
                            c.nama_customer, c.alamat AS alamat_cust, c.no_telp AS telp_cust,
                            p.nama_perusahaan, p.alamat AS alamat_pt, p.no_telp AS telp_pt, p.email AS email_pt
                     FROM faktur f 
                     JOIN customer c ON c.id_customer=f.id_customer
                     JOIN perusahaan p ON p.id_perusahaan=f.id_perusahaan
                     WHERE f.no_faktur='$no_esc'")->fetch_assoc();
if(!$h){ die("Faktur tidak ditemukan."); }
$d = $mysqli->query("SELECT d.*, pr.nama_produk FROM detail_faktur d JOIN produk pr ON pr.id_produk=d.id_produk WHERE d.no_faktur='$no_esc'");
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($page_title); ?></title>
<link rel="stylesheet" href="style.css">
<style>
.wrap{max-width:900px;margin:10px auto}
.title{font-size:28px;font-weight:800;text-align:center;margin:0 0 8px}
.header-box{display:flex;justify-content:space-between;gap:20px}
.small{font-size:12px;color:#334155}
.kv td{padding:2px 6px}
</style></head>
<body>
<div class="wrap card">
  <div class="title">FAKTUR</div>
  <div class="header-box">
    <div>
      <strong><?= htmlspecialchars($h['nama_perusahaan']); ?></strong><br>
      <?= htmlspecialchars($h['alamat_pt']); ?><br>
      Telp: <?= htmlspecialchars($h['telp_pt'] ?? '-'); ?> &nbsp; Email: <?= htmlspecialchars($h['email_pt'] ?? '-'); ?>
    </div>
  </div>
  <hr>
  <table style="width:100%">
    <tr>
      <td style="vertical-align:top;width:45%">
        <strong>Pelanggan</strong><br>
        <?= htmlspecialchars($h['nama_customer']); ?><br>
        <?= htmlspecialchars($h['alamat_cust']); ?><br>
        Telp: <?= htmlspecialchars($h['telp_cust']); ?>
      </td>
      <td style="vertical-align:top;width:55%">
        <table class="kv small" style="margin-left:auto">
          <tr><td style="text-align:right;width:140px"><strong>No</strong></td><td>: <?= htmlspecialchars($h['no_faktur']); ?></td></tr>
          <tr><td style="text-align:right"><strong>Tanggal</strong></td><td>: <?= htmlspecialchars($h['tgl_faktur']); ?></td></tr>
          <tr><td style="text-align:right"><strong>Pembayaran</strong></td><td>: <?= htmlspecialchars($h['metode_bayar']); ?></td></tr>
          <tr><td style="text-align:right"><strong>Jatuh Tempo</strong></td><td>: <?= htmlspecialchars($h['due_date']); ?></td></tr>
          <tr><td style="text-align:right"><strong>Kasir</strong></td><td>: <?= htmlspecialchars($h['user']); ?></td></tr>
        </table>
      </td>
    </tr>
  </table>
  <br>
  <table>
    <tr><th>No</th><th>Nama Barang</th><th>Qty</th><th>Satuan</th><th>Batch & ED</th><th>Harga</th><th>Disc</th><th>Subtotal</th></tr>
    <?php $i=1; $total=0; while($row=$d->fetch_assoc()): $total+=$row['subtotal']; ?>
      <tr>
        <td><?= $i++; ?></td><td><?= htmlspecialchars($row['nama_produk']); ?></td>
        <td><?= (int)$row['qty']; ?></td><td>Pcs</td><td>-</td>
        <td><?= number_format($row['price'],0,',','.'); ?></td><td>0</td>
        <td><?= number_format($row['subtotal'],0,',','.'); ?></td>
      </tr>
    <?php endwhile; ?>
    <tr><td colspan="7" style="text-align:right"><strong>SubTotal</strong></td><td><?= number_format($total,0,',','.'); ?></td></tr>
    <tr><td colspan="7" style="text-align:right">DP</td><td>- <?= number_format($h['dp'],0,',','.'); ?></td></tr>
    <?php $dpp=max($total-$h['dp'],0); $ppn=$dpp*($h['ppn']/100); ?>
    <tr><td colspan="7" style="text-align:right">PPN (<?= $h['ppn']; ?>%)</td><td><?= number_format($ppn,0,',','.'); ?></td></tr>
    <tr><td colspan="7" style="text-align:right"><strong>Grand Total</strong></td><td><strong><?= number_format($h['grand_total'],0,',','.'); ?></strong></td></tr>
  </table>
  <br><em>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</em><br><br>
  <button class="btn" onclick="window.print()">Cetak</button>
  <a class="btn-secondary btn" href="faktur_list.php">Kembali</a>
</div>
</body></html>