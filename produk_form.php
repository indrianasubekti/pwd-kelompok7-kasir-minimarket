<?php
require_once "auth.php";

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Produk</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="css/produk.css">
</head>
<body>
<h1>Form Data Produk</h1>
<a href="produk_data.php">Lihat Daftar Produk</a>
<form action="produk_simpan.php" method="post" class="form-box" onsubmit="return validasiProduk()">
    <label for="nama_produk">Nama Produk</label>
    <input type="text" id="nama_produk" name="nama_produk">
    <label for="harga">Harga</label>
    <input type="number" id="harga" name="harga">
    <label for="stok">Stok Barang</label>
    <input type="number" id="stok" name="stok">
    <button type="submit" class="tombol">Simpan</button>
</form>
    <script src="js/validasi_produk.js"></script>
</body>
</html>