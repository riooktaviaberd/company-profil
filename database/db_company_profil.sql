-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_company_profil
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `artikels`
--

DROP TABLE IF EXISTS `artikels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ringkasan` text COLLATE utf8mb4_unicode_ci,
  `konten` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Administrator',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `tanggal_publikasi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikels_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artikels`
--

LOCK TABLES `artikels` WRITE;
/*!40000 ALTER TABLE `artikels` DISABLE KEYS */;
INSERT INTO `artikels` VALUES (1,'Mengenal Perbedaan Full Grain dan Top Grain Leather untuk Industri Sepatu','mengenal-perbedaan-full-grain-dan-top-grain-leather','Edukasi Kulit','Pemilihan jenis kulit menentukan ketahanan, kenyamanan, serta nilai estetika produk sepatu dan tas kulit.','Dalam industri manufaktur sepatu dan aksesori kulit, pemilihan grade material merupakan langkah krusial. Full Grain Leather mempertahankan seluruh lapisan serat alami terluar kulit sehingga memiliki daya tahan terbaik dan mengembangkan patina alami seiring waktu.\n\nSementara itu, Top Grain Leather melewati proses pengamplasan ringan pada permukaan untuk menghasilkan tekstur yang lebih seragam dan lentur. Kedua jenis material ini tersedia dengan standar ketebalan yang dapat disesuaikan untuk kebutuhan upper sepatu formal maupun kasual.','images/produk/kulit-02.jpg','Administrator','published','2026-10-10','2026-12-11 07:06:41','2026-12-11 07:06:41'),(2,'Standar Pemeriksaan Ketebalan dan Warna Kulit di PT. Young Il Indonesia','standar-pemeriksaan-ketebalan-dan-warna-kulit','Kualitas & Produksi','Konsistensi ketebalan dan akurasi warna menjadi prioritas utama kami sebelum material dikirim ke mitra manufaktur.','Setiap lembar material kulit yang masuk ke fasilitas penyimpanan kami melewati inspeksi visual dan pengukuran ketebalan menggunakan alat ukur presisi.\n\nPemeriksaan meliputi keseragaman warna (color consistency), kelembutan tekstur permukaan (grain), serta rentang ketebalan dalam satuan milimeter agar mitra produksi sepatu, tas, dan kerajinan dapat langsung memproses bahan tanpa kendala pemotongan.','images/produk/kulit-05.jpg','Administrator','published','2026-10-14','2026-12-11 07:06:41','2026-12-11 07:06:41'),(3,'Keunggulan Vegetable Tanned Leather untuk Produk Kerajinan Ramah Lingkungan','keunggulan-vegetable-tanned-leather','Industri Kulit','Penyamakan nabati menghasilkan karakter kulit yang kokoh, alami, dan diminati oleh pengrajin produk premium.','Vegetable Tanned Leather disamak menggunakan tanin alami dari ekstrak tumbuh-tumbuhan. Proses tradisional ini menghasilkan material yang kuat, beraroma khas kulit alami, serta sangat ideal untuk pembuatan ikat pinggang, dompet, tas klasik, dan sol sepatu.\n\nSeiring pemakaian, warna alami kulit penyamakan nabati akan semakin matang dan unik mengikuti pola penggunaan pemiliknya.','images/produk/kulit-10.jpg','Administrator','published','2026-10-18','2026-12-11 07:06:41','2026-12-11 07:06:41');
/*!40000 ALTER TABLE `artikels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galeris`
--

DROP TABLE IF EXISTS `galeris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kegiatan` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galeris`
--

LOCK TABLES `galeris` WRITE;
/*!40000 ALTER TABLE `galeris` DISABLE KEYS */;
INSERT INTO `galeris` VALUES (1,'Koleksi Top Grain Leather Core White','Material Kulit','Tekstur halus dan warna bersih untuk kebutuhan produksi sepatu kasual dan formal.','images/produk/kulit-02.jpg','2026-10-05','2026-12-11 07:06:41','2026-12-11 07:06:41'),(2,'Finishing Matte Nubuck Black Core','Kualitas','Material Nubuck dengan permukaan lembut dan ketahanan serat yang terjaga.','images/produk/kulit-03.jpg','2026-10-08','2026-12-11 07:06:41','2026-12-11 07:06:41'),(3,'Varian Suede Blue Navy','Material Kulit','Pilihan warna navy untuk industri fashion, tas, dan alas kaki modern.','images/produk/kulit-04.jpg','2026-10-12','2026-12-11 07:06:41','2026-12-11 07:06:41'),(4,'Material Pull Up & Vintage Leather','Produksi','Karakter kulit vintage dengan perubahan gradasi warna alami saat ditekuk.','images/produk/kulit-06.jpg','2026-10-15','2026-12-11 07:06:41','2026-12-11 07:06:41');
/*!40000 ALTER TABLE `galeris` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_15_150834_create_produk_kulits_table',1),(5,'2026_10_16_000001_create_profil_perusahaans_table',2),(6,'2026_10_16_000002_create_artikels_table',2),(7,'2026_10_16_000003_create_galeris_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk_kulits`
--

DROP TABLE IF EXISTS `produk_kulits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk_kulits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_produk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kulit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ketebalan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `produk_kulits_kode_produk_unique` (`kode_produk`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk_kulits`
--

LOCK TABLES `produk_kulits` WRITE;
/*!40000 ALTER TABLE `produk_kulits` DISABLE KEYS */;
INSERT INTO `produk_kulits` VALUES (1,'Full Grain Leather','LK001','Full Grain','black','1.4 - 1.6 mm','Per lembar',250000.00,'Kulit premium dengan tekstur alami.','images/produk/kulit-01.jpg','2026-10-16 08:13:16','2026-12-11 07:06:41'),(2,'Top Grain Leather','LK002','Top Grain','core white','1.2 - 1.4 mm','Per lembar',220000.00,'Kulit halus untuk sepatu formal dan kasual.','images/produk/kulit-02.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(3,'Nubuck Leather','LK003','Nubuck','black core','1.4 - 1.6 mm','Per lembar',230000.00,'Kulit bertekstur lembut dengan tampilan matte.','images/produk/kulit-03.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(4,'Suede Leather','LK004','Suede','blue navy','1.2 - 1.5 mm','Per lembar',190000.00,'Kulit lembut untuk sepatu kasual.','images/produk/kulit-04.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(5,'Crazy Horse Leather','LK005','Crazy Horse','core gray','1.6 - 1.8 mm','Per lembar',270000.00,'Kulit bergaya vintage untuk sepatu klasik.','images/produk/kulit-05.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(6,'Pull Up Leather','LK006','Pull Up','red','1.4 - 1.7 mm','Per lembar',260000.00,'Kulit dengan efek perubahan warna yang khas.','images/produk/kulit-06.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(7,'Patent Leather','LK007','Patent','Hitam Mengilap','1.0 - 1.2 mm','Per lembar',240000.00,'Kulit mengilap untuk sepatu formal.','images/produk/kulit-07.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(8,'Embossed Leather','LK008','Embossed','white','1.2 - 1.5 mm','Per lembar',210000.00,'Kulit dengan motif timbul yang menarik.','images/produk/kulit-08.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25'),(9,'Split Leather','LK009','cream','Natural','1.3 - 1.6 mm','Per lembar',150000.00,'Kulit untuk berbagai kebutuhan produksi sepatu.','images/produk/kulit-09.jpg','2026-10-16 08:13:16','2026-12-11 07:06:41'),(10,'Vegetable Tanned Leather','LK010','Vegetable Tanned','core white','1.5 - 1.8 mm','Per lembar',280000.00,'Kulit yang disamak menggunakan bahan nabati.','images/produk/kulit-10.jpg','2026-10-16 08:13:16','2026-10-16 10:36:25');
/*!40000 ALTER TABLE `produk_kulits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_perusahaans`
--

DROP TABLE IF EXISTS `profil_perusahaans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_perusahaans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi_singkat` text COLLATE utf8mb4_unicode_ci,
  `tentang_perusahaan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `visi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `misi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_perusahaans`
--

LOCK TABLES `profil_perusahaans` WRITE;
/*!40000 ALTER TABLE `profil_perusahaans` DISABLE KEYS */;
INSERT INTO `profil_perusahaans` VALUES (1,'PT. Young Il Indonesia','Material Kulit yang Berkualitas untuk Kulit Terbaik','Menyediakan berbagai jenis material kulit pilihan untuk kebutuhan industri sepatu, tas, aksesori, dan produk kerajinan dengan mengutamakan kualitas serta konsistensi.','PT. Young Il Indonesia merupakan perusahaan yang berfokus pada penyediaan material kulit untuk berbagai kebutuhan produksi, khususnya sepatu, tas, dan aksesori.\n\nKami memahami bahwa setiap material memiliki karakter yang berbeda. Oleh karena itu, informasi produk disajikan secara jelas agar pelanggan dapat mengenali jenis kulit, warna, ketebalan, ukuran, dan harga sebelum menentukan pilihan.','Menjadi penyedia material kulit yang mengutamakan kualitas dan kepercayaan pada pelanggan.','Menyediakan informasi produk yang jelas serta mendukung kebutuhan industri kreatif dan manufaktur.','Sukamurni, Kec. Balaraja, Kabupaten Tangerang, Banten 15610','ga.admin@youngilglobal.com','021-12345678',NULL,1,'2026-12-11 07:06:41','2026-12-11 07:06:41');
/*!40000 ALTER TABLE `profil_perusahaans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('BXkuu63jmL8ED3ptnI6C5WUlQmWkKZfrJEZvoiai',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0','eyJfdG9rZW4iOiJ4MVNYMzdMaHk4TjFENVZKN01Mc3dPU1duWFpBQXl5WHpqUUQ2NWNyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJiZXJhbmRhIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796995742),('lWJhBtolQBK0cCc9j8ErYOmCXlLuhuChD8JbPZrY',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0','eyJfdG9rZW4iOiJHOEF6Y0hteUdtV0pybGNaT3draktUQkxQUGR1N21NNnEyNWVESEdzIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJiZXJhbmRhIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796995695);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator','admin@youngilglobal.com','2026-12-11 07:06:41','$2y$12$LI/GT7iFm4HKiV6hIF.Pe.PcO3128Mcy8XX4XvW2GrS5GlNJgd1PW',NULL,'2026-12-11 07:06:41','2026-12-11 07:06:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11 21:07:09
