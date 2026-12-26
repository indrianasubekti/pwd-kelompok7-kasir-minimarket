<?php

require_once "koneksi.php";
require_once "auth.php";

// Hanya bisa lewat form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: produk_form.php");
    exit;
}

$nama_produk = trim($_POST["nama_produk"]);
$harga       = trim($_POST["harga"]);
$stok        = trim($_POST["stok"]);

if (empty($nama_produk) || empty($harga) || $stok === "") {
    die("Semua data wajib diisi.");
}

// Simpan ke database
$sql  = "INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $nama_produk, $harga, $stok);

if (mysqli_stmt_execute($stmt)) {
    header("Location: produk_data.php");
    exit;
} else {
    die("Gagal menyimpan data: " . mysqli_stmt_error($stmt));
}
?>