<?php
session_start();

// Jika sudah login, langsung ke halaman data
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">git 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="form-box">
    <h2>Login</h2>
    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required class="kolom-login"><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required class="kolom-login"><br><br>

        <input type="submit" value="Login" class="tombol">
    </form>

</body>
</html>