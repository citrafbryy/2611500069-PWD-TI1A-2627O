<?php
// Konfigurasi koneksi ke basis data MySQL.
$host = "127.0.0.1";
$port = 3306;
$user = "root";
$password = "";
$database = "db_pwd_nim";

if (!extension_loaded("mysqli")) {
    http_response_code(500);
    die("Ekstensi mysqli belum aktif pada PHP.");
}

// Membuat koneksi PHP dengan MySQL menggunakan MySQLi.
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect($host, $user, $password, $database, $port);

// Memeriksa keberhasilan koneksi.
if (!$koneksi) {
    http_response_code(500);
    die("Koneksi ke basis data gagal: " . mysqli_connect_error());
}

if (!mysqli_set_charset($koneksi, "utf8mb4")) {
    http_response_code(500);
    die("Gagal mengatur charset koneksi: " . mysqli_error($koneksi));
}