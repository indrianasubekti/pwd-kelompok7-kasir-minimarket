<?php
require 'koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tanggal = date('Y-m-d');
$id_user = isset($_SESSION['id_user']) ? (int) $_SESSION['id_user'] : 1;
$total = 0;

$sql = "INSERT INTO transaksi (tanggal, id_user, total) VALUES ('$tanggal', '$id_user', '$total')";
if (mysqli_query($koneksi, $sql)) {
    $id_penjualan = mysqli_insert_id($koneksi);
    header("Location: penjualan_detail.php?id=" . $id_penjualan);
    exit;
} else {
    echo "Gagal membuat transaksi: " . mysqli_error($koneksi);
}