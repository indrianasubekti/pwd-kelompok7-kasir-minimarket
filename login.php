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

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Kasir Minimarket</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">
  <h1>Login</h1>

  <?php if ($error !== "") { ?>
  <p class="gagal"><?php echo htmlspecialchars($error); ?></p>
   <?php } elseif ($status === "terdaftar") { ?>
  <p class="sukses">Registrasi berhasil, silakan login.</p>
  <?php } elseif ($status === "logout") { ?>
  <p class="sukses">Anda berhasil logout.</p>
   <?php } elseif ($status === "harus_login") { ?>
  <p class="gagal">Silakan login terlebih dahulu.</p>
  <?php } ?>

  <p id="pesan" class="pesan-js"></p>

  <form action="proses_login.php" method="post"onsubmit="return validasiLogin()";>
    <label for="username">Username</label>
    <input type="text" id="username" name="username"><br><br>

    <label for="password">Password</label>
    <input type="password" id="password" name="password"><br><br>

    <button type="submit" name="login" class="tombol">Login</button>
  </form>
  
  <!-- tautan ke halaman register -->
  <p class="tautan-bawah">Belum punya akun? <a href="registrasi.php">Daftar</a></p>
</div>
<script src="js/validasi_login.js"></script>
</body>
</html>