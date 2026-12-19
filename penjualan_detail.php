<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi</title>
</head>
<body>
    <h2>Transaksi berhasil dibuat</h2>
    <p>ID Transaksi: <?= $id ?></p>
    <a href="penjualan_baru.php">Buat transaksi baru</a>
</body>
</html>
