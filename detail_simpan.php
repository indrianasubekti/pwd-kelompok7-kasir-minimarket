<?php
require 'koneksi.php';

$id_penjualan = (int)($_POST['id_penjualan'] ?? 0);
$id_produk = (int)($_POST['id_produk'] ?? 0);
$jumlah = (int)($_POST['jumlah'] ?? 0);

if ($id_penjualan <= 0 || $id_produk <= 0 || $jumlah <= 0) {
    die("input tidak valid.");
}

$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga, stok FROM produk WHERE id = $id_produk"));
if (!$p || $p['stok'] < $jumlah) {
    die("stok tidak cukup.");

$subtotal = $p['harga'] * $jumlah;

// simpan detail item
mysqli_query($conn, "INSERT INTO detail_penjualan (id_penjualan, id_produk, jumlah, subtotal) VALUES ($id_penjualan, $id_produk, $jumlah, $subtotal)");

// kurangi stok produk
mysqli_query($conn, "update produk set stok = stok - $jumlah where id = $id_produk");

// update total transaksi
mysqli_query($conn, "UPDATE penjualan SET total = (SELECT COALESCE(SUM(subtotal), 0) FROM detail_penjualan WHERE id_penjualan = $id_penjualan) WHERE id = $id_penjualan");
header("Location: penjualan_detail.php?id=" . $id_penjualan);
exit;
}