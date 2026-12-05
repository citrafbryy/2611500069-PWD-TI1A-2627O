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

$errors = $_SESSION["form_errors"] ?? [];
$formValues = $_SESSION["form_values"] ?? $formDefaults;
unset($_SESSION["form_errors"], $_SESSION["form_values"]);

// P12: Mengambil dan memvalidasi data formulir.
$errors = is_array($errors) ? $errors : [];
$formValues = is_array($formValues)
	? array_merge($formDefaults, $formValues)
	: $formDefaults;
$formValues["minat"] = is_array($formValues["minat"]) ? $formValues["minat"] : [];

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
	$errors = [];

	// Mengambil data teks dari formulir.
	$nama = is_string($_POST["nama"] ?? null)
		? trim($_POST["nama"])
		: "";
	$email = is_string($_POST["email"] ?? null)
		? trim($_POST["email"])
		: "";
	$semesterForm = is_string($_POST["semester"] ?? null)
		? trim($_POST["semester"])
		: "";
	$tanggal = is_string($_POST["tanggal"] ?? null)
		? trim($_POST["tanggal"])
		: "";
	$jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
		? trim($_POST["jenis_pesan"])
		: "";
	$prodi = is_string($_POST["prodi"] ?? null)
		? trim($_POST["prodi"])
		: "";
	$pesan = is_string($_POST["pesan"] ?? null)
		? trim($_POST["pesan"])
		: "";

	$formValues = array_merge($formValues, [
		"nama" => $nama,
		"email" => $email,
		"semester" => $semesterForm,
		"tanggal" => $tanggal,
		"jenis_pesan" => $jenisPesan,
		"prodi" => $prodi,
		"pesan" => $pesan,
	]);

	$minatDikirim = $_POST["minat"] ?? [];
	if (
		is_array($minatDikirim)
		&& count(array_filter($minatDikirim, "is_string")) === count($minatDikirim)
	) {
		$formValues["minat"] = array_values(array_filter($minatDikirim, "is_string"));
	} else {
		$formValues["minat"] = [];
		$errors[] = "Format pilihan topik tidak valid.";
	}

	if (strlen($formValues["nama"]) < 3 || strlen($formValues["nama"]) > 50) {
		$errors[] = "Nama lengkap harus diisi 3 sampai 50 karakter.";
	}

	if (
		filter_var($formValues["email"], FILTER_VALIDATE_EMAIL) === false
		|| strlen($formValues["email"]) > 255
	) {
		$errors[] = "Masukkan alamat email yang valid (maksimal 255 karakter).";
	}

	$semesterTerkirim = filter_var($formValues["semester"], FILTER_VALIDATE_INT);
	if ($semesterTerkirim === false || $semesterTerkirim < 1 || $semesterTerkirim > 14) {
		$errors[] = "Semester harus berupa bilangan bulat antara 1 dan 14.";
	}

	$tanggalTerkirim = DateTime::createFromFormat("!Y-m-d", $formValues["tanggal"]);
	if (
		$tanggalTerkirim === false
		|| $tanggalTerkirim->format("Y-m-d") !== $formValues["tanggal"]
	) {
		$errors[] = "Pilih tanggal kunjungan yang valid.";
	}

	if (!in_array($formValues["jenis_pesan"], ["pertanyaan", "saran"], true)) {
		$errors[] = "Pilih jenis pesan.";
	}

	if ($formValues["minat"] === []) {
		$errors[] = "Pilih minimal satu topik yang diminati.";
	} elseif (array_diff($formValues["minat"], ["HTML", "CSS"]) !== []) {
		$errors[] = "Pilihan topik tidak valid.";
	}

	if (!in_array($formValues["prodi"], ["SI", "TI"], true)) {
		$errors[] = "Pilih program studi.";
	}

	if ($formValues["pesan"] === "" || strlen($formValues["pesan"]) > 300) {
		$errors[] = "Pesan wajib diisi dan maksimal 300 karakter.";
	}

	if ($errors !== []) {
		unset($_SESSION["form_data"]);
		$_SESSION["form_errors"] = $errors;
		$_SESSION["form_values"] = $formValues;
	} else {
		unset($_SESSION["form_errors"], $_SESSION["form_values"]);
		$_SESSION["form_data"] = $formValues;
	}

	header("Location: index.php#contact");
	exit;
}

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

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<?php if ($errors !== []): ?>
					<div class="form-feedback-error" role="alert">
						<p>Formulir belum dapat dikirim:</p>
						<ul>
							<?php foreach ($errors as $error): ?>
								<li><?= bersihkan($error); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />
					<input class="input-form" type="text" id="nama" name="nama" value="<?= bersihkan($formValues["nama"]); ?>" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />
					<input class="input-form" type="email" id="email" name="email" value="<?= bersihkan($formValues["email"]); ?>" placeholder="nama@email.com" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />
					<input class="input-form" type="number" id="semester" name="semester" value="<?= bersihkan($formValues["semester"]); ?>" min="1" max="14" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />
					<input class="input-form" type="date" id="tanggal" name="tanggal" value="<?= bersihkan($formValues["tanggal"]); ?>" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>
					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" <?= $formValues["jenis_pesan"] === "pertanyaan" ? "checked" : ""; ?> required />
					<label for="pertanyaan">Pertanyaan</label>
					<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= $formValues["jenis_pesan"] === "saran" ? "checked" : ""; ?> />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>
					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $formValues["minat"], true) ? "checked" : ""; ?> />
					<label for="minat-html">HTML</label>
					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $formValues["minat"], true) ? "checked" : ""; ?> />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />
					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI" <?= $formValues["prodi"] === "SI" ? "selected" : ""; ?>>Sistem Informasi</option>
						<option value="TI" <?= $formValues["prodi"] === "TI" ? "selected" : ""; ?>>Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />
					<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($formValues["pesan"]); ?></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<?php if (isset($_SESSION["form_data"])): ?>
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
						<p><strong><?= bersihkan($label); ?>:</strong> <?= bersihkan($_SESSION["form_data"][$key]); ?></p>
					<?php endforeach; ?>

					<?php
					/*
						$key untuk mendapatkan kunci larik.
						$label untuk mendapatkan nilai larik.
						$key untuk mengakses data formulir pada $_SESSION["form_data"].
					*/
					?>

					<p><strong>Topik yang Diminati:</strong></p>
					<?php if (count($_SESSION["form_data"]["minat"]) > 0): ?>
						<ul>
							<?php foreach ($_SESSION["form_data"]["minat"] as $topik): ?>
								<li><?= bersihkan($topik); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php else: ?>
						<p>Belum ada topik yang dipilih.</p>
					<?php endif; ?>

					<p><strong>Pesan:</strong> <?= nl2br(bersihkan($_SESSION["form_data"]["pesan"])); ?></p>
				</article>
			<?php endif; ?>
		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>