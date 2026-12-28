<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["daftar"])) {
    header("Location: registrasi.php");
    exit;
}

$nama_lengkap = isset($_POST["nama_lengkap"]) ? trim($_POST["nama_lengkap"]) : "";
$username     = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$password     = isset($_POST["password"]) ? $_POST["password"] : "";
$role         = isset($_POST["role"]) ? $_POST["role"] : "";
$error = "";
if ($nama_lengkap === "" || $username === "" || $password === "") {
    $error = "Semua kolom wajib diisi.";
} elseif ($role !== "kasir" && $role !== "owner") {
    $error = "Peran harus dipilih: kasir atau owner.";
}

if ($error !== "") {
    $_SESSION["register_error"] = $error;
    header("Location: registrasi.php");
    exit;
}

$sql = "SELECT id FROM users WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$sudah_ada = mysqli_num_rows($hasil) > 0;
mysqli_stmt_close($stmt);

if ($sudah_ada) {
    $_SESSION["register_error"] = "Username sudah dipakai, pilih username lain";
    header("Location: registrasi.php");
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $nama_lengkap, $role);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: login.php?status=terdaftar");
    exit;
}

$_SESSION["register_error"] = "Gagal membuat akun: " . mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);
header("Location: registrasi.php");
exit;