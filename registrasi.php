<?php
session_start();

if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["role"]) && $_SESSION["role"] === "owner") {
        header("Location: penjualan_data.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = isset($_SESSION["register_error"]) ? $_SESSION["register_error"] : "";
unset($_SESSION["register_error"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi - Kasir Minimarket</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">
  <h1>Registrasi</h1>

  <?php if ($error !== "") { ?>
  <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
  <?php } ?>

  <p id="pesan" class="pesan-js"></p>

  <form action="proses_registrasi.php" method="post" onsubmit="return validasiRegistrasi()">
    <label for="nama_lengkap">Nama Lengkap</label>
    <input type="text" id="nama_lengkap" name="nama_lengkap">

    <label for="username">Username</label>
    <input type="text" id="username" name="username">

    <label for="password">Password</label>
    <input type="password" id="password" name="password">

    <label for="role">Daftar sebagai</label>
    <select id="role" name="role">
      <option value="">-- Pilih peran --</option>
      <option value="kasir">Kasir</option>
      <option value="owner">Owner</option>
    </select><br><br>

    <button type="submit" name="daftar" class="tombol">Daftar</button>
  </form>

  <p class="tautan-bawah">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
<script src="js/validasi_login.js"></script>
</body>
</html>