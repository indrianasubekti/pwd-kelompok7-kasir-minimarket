<?php

require_once "koneksi.php";
require_once "auth.php";

$id = $_GET["id"];

// Ambil data produk yang mau diedit
$sql  = "SELECT * FROM produk WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Produk tidak ditemukan.");
}
$data = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/produk.css">
</head>
<body>
<h2>Mengedit Produk</h2>

    <form action="produk_update.php" method="post" class="form-box" onsubmit="return validasiProduk()">
    <input type="hidden" name="id" value="<?= (int) $data["id"]; ?>">

    <label for="nama_produk">Nama Produk</label><br>
    <input type="text" id="nama_produk" name="nama_produk"
           value="<?= htmlspecialchars($data["nama_produk"]); ?>"
           ><br><br>

    <label for="harga">Harga</label><br>
    <input type="number" id="harga" name="harga"
           value="<?= htmlspecialchars($data["harga"]); ?>"
           ><br><br>

    <label for="stok">Stok</label><br>
    <input type="number" id="stok" name="stok"
           value="<?= htmlspecialchars($data["stok"]); ?>"
           ><br><br>

    <button type="submit" class="tombol">Update Data</button>
    <a href="produk_data.php">Kembali</a>
</form>
    <script src="js/validasi_produk.js"></script>
</body>
</html>