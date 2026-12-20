<?php
#kode setelah
session_start();

require_once("fungsi.php");
require_once __DIR__ . "/Koneksi.php"; # P11

$formDefaults = [
	"nama" => "",
	"email" => "",
	"semester" => "",
	"tanggal" => "",
	"jenis_pesan" => "",
	"minat" => [],
	"prodi" => "",
	"pesan" => "",
];

// P12: Mengambil pesan sementara dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$sessionEditId = $_SESSION["edit_id"] ?? null;
$submittedData = $_SESSION["form_data"] ?? null;
unset(
	$_SESSION["form_errors"],
	$_SESSION["status_validasi"],
	$_SESSION["old_input"],
	$_SESSION["edit_id"],
	$_SESSION["form_data"]
);

// P12: Mengambil dan memvalidasi data formulir.
$errors = is_array($errors) ? $errors : [];
$oldInput = is_array($oldInput)
	? array_merge($formDefaults, $oldInput)
	: $formDefaults;
$oldInput["minat"] = is_array($oldInput["minat"]) ? $oldInput["minat"] : [];
$formValues = $oldInput;

$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";
$aksiForm = "";
$idUpdate = null;
if ($requestMethod === "POST") {
	$aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";
	if (!in_array($aksiForm, ["tambah", "update"], true)) {
		$_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
		header("Location: index.php#contact");
		exit;
	}

	if ($aksiForm === "update") {
		$idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
		$idUpdate = filter_var(
			$idInput,
			FILTER_VALIDATE_INT,
			["options" => ["min_range" => 1]]
		);
		if ($idUpdate === false) {
			$_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
			header("Location: index.php#contact");
			exit;
		}
		$editIdInput = $idUpdate;
	} else {
		$editIdInput = null;
	}
} else {
	$editIdInput = $_GET["id"] ?? null;
}
$editId = null;
$editRecord = null;
$pesanEditId = "";

if ($editIdInput !== null && $editIdInput !== "") {
	if (!is_string($editIdInput) && !is_int($editIdInput)) {
		if ($requestMethod === "POST") {
			http_response_code(400);
			die("ID data tidak valid.");
		}
		$pesanEditId = "ID data tidak valid.";
	} else {
		$validatedEditId = filter_var(
			(string) $editIdInput,
			FILTER_VALIDATE_INT,
			["options" => ["min_range" => 1]]
		);
		if ($validatedEditId === false) {
			if ($requestMethod === "POST") {
				http_response_code(400);
				die("ID data tidak valid.");
			}
			$pesanEditId = "ID data tidak valid.";
		} else {
			$editId = (int) $validatedEditId;

			$stmtEdit = mysqli_prepare(
				$koneksi,
				"SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
				 FROM tbl_kontak_nim
				 WHERE id = ?"
			);
			if ($stmtEdit === false) {
				http_response_code(500);
				die("Gagal menyiapkan kueri untuk mengambil data kontak: " . mysqli_error($koneksi));
			}

			if (!mysqli_stmt_bind_param($stmtEdit, "i", $editId)) {
				$errorDatabase = mysqli_stmt_error($stmtEdit);
				mysqli_stmt_close($stmtEdit);
				http_response_code(500);
				die("Gagal mengikat ID kontak: " . $errorDatabase);
			}

			if (!mysqli_stmt_execute($stmtEdit)) {
				$errorDatabase = mysqli_stmt_error($stmtEdit);
				mysqli_stmt_close($stmtEdit);
				http_response_code(500);
				die("Gagal mengambil data kontak: " . $errorDatabase);
			}

			if (!mysqli_stmt_bind_result(
				$stmtEdit,
				$recordId,
				$recordNama,
				$recordEmail,
				$recordSemester,
				$recordTanggal,
				$recordJenisPesan,
				$recordMinat,
				$recordProdi,
				$recordPesan
			)) {
				$errorDatabase = mysqli_stmt_error($stmtEdit);
				mysqli_stmt_close($stmtEdit);
				http_response_code(500);
				die("Gagal menyiapkan hasil data kontak: " . $errorDatabase);
			}

			$hasilEdit = mysqli_stmt_fetch($stmtEdit);
			mysqli_stmt_close($stmtEdit);

			if ($hasilEdit === false) {
				http_response_code(500);
				die("Terjadi kesalahan saat membaca data kontak.");
			}
			if ($hasilEdit === null) {
				$editId = null;
				$pesanEditId = "Data kontak tidak ditemukan.";
			} else {
				$editRecord = [
					"nama" => $recordNama,
					"email" => $recordEmail,
					"semester" => (string) $recordSemester,
					"tanggal" => $recordTanggal,
					"jenis_pesan" => $recordJenisPesan,
					"minat" => array_map("trim", explode(",", $recordMinat)),
					"prodi" => $recordProdi,
					"pesan" => $recordPesan,
				];

				$oldInputMatchesEdit = (int) $sessionEditId === $editId && $errors !== [];
				if ($requestMethod !== "POST" && !$oldInputMatchesEdit) {
					$oldInput = array_merge($formDefaults, $editRecord);
					$formValues = $oldInput;
				}
			}
		}
	}
}


// P12/P14: Memproses formulir tambah dan edit.
if ($requestMethod === "POST") {
	$errors = [];
	if ($aksiForm === "update" && ($editRecord === null || $editId !== $idUpdate)) {
		$_SESSION["form_errors"] = ["Data kontak yang akan diperbarui tidak ditemukan."];
		header("Location: index.php#contact");
		exit;
	}

	// Mengambil data teks dari formulir tambah maupun edit.
	$nama = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
	$email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
	$semesterForm = is_string($_POST["semester"] ?? null) ? trim($_POST["semester"]) : "";
	$tanggal = is_string($_POST["tanggal"] ?? null) ? trim($_POST["tanggal"]) : "";
	$jenisPesan = is_string($_POST["jenis_pesan"] ?? null) ? trim($_POST["jenis_pesan"]) : "";
	$prodi = is_string($_POST["prodi"] ?? null) ? trim($_POST["prodi"]) : "";
	$pesan = is_string($_POST["pesan"] ?? null) ? trim($_POST["pesan"]) : "";

	$formValues = array_merge($formValues, [
		"nama" => $nama,
		"email" => $email,
		"semester" => $semesterForm,
		"tanggal" => $tanggal,
		"jenis_pesan" => $jenisPesan,
		"prodi" => $prodi,
		"pesan" => $pesan,
	]);

	// Mengambil data checkbox.
	$minatInput = $_POST["minat"] ?? [];
	$minatValid = [];
	
	if (is_array($minatInput)) {
		foreach ($minatInput as $pilihan) {
			if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
				$minatValid[] = $pilihan;
			}
		}
	}
	$minatValid = array_values(array_unique($minatValid));
	$formValues["minat"] = $minatValid;
	$oldInput = $formValues;

	// Validasi nama.
	if (strlen($nama) < 3 || strlen($nama) > 50) {
		$errors[] = "Nama harus diisi 3 sampai 50 karakter.";
	}

	// Validasi email.
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors[] = "Alamat email tidak valid.";
	}

	// Validasi semester.
	$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
	if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
		$errors[] = "Semester harus berupa angka 1 sampai 14.";
	}

	// Validasi tanggal.
	$tanggalValid = false;
	if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
		$bagianTanggal = explode("-", $tanggal);
		$tanggalValid = checkdate(
			(int) $bagianTanggal[1],
			(int) $bagianTanggal[2],
			(int) $bagianTanggal[0]
		);
	}
	if (!$tanggalValid) {
		$errors[] = "Tanggal kunjungan tidak valid.";
	}

	// Validasi jenis pesan.
	if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
		$errors[] = "Jenis pesan tidak valid.";
	}

	// Validasi topik yang diminati.
	if (count($minatValid) === 0) {
		$errors[] = "Pilih minimal satu topik yang diminati.";
	}

	// Validasi program studi.
	if (!in_array($prodi, ["SI", "TI"], true)) {
		$errors[] = "Program studi tidak valid.";
	}

	// Validasi isi pesan.
	if ($pesan === "" || strlen($pesan) > 300) {
		$errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
	}

	if ($errors !== []) {
		$_SESSION["form_errors"] = $errors;
		$_SESSION["old_input"] = $oldInput;
		if ($aksiForm === "update") {
			$_SESSION["edit_id"] = $idUpdate;
		}
		unset($_SESSION["status_validasi"]);
	} else {
		unset($_SESSION["form_errors"], $_SESSION["old_input"]);
		$errorDatabase = null;

		if ($aksiForm === "tambah") {
			// Menggabungkan pilihan minat sebelum disimpan.
			$minat = implode(", ", $minatValid);
			$sqlSimpan = "INSERT INTO tbl_kontak_nim
				(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
				VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
		} elseif ($aksiForm === "update") {
			// Memastikan primary key valid benar-benar menunjuk record yang ada.
			$sqlCek = "SELECT id FROM tbl_kontak_nim WHERE id = ?";
			$stmtCek = mysqli_prepare($koneksi, $sqlCek);
			if ($stmtCek === false) {
				http_response_code(500);
				die("Gagal menyiapkan pemeriksaan record: " . mysqli_error($koneksi));
			}

			if (!mysqli_stmt_bind_param($stmtCek, "i", $idUpdate)) {
				$errorDatabase = mysqli_stmt_error($stmtCek);
				mysqli_stmt_close($stmtCek);
				http_response_code(500);
				die("Gagal mengikat ID pemeriksaan record: " . $errorDatabase);
			}

			if (!mysqli_stmt_execute($stmtCek)) {
				$errorDatabase = mysqli_stmt_error($stmtCek);
				mysqli_stmt_close($stmtCek);
				http_response_code(500);
				die("Gagal memeriksa keberadaan record: " . $errorDatabase);
			}

			$hasilCek = mysqli_stmt_get_result($stmtCek);
			if ($hasilCek === false) {
				$errorDatabase = mysqli_stmt_error($stmtCek);
				mysqli_stmt_close($stmtCek);
				http_response_code(500);
				die("Gagal membaca hasil pemeriksaan record: " . $errorDatabase);
			}

			$recordAda = mysqli_num_rows($hasilCek) === 1;
			mysqli_free_result($hasilCek);
			mysqli_stmt_close($stmtCek);

			if (!$recordAda) {
				$_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
				$_SESSION["old_input"] = $oldInput;
				$_SESSION["edit_id"] = $idUpdate;
				unset($_SESSION["status_validasi"]);
				header("Location: index.php?id=" . $idUpdate . "#contact");
				exit;
			} else {
				// Menggabungkan pilihan minat sebelum menyiapkan UPDATE.
				$minat = implode(", ", $minatValid);
				$sqlUpdate = "UPDATE tbl_kontak_nim
					SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?,
						minat = ?, prodi = ?, pesan = ?
					WHERE id = ?";
				$stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
				if ($stmtUpdate) {
					if (!mysqli_stmt_bind_param(
						$stmtUpdate,
						"ssisssssi",
						$nama,
						$email,
						$semesterValid,
						$tanggal,
						$jenisPesan,
						$minat,
						$prodi,
						$pesan,
						$idUpdate
					)) {
						$errorDatabase = "Gagal mengikat parameter kueri UPDATE: " . mysqli_stmt_error($stmtUpdate);
					}
				}
			}
		} else {
			http_response_code(400);
			die("Aksi formulir tidak valid.");
		}

		if ($aksiForm === "update") {
			if ($stmtUpdate) {
				if ($errorDatabase === null) {
					if (mysqli_stmt_execute($stmtUpdate)) {
						$_SESSION["status_validasi"] = "Perubahan data berhasil disimpan.";
						$_SESSION["form_data"] = $formValues;
						unset($_SESSION["form_errors"], $_SESSION["old_input"], $_SESSION["edit_id"]);
					} else {
						$errorDatabase = mysqli_stmt_error($stmtUpdate);
						$_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
						$_SESSION["old_input"] = $oldInput;
						$_SESSION["edit_id"] = $idUpdate;
						unset($_SESSION["status_validasi"]);
					}
				}
				mysqli_stmt_close($stmtUpdate);
			} else {
				$errorDatabase = "Gagal menyiapkan kueri UPDATE: " . mysqli_error($koneksi);
			}
		} else {
			$stmt = mysqli_prepare($koneksi, $sqlSimpan);
			if ($stmt === false) {
				$errorDatabase = "Gagal menyiapkan kueri INSERT: " . mysqli_error($koneksi);
			} elseif (!mysqli_stmt_bind_param(
				$stmt,
				"ssisssss",
				$nama,
				$email,
				$semesterValid,
				$tanggal,
				$jenisPesan,
				$minat,
				$prodi,
				$pesan
			)) {
				$errorDatabase = "Gagal mengikat parameter kueri INSERT: " . mysqli_stmt_error($stmt);
			}

			if ($stmt !== false && $errorDatabase === null && !mysqli_stmt_execute($stmt)) {
				$errorDatabase = "Gagal menyimpan data kontak: " . mysqli_stmt_error($stmt);
			}

			if ($stmt !== false) {
				mysqli_stmt_close($stmt);
			}
		}

		if ($errorDatabase !== null) {
			error_log($errorDatabase);
			if ($aksiForm === "update") {
				$_SESSION["form_errors"] = ["Perubahan data gagal disimpan ke database."];
			} else {
				$_SESSION["form_errors"] = ["Data gagal disimpan ke database."];
			}
			$_SESSION["old_input"] = $oldInput;
			if ($aksiForm === "update") {
				$_SESSION["edit_id"] = $idUpdate;
			}
			unset($_SESSION["status_validasi"]);
		} elseif ($aksiForm === "tambah") {
			$_SESSION["status_validasi"] = "Data berhasil disimpan ke database.";
			$_SESSION["form_data"] = $formValues;
			unset($_SESSION["form_errors"], $_SESSION["old_input"], $_SESSION["edit_id"]);
		}
	}

	$redirectUrl = "index.php";
	if (isset($_SESSION["form_errors"]) && $aksiForm === "update") {
		$redirectUrl .= "?id=" . $idUpdate;
	}
	header("Location: " . $redirectUrl . "#contact");
	exit;
}

$nilaiForm = $oldInput;
$minatForm = $nilaiForm["minat"];
$modeEdit = $editId !== null;

// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "0344300002";
$namaMahasiswa = "Cantika Putih";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}

// P9: Larik terindeks untuk menyimpan teknologi web yang dipelajari.
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];

// P13: Mengambil seluruh data kontak untuk ditampilkan pada halaman READ.
$sqlRead = "SELECT id, nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan
	FROM tbl_kontak_nim
	ORDER BY id DESC";
$hasilRead = mysqli_query($koneksi, $sqlRead);

if ($hasilRead === false) {
	http_response_code(500);
	die("Gagal mengambil data kontak: " . mysqli_error($koneksi));
}

$dataKontak = [];
while ($barisKontak = mysqli_fetch_assoc($hasilRead)) {
	$dataKontak[] = $barisKontak;
}
mysqli_free_result($hasilRead);

?>

<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?></p>
				<p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
				<p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
				<p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
				<p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
				<p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa larik; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<!-- P9: contoh penggunaan array terindeks -->
				<h3>Teknologi Web yang Dipelajari</h3>

				<p>
					Teknologi pertama yang dipelajari:
					<?= bersihkan($teknologiWeb[0]); ?>
				</p>

				<p>Daftar teknologi yang dipelajari:</p>

				<ul>
					<?php foreach ($teknologiWeb as $teknologi): ?>
						<li><?= bersihkan($teknologi); ?></li>
					<?php endforeach; ?>
				</ul>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++;
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
				<?= !$modeEdit ? 'data-validation="contact"' : '' ?>
				action="index.php" method="post" novalidate>
				<?php if ($modeEdit && $editRecord !== null): ?>
					<input type="hidden" name="aksi" value="update" />
					<input type="hidden" name="id" value="<?= bersihkan($editId); ?>" />
				<?php elseif (!$modeEdit): ?>
					<input type="hidden" name="aksi" value="tambah" />
				<?php endif; ?>

				<?php if ($editId !== null): ?>
					<p>Sedang mengedit data kontak ID <?= bersihkan($editId); ?>.</p>
				<?php endif; ?>

				<?php if (count($errors) > 0): ?>
					<ul class="form-feedback-error">
						<?php foreach ($errors as $error): ?>
							<li><?= bersihkan($error); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ($statusValidasi !== ""): ?>
					<p class="form-feedback-success">
						<?= bersihkan($statusValidasi); ?>
					</p>
				<?php endif; ?>

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>" placeholder="nama@email.com" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>" min="1" max="14" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?> required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>Sistem Informasi</option>
						<option value="TI" <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($nilaiForm["pesan"] ?? ""); ?></textarea>
				</div>

				<?php if ($modeEdit && $editRecord !== null): ?>
					<button type="submit">Simpan Perubahan</button>
					<a href="index.php#contact">Batal</a>
				<?php elseif (!$modeEdit): ?>
					<button type="submit">Kirim</button>
					<button type="reset">Batal</button>
				<?php endif; ?>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<?php if ($pesanEditId !== ""): ?>
				<p class="form-feedback-error"><?= bersihkan($pesanEditId); ?></p>
			<?php endif; ?>

			<?php if (is_array($submittedData)): ?>
				<?php
				// Larik asosiatif untuk menghubungkan nama field dengan label.
				/*
				kunci larik tidak harus berupa angka. 
				Kunci dapat berupa teks yang memiliki makna tertentu.
				*/
				$labelMap = [
					"nama"        => "Nama Lengkap",
					"email"       => "Email",
					"semester"    => "Semester",
					"tanggal"     => "Tanggal Kunjungan",
					"jenis_pesan" => "Jenis Pesan",
					"prodi"       => "Program Studi",
				];
				?>
				<article id="hasilKontak" class="submission-result" aria-live="polite">
					<h3>Data Formulir yang Dikirim</h3>

					<?php foreach ($labelMap as $key => $label): ?>
						<p><strong><?= bersihkan($label); ?>:</strong> <?= bersihkan($submittedData[$key]); ?></p>
					<?php endforeach; ?>

					<?php
					/*
						$key untuk mendapatkan kunci larik.
						$label untuk mendapatkan nilai larik.
						$key untuk mengakses data formulir pada $_SESSION["form_data"].
					*/
					?>

					<p><strong>Topik yang Diminati:</strong></p>
					<?php if (count($submittedData["minat"]) > 0): ?>
						<ul>
							<?php foreach ($submittedData["minat"] as $topik): ?>
								<li><?= bersihkan($topik); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php else: ?>
						<p>Belum ada topik yang dipilih.</p>
					<?php endif; ?>

					<p><strong>Pesan:</strong> <?= nl2br(bersihkan($submittedData["pesan"])); ?></p>
				</article>
			<?php endif; ?>
		</section>

		<section id="readKontak">
			<h2>Data Kontak</h2>
			<?php if ($dataKontak === []): ?>
				<p>Belum ada data kontak.</p>
			<?php else: ?>
				<?php foreach ($dataKontak as $data): ?>
					<article class="submission-result">
						<p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>
						<p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
						<p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
						<p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
						<p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
						<p><strong>Tanggal:</strong> <?= bersihkan($data["tanggal"]); ?></p>
						<p><strong>Jenis Pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
						<p><strong>Minat:</strong> <?= bersihkan($data["minat"]); ?></p>
						<p><strong>Program Studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
						<p><strong>Pesan:</strong> <?= nl2br(bersihkan($data["pesan"])); ?></p>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>