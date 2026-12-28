<?php
// index.php - Dashboard
require_once "auth.php";
require_once "koneksi.php";

$hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM produk");
$data = mysqli_fetch_assoc($hasil);
$jumlah_produk = $data["jumlah"];

$hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi");
$data = mysqli_fetch_assoc($hasil);
$jumlah_transaksi = $data["jumlah"];

$hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM produk WHERE stok <= 20");
$data = mysqli_fetch_assoc($hasil);
$jumlah_menipis = $data["jumlah"];

$hasil_transaksi = mysqli_query($koneksi, "SELECT id, tanggal, total FROM transaksi ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Kasir Minimarket</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
  <div class="logo">Kasir Minimarket</div>
  <nav>
    <ul class="menu">
      <li><a href="index.php">Dashboard</a></li>
      <li><a href="produk_data.php">Produk</a></li>
      <li><a href="penjualan_baru.php">Transaksi Baru</a></li>
      <li><a href="penjualan_data.php">Riwayat</a></li>
    </ul>
  </nav>
  <div class="akun">
    <span>Halo, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong></span>
    <form class="inline" action="logout.php" method="post">
      <button type="submit" class="tombol">Logout</button>
    </form>
  </div>
</header>

<main class="container">

  <section class="hero">
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong><?php echo htmlspecialchars($_SESSION["nama_lengkap"]); ?></strong>.</p>
  </section>

  <section class="kartu-grid">
    <div class="kartu">
      <p>Produk</p>
      <p class="angka"><?php echo $jumlah_produk; ?></p>
    </div>
    <div class="kartu">
      <p>Transaksi</p>
      <p class="angka"><?php echo $jumlah_transaksi; ?></p>
    </div>
    <div class="kartu">
      <p>Stok Menipis</p>
      <p class="angka"><?php echo $jumlah_menipis; ?></p>
    </div>
  </section>

  <section>
  <h2>Transaksi Terakhir</h2>
  <table>
    <tr>
      <th>No. Transaksi</th>
      <th>Tanggal</th>
      <th>Total</th>
    </tr>
    <?php while ($baris = mysqli_fetch_assoc($hasil_transaksi)) { ?>
    <tr>
      <td><?php echo $baris["id"]; ?></td>
      <td><?php echo $baris["tanggal"]; ?></td>
      <td>Rp <?php echo $baris["total"]; ?></td>
    </tr>
    <?php } ?>
  </table>
</section>
</main>

<footer class="footer">
  <p>&copy; 2026 Kasir Minimarket - Pemrograman Web Dasar</p>
</footer>

</body>
</html>