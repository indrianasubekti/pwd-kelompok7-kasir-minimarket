<?php
require_once "auth.php";
require_once "koneksi.php";

$sql = "SELECT * FROM produk ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/produk.css">
</head>
<body>
<h2>Data Produk</h2>
<a href="produk_form.php" class="tambah">+ Tambah Produk</a>

<table>
    <tr>
        <th>No</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo htmlspecialchars($baris["nama_produk"]); ?></td>
        <td><?php echo htmlspecialchars($baris["harga"]); ?></td>
        <td><?php echo htmlspecialchars($baris["stok"]); ?></td>
        <td>
            <a href="produk_edit.php?id=<?php echo (int) $baris["id"]; ?>">Edit</a>

            <form class="inline" action="produk_hapus.php" method="post"
                  onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                <input type="hidden" name="id" value="<?php echo (int) $baris["id"]; ?>">
                <button type="submit" class="tombol tombol-hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>
<?php mysqli_free_result($hasil);?>

</body>
</html>