<?php // layout header + nav ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($page_title ?? 'Sistem Faktur Penjualan'); ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">Sistem Faktur Penjualan</div>
  <div class="user">
    <?php if(isset($_SESSION['user_name'])): ?>
      <span>Hai, <?= htmlspecialchars($_SESSION['user_name']); ?></span>
      <a class="btn btn-light" href="logout.php">Keluar</a>
    <?php endif; ?>
  </div>
</header>
<nav class="mainnav">
  <a href="index.php">Beranda</a>
  <a href="perusahaan.php">Perusahaan</a>
  <a href="customer.php">Customer</a>
  <a href="produk.php">Produk</a>
  <a href="faktur_list.php">Penjualan</a>
</nav>
<div class="container">
  <aside>
    <div class="menu">
      <h3>Perusahaan</h3>
      <a href="perusahaan.php">Tampil daftar</a>
      <a href="perusahaan.php?action=add">Tambah</a>
    </div>
    <div class="menu">
      <h3>Customer</h3>
      <a href="customer.php">Tampil daftar</a>
      <a href="customer.php?action=add">Tambah</a>
      <a href="customer_print.php" target="_blank">Preview/Cetak</a>
    </div>
    <div class="menu">
      <h3>Penjualan</h3>
      <a href="faktur_list.php">Tampil daftar</a>
      <a href="faktur_new.php">Tambah</a>
    </div>
  </aside>
  <main>
