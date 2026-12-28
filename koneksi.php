<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kasir_minimarket";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function set_pesan($teks) {
    $_SESSION['pesan'] = $teks;
}

function tampil_pesan() {
    if (isset($_SESSION['pesan'])) {
        echo '<div class="alert">' . $_SESSION['pesan'] . '</div>';
        unset($_SESSION['pesan']);
    }
}