<?php
include "koneksi.php";

$id_transaksi = (int)($_POST['id_transaksi'] ?? 0);
$id_produk    = (int)($_POST['id_produk'] ?? 0);
$jumlah       = (int)($_POST['jumlah'] ?? 0);

if ($id_transaksi <= 0 || $id_produk <= 0 || $jumlah <= 0) {
    die("Input tidak valid.");
}

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga, stok FROM produk WHERE id_produk = $id_produk"));
if (!$produk || $produk['stok'] < $jumlah) {
    die("Stok tidak cukup.");
}

$subtotal = $produk['harga'] * $jumlah;

// Gabungkan jika produk sudah ada di transaksi ini
$cek = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT id_detail, jumlah, subtotal
    FROM detail_transaksi
    WHERE id_transaksi = $id_transaksi AND id_produk = $id_produk
"));

if ($cek) {
    $jumlah_baru   = $cek['jumlah'] + $jumlah;
    $subtotal_baru = $cek['subtotal'] + $subtotal;
    mysqli_query($koneksi, "
        UPDATE detail_transaksi
        SET jumlah = $jumlah_baru, subtotal = $subtotal_baru
        WHERE id_detail = " . (int)$cek['id_detail']
    );
} else {
    mysqli_query($koneksi, "
        INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal)
        VALUES ($id_transaksi, $id_produk, $jumlah, $subtotal)
    ");
}

mysqli_query($koneksi, "UPDATE produk SET stok = stok - $jumlah WHERE id_produk = $id_produk");

$sum = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COALESCE(SUM(subtotal), 0) AS total_baru
    FROM detail_transaksi WHERE id_transaksi = $id_transaksi
"));
mysqli_query($koneksi, "UPDATE transaksi SET total = " . (int)$sum['total_baru'] . " WHERE id_transaksi = $id_transaksi");

set_pesan("Item berhasil ditambahkan.");
header("Location: penjualan_detail.php?id=" . $id_transaksi);
exit;