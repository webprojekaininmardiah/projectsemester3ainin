-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- membuang struktur untuk table projectsemester3ainin.artikels
CREATE TABLE IF NOT EXISTS `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.artikels: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.galeris
CREATE TABLE IF NOT EXISTS `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.galeris: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.layanans
CREATE TABLE IF NOT EXISTS `layanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimasi_waktu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.layanans: ~10 rows (lebih kurang)
INSERT INTO `layanans` (`id`, `nama_layanan`, `kategori`, `harga`, `satuan`, `estimasi_waktu`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
	(1, 'Cuci Kering setrika', 'Kiloan', 7000, 'Kg', '2 Hari', 'Cuci bersih, kering sempurna, dan setrika uap wangi tahan lama.', 'images/cuci kering setrika.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(2, 'Cuci kering ', 'Kiloan', 8000, 'Kg', '2 hari', 'Layanan pencucian pakaian hingga kering total dan wangi tahan lama\n                 (tidak termasuk jasa setrika dan lipat)..', 'images/cuci keringjpg.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(3, 'Cuci Kering Lipat', 'Kiloan', 5000, 'Kg', '1 Hari', 'Pakaian dicuci higienis, dikeringkan mesin, dan dilipat rapi tanpa setrika.', 'images/cuci kering lipat.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(4, 'Setrika Saja', 'Kiloan', 4500, 'Kg', '1 Hari', 'Setrika uap  anti-gosong membuat pakaian licin dan bebas kusut.', 'images/setrikajpg.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(5, 'Dry Clean Jas & Blazer', 'Satuan', 35000, 'Pcs', '3 Hari', 'Perawatan khusus bahan sensitif agar bentuk dan warna jas tetap terjaga.', 'images/jas.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(6, 'Cuci Bedcover Besar/Kecil', 'Satuan', 30000, 'Pcs', '2 Hari', 'Pencucian mendalam bebas tungau dan bau apek dengan pengeringan maksimal.', 'images/bcv.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(7, 'Sepatu', 'Treatment', 40000, 'Pasang', '3 Hari', 'Membersih kan seluruh area sepatu,hingga tali sepatu.', 'images/sepatu.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(8, 'Cuci Karpet', 'Meteran', 15000, 'Meter', '4 Hari', 'Pencucian karpet menggunakan sikat khusus dan antibakteri.', 'images/karpet.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(9, 'Cuci Boneka', 'Satuan', 25000, 'Pcs', '2 Hari', 'Mengembalikan kelembutan bulu boneka dan menghilangkan debu menempel.', 'images/boneka.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21'),
	(10, 'Cuci Gorden', 'Meteran', 12000, 'Meter', '3 Hari', 'Pembersihan noda dan debu pada gorden tanpa merusak serat kain.', 'images/gorden.jpg', '2026-12-10 07:02:21', '2026-12-10 07:02:21');

-- membuang struktur untuk table projectsemester3ainin.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.migrations: ~0 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_07_131145_create_layanans_table', 1),
	(5, '2026_12_09_141403_create_artikels_table', 1),
	(6, '2026_12_09_141415_create_profils_table', 1),
	(7, '2026_12_09_141430_create_galeris_table', 1);

-- membuang struktur untuk table projectsemester3ainin.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.profils
CREATE TABLE IF NOT EXISTS `profils` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_buka` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.profils: ~0 rows (lebih kurang)
INSERT INTO `profils` (`id`, `nama_perusahaan`, `deskripsi`, `alamat`, `telepon`, `jam_buka`, `created_at`, `updated_at`) VALUES
	(1, 'Woodley Wash', 'Woodley Wash adalah penyedia jasa laundry yang berfokus pada kualitas kebersihan, keamanan serat kain, dan kepuasan pelanggan.', 'Jl. Raya Cipondoh No. 88, Tangerang', '0812-3456-7890', 'Setiap Hari Senin - Sabtu (08.00 - 21.00 WIB)', '2026-12-10 07:02:21', '2026-12-10 07:02:21');

-- membuang struktur untuk table projectsemester3ainin.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.sessions: ~0 rows (lebih kurang)

-- membuang struktur untuk table projectsemester3ainin.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel projectsemester3ainin.users: ~0 rows (lebih kurang)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Admin Woodley', 'admin@woodley.com', NULL, '$2y$12$IxxwuTPqtAdrtSUs25L16.ee92CKaUTlluUcYA9IU0p.mx0kcajHC', NULL, '2026-12-10 07:02:21', '2026-12-10 07:02:21');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
