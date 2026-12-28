<?php
require_once "auth.php";
require_once "koneksi.php";

$id = $_GET["id"];

// 1. Data utama transaksi (JOIN dengan user)
$sql1 = "SELECT t.id, t.tanggal, t.total, u.username
         FROM transaksi t
         JOIN users u ON t.id_user = u.id
         WHERE t.id = ?";
$stmt1 = mysqli_prepare($koneksi, $sql1);
mysqli_stmt_bind_param($stmt1, "i", $id);
mysqli_stmt_execute($stmt1);
$res1 = mysqli_stmt_get_result($stmt1);

if (mysqli_num_rows($res1) == 0) {
    die("Transaksi tidak ditemukan.");
}
$transaksi = mysqli_fetch_assoc($res1);

// 2. Rincian item (JOIN dengan produk)
$sql2 = "SELECT p.nama_produk, d.harga_satuan, d.jumlah, d.subtotal
         FROM detail_transaksi d
         JOIN produk p ON d.id_produk = p.id
         WHERE d.id_transaksi = ?";
$stmt2 = mysqli_prepare($koneksi, $sql2);
mysqli_stmt_bind_param($stmt2, "i", $id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/produk.css">
</head>
<body>
    <h2>Nota Transaksi</h2>
    <p>No. Transaksi: <?php echo (int) $transaksi["id"]; ?></p>
    <p>Tanggal: <?php echo htmlspecialchars($transaksi["tanggal"]); ?></p>
    <p>Kasir: <?php echo htmlspecialchars($transaksi["username"]); ?></p>

<table>
    <tr>
        <th>No</th>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>
    <?php $no = 1; while ($item = mysqli_fetch_assoc($res2)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($item["nama_produk"]); ?></td>
        <td><?php echo htmlspecialchars($item["harga_satuan"]); ?></td>
        <td><?php echo $item["jumlah"]; ?></td>
        <td><?php echo htmlspecialchars($item["subtotal"]); ?></td>
    </tr>
    <?php } ?>
    <tr>
        <td colspan="4"><b>Total</b></td>
        <td><b><?php echo htmlspecialchars($transaksi["total"]); ?></b></td>
    </tr>
</table>

<p class="no-print">
    <button type="button" class="tombol" onclick="window.print()">Cetak Nota</button>
    <a href="penjualan_data.php">Kembali ke Riwayat</a>
</p>
</body>
</html>
