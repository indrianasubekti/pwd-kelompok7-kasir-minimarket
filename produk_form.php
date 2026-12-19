<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Produk</title>
<style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h1 { color: #1f3864; }
    label { display: block; margin-top: 12px; font-weight: bold; }
    input[type="text"], select, textarea { width: 320px; padding: 6px; }
    button { margin-top: 16px; padding: 8px 20px; }
    .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32;
              padding: 10px; width: 320px; }
</style>
</head>
<body>
<h1>Form Data Produk</h1>
<a href="produk_data.php">Lihat Daftar Produk</a>

<?php if ($status === "sukses") { ?>
    <p class="sukses">Data berhasil disimpan.</p>
<?php } ?>

<form action="produk_simpan.php" method="post">
    <label for="nama_produk">Nama Produk</label>
    <input type="text" id="nama_produk" name="nama_produk">
    <label for="harga">Harga</label>
    <input type="text" id="harga" name="harga">
    <label for="stok">Stok Barang</label>
    <input type="number" id="stok" name="stok">
    <button type="submit">Simpan</button>
</form>
</body>
</html>