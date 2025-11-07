<?php
require 'auth.php';
$page_title = "Beranda";
include 'header.php';
?>
<div class="card">
  <h2>Selamat datang</h2>
  <p>Gunakan menu di sebelah kiri untuk mengelola master data dan transaksi penjualan.</p>
  <div class="card">
    <a class="btn" href="faktur_new.php">+ Buat Faktur</a>
    <a class="btn-secondary btn" href="customer.php?action=add">+ Tambah Customer</a>
    <a class="btn-secondary btn" href="produk.php?action=add">+ Tambah Produk</a>
  </div>
</div>
<?php include 'footer.php'; ?>