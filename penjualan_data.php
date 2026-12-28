<?php
require_once "auth.php";
require_once "koneksi.php";

$sql = "SELECT t.id, t.tanggal, t.total, u.username
        FROM transaksi t
        JOIN users u ON t.id_user = u.id
        ORDER BY t.id DESC";
$hasil = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Penjualan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/produk.css">
</head>
<body>
    <h2>Riwayat Penjualan</h2>
    <p><a href="logout.php">Logout</a></p>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kasir</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $baris["tanggal"]; ?></td>
            <td><?php echo htmlspecialchars($baris["username"]); ?></td>
            <td><?php echo $baris["total"]; ?></td>
            <td><a href="nota.php?id=<?php echo $baris["id"]; ?>">Lihat Nota</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>