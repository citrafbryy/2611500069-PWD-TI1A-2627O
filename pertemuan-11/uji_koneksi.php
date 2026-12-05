<?php
require_once __DIR__ . "/Koneksi.php";

$hasil = mysqli_query($koneksi, "SELECT 1 FROM `tbl_kontak_nim` LIMIT 1");

if ($hasil === false) {
    http_response_code(500);
    die(
        "Koneksi ke database berhasil, tetapi tabel tbl_kontak_nim tidak dapat diakses: "
        . mysqli_error($koneksi)
    );
}

mysqli_free_result($hasil);
echo "Koneksi ke database db_pwd_nim dan tabel tbl_kontak_nim berhasil.";