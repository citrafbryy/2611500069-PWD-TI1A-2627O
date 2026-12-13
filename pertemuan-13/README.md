## B.1 Pemeriksaan Artefak Baseline P12

- Direktori sumber: `pertemuan - 12/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Formulir Kontak: Dapat ditampilkan
- Fitur READ: Data kontak berhasil ditampilkan
- Fitur CREATE: Data kontak baru berhasil disimpan

Catatan hasil pemeriksaan:
Aplikasi P12 dapat dijalankan melalui localhost. Data kontak dari tabel `tbl_kontak_nim` berhasil
ditampilkan. Formulir tambah juga dapat digunakan untuk menyimpan data kontak baru.

status : Berhasil

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**
`C: \ laragon \ www\ pwd\ 2611500069- PWD- TI1A - 2627O \ pertemuan - 13 \ `

**Hasil pemeriksaan struktur direktori:**

- `index.php`: [Sesuai]
- `fungsi.php`: [Tersedia]
- `koneksi.php`: [Tersedia]
- `script.js`: [Tersedia]
- `style.css`: [Tersedia]
- `README.md`: [Tersedia]
- `db_pwd_nim.sql`: [Tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia]

**Hasil pemeriksaan layanan:**

- Apache: [Berjalan]
- MySQL: [Berjalan]

**Alamat aplikasi P13:**

`http://localhost/pwd/2611500069 - PWD- TI1A - 2627O/pertemuan - 13/`

**Hasil pengujian aplikasi:**

- Halaman utama: [Dapat diakses]
- Tampilan profil dan navigasi: [Sesuai]
- Formulir Kontak: [Dapat ditampilkan]
- Penyajian data kontak: [Data berhasil ditampilkan]

**Catatan hasil pemeriksaan:**
[Tuliskan hasil pemeriksaan aktual, termasuk kendala yang ditemukan. Jika seluruh pemeriksaan
berhasil, jelaskan bahwa aplikasi P13 dapat diakses melalui localhost dan data kontak dapat
ditampilkan.]

**Status pemeriksaan:** [Berhasil/Belum berhasil]

**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: db_pwd_nim
- Nama tabel: tbl_kontak_nim
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: [isi jumlah aktual]
- Record yang tersedia untuk pengujian: [isi ID aktual]

Hasil pemeriksaan:

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya

Catatan: [Tuliskan kendala jika ditemukan.]

## D.3 Pengujian Tautan Edit dan Pengiriman Primary Key

Tautan **Edit** pada setiap record membuka formulir dengan parameter
`index.php?id=<id>#contact`. Halaman memuat data berdasarkan ID tersebut.
Setelah formulir valid dikirim, data pada record yang sama diperbarui dengan
operasi `UPDATE`.

**Hasil pengujian lokal:**

- Record terpilih dimuat ke formulir dengan ID yang sesuai.
- Data tidak valid menampilkan pesan validasi dan mempertahankan isian serta ID.
- Data valid memperbarui record terpilih tanpa membuat record baru.
- Pengujian dilakukan dengan record sementara yang dihapus setelah pengujian.

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

**Hasil pengujian:**

| Parameter ID | Kondisi yang Diuji       | Hasil Aktual     |
| ------------ | ------------------------ | ---------------- |
| `9`          | Bilangan bulat positif   | [Lolos validasi] |
| `abc`        | Bukan bilangan bulat     | [Ditolak]        |
| `0`          | Di bawah batas minimal 1 | [Ditolak]        |

**Contoh URL yang diuji:**

- ID valid: `index.php?id=9#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**

[Tuliskan hasil aktual. Jelaskan apakah ID valid tidak menghasilkan pesan kesalahan validasi dan
apakah nilai `abc` serta `0` menghasilkan pesan `ID data tidak valid.`.]

**Status pengujian:** [Berhasil/Belum berhasil]

**Catatan kendala:**
["tulisan id data tidak valid tidak muncul saat di uji".]
