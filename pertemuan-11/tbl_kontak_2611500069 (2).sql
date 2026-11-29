CREATE DATABASE IF NOT EXISTS `db_pwd_2611500069`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_pwd_2611500069`;

CREATE TABLE IF NOT EXISTS `tbl_kontak_2611500069` (
  `id_kontak` int unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(254) NOT NULL,
  `semester` tinyint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` enum('pertanyaan', 'saran') NOT NULL,
  `minat` json NOT NULL,
  `prodi` enum('SI', 'TI') NOT NULL,
  `pesan` varchar(300) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kontak`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
