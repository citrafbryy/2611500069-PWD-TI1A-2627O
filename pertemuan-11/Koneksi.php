<?php
// Konfigurasi koneksi ke basis data MySQL.
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pwd_2611500069";

// Membuat koneksi PHP dengan MySQL menggunakan MySQLi.
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($host, $user, $password, $database);

if ($koneksi === false) {
    die("Koneksi ke basis data gagal: " . mysqli_connect_error());
}