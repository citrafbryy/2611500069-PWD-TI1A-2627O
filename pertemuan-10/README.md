# P1. menyiapkan direktori dan lingkungan pengembangan di pertemuan-10.

2. memeriksa kesiapan
   phpMyAdmin dan repositori pertemuan-10

3.

## Struktur basis data

Skrip [database.sql](./database.sql) membuat basis data `db_pwd_26115000069`
dan tabel `tbl_kontak_26115000069`. Jalankan atau impor skrip melalui phpMyAdmin
atau klien MySQL.

| Atribut       | Tipe data                     | Keterangan                                          |
| ------------- | ----------------------------- | --------------------------------------------------- |
| `id_kontak`   | `INT UNSIGNED`                | Kunci utama, bertambah otomatis                     |
| `nama`        | `VARCHAR(50)`                 | Nama lengkap                                        |
| `email`       | `VARCHAR(254)`                | Alamat email                                        |
| `semester`    | `TINYINT UNSIGNED`            | Semester mahasiswa                                  |
| `tanggal`     | `DATE`                        | Tanggal kunjungan                                   |
| `jenis_pesan` | `ENUM('pertanyaan', 'saran')` | Jenis pesan                                         |
| `minat`       | `JSON`                        | Daftar pilihan checkbox, misalnya `["HTML", "CSS"]` |
| `prodi`       | `ENUM('SI', 'TI')`            | Program studi                                       |
| `pesan`       | `VARCHAR(300)`                | Isi pesan                                           |
| `created_at`  | `TIMESTAMP`                   | Waktu data dibuat                                   |

Skrip ini menyiapkan struktur database; formulir pada `index.php` masih
menyimpan data di session dan belum memasukkan data ke tabel MySQL.
