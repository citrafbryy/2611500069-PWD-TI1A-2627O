-- Database: `db_pwd_nim`

CREATE DATABASE IF NOT EXISTS `db_pwd_nim`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_pwd_nim`;

CREATE TABLE IF NOT EXISTS `tbl_kontak_nim` (
`id` int NOT NULL AUTO_INCREMENT,
`nama` varchar(50) NOT NULL,
`email` varchar(255) NOT NULL,
`semester` tinyint NOT NULL,
`tanggal` date NOT NULL,
`jenis_pesan` varchar(20) NOT NULL,
`minat` varchar(50) NOT NULL,
`prodi` varchar(2) NOT NULL,
`pesan` varchar(300) NOT NULL,
PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `tbl_kontak_nim` (`id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`,
`prodi`, `pesan`) VALUES
(1, 'Yohanes Setiawan Japriadi', 'ysetiawanj@atmaluhur.ac.id', 2, '2026-11-15', 'saran', 'HTML, CSS',
'TI', 'rajin-rajin lah belajar, jangan sampai menyesal kemudian atau ngeribetin dosen'),
(2, 'Andi', 'andi@example.com', 2, '2026-11-15', 'pertanyaan', 'HTML, CSS', 'TI', 'Saya ingin belajar
pemrograman web.');
