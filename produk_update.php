<?php

require_once "koneksi.php";
require_once "auth.php";

$id            = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
$nama_produk   = isset($_POST["nama_produk"]) ? trim($_POST["nama_produk"]) : "";
$harga         = isset($_POST["harga"]) ? trim($_POST["harga"]) : "";
$stok          = isset($_POST["stok"]) ? trim($_POST["stok"]) : "";

$query = "UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "ssii", $nama_produk, $harga, $stok, $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: produk_data.php");
    exit;
} else {
    die("Gagal mengupdate data: " . htmlspecialchars(mysqli_stmt_error($stmt)));
}