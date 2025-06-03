-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.42-0ubuntu0.24.04.1 - (Ubuntu)
-- Server OS:                    Linux
-- HeidiSQL Version:             12.10.0.7000
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table ppid_kab_semarang.informasi_publik
DROP TABLE IF EXISTS `informasi_publik`;
CREATE TABLE IF NOT EXISTS `informasi_publik` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parent_id` int DEFAULT NULL,
  `kategori_enum` enum('Berkala','Serta Merta','Setiap Saat','Dikecualikan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `urutan` int DEFAULT '0',
  `is_aktif` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `informasi_publik_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `informasi_publik` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ppid_kab_semarang.informasi_publik: ~3 rows (approximately)
REPLACE INTO `informasi_publik` (`id`, `parent_id`, `kategori_enum`, `judul`, `deskripsi`, `urutan`, `is_aktif`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'Berkala', ' Informasi Profil Pemerintah Provinsi DKI Jakarta', NULL, 0, 1, '2025-06-03 22:16:48', '2025-06-03 22:16:48'),
	(2, 1, 'Berkala', ' Kedudukan, Domisili, Beserta Alamat Lengkap Dan Kontak', 'Kedudukan, Domisili, Alamat Lengkap & Dokumen Surat-menyurat :\r\n\r\nAlamat : Jalan Medan Merdeka Selatan NO.8-9, Jakarta Pusat DKI Jakarta - 10110\r\nTelp : 3456058, 3822800, 3456388\r\nE-mail :\r\nDki@Jakarta.go.id,\r\nPPIDJakarta@gmail.com\r\nFax : 3848653, 3848663\r\nppid.jakarta.go.id\r\n@ppiddki\r\n@ppiddkijakarta\r\nPPID Utama DKI Jakarta', 0, 1, '2025-06-03 22:23:28', '2025-06-03 22:23:28'),
	(7, 1, 'Berkala', 'Struktur Organisasi, Tugas, Wewenang & Fungsi', 'Dasar Hukum:\r\nPeraturan Gubernur ( Pergub ) Provinsi Daerah Khusus Ibukota Jakarta Nomor 45 Tahun 2019 Perubahan Atas Peraturan Gubernur Nomor 250 Tahun 2016 Tentang Organisasi Dan Tata Kerja Sekretariat Daerah :', 0, 1, '2025-06-03 22:32:16', '2025-06-03 22:32:16');

-- Dumping structure for table ppid_kab_semarang.informasi_publik_detail
DROP TABLE IF EXISTS `informasi_publik_detail`;
CREATE TABLE IF NOT EXISTS `informasi_publik_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `informasi_publik_id` int NOT NULL,
  `penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_penerbitan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bentuk_informasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jangka_waktu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_media` text COLLATE utf8mb4_unicode_ci,
  `url_eksternal` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `informasi_publik_id` (`informasi_publik_id`),
  CONSTRAINT `informasi_publik_detail_ibfk_1` FOREIGN KEY (`informasi_publik_id`) REFERENCES `informasi_publik` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ppid_kab_semarang.informasi_publik_detail: ~3 rows (approximately)
REPLACE INTO `informasi_publik_detail` (`id`, `informasi_publik_id`, `penanggung_jawab`, `tahun_penerbitan`, `bentuk_informasi`, `jangka_waktu`, `jenis_media`, `url_eksternal`, `created_at`, `updated_at`) VALUES
	(1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '2025-06-03 22:16:48', '2025-06-03 22:16:48'),
	(2, 2, 'PPID Kabupaten', 'Tahun 2021 s/d 2024', 'Hard & Soft (Link)', 'Selama berlaku', 'https://ppid.jakarta.go.id/detail/satuan-dan-unit-kerja', 'https://ppid.jakarta.go.id/satuan-dan-unit-kerja', '2025-06-03 22:23:28', '2025-06-03 22:23:28'),
	(7, 7, 'PPID Kabupaten', 'Tahun 2019 s/d 2024', ' Hard & Soft (File_Pdf & Link)', 'Selama berlaku', '', '', '2025-06-03 22:32:16', '2025-06-03 22:32:16');

-- Dumping structure for table ppid_kab_semarang.informasi_publik_file
DROP TABLE IF EXISTS `informasi_publik_file`;
CREATE TABLE IF NOT EXISTS `informasi_publik_file` (
  `id` int NOT NULL AUTO_INCREMENT,
  `informasi_publik_id` int NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_terbit` date DEFAULT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `informasi_publik_id` (`informasi_publik_id`),
  CONSTRAINT `informasi_publik_file_ibfk_1` FOREIGN KEY (`informasi_publik_id`) REFERENCES `informasi_publik` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table ppid_kab_semarang.informasi_publik_file: ~2 rows (approximately)
REPLACE INTO `informasi_publik_file` (`id`, `informasi_publik_id`, `nama_file`, `tanggal_terbit`, `file_path`, `created_at`, `updated_at`) VALUES
	(3, 7, 'Register_SK_Insidentil_Closed_03_2025.pdf', NULL, 'uploads/informasi/7/683f1954cd1e1.pdf', '2025-06-03 22:48:36', '2025-06-03 22:48:36'),
	(4, 7, 'Register_SK_Instidentil_04_2025.pdf', NULL, 'uploads/informasi/7/683f1b7faf6dc.pdf', '2025-06-03 22:57:51', '2025-06-03 22:57:51'),
	(5, 7, 'Register_SK_Waarmeking_Closed_02_2025.pdf', NULL, 'uploads/informasi/7/683f1b7fb11ae.pdf', '2025-06-03 22:57:51', '2025-06-03 22:57:51');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
