<?php
require 'koneksi.php';

$id           = (int)($_GET['id'] ?? 0);
$id_penjualan = (int)($_GET['id_penjualan'] ?? 0);

$item = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_produk, jumlah FROM detail_transaksi WHERE id = $id"));
if ($item) {
    $id_produk = (int)$item['id_produk'];
    $jumlah    = (int)$item['jumlah'];

    // kembalikan stok
    mysqli_query($koneksi, "UPDATE produk SET stok = stok + $jumlah WHERE id = $id_produk");

    // hapus item detail
    mysqli_query($koneksi, "DELETE FROM detail_transaksi WHERE id = $id");

    // update total transaksi
    mysqli_query($koneksi, "UPDATE transaksi SET total = (SELECT COALESCE(SUM(subtotal), 0) FROM detail_transaksi WHERE id_transaksi = $id_penjualan) WHERE id = $id_penjualan");
}
header("Location: penjualan_detail.php?id=" . $id_penjualan);
exit;