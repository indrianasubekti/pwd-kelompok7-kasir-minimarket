<?php
require_once "koneksi.php";

$id_transaksi = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (isset($_GET['selesai'])) {
    mysqli_query($koneksi, "UPDATE transaksi SET status = 'selesai' WHERE id = $id_transaksi");
    set_pesan("Transaksi #$id_transaksi ditandai selesai.");
    header("Location: penjualan_detail.php?id=" . $id_transaksi);
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT t.*, u.nama_lengkap AS nama_petugas
    FROM transaksi t
    JOIN users u ON t.id_user = u.id
    WHERE t.id = ?
");

if ($stmt === false) {
    die("Gagal menyiapkan detail transaksi: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
if (!mysqli_stmt_execute($stmt)) {
    die("Gagal mengambil detail transaksi: " . mysqli_stmt_error($stmt));
}

$trx_result = mysqli_stmt_get_result($stmt);
if ($trx_result === false) {
    die("Gagal membaca detail transaksi: " . mysqli_stmt_error($stmt));
}

$trx = mysqli_fetch_assoc($trx_result);
if (!$trx) {
    die("Data transaksi tidak ditemukan.");
}

$q_produk = mysqli_query($koneksi, "SELECT id AS id_produk, nama_produk, harga, stok FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
$q_detail = mysqli_query($koneksi, "
    SELECT dt.id AS id_detail, dt.jumlah, dt.subtotal, p.nama_produk, p.harga
    FROM detail_transaksi dt
    JOIN produk p ON dt.id_produk = p.id
    WHERE dt.id_transaksi = $id_transaksi
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi #<?php echo $id_transaksi; ?></title>
    <link rel="stylesheet" href="css/transaksi.css">
</head>
<body>
    <div class="wadah">
        <h2>Detail Transaksi #<?php echo $id_transaksi; ?></h2>
        <?php tampil_pesan(); ?>
        <p>
            Tanggal: <strong><?php echo $trx['tanggal']; ?></strong> |
            Petugas: <strong><?php echo $trx['nama_petugas']; ?></strong> |
            Status: <span class="badge <?php echo $trx['status']; ?>"><?php echo $trx['status']; ?></span>
        </p>

        <?php if ($trx['status'] == 'proses') { ?>
        <form action="detail_simpan.php" method="POST" onsubmit="return validasiTransaksi()" class="form-item no-print">
            <input type="hidden" name="id_transaksi" value="<?php echo $id_transaksi; ?>">
            <select name="id_produk" id="id_produk">
                <option value="" data-stok="0">-- Pilih Produk --</option>
                <?php while ($p = mysqli_fetch_assoc($q_produk)) { ?>
                    <option value="<?php echo $p['id_produk']; ?>" data-stok="<?php echo $p['stok']; ?>">
                        <?php echo $p['nama_produk']; ?> (Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?> | Stok: <?php echo $p['stok']; ?>)
                    </option>
                <?php } ?>
            </select>
            <input type="number" name="jumlah" id="jumlah" min="1" placeholder="Jumlah">
            <button type="submit" class="btn-utama">Tambah Item</button>
        </form>
        <?php } ?>

        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th class="no-print">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($q_detail)) { ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_produk']; ?></td>
                    <td>Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $d['jumlah']; ?></td>
                    <td>Rp <?php echo number_format($d['subtotal'], 0, ',', '.'); ?></td>
                    <td class="no-print">
                        <?php if ($trx['status'] == 'proses') { ?>
                            <a href="detail_hapus.php?id=<?php echo $d['id_detail']; ?>&id_transaksi=<?php echo $id_transaksi; ?>" onclick="return confirm('Hapus item?')">Hapus</a>
                        <?php } else { ?>-<?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="kotak-total">
            Total Transaksi: <strong>Rp <?php echo number_format($trx['total'], 0, ',', '.'); ?></strong>
        </div>

        <div class="link-bawah no-print">
            <?php if ($trx['status'] == 'proses') { ?>
                <a href="penjualan_detail.php?id=<?php echo $id_transaksi; ?>&selesai=1" class="btn-sukses">Selesaikan Transaksi</a>
            <?php } ?>
            <button type="button" onclick="window.print()" class="btn-sekunder">Cetak Struk</button>
            <a href="penjualan_baru.php">Kembali</a>
        </div>
    </div>
    <script src="js/validasi_transaksi.js"></script>
</body>
</html>