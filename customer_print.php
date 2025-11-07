<?php require 'auth.php'; ?>
<?php $page_title="Cetak Customer"; ?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $page_title; ?></title>
<link rel="stylesheet" href="style.css"><style>.wrap{max-width:900px;margin:10px auto}</style></head>
<body>
<div class="wrap card">
  <h2 style="margin:0">Data Customer</h2>
  <table>
    <tr><th>#</th><th>Nama Customer</th><th>No. Telpon</th><th>Alamat</th></tr>
    <?php $no=1; $res=$mysqli->query("SELECT * FROM customer ORDER BY nama_customer");
    while($r=$res->fetch_assoc()): ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= htmlspecialchars($r['nama_customer']); ?></td>
      <td><?= htmlspecialchars($r['no_telp']); ?></td>
      <td><?= htmlspecialchars($r['alamat']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <br>
  <button class="btn" onclick="window.print()">Cetak</button>
  <a class="btn-secondary btn" href="customer.php">Kembali</a>
</div>
</body></html>