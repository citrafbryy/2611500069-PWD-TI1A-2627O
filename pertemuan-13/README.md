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
[Aplikasi P13 dapat diakses melalui `localhost` dan data kontak berhasil ditampilkan.
Tidak ada kendala pada halaman utama maupun pengambilan data kontak saat pemeriksaan.]

**Status pemeriksaan:** [Berhasil]

**Catatan kendala:**
[Tidak ada kendala pada pemeriksaan struktur direktori dan lingkungan pengembangan.]

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: db_pwd_2611500069
- Nama tabel: tbl_kontak_2611500069
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan:[3 record]
- Record yang tersedia untuk pengujian: [ID 1, 2, dan 4]

Hasil pemeriksaan:

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya

Catatan: [Tidak ada kendala; basis data dan tabel kontak tersedia, dan data kontak berhasil ditampilkan.]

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

**Status pengujian:** [Berhasil]

**Catatan kendala:**
[Kendala sebelumnya, yaitu pesan "ID data tidak valid." tidak muncul, telah diperbaiki.
Pengujian `id=abc` dan `id=0` kini menampilkan pesan tersebut.]

## E.4 Pengujian Penerimaan dan Validasi Primary Key melalui GET

**Hasil pengujian:**
| Parameter ID | Kondisi yang Diuji | Hasil Aktual |
| ------------ | ------------------------ | ------------------------ |
| `9` | Bilangan bulat positif | Lolos validasi; record dengan ID tersebut tidak ditemukan |
| `abc` | Bukan bilangan bulat | Ditolak; pesan "ID data tidak valid." ditampilkan |
| `0` | Di bawah batas minimal 1 | Ditolak; pesan "ID data tidak valid." ditampilkan |

**Contoh URL yang diuji:**

- ID valid: `index.php?id=9#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`

**Catatan hasil pengujian:**
ID `9` lolos validasi format dan tidak menampilkan pesan "ID data tidak valid.", tetapi record
dengan ID tersebut tidak ditemukan. Nilai `abc` dan `0` ditolak dan menampilkan pesan
"ID data tidak valid.".

**Status pengujian:** [Berhasil]

**Catatan kendala:**
Tidak ada kendala pada validasi ID. ID `9` lolos validasi format, tetapi record tersebut
tidak tersedia di basis data; nilai `abc` dan `0` ditolak sesuai harapan.

## F.7 Pengujian Pengambilan Satu Record Menggunakan MySQLi Prepared Statement

### 1. Kueri SELECT

Kueri yang digunakan untuk mengambil satu record berdasarkan primary key:

```sql
SELECT * FROM tbl_kontak_nim WHERE id = ?
```

### 2. Penggunaan MySQLi Prepared Statement

- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID menggunakan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi

| Kondisi                   | Pesan aplikasi                           |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan.  |
| Eksekusi kueri gagal      | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca  | Hasil pengambilan data gagal dibaca.     |
| Record tidak ditemukan    | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan          | Data berhasil ditemukan.                 |

### 4. Hasil Pengujian

| ID yang Diuji | Kondisi Record        | Pesan Aktual                              | Hasil  |
| ------------- | --------------------- | ----------------------------------------- | ------ |
| 4             | Record tersedia       | Formulir edit untuk ID 4 berhasil dimuat. | Sesuai |
| 122           | Record tidak tersedia | Data kontak tidak ditemukan.              | Sesuai |

### 5. Catatan Hasil Pengujian

[Pengujian prepared statement berhasil mengambil record ID `4` dan memuatnya ke formulir edit.
Saat ID `122` tidak ditemukan, aplikasi menampilkan pesan "Data kontak tidak ditemukan.".]

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada kendala pada pengambilan record maupun penanganan ID yang tidak ditemukan.

## G. 2 Pengolahan Data Minat untuk Checkbox

**Kode pengolahan:**

```php
$minatForm = $oldInput["minat"];

in_array("HTML", $minatForm, true);
in_array("CSS", $minatForm, true);
```

**Hasil pemeriksaan kode:**

- Saat record diedit, teks minat dari database dipisahkan dengan `explode(",", $recordMinat)` dan setiap nilainya dirapikan dengan `trim()`.
- Hasilnya disimpan sebagai larik minat pada data edit, kemudian digunakan untuk mengisi `$oldInput["minat"]`.
- Pada mode tambah, `$oldInput["minat"]` berasal dari nilai bawaan berupa larik kosong.
- `$minatForm` menjadi sumber pengecekan checkbox; `in_array()` dengan perbandingan ketat memilih HTML atau CSS sesuai data.

**Contoh perubahan data:**

Data teks: `HTML, CSS`

Hasil larik: `["HTML", "CSS"]`

**Catatan hasil pemeriksaan:**

Kode berhasil mengubah nilai minat dari database menjadi larik dan mempertahankan pilihan checkbox pada formulir edit. Pengujian record ID `4` memuat halaman edit dan menandai checkbox CSS sesuai data record.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada kendala pada pengolahan maupun penampilan pilihan minat.

## G.3 Penerapan Nilai Awal pada Input dan Textarea

**Elemen formulir yang diperbarui:**

| Elemen   | Sumber nilai             | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama     | `$nilaiForm["nama"]`     | `bersihkan()`       |
| Email    | `$nilaiForm["email"]`    | `bersihkan()`       |
| Semester | `$nilaiForm["semester"]` | `bersihkan()`       |
| Tanggal  | `$nilaiForm["tanggal"]`  | `bersihkan()`       |
| Pesan    | `$nilaiForm["pesan"]`    | `bersihkan()`       |

**Hasil pemeriksaan kode:**

- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

**Catatan hasil pemeriksaan:**

Kelima elemen menggunakan nilai dari `$nilaiForm` dan mengamankan keluarannya dengan
`bersihkan()`. Nilai textarea pesan ditempatkan di antara tag pembuka dan penutup, bukan pada
atribut `value`.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**
Tidak ada kendala pada penerapan nilai awal dan pengamanan keluaran.

## G.4 Pengujian Prefill Radio, Checkbox, dan Select

**Data pilihan pada record yang diuji:**

- ID record: 4
- Jenis pesan: Pertanyaan
- Minat: CSS
- Program studi: Teknik Informatika (TI)

**Hasil pemeriksaan formulir edit:**

| Elemen               | Data pada record        | Hasil tampilan              |
| -------------------- | ----------------------- | --------------------------- |
| Radio jenis pesan    | Pertanyaan              | Pertanyaan terpilih; sesuai |
| Checkbox HTML        | Tidak dipilih           | Tidak dicentang; sesuai     |
| Checkbox CSS         | Dipilih                 | Dicentang; sesuai           |
| Select program studi | Teknik Informatika (TI) | TI terpilih; sesuai         |

**Pemeriksaan formulir tambah:**

- Radio jenis pesan: Tidak ada yang terpilih pada nilai awal; sesuai.
- Checkbox minat: Tidak ada yang dicentang pada nilai awal; sesuai.
- Select program studi: Opsi placeholder tampil pada nilai awal; sesuai.

**Catatan hasil pengujian:**

Formulir edit ID `4` menampilkan pilihan radio, checkbox, dan program studi sesuai data
record. Pada formulir tambah, pilihan dimulai dari nilai kosong; nilai isian lama disiapkan
untuk ditampilkan kembali setelah validasi gagal.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada kendala pada prefill pilihan maupun nilai awal formulir tambah.

## G.5 Pengujian Mode Formulir Tambah dan Edit

### 1. Mode Tambah

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi

### 2. Mode Edit

- Data awal formulir: Sesuai
- Tombol Kirim: Tidak ditampilkan
- Tombol Batal: Tidak ditampilkan
- Keterangan penyimpanan perubahan P14: Ditampilkan
- Pengiriman formulir edit: Dicegah

**Catatan hasil pengujian:**

Mode tambah menampilkan tombol Kirim dan Batal serta menjalankan validasi JavaScript.
Mode edit menampilkan data awal dan keterangan bahwa penyimpanan perubahan dikembangkan
pada P14; tombol tidak ditampilkan dan pengiriman formulir dicegah.

**Batas implementasi P13:**

Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan
pada P14.

**Status pengujian:** Berhasil

**Catatan kendala:**
Tidak ada kendala pada tampilan kedua mode. Penyimpanan perubahan memang belum diterapkan di P13.
