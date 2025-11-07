<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$host = "localhost";
$user = "root";
$pass = "";
$db   = "faktur_penjualan"; // sesuaikan dengan nama DB kamu

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) { die("Gagal koneksi MySQL: " . $mysqli->connect_error); }
$mysqli->set_charset("utf8mb4");
?>