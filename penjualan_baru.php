<?php
include "koneksi.php";

$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : "";
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : "";

$sql = "
    SELECT t.id AS id_transaksi, t.tanggal, t.total, u.nama_lengkap AS nama_petugas
    FROM transaksi t
    JOIN users u ON t.id_user = u.id
";
$filter_tanggal = $tgl_awal !== "" && $tgl_akhir !== "";

if ($filter_tanggal) {
    $sql .= "WHERE t.tanggal >= ? AND t.tanggal < DATE_ADD(?, INTERVAL 1 DAY) ";
}

$sql .= "ORDER BY t.id DESC";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt === false) {
    die("Gagal mengambil riwayat transaksi: " . mysqli_error($koneksi));
}

if ($filter_tanggal) {
    mysqli_stmt_bind_param($stmt, "ss", $tgl_awal, $tgl_akhir);
}

if (!mysqli_stmt_execute($stmt)) {
    die("Gagal mengambil riwayat transaksi: " . mysqli_stmt_error($stmt));
}

$riwayat = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mulai Transaksi Baru</title>
    <link rel="stylesheet" href="css/transaksi.css">
</head>
<body>
    <div class="wadah">
        <h2>Transaksi Baru</h2>
        <?php tampil_pesan(); ?>

        <form action="penjualan_simpan.php" method="POST" class="no-print">
            <button type="submit" class="btn-utama">Buat Transaksi Baru</button>
        </form>

        <h3>Filter & Riwayat Transaksi</h3>
        <form method="GET" class="form-filter no-print">
            <input type="date" name="tgl_awal" value="<?php echo htmlspecialchars($tgl_awal, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="date" name="tgl_akhir" value="<?php echo htmlspecialchars($tgl_akhir, ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" class="btn-sekunder">Filter</button>
            <a href="penjualan_baru.php">Reset</a>
        </form>

        <table class="tabel-data">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Petugas</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($riwayat)) { ?>
                <tr>
                    <td>#<?php echo $row['id_transaksi']; ?></td>
                    <td><?php echo $row['tanggal']; ?></td>
                    <td><?php echo $row['nama_petugas']; ?></td>
                    <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                    <td><a href="penjualan_detail.php?id=<?php echo $row['id_transaksi']; ?>">Detail</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>