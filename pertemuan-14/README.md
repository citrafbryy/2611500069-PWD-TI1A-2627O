# PWD – Pertemuan 14 (UPDATE II)

## Identitas Pengembangan

- Mata kuliah: Pemrograman Web Dasar
- Pertemuan: 14
- Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
- Direktori pengembangan: `pertemuan - 14/`
- Baseline: Kode final P13

## Ruang Lingkup P14

Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan
perubahan data melalui operasi UPDATE pada tabel `tbl_kontak_nim`.

Ruang lingkup pengembangan meliputi:

1. Pemrosesan formulir edit menggunakan metode POST.
2. Validasi primary key dan data masukan di sisi peladen.
3. Normalisasi masukan sebelum penyimpanan.
4. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
5. Penerapan PRG dan flash message berbasis session.
6. Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
7. Pengujian UPDATE dan verifikasi hasil melalui READ.
8. Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.

Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan
P14.

## Catatan Tahapan Pengembangan

**Tahap A – Pendahuluan**

- Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
- Fokus pengembangan: Validasi dan penyimpanan perubahan data.
- Status: Ruang lingkup pengembangan telah dipahami.
- Perubahan kode: Belum dilakukan pada tahap ini.

## B.1 Pemeriksaan Artefak P13

- Direktori sumber: `pertemuan - 13/`
- Status aplikasi: Dapat dijalankan
- Tampilan profil dan navigasi: Berfungsi
- Fitur READ: Data berhasil ditampilkan
- Formulir edit: Data record berhasil ditampilkan
- Fitur CREATE: Tersedia di kode; penyimpanan CREATE belum diuji pada pemeriksaan ini

**Catatan hasil pemeriksaan:**

Halaman P13 dapat diakses (HTTP 200), profil dan data kontak tampil, serta formulir edit untuk
record ID 1 memuat data lama. Pengiriman formulir edit P13 masih dicegah oleh
`onsubmit="return false;"`, sesuai posisi P13 sebelum pengembangan UPDATE II. Kode formulir tambah
tersedia, tetapi pengiriman CREATE tidak dilakukan agar data basis data tidak berubah.

**Status pemeriksaan:** Berhasil untuk akses, READ, dan pemuatan formulir edit; CREATE belum diuji.

**Catatan kendala:**

Pengiriman perubahan dari formulir edit P13 memang belum diaktifkan; pengaktifan dan proses UPDATE
merupakan ruang lingkup P14.

## B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan

**Lokasi direktori proyek:**

`C:\laragon\www\pwd\2611500069-PWD-TI1A-2627O\pertemuan-14\`

**Hasil pemeriksaan struktur direktori:**

- `index.php`: Tersedia
- `fungsi.php`: Tersedia
- `Koneksi.php`: Tersedia
- `script.js`: Tersedia
- `style.css`: Tersedia
- `README.md`: Tersedia
- `database p14.sql`: Tersedia
- Direktori `img/` dan berkas `foto-profil.jpg`: Tersedia

**Hasil pemeriksaan layanan:**

- Apache: Berjalan
- MySQL: Berjalan

**Alamat aplikasi P14:**

`http://localhost/pwd/2611500069-PWD-TI1A-2627O/pertemuan-14/`

**Hasil pengujian aplikasi:**

- Halaman utama: Dapat diakses (HTTP 200)
- Tampilan profil dan navigasi: Sesuai; profil teridentifikasi pada halaman
- Penyajian data kontak: Data berhasil ditampilkan

**Catatan hasil pemeriksaan:**

Semua berkas dan direktori yang dicantumkan tersedia. Apache melayani halaman P14 dengan HTTP 200.
Koneksi PHP ke MySQL berhasil, dan halaman menampilkan record kontak.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**

Tidak ada kendala pada pemeriksaan struktur, layanan, dan akses halaman.

## B.3 Pemeriksaan Basis Data dan Tabel Kontak

- Nama basis data: `db_pwd_nim`
- Nama tabel: `tbl_kontak_nim`
- Atribut primary key: `id`
- Tipe data `id`: `INT`
- `AUTO_INCREMENT`: Ya
- Jumlah record saat pemeriksaan: 3
- Record yang tersedia untuk pengujian: ID 1, 2, dan 4

**Hasil pemeriksaan:**

- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Struktur atribut sesuai: Ya, berdasarkan `database p14.sql`
- Primary key dan `AUTO_INCREMENT` sesuai: Ya, berdasarkan `database p14.sql`
- Record kontak tersedia: Ya

**Catatan hasil pemeriksaan:**

Koneksi ke `db_pwd_nim` berhasil dan tabel `tbl_kontak_nim` dapat dibaca. Pemeriksaan baca-saja
menghasilkan tiga record dengan ID 1, 2, dan 4. Dump SQL P14 mendefinisikan `id` sebagai `INT`,
primary key, dan `AUTO_INCREMENT`.

**Status pemeriksaan:** Berhasil

**Catatan kendala:**
Tidak ada kendala pada pemeriksaan koneksi dan pembacaan record.

## C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data

Materi yang telah dipelajari:

1. Alur UPDATE tahap kedua.
2. Pengiriman data formulir edit menggunakan POST.
3. Pemeriksaan metode permintaan dan aksi formulir.
4. Validasi primary key sebelum UPDATE.
5. Normalisasi dan validasi data masukan.
6. Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
7. Pola Post - Redirect - Get (PRG) dan flash message.
8. Pemertahanan nilai masukan menggunakan session.
9. Verifikasi perubahan melalui operasi READ.

**Hasil pemahaman:**

Saat halaman menerima POST, server memeriksa aksi dan primary key untuk permintaan update terlebih
dahulu. Data teks kemudian diambil dan dinormalisasi dengan `trim()`, sedangkan pilihan minat
disaring dan dideduplikasi. Semua nilai divalidasi sebelum query dijalankan. Jika validasi lolos,
data disimpan menggunakan prepared statement; jika gagal, error dan input lama disimpan di session.
Server kemudian melakukan redirect (PRG), menampilkan flash message atau nilai formulir yang
dipertahankan, dan perubahan dapat diperiksa kembali melalui READ.

**Status pembelajaran:** Selesai

**Perubahan kode:** Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur
pengembangan P14.

## D.1 Pemeriksaan Struktur Formulir Edit

- Berkas yang diperiksa: `index.php`
- Elemen formulir: `#contactForm`
- Metode formulir: `POST`
- Tujuan pengiriman: `index.php`
- Pencegahan pengiriman pada mode edit: Tidak ditemukan
- Data lama pada formulir edit: Ditampilkan
- Tombol formulir tambah: Tersedia

**Hasil pemeriksaan aktual:**

Formulir `#contactForm` mengirim ke `index.php` dengan metode POST. Pada mode edit, data record
lama ditampilkan dan tombol Simpan Perubahan tersedia. Pada mode tambah, tombol Kirim tersedia.
Tidak ada atribut `onsubmit="return false;"` pada formulir P14.

**Status pemeriksaan:** Selesai

## D.2 Mengaktifkan Pengiriman Formulir Edit

- Berkas: `index.php`
- Lokasi perubahan: Elemen pembuka `#contactForm`
- Metode pengiriman: `POST`
- Atribut `onsubmit="return false;"`: Sudah dihapus

**Hasil pemeriksaan aktual:**

Elemen pembuka `#contactForm` menggunakan `action="index.php"` dan `method="post"`, tanpa atribut
`onsubmit="return false;"`. Pengiriman POST dapat diproses oleh blok POST di sisi server.

**Status:** Selesai

**Catatan:** Pengiriman formulir telah aktif; input tersembunyi aksi dan primary key juga telah
ditambahkan pada formulir sesuai mode.

## D.3 Menambahkan Aksi Formulir dan Primary Key

- Berkas: `index.php`
- Lokasi penambahan: Setelah elemen pembuka `<form>` dan sebelum `form - feedback`.
- Input tersembunyi `aksi`: Sudah ditambahkan
- Input tersembunyi `id` pada mode edit: Sudah ditambahkan

**Hasil pemeriksaan formulir edit:**

- Nilai `aksi`: `update`
- Nilai `id`: `1` (record uji yang diperiksa)

**Hasil pemeriksaan formulir tambah:**

- Nilai `aksi`: `tambah`

**Status:** Selesai

**Catatan kendala:**

Tidak ada kendala pada pemeriksaan nilai hidden input untuk mode tambah dan edit.

## D.4 Pemisahan Tombol Formulir Tambah dan Edit

**Hasil pemeriksaan formulir tambah:**

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan

**Hasil pemeriksaan formulir edit:**

- Tombol Simpan Perubahan: Ditampilkan
- Tautan Batal: Ditampilkan
- Tujuan tautan Batal: Sesuai (`index.php#contact`)

**Hasil pemeriksaan record tidak ditemukan:**

- Tombol pengiriman formulir: Masih ditampilkan sebagai tombol Kirim

**Catatan hasil pengujian:**

GET P14 tanpa ID menampilkan tombol Kirim dan Batal. GET dengan `id=1` memuat data record, tombol
Simpan Perubahan, dan tautan Batal yang kembali ke `index.php#contact`. GET dengan ID yang tidak
ditemukan menampilkan pesan bahwa data tidak ditemukan, tetapi formulir kembali ke mode tambah dan
tombol Kirim masih muncul.

**Status:** Selesai

**Catatan kendala:**
Pada ID edit yang tidak ditemukan, formulir tambah masih ditampilkan. Jangan mengirim formulir pada
kondisi tersebut jika tidak bermaksud membuat record baru.

## E.1 Pemeriksaan Metode Permintaan

- Berkas: `index.php`
- Pemeriksaan: `$_SERVER["REQUEST_METHOD"] === "POST"`
- Kondisi pemeriksaan: Tetap tersedia
- Posisi pemeriksaan: Sebelum pemrosesan data formulir.

**Hasil pemeriksaan aktual:**

Pemeriksaan `$_SERVER["REQUEST_METHOD"] === "POST"` berada sebelum pengambilan dan pemrosesan
field formulir. Metode selain POST tidak memasuki blok pemrosesan formulir.

**Status:** Selesai

## E.2 Pemeriksaan Aksi Formulir

- Berkas: `index.php`
- Variabel aksi: `$aksiForm`
- Nilai yang diizinkan: `tambah` dan `update`
- Pemeriksaan menggunakan: `in_array()`
- Penanganan aksi tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

Nilai `aksi` diambil dari POST dan dibatasi ke `tambah` atau `update` sebelum pemrosesan formulir.
Nilai tersebut sesuai dengan hidden input yang dikirim oleh mode tambah dan edit. Aksi lain
disimpan sebagai error pada session, lalu diarahkan kembali dan dihentikan dengan `exit`.

**Status:** Selesai

**Catatan kendala:**

Tidak ada kendala pada pemeriksaan kode aksi formulir.

## E.3 Validasi Primary Key

- Berkas: `index.php`
- Variabel masukan: `$idInput`
- Variabel hasil validasi: `$idUpdate`
- Sumber nilai: `$_POST["id"]`
- Fungsi validasi: `FILTER_VALIDATE_INT`
- Batas minimum: `1`
- Penanganan primary key tidak valid: Session, redirect, dan `exit`.

**Hasil pemeriksaan aktual:**

Untuk aksi `update`, nilai `id` dibaca dari `$_POST["id"]`, dirapikan dengan `trim()`, lalu
divalidasi menggunakan `FILTER_VALIDATE_INT` dengan batas minimum 1. Pemeriksaan ini dilakukan
sebelum query pencarian record dan UPDATE. ID tidak valid disimpan sebagai pesan error pada session,
kemudian di-redirect dan pemrosesan dihentikan.

**Status:** Selesai

## E.4 Pemeriksaan Penanganan Permintaan Tidak Valid

**Hasil pemeriksaan kode:**

- Aksi formulir tidak valid: Ditangani
- Primary key tidak valid: Ditangani
- Pesan kesalahan disimpan melalui session: Ya
- Redirect dilakukan: Ya
- Pemrosesan dihentikan menggunakan `exit`: Ya
- Urutan pemeriksaan: Sesuai

**Catatan hasil pemeriksaan:**

Aksi diperiksa sebelum nilai formulir diproses. Untuk aksi update, ID divalidasi sebelum pencarian
record; keberadaan record juga diperiksa sebelum validasi data dan query simpan. Aksi atau ID yang
tidak valid memakai pesan session, redirect, dan `exit`.

**Status:** Selesai

**Catatan kendala:**
Tidak ada kendala pada urutan penanganan aksi dan ID tidak valid.

## F.1 Pengambilan Data Masukan Formulir

- Berkas: `index.php`
- Sumber data: `$_POST`
- Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
- Normalisasi data teks: setiap nilai teks diproses dengan `trim()`.
- Data checkbox: `minat`
- Pemeriksaan tipe data: `is_string()` dan `is_array()`
- Pembatasan pilihan checkbox: `HTML` dan `CSS`
- Penghapusan pilihan ganda dan perapian indeks: `array_values(array_unique($minatValid))`

**Hasil pemeriksaan aktual:**

Data teks dari `$_POST` diperiksa menggunakan `is_string()` dan dirapikan dengan `trim()`. Nilai checkbox
disaring agar hanya menerima `HTML` dan `CSS`; pilihan ganda dihapus, lalu indeks array dirapikan
menggunakan `array_values(array_unique($minatValid))`.

**Status:** Selesai

**Catatan kendala:**

Tidak ada kendala pada pemeriksaan kode pengambilan data.

## F.2 Normalisasi Data Masukan

- Normalisasi teks: `trim()`
- Pembatasan checkbox: `in_array()` dengan nilai `HTML` dan `CSS`
- Penghapusan duplikasi: `array_unique()`
- Penyusunan ulang indeks: `array_values()`

**Hasil pemeriksaan aktual:**

Nilai teks di-`trim()` setelah diperiksa sebagai string. Checkbox hanya menerima nilai `HTML` dan
`CSS`; nilai ganda dibuang menggunakan `array_unique()`, lalu indeksnya dirapikan dengan
`array_values()`.

**Status:** Selesai

**Catatan kendala:**

Tidak ada kendala pada normalisasi yang diperiksa.

## F.3 Validasi Data Masukan

Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis
pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

- Nama: Sesuai - panjang 3 sampai 50 karakter
- Email: Sesuai - `FILTER_VALIDATE_EMAIL`
- Semester: Sesuai - bilangan bulat 1 sampai 14
- Tanggal: Sesuai - pola `YYYY-MM-DD` dan `checkdate()`
- Jenis pesan: Sesuai - hanya `pertanyaan` atau `saran`
- Minat: Sesuai - minimal satu pilihan valid (`HTML` atau `CSS`)
- Program studi: Sesuai - hanya `SI` atau `TI`
- Pesan: Sesuai - wajib diisi dan maksimal 300 karakter

**Status:** Selesai berdasarkan pemeriksaan kode

## G.6 Penanganan Gagal Menyiapkan Kueri UPDATE

Jika `mysqli_prepare()` mengembalikan `false`, program mencatat detail kegagalan ke log, menyimpan
pesan `Kueri UPDATE gagal disiapkan.` ke `$_SESSION["form_errors"]`, dan mempertahankan `$oldInput`
di session. Request kemudian mengikuti redirect yang sama dengan jalur validasi lain.

**Status:** Selesai berdasarkan pemeriksaan kode

**Catatan kendala:**

POST dengan email, semester, tanggal, jenis pesan, minat, dan program studi yang tidak valid
menampilkan pesan validasi setelah redirect, serta mempertahankan nilai nama yang dikirim. Seluruh
kemungkinan variasi input belum diuji.

## F.4 Penyusunan Nilai Masukan

- Nama larik: `$oldInput`
- Jumlah elemen: 8
- Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

**Hasil pemeriksaan aktual:**

Setelah data teks diambil dan checkbox dinormalisasi, `$oldInput` diisi dari `$formValues`. Larik
tersebut memiliki delapan kunci: `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`,
`prodi`, dan `pesan`. Isinya disimpan ke session ketika validasi atau penyimpanan gagal untuk
ditampilkan kembali. Pengujian POST tidak valid membuktikan input nama tetap tampil setelah redirect.

**Status:** Selesai

**Catatan kendala:**

Tidak ada. `$oldInput` dibentuk setelah `$minatValid` tersedia sehingga seluruh delapan nilai dapat
disimpan.

## F.5 Penanganan Kesalahan Validasi

- Pemeriksaan kesalahan: `count($errors) > 0`
- Session pesan kesalahan: `$_SESSION["form_errors"]`
- Session nilai masukan: `$_SESSION["old_input"]`
- Penghapusan pesan keberhasilan sebelumnya: `unset($_SESSION["status_validasi"])`
- Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.

**Hasil pemeriksaan aktual:**

Jika `$errors` berisi kesalahan, program menyimpan daftar pesan ke `$_SESSION["form_errors"]`,
menyimpan delapan nilai formulir ke `$_SESSION["old_input"]`, dan menghapus status keberhasilan
sebelumnya. Setelah redirect, pesan error dan input lama ditampilkan kembali. Uji POST tidak valid
memastikan pesan validasi tampil dan nilai nama tetap terisi.

**Status:** Selesai

**Catatan kendala:**
Tidak ada kendala pada alur validasi dan pemulihan input yang diuji.

## G.1 Pemeriksaan Keberadaan Record

- Berkas: `index.php`
- Variabel kueri: `$sqlCek`
- Tabel: `tbl_kontak_nim`
- Kondisi pencarian: `WHERE id = ?`
- Variabel statement: `$stmtCek`
- Variabel hasil pemeriksaan: `$recordAda`
- Parameter: `$idUpdate`
- Tipe parameter: `i`

**Hasil pemeriksaan aktual:**

Kueri SELECT menggunakan prepared statement untuk mencari `id` berdasarkan `$idUpdate` dengan tipe
parameter `i`. Hasilnya menentukan `$recordAda`. Jika record tidak ada, error dan input lama
disimpan ke session, lalu request diarahkan kembali tanpa menjalankan UPDATE. Jika statement gagal
disiapkan, diikat, dijalankan, atau dibaca, proses dihentikan dengan respons error.

**Status:** Selesai

**Catatan kendala:**

Kondisi record tidak ditemukan ditangani sebelum kueri UPDATE dijalankan.

## G.2 Penyusunan Kueri UPDATE

- Nama tabel: `tbl_kontak_nim`
- Variabel kueri: `$sqlUpdate`
- Jumlah atribut yang diperbarui: 8
- Kondisi record: `WHERE id = ?`
- Penggabungan pilihan minat: `implode(", ", $minatValid)`

**Hasil pemeriksaan aktual:**

Kueri `$sqlUpdate` mengubah delapan kolom: `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`,
`minat`, `prodi`, dan `pesan`, dengan `WHERE id = ?`. Setelah kueri dibentuk, statement disiapkan
melalui `mysqli_prepare($koneksi, $sqlUpdate)`. Binding UPDATE mengirim delapan nilai dan primary
key sebagai parameter kesembilan, sesuai struktur tabel.

**Status:** Selesai

## G.3 Persiapan Kueri UPDATE

- Fungsi: `mysqli_prepare()`
- Koneksi: `$koneksi`
- Kueri: `$sqlUpdate`
- Variabel statement: `$stmtUpdate`

**Hasil pemeriksaan aktual:**

Setelah record terkonfirmasi ada dan kueri `$sqlUpdate` dibentuk, `mysqli_prepare($koneksi,
$sqlUpdate)` dijalankan dan hasilnya disimpan ke `$stmtUpdate`. Statement yang berhasil disiapkan
digunakan pada alur execute; jika gagal, penanganan penyimpanan melaporkan error.

**Status:** Selesai

## G.4 Pengikatan Parameter UPDATE

- Fungsi: `mysqli_stmt_bind_param()`
- Statement: `$stmtUpdate`
- String tipe: `ssisssssi`
- Jumlah parameter: 9
- Primary key: `$idUpdate`

**Hasil pemeriksaan aktual:**

Kueri UPDATE memiliki sembilan placeholder: delapan untuk kolom yang diperbarui dan satu untuk
`WHERE id = ?`. `mysqli_stmt_bind_param()` menggunakan tipe `ssisssssi` dan mengikat variabel
secara berurutan: `$nama`, `$email`, `$semesterValid`, `$tanggal`, `$jenisPesan`, `$minat`,
`$prodi`, `$pesan`, dan `$idUpdate`. Hasil bind diperiksa; kegagalan dicatat untuk penanganan error.

**Status:** Selesai

## G.5 Eksekusi Kueri UPDATE

- Fungsi eksekusi: `mysqli_stmt_execute()`
- Statement: `$stmtUpdate`
- Pesan keberhasilan: `$_SESSION["status_validasi"]`
- Pesan kegagalan: `$_SESSION["form_errors"]`
- Pemertahanan nilai masukan: `$_SESSION["old_input"]`
- Penutupan statement: `mysqli_stmt_close()`

**Hasil pemeriksaan aktual:**

Jika `$stmtUpdate` berhasil disiapkan dan parameter berhasil diikat, `mysqli_stmt_execute()` dijalankan
satu kali. Ketika berhasil, status keberhasilan disimpan dan pesan error serta input lama dihapus.
Ketika gagal, pesan error dan `$oldInput` disimpan ke session. Statement ditutup setelah proses
execute. UPDATE yang valid tidak dijalankan saat pemeriksaan agar data database tidak berubah.

**Status:** Selesai berdasarkan pemeriksaan kode

## G.6 Penanganan Hasil dan Kegagalan UPDATE

**Hasil pemeriksaan kode:**

- Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
- Kueri UPDATE gagal disiapkan: Ditangani
- Eksekusi UPDATE gagal: Ditangani
- Eksekusi UPDATE berhasil: Ditangani
- Nilai masukan dipertahankan ketika gagal: Ya
- Statement ditutup: Ya
- Kode CREATE P13 tetap dipertahankan: Ya

**Catatan hasil pemeriksaan:**

Semua kondisi di atas ditangani pada cabang UPDATE dan CREATE. Jika UPDATE gagal, error dan nilai
masukan disimpan ke session; jika berhasil, pesan keberhasilan disimpan. Statement ditutup setelah
eksekusi atau bind selesai. Cabang INSERT CREATE tetap dipertahankan. Pemeriksaan dilakukan dari
kode; UPDATE sukses tidak dijalankan agar data tidak berubah.

**Status:** Selesai berdasarkan pemeriksaan kode

**Catatan kendala:**

Tidak ada kendala yang ditemukan pada struktur kode.

## H.1 Memahami Pola PRG

- Metode pengiriman formulir: POST
- Metode setelah redirect: GET
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`
- Penyimpanan pesan sementara: Session

**Hasil pemeriksaan aktual:**

Formulir dikirim menggunakan POST. Setelah validasi dan proses simpan, `header()` mengarahkan
browser ke GET `index.php#contact`. Jika UPDATE gagal dan error tersimpan pada session, URL tujuan
memuat `?id=<idUpdate>` agar konteks edit dipertahankan. `exit` menghentikan pemrosesan POST.
Uji POST tidak valid menampilkan kembali pesan dan input. Uji update untuk ID valid yang tidak
ditemukan kembali ke URL dengan `?id=999999`, menampilkan pesan error, dan mempertahankan input.

**Status:** Selesai berdasarkan pemeriksaan kode dan uji POST tidak valid

## H.2 Penentuan Tujuan Redirect

- Variabel pemeriksaan: `$updateGagal`
- Kondisi: Aksi `update` dan terdapat pesan kesalahan.
- Tujuan ketika UPDATE gagal: `index.php?id={id}#contact`
- Tujuan ketika UPDATE berhasil: `index.php#contact`
- Fungsi redirect: `header()`
- Penghentian pemrosesan: `exit`

**Hasil pemeriksaan aktual:**

`$updateGagal` bernilai benar jika aksi adalah `update` dan `$_SESSION["form_errors"]` berisi pesan.
Dalam kondisi itu, tujuan redirect menyertakan `$idUpdate`; untuk UPDATE berhasil atau aksi tambah,
tujuannya `index.php#contact`. Setelah `header()` dipanggil, `exit` menghentikan request.

**Status:** Selesai. Uji record tidak ditemukan dengan ID valid mengonfirmasi query string ID tetap
ada setelah redirect.

**Catatan kendala:**

Tidak ada kendala pada redirect untuk UPDATE gagal dengan primary key valid.

## H.3 Pemertahanan Konteks Edit

**Hasil pemeriksaan kode:**

- Kondisi kegagalan UPDATE: Sesuai; aksi UPDATE dan adanya error pada session
- Primary key disertakan pada tujuan redirect ketika gagal: Ya
- Tujuan redirect ketika gagal: `index.php?id={id}#contact`
- Tujuan redirect ketika berhasil: `index.php#contact`

**Catatan hasil pemeriksaan:**

Pesan error validasi, record tidak ditemukan, statement gagal disiapkan, dan eksekusi UPDATE gagal
disimpan di `$_SESSION["form_errors"]`. Kondisi `$updateGagal` memilih URL dengan `$idUpdate`;
setelah redirect, pesan error atau status keberhasilan ditampilkan sebelum formulir Kontak.

**Status:** Selesai

## H.4 Penampilan Flash Message

- Variabel pesan kesalahan: `$errors`
- Variabel pesan keberhasilan: `$statusValidasi`
- Tampilan pesan kesalahan: `form - feedback - error`
- Tampilan pesan keberhasilan: `form - feedback - success`
- Fungsi penanganan keluaran: `bersihkan()`

**Hasil pemeriksaan aktual:**

- Pesan kesalahan: Tersedia
- Pesan keberhasilan: Tersedia
- Posisi pesan: Sebelum formulir

**Status:** Selesai

## H.5 Pengelolaan Flash Message dan Session

**Hasil pemeriksaan aktual:**

- Pengambilan `form_errors`: Sesuai
- Pengambilan `status_validasi`: Sesuai
- Pengambilan `old_input`: Sesuai
- Pemeriksaan `hasOldInput`: Sesuai
- Pengambilan `blokir_form`: Sesuai
- Penghapusan session setelah diambil: Sesuai

**Status:** Selesai

**Catatan kendala:**

Tidak ada kendala. Nilai session diambil terlebih dahulu, kemudian dihapus agar pesan dan input lama
hanya tersedia untuk satu kali tampilan.

## I.1 Penyimpanan Nilai Masukan ke Session

**Hasil pemeriksaan kode:**

- Record tidak ditemukan: Tersedia
- Kueri UPDATE gagal disiapkan: Tersedia
- Eksekusi UPDATE gagal: Tersedia

**Catatan hasil pemeriksaan:**

Ketika record tidak ditemukan, statement UPDATE gagal disiapkan, atau eksekusi UPDATE gagal,
`$oldInput` disimpan ke `$_SESSION["old_input"]`. Setelah redirect, nilai tersebut diambil dan
ditampilkan kembali pada formulir.

**Status pemeriksaan:** Sesuai

**Catatan kendala:**

Tidak ada kendala pada jalur penyimpanan dan pengambilan input lama yang diperiksa.

## I.2 Pengambilan Nilai Masukan dari Session

**Hasil pemeriksaan kode:**

- Pengambilan `$oldInput`: [Sesuai/Belum sesuai]
- Deklarasi `$hasOldInput`: [Sesuai/Belum sesuai]
- Penghapusan `$_SESSION["old_input"]`: [Sesuai/Belum sesuai]
- Urutan penempatan kode: [Sesuai/Belum sesuai]

**Catatan hasil pemeriksaan:**

[Tuliskan hasil pemeriksaan aktual.]

**Status pemeriksaan:** [Sesuai/Belum sesuai]

**Catatan kendala:**
[Tuliskan kendala yang ditemukan

## I.3 Penentuan Sumber Nilai Formulir

**Hasil pemeriksaan kode:**

- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input:
  [Sesuai/Belum sesuai]
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: [Sesuai/Belum sesuai]
- `$minatForm` menggunakan sumber nilai yang sesuai: [Sesuai/Belum sesuai]
  **Catatan hasil pemeriksaan:**
  [Tuliskan hasil pemeriksaan aktual terhadap penentuan sumber nilai formulir.]
  **Status pemeriksaan:** [Sesuai/Belum sesuai]
  **Catatan kendala:**
  [Tuliskan kendala yang ditemukan atau "Tidak ada".]

  ## I.3 Penentuan Sumber Nilai Formulir

  **Hasil pemeriksaan kode:**

- `$nilaiForm` menggunakan `$dataEdit` ketika record ditemukan dan tidak terdapat old input:
  [Sesuai/Belum sesuai]
- `$nilaiForm` menggunakan `$oldInput` ketika old input tersedia: [Sesuai/Belum sesuai]
- `$minatForm` menggunakan sumber nilai yang sesuai: [Sesuai/Belum sesuai]
  **Catatan hasil pemeriksaan:**
  [Tuliskan hasil pemeriksaan aktual terhadap penentuan sumber nilai formulir.]
  **Status pemeriksaan:** [Sesuai/Belum sesuai]
  **Catatan kendala:**
  [Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.4 Pengujian Pemertahanan Nilai Formulir

**Data record yang diuji:**

- ID record: [Isi ID record]
- Nama: [Isi nama record]

**Hasil pengujian:**

| Elemen formulir      | Hasil tampilan        |
| -------------------- | --------------------- |
| Nama                 | [Sesuai/Tidak sesuai] |
| Email                | [Sesuai/Tidak sesuai] |
| Semester             | [Sesuai/Tidak sesuai] |
| Tanggal              | [Sesuai/Tidak sesuai] |
| Radio jenis pesan    | [Sesuai/Tidak sesuai] |
| Checkbox minat       | [Sesuai/Tidak sesuai] |
| Select program studi | [Sesuai/Tidak sesuai] |
| Pesan                | [Sesuai/Tidak sesuai] |

**Catatan hasil pengujian:**

[Tuliskan hasil aktual. Jelaskan apakah nilai masukan yang dikirim sebelum validasi gagal berhasil
ditampilkan kembali.]

**Status pengujian:** [Berhasil/Belum berhasil]

**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## I.5 Pengujian Primary Key dan Record Tidak Ditemukan

**Hasil pengujian primary key tidak valid:**

- ID yang diuji: [Isi nilai ID]
- Pesan kesalahan: [Ditampilkan/Tidak ditampilkan]
- Formulir: [Diblokir/Tidak diblokir]

**Hasil pengujian record tidak ditemukan:**

- ID yang diuji: [Isi ID positif yang tidak memiliki record]
- Pesan kesalahan: [Ditampilkan/Tidak ditampilkan]
- Formulir edit: [Ditampilkan/Tidak ditampilkan]
- Tombol Simpan Perubahan: [Ditampilkan/Tidak ditampilkan]

**Catatan hasil pengujian:**

[Tuliskan hasil aktual untuk kedua kondisi pengujian.]

**Status pengujian:** [Berhasil/Belum berhasil]

**Catatan kendala:**

[Tuliskan kendala yang ditemukan atau "Tidak ada".]

## J.2 Memastikan Formulir Edit Berdasarkan Record

**Hasil pemeriksaan record ditemukan:**

- Data awal formulir: [Ditampilkan/Tidak ditampilkan]
- Tombol Simpan Perubahan: [Ditampilkan/Tidak ditampilkan]
- Tautan Batal: [Ditampilkan/Tidak
  ditampilkan]

**Hasil pemeriksaan record tidak ditemukan:**

- Pesan data tidak ditemukan: [Ditampilkan/Tidak ditampilkan]
- Tombol pengiriman formulir: [Tidak ditampilkan/Masih ditampilkan]

**Hasil pemeriksaan mode tambah:**

- Tombol Kirim: [Ditampilkan/Tidak ditampilkan]
- Tombol Batal: [Ditampilkan/Tidak ditampilkan]

**Catatan hasil pengujian:**

[Tuliskan hasil pengujian aktual.]

**Status:** [Selesai/Belum selesai]
