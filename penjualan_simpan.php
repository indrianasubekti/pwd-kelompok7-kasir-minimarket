<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
require_once "koneksi.php";

$tanggal = date("Y-m-d H:i:s");
$id_user = isset($_SESSION['id_user']) ? (int) $_SESSION['id_user'] : 1;
$total   = 0;
$status  = "proses";

$query = "INSERT INTO transaksi (tanggal, id_user, total, status) VALUES ('$tanggal', '$id_user', '$total', '$status')";
if (mysqli_query($koneksi, $query)) {
    $id_transaksi = mysqli_insert_id($koneksi);
    set_pesan("Transaksi #$id_transaksi berhasil dibuat.");
    header("Location: penjualan_detail.php?id=" . $id_transaksi);
    exit;
} else {
    echo "Gagal membuat transaksi: " . mysqli_error($koneksi);
}