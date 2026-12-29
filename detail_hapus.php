<?php
include "koneksi.php";

$id_detail    = (int)($_GET['id'] ?? 0);
$id_transaksi = (int)($_GET['id_transaksi'] ?? 0);

$item = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_produk, jumlah FROM detail_transaksi WHERE id = $id_detail"));
if ($item) {
    mysqli_query($koneksi, "UPDATE produk SET stok = stok + " . (int)$item['jumlah'] . " WHERE id = " . (int)$item['id_produk']);
    mysqli_query($koneksi, "DELETE FROM detail_transaksi WHERE id = $id_detail");

    $sum = mysqli_fetch_assoc(mysqli_query($koneksi, "
        SELECT COALESCE(SUM(subtotal), 0) AS total_baru
        FROM detail_transaksi WHERE id_transaksi = $id_transaksi
    "));
    mysqli_query($koneksi, "UPDATE transaksi SET total = " . (int)$sum['total_baru'] . " WHERE id = $id_transaksi");
    set_pesan("Item dihapus dan stok dikembalikan.");
}

header("Location: penjualan_detail.php?id=" . $id_transaksi);
exit;