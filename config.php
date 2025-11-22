<?php
// Konfigurasi Database
$host = "data-mahasiswa-server.mysql.database.azure.com";
$username = "ukipdzgjoh";
$password = '$kgpN5lx0M7C82Ld';
$database = "data-mahasiswa-database";

// Inisialisasi koneksi mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_init();

// Set SSL options untuk Azure MySQL
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

// Koneksi ke database dengan SSL
if (!mysqli_real_connect($conn, $host, $username, $password, $database, 3306, NULL, MYSQLI_CLIENT_SSL)) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8mb4");
?>