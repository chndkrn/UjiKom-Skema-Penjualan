SISTEM FAKTUR PENJUALAN — VERSI AUTH (LOGIN/REGISTER)

1) Import DB:
   - phpMyAdmin → buat database: faktur_penjualan
   - Pilih DB → Import → pilih file: faktur_penjualan_auth.sql → Go

   Akun awal (seed):
   - Email: admin@example.com
   - Password: admin123

2) Copy folder ini ke: C:\xampp\htdocs\faktur_penjualan\

3) Jalankan:
   http://localhost/faktur_penjualan/login.php
   (Setelah login, akan diarahkan ke dashboard.)

Fitur:
- Login, Registrasi, Logout.
- Master data: Perusahaan (CRUD), Customer (CRUD dengan no telpon), Produk (CRUD).
- Transaksi penjualan: buat faktur, tambah item, ubah header, hapus, cetak faktur.
- Kasir pada faktur mengikuti nama user yang login.

Catatan:
- Skema customer menggunakan kolom `no_telp` menggantikan `perusahaan_cust`.
- UI lebih kalem; tidak ada teks "header/navigation/sidebar" di halaman.
- Tombol hapus di semua modul sudah diperbaiki.
- Ubah nama DB? Edit di config.php: $db = "faktur_penjualan";