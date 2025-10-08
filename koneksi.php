<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "suratunma";

$koneksi = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi gagal: " . mysqli_connect_error();
    exit;
}
?>
