<?php
// koneksi.php - Koneksi ke database db_kasir_minimarket

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_kasir_minimarket";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    echo "Koneksi gagal: " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($koneksi, "utf8mb4");