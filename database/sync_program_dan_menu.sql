-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: webgdi
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `parent_id` int(11) NOT NULL,
  `menu_type` enum('page','url') NOT NULL,
  `page_type` enum('general','contact','blog_list','program_list','gallery','homepage') NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `order` int(11) DEFAULT NULL,
  `status_display` enum('draft','publish') NOT NULL,
  `url` text DEFAULT NULL,
  `footer_display` enum('A','NA') NOT NULL,
  `featured_img` text DEFAULT NULL,
  `user_verify` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'Program','Info Subtitle',0,'page','general',NULL,'program',1,'publish',NULL,'NA',NULL,NULL,'2023-01-14 21:46:29','2026-11-27 06:10:28',NULL),(2,'Blog',NULL,0,'page','blog_list',NULL,'blog',9,'publish',NULL,'A',NULL,NULL,'2023-01-14 21:46:56','2023-03-23 01:54:56','2023-03-23 01:54:56'),(3,'Galeri',NULL,0,'page','gallery',NULL,'galeri',10,'publish',NULL,'A',NULL,NULL,'2023-01-15 08:26:07','2023-03-23 01:54:51','2023-03-23 01:54:51'),(4,'Tentang Yayasan',NULL,0,'page','general',NULL,'tentang-yayasan',11,'publish',NULL,'A',NULL,NULL,'2023-01-15 08:29:27','2023-03-23 01:54:46','2023-03-23 01:54:46'),(5,'Kontak',NULL,0,'page','contact',NULL,'kontak',12,'publish',NULL,'A',NULL,NULL,'2023-01-15 08:30:02','2023-03-23 01:54:34','2023-03-23 01:54:34'),(6,'Program',NULL,0,'page','general',NULL,'program',13,'publish',NULL,'NA',NULL,NULL,'2023-03-23 01:29:23','2023-03-23 01:54:10','2023-03-23 01:54:10'),(7,'Zakat',NULL,0,'page','general',NULL,'zakat',2,'publish',NULL,'NA',NULL,NULL,'2023-03-23 01:56:23','2026-11-27 06:10:28',NULL),(8,'Tentang Zakat',NULL,7,'page','general',NULL,'tentang-zakat',1,'publish',NULL,'A',NULL,NULL,'2023-03-23 02:02:15','2026-11-27 06:10:28',NULL),(9,'Nishab Zakat',NULL,7,'page','general',NULL,'nishab-zakat',2,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:03:01','2026-11-27 06:10:28',NULL),(10,'Layanan',NULL,0,'page','general',NULL,'layanan',3,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:04:51','2026-11-27 06:10:28',NULL),(11,'Zakat Online',NULL,10,'page','general',NULL,'zakat-online',1,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:07:32','2026-11-27 06:10:28',NULL),(12,'Kalkulator Zakat',NULL,10,'page','general',NULL,'kalkulator-zakat',2,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:07:49','2026-11-27 06:10:28',NULL),(13,'Program Donasi',NULL,10,'page','program_list',NULL,'program-donasi',3,'publish',NULL,'A',NULL,NULL,'2023-03-23 02:08:38','2026-11-27 06:10:28',NULL),(14,'Rekening Donasi',NULL,10,'page','general',NULL,'rekening-donasi',4,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:10:57','2026-11-27 06:10:28',NULL),(15,'Konsultasi Zakat',NULL,10,'page','contact',NULL,'konsultasi-zakat',5,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:11:17','2026-11-27 06:10:28',NULL),(16,'Budaya',NULL,1,'page','general',NULL,'budaya',1,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:13:10','2026-11-27 06:10:28',NULL),(17,'Cinta',NULL,1,'page','general',NULL,'cinta',2,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:13:23','2026-11-27 06:10:28',NULL),(18,'Senyum',NULL,1,'page','general',NULL,'senyum',3,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:13:36','2026-11-27 06:10:28',NULL),(19,'KabarGDI',NULL,0,'page','blog_list',NULL,'kabargdi',4,'publish',NULL,'NA',NULL,NULL,'2023-03-23 02:14:04','2026-11-30 06:12:30',NULL),(20,'TentangGDI',NULL,0,'url','general','<p data-cur=\"cursor\"></p>','tentanggdi',5,'publish','/lazgdi','NA',NULL,NULL,'2023-03-23 02:14:17','2026-11-27 06:10:28',NULL),(21,'grams',NULL,0,'page','general',NULL,'grams',6,'publish',NULL,'NA',NULL,NULL,'2026-11-20 03:35:26','2026-11-20 03:35:51','2026-11-20 03:35:51'),(22,'LAZ News',NULL,19,'url','blog_list',NULL,'blog-category-laz-news',1,'publish','blog/category/laz-news','NA',NULL,NULL,'2026-11-23 03:38:49','2026-11-23 04:09:01','2026-11-23 04:09:01'),(23,'LAZ Journey',NULL,19,'url','blog_list',NULL,'blog-category-laz-journey',2,'publish','blog/category/laz-journey','NA',NULL,NULL,'2026-11-23 03:38:49','2026-11-23 04:09:08','2026-11-23 04:09:08'),(24,'LAZ Salam',NULL,19,'url','blog_list',NULL,'blog-category-laz-salam',3,'publish','blog/category/laz-salam','NA',NULL,NULL,'2026-11-23 03:38:49','2026-11-23 04:09:14','2026-11-23 04:09:14'),(25,'Laz News',NULL,19,'url','general','<p data-cur=\"cursor\"></p>','LAZ NEWS',1,'publish',NULL,'A',NULL,NULL,'2026-11-23 04:09:52','2026-11-23 04:16:33','2026-11-23 04:16:33'),(26,'LAZJourney',NULL,19,'url','blog_list',NULL,'lazjourney',2,'publish',NULL,'A',NULL,NULL,'2026-11-23 04:15:02','2026-11-23 04:16:40','2026-11-23 04:16:40'),(27,'GDINews','Liputan Berita & Kegiatan',19,'url','contact','<p data-cur=\"cursor\"></p>','blog-gdinews',1,'publish','blog/jenis/gdinews','NA',NULL,NULL,'2026-11-23 04:28:24','2026-11-30 06:12:30',NULL),(28,'GDIJourney','Kisah & Jejak Perjalanan',19,'url','blog_list',NULL,'blog-gdijourney',2,'publish','blog/jenis/gdijourney','NA',NULL,NULL,'2026-11-23 04:28:24','2026-11-30 06:12:30',NULL),(29,'GDISalam','Salam & Kajian Dewan Syariah',19,'url','blog_list',NULL,'blog-gdisalam',3,'publish','blog/jenis/gdisalam','NA',NULL,NULL,'2026-11-23 04:28:24','2026-11-30 06:12:30',NULL),(30,'laztang',NULL,0,'url','gallery',NULL,'laztang',6,'publish',NULL,'A',NULL,NULL,'2026-11-23 08:05:48','2026-11-23 08:06:22','2026-11-23 08:06:22');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_implementasi`
--

DROP TABLE IF EXISTS `program_implementasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_implementasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_program` varchar(255) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `logo_image` varchar(255) DEFAULT NULL,
  `url_program` varchar(255) DEFAULT NULL,
  `status` varchar(5) NOT NULL DEFAULT 'A',
  `create_user` varchar(100) DEFAULT NULL,
  `update_user` varchar(100) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_implementasi`
--

LOCK TABLES `program_implementasi` WRITE;
/*!40000 ALTER TABLE `program_implementasi` DISABLE KEYS */;
INSERT INTO `program_implementasi` VALUES (1,'Budaya','budaya','website/assets/images/custom/budaya.png','/budaya','A','Administrator',NULL,'2026-11-19 07:45:25',NULL),(2,'Cinta','cinta','website/assets/images/custom/cinta.png','/cinta','A','Administrator',NULL,'2026-11-19 07:45:25',NULL),(3,'Senyum','senyum','website/assets/images/custom/senyum.png','/senyum','A','Administrator',NULL,'2026-11-19 07:45:25',NULL);
/*!40000 ALTER TABLE `program_implementasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_landing`
--

DROP TABLE IF EXISTS `program_landing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_landing` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_implementasi_id` bigint(20) unsigned DEFAULT NULL,
  `slug` varchar(100) NOT NULL,
  `badge_text` varchar(100) DEFAULT NULL,
  `logo_image` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `info_text` text DEFAULT NULL,
  `info_items` longtext DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `status` varchar(1) NOT NULL DEFAULT 'A',
  `create_user` varchar(100) DEFAULT NULL,
  `update_user` varchar(100) DEFAULT NULL,
  `create_date` timestamp NULL DEFAULT NULL,
  `update_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `program_landing_slug_unique` (`slug`),
  KEY `program_landing_program_implementasi_id_foreign` (`program_implementasi_id`),
  CONSTRAINT `program_landing_program_implementasi_id_foreign` FOREIGN KEY (`program_implementasi_id`) REFERENCES `program_implementasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_landing`
--

LOCK TABLES `program_landing` WRITE;
/*!40000 ALTER TABLE `program_landing` DISABLE KEYS */;
INSERT INTO `program_landing` VALUES (1,2,'cinta','4 Program Unggulan','website/assets/images/custom/cinta.png','Cinta','Cepat, Inisiatif, Tanggap','Program kepedulian cepat, inisiatif, dan tanggap LAZ Graha Dhuafa Indonesia melalui layanan pemulihan kesehatan dhuafa, tanggap bencana alam & pandemi, pengadaan sembako, serta pemberdayaan UMKM masyarakat dhuafa.','Program Cinta menaungi kegiatan kepedulian dan pendidikan: Zooerney Cinta Yatim, Graha Tahfidz, serta Beasiswa & Santunan.','[{\"icon\":\"people\",\"title\":\"Zooerney Cinta Yatim\",\"desc\":\"Rekreasi dan edukasi bersama anak yatim & dhuafa.\"},{\"icon\":\"book\",\"title\":\"Graha Tahfidz\",\"desc\":\"Pembinaan hafalan Al-Qur\'an bagi generasi muda.\"},{\"icon\":\"star\",\"title\":\"Beasiswa & Santunan\",\"desc\":\"Dukungan pendidikan dan santunan bagi anak yatim & dhuafa.\"}]','website/assets/images/backgrounds/page-header-bg-3.jpeg',1,'A','Administrator',NULL,'2026-11-19 07:45:25',NULL),(2,3,'senyum','3 Program Unggulan','website/assets/images/custom/senyum.png','Senyum','Sedekah Anak Yatim Dhuafa Mandiri','Program sedekah anak yatim dhuafa mandiri LAZ Graha Dhuafa Indonesia melalui bantuan pendidikan, kesehatan, kesejahteraan yatim & tahfidz, serta kegiatan Jumat Berbagi yang penuh keceriaan.','Program Senyum menaungi kegiatan sosial: Jumat Berbagi, Santunan Anak Yatim & Dhuafa, serta Paket Sembako Dhuafa.','[{\"icon\":\"gift\",\"title\":\"Jumat Berbagi\",\"desc\":\"Berbagi paket kebaikan setiap Jumat untuk masyarakat dhuafa.\"},{\"icon\":\"hands\",\"title\":\"Santunan Anak Yatim & Dhuafa\",\"desc\":\"Meringankan beban keluarga dhuafa dengan santunan rutin.\"},{\"icon\":\"home\",\"title\":\"Paket Sembako Dhuafa\",\"desc\":\"Kebutuhan pokok untuk keluarga prasejahtera.\"}]','website/assets/images/backgrounds/page-header-bg-3.jpeg',2,'A','Administrator',NULL,'2026-11-19 07:45:25',NULL);
/*!40000 ALTER TABLE `program_landing` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_dokumentasi`
--

DROP TABLE IF EXISTS `program_dokumentasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_dokumentasi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_implementasi_id` bigint(20) unsigned DEFAULT NULL,
  `program` varchar(100) NOT NULL DEFAULT 'budaya',
  `kategori_badge` varchar(100) DEFAULT NULL,
  `judul_kegiatan` varchar(255) DEFAULT NULL,
  `gambar_url` varchar(255) DEFAULT NULL,
  `tujuan` text DEFAULT NULL,
  `sasaran` text DEFAULT NULL,
  `ashnaf` text DEFAULT NULL,
  `link_detail` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `deskripsi_video` text DEFAULT NULL,
  `tujuan_sasaran_ansaf` text DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_dokumentasi_program_index` (`program`),
  KEY `program_dokumentasi_program_implementasi_id_foreign` (`program_implementasi_id`),
  CONSTRAINT `program_dokumentasi_program_implementasi_id_foreign` FOREIGN KEY (`program_implementasi_id`) REFERENCES `program_implementasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_dokumentasi`
--

LOCK TABLES `program_dokumentasi` WRITE;
/*!40000 ALTER TABLE `program_dokumentasi` DISABLE KEYS */;
INSERT INTO `program_dokumentasi` VALUES (1,2,'cinta','KESEHATAN','Cinta Bersama','images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',NULL,NULL,NULL,'/cinta-bersama',NULL,NULL,NULL,1,'2026-11-19 07:45:25','2026-11-30 04:36:37'),(2,2,'cinta','TANGGAP BENCANA','Cinta Bersatu','images/blog/wow.jpeg',NULL,NULL,NULL,'/cinta-bersatu',NULL,NULL,NULL,2,'2026-11-19 07:45:25','2026-11-30 04:36:37'),(3,2,'cinta','SEMBAKO','Cinta Bergerak','images/blog/2e10e7a278d7e5b7b0bf939a2399f97a.jpg',NULL,NULL,NULL,'/cinta-bergerak',NULL,NULL,NULL,3,'2026-11-19 07:45:25','2026-11-30 04:36:37'),(4,3,'senyum','YATIM DHUAFA','Senyum Bahagia','images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',NULL,NULL,NULL,'/senyum-bahagia',NULL,NULL,NULL,1,'2026-11-19 07:45:25','2026-11-30 04:44:34'),(5,3,'senyum','TAHFIDZ','Senyum Taqwa','images/blog/qiyamullail.jpg',NULL,NULL,NULL,'/senyum-taqwa',NULL,NULL,NULL,2,'2026-11-19 07:45:25','2026-11-30 04:44:34'),(6,3,'senyum','JUMAT BERBAGI','Jumat Berbagi','images/blog/rice-learnreliggions-com.jpg',NULL,NULL,NULL,'/jumat-berbagi',NULL,NULL,NULL,3,'2026-11-19 07:45:25','2026-11-30 04:44:34'),(7,2,'cinta','PEMBERDAYAAN UMKM','Insan Kreatif','images/blog/qiyamullail.jpg',NULL,NULL,NULL,'/insan-kreatif',NULL,NULL,NULL,4,'2026-11-30 04:36:37','2026-11-30 04:36:37'),(8,1,'budaya','WAKAF','Wakaf & Hibah','images/blog/8a0b575bfeb8b0ea7a2cf1fc2eecec38.jpg',NULL,NULL,NULL,'/wakaf-hibah',NULL,NULL,NULL,1,'2026-11-30 05:04:05','2026-11-30 05:04:05'),(9,1,'budaya','QURBAN','Peace Qurban','images/blog/wow.jpeg',NULL,NULL,NULL,'/peace-qurban',NULL,NULL,NULL,2,'2026-11-30 05:04:05','2026-11-30 05:04:05'),(10,1,'budaya','DAKWAH','Bandung Berdzikir','images/blog/qiyamullail.jpg',NULL,NULL,NULL,'/bandung-berdzikir',NULL,NULL,NULL,3,'2026-11-30 05:04:05','2026-11-30 05:04:05'),(11,1,'budaya','PENDIDIKAN','Hadiah Guru Ngaji & Honorer','images/blog/rice-learnreliggions-com.jpg',NULL,NULL,NULL,'/hadiah-guru-ngaji',NULL,NULL,NULL,4,'2026-11-30 05:04:05','2026-11-30 05:04:05'),(12,1,'budaya','AL-QUR\'AN','Sedekah Al-Qur\'an','images/blog/sedekah-ramadhan.jpg',NULL,NULL,NULL,'/sedekah-alquran',NULL,NULL,NULL,5,'2026-11-30 05:04:05','2026-11-30 05:04:05');
/*!40000 ALTER TABLE `program_dokumentasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_statistik`
--

DROP TABLE IF EXISTS `program_statistik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_statistik` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_implementasi_id` bigint(20) unsigned DEFAULT NULL,
  `program` varchar(50) DEFAULT NULL,
  `program_dokumentasi_id` bigint(20) unsigned DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `angka_nilai` varchar(100) DEFAULT NULL,
  `label_judul` varchar(150) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_statistik_program_index` (`program`),
  KEY `program_statistik_program_dokumentasi_id_index` (`program_dokumentasi_id`),
  KEY `program_statistik_program_implementasi_id_foreign` (`program_implementasi_id`),
  CONSTRAINT `program_statistik_program_implementasi_id_foreign` FOREIGN KEY (`program_implementasi_id`) REFERENCES `program_implementasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_statistik`
--

LOCK TABLES `program_statistik` WRITE;
/*!40000 ALTER TABLE `program_statistik` DISABLE KEYS */;
INSERT INTO `program_statistik` VALUES (1,1,'budaya',NULL,'🤲','1000+','WAKIF & DONATUR',1,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(2,1,'budaya',NULL,'🕌','3+','PROGRAM TERBANTU',2,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(3,1,'budaya',NULL,'🎁','100+','PENYALURAN WAKAF',3,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(4,1,'budaya',NULL,'🌱','∞','PAHALA BERKELANJUTAN',4,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(5,2,'cinta',NULL,'','1500+','DONATUR & RELAWAN',1,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(6,2,'cinta',NULL,'','2500+','PENERIMA MANFAAT',2,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(7,2,'cinta',NULL,'','3000+','PAKET SEMBAKO TERSALUR',3,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(8,2,'cinta',NULL,'','∞','KEPEDULIAN BERKELANJUTAN',4,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(9,3,'senyum',NULL,'','1200+','DONATUR KEBAIKAN',1,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(10,3,'senyum',NULL,'','950+','YATIM & TAHFIDZ TERBANTU',2,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(11,3,'senyum',NULL,'','1500+','PAKET BINGKISAN & ATK',3,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(12,3,'senyum',NULL,'','∞','SENYUM & KEBERKAHAN',4,'2026-11-30 04:44:34','2026-11-30 04:44:34');
/*!40000 ALTER TABLE `program_statistik` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_manfaat`
--

DROP TABLE IF EXISTS `program_manfaat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_manfaat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_implementasi_id` bigint(20) unsigned DEFAULT NULL,
  `program` varchar(50) DEFAULT NULL,
  `program_dokumentasi_id` bigint(20) unsigned DEFAULT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `icon` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_manfaat_program_index` (`program`),
  KEY `program_manfaat_program_dokumentasi_id_index` (`program_dokumentasi_id`),
  KEY `program_manfaat_program_implementasi_id_foreign` (`program_implementasi_id`),
  CONSTRAINT `program_manfaat_program_implementasi_id_foreign` FOREIGN KEY (`program_implementasi_id`) REFERENCES `program_implementasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_manfaat`
--

LOCK TABLES `program_manfaat` WRITE;
/*!40000 ALTER TABLE `program_manfaat` DISABLE KEYS */;
INSERT INTO `program_manfaat` VALUES (1,1,'budaya',NULL,'Pahala Jariyah Berkelanjutan',NULL,'Manfaat wakaf terus mengalir selama fasilitasnya digunakan masyarakat, pahalanya pun terus berjalan meski pemberi wakaf telah tiada.',NULL,1,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(2,1,'budaya',NULL,'Menopang Dakwah & Sosial',NULL,'Wakaf dan hibah Anda menopang operasional serta pengembangan program dakwah dan sosial Graha Dhuafa Indonesia.',NULL,2,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(3,1,'budaya',NULL,'Tepat Sasaran & Amanah',NULL,'Pengelolaan dilakukan secara profesional dan transparan, diprioritaskan untuk masyarakat dhuafa yang paling membutuhkan.',NULL,3,'2026-11-19 07:45:25','2026-11-19 07:45:25'),(4,2,'cinta',NULL,'Respon Cepat di Saat Kritis',NULL,'Menghadirkan bantuan pemulihan kesehatan, tanggap bencana alam, dan logistik darurat secara sigap bagi masyarakat dhuafa yang membutuhkan pertolongan segera.',NULL,1,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(5,2,'cinta',NULL,'Meringankan Beban Hidup Dhuafa',NULL,'Pengadaan sembako rutin melalui Cinta Bergerak serta pendampingan kesehatan Cinta Bersama membantu keluarga prasejahtera memenuhi kebutuhan pokok dan pulih kembali.',NULL,2,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(6,2,'cinta',NULL,'Membangun Kemandirian Ekonomi',NULL,'Melalui pelatihan, pembinaan, dan modal kerja Insan Kreatif, penerima manfaat terpilih didorong menjadi pelaku usaha mikro yang mandiri dan meningkat kesejahteraannya.',NULL,3,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(7,3,'senyum',NULL,'Menjamin Pendidikan & Kesehatan Yatim',NULL,'Membantu adik-adik yatim dhuafa dan santri tahfidz memperoleh dukungan biaya pendidikan, perlengkapan belajar, serta perhatian kesehatan yang layak.',NULL,1,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(8,3,'senyum',NULL,'Melahirkan Generasi Tahfidz Mandiri',NULL,'Melalui Senyum Taqwa, para penghafal Al-Qur\'an dari keluarga prasejahtera mendapatkan dukungan kesejahteraan agar fokus menghafal dan berprestasi.',NULL,2,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(9,3,'senyum',NULL,'Menebar Keceriaan Setiap Hari Jumat',NULL,'Kegiatan Jumat Berbagi menghadirkan storytelling inspiratif, hafalan surat, makanan bergizi, bingkisan, dan ATK yang menumbuhkan semangat anak-anak yatim.',NULL,3,'2026-11-30 04:44:34','2026-11-30 04:44:34');
/*!40000 ALTER TABLE `program_manfaat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_faq`
--

DROP TABLE IF EXISTS `program_faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_faq` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_implementasi_id` bigint(20) unsigned DEFAULT NULL,
  `program` varchar(50) DEFAULT NULL,
  `program_dokumentasi_id` bigint(20) unsigned DEFAULT NULL,
  `pertanyaan` varchar(255) DEFAULT NULL,
  `jawaban` text DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_faq_program_index` (`program`),
  KEY `program_faq_program_dokumentasi_id_index` (`program_dokumentasi_id`),
  KEY `program_faq_program_implementasi_id_foreign` (`program_implementasi_id`),
  CONSTRAINT `program_faq_program_implementasi_id_foreign` FOREIGN KEY (`program_implementasi_id`) REFERENCES `program_implementasi` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_faq`
--

LOCK TABLES `program_faq` WRITE;
/*!40000 ALTER TABLE `program_faq` DISABLE KEYS */;
INSERT INTO `program_faq` VALUES (1,1,'budaya',NULL,'Apa saja kegiatan dalam Program Budaya LAZ Graha Dhuafa Indonesia?','Program Budaya berfokus pada pembangunan peradaban dan lingkungan Qur\'ani melalui 5 kegiatan utama: Wakaf & Hibah, Peace Qurban (olahan daging qurban siap saji), Bandung Berdzikir, Hadiah Guru Ngaji & Guru Honorer, serta Sedekah Al-Qur\'an ke pelosok.',1,'2026-11-19 07:45:25','2026-11-30 07:31:38'),(2,1,'budaya',NULL,'Bagaimana cara berpartisipasi atau berwakaf dalam Program Budaya?','Anda dapat menyalurkan wakaf, infak, sedekah Al-Qur\'an, maupun qurban melalui tombol Zakat Sekarang di website ini atau menghubungi layanan resmi LAZ Graha Dhuafa Indonesia.',2,'2026-11-19 07:45:25','2026-11-30 07:31:38'),(3,1,'budaya',NULL,'Ke mana daging olahan Peace Qurban dan mushaf Sedekah Al-Qur\'an disalurkan?','Olahan daging qurban siap saji (rendang & bakso) dan mushaf Al-Qur\'an disalurkan ke masjid, musholla, pesantren, serta masyarakat dhuafa di Kota Bandung hingga daerah pelosok Indonesia seperti NTT, NTB, dan Merauke.',3,'2026-11-19 07:45:25','2026-11-30 07:31:38'),(4,1,'budaya',NULL,'Siapa yang berhak menerima apresiasi Hadiah Guru Ngaji dan Guru Honorer?','Program ini ditujukan bagi para guru ngaji di masjid, musholla, TPQ/TPA, serta guru honorer prasejahtera yang tetap semangat mendidik generasi bangsa di tengah keterbatasan.',4,'2026-11-19 07:45:25','2026-11-30 07:31:38'),(5,1,'budaya',NULL,'Apakah wakif dan donatur mendapatkan laporan penyaluran Program Budaya?','Ya. Seluruh penyaluran Program Budaya didokumentasikan secara transparan melalui website resmi, kanal KabarGDI, serta laporan berkala kepada para wakif dan donatur.',5,'2026-11-19 07:45:25','2026-11-30 07:31:38'),(6,2,'cinta',NULL,'Apa itu Program CINTA LAZ Graha Dhuafa Indonesia?','Program CINTA (Cepat, Inisiatif, Tanggap) adalah pilar kepedulian sosial dan kemanusiaan LAZ Graha Dhuafa Indonesia yang mencakup 4 program utama: Cinta Bersama (pemulihan kesehatan), Cinta Bersatu (tanggap bencana & pandemi), Cinta Bergerak (pengadaan sembako), dan Insan Kreatif (pelatihan, pembinaan, serta modal kerja UMKM).',1,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(7,2,'cinta',NULL,'Bagaimana cara berdonasi untuk Program CINTA?','Anda dapat menyalurkan zakat, infak, atau sedekah melalui tombol Zakat Sekarang di website ini, memilih program yang ingin didukung, lalu menyelesaikan pembayaran melalui kanal resmi LAZ Graha Dhuafa Indonesia.',2,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(8,2,'cinta',NULL,'Siapa saja yang berhak menerima manfaat Program CINTA?','Penerima manfaat adalah masyarakat dhuafa yang termasuk golongan mustahik (fakir, miskin, dan warga terdampak bencana atau kondisi darurat kesehatan) yang telah melalui proses asesmen tim penyaluran LAZ Graha Dhuafa Indonesia.',3,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(9,2,'cinta',NULL,'Bagaimana cara mengajukan bantuan kesehatan, sembako, atau modal usaha Insan Kreatif?','Masyarakat atau kerabat dapat menghubungi layanan resmi LAZ Graha Dhuafa Indonesia dengan melampirkan data diri dan kondisi penerima manfaat agar tim relawan dapat melakukan survei serta verifikasi lapangan.',4,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(10,2,'cinta',NULL,'Apakah donatur mendapatkan laporan penyaluran Program CINTA?','Ya. LAZ Graha Dhuafa Indonesia menyampaikan dokumentasi aksi dan laporan penyaluran secara transparan melalui website resmi, kanal Kabar LAZ, serta laporan berkala kepada para donatur.',5,'2026-11-30 04:39:25','2026-11-30 04:39:25'),(11,3,'senyum',NULL,'Apa itu Program SENYUM LAZ Graha Dhuafa Indonesia?','Program SENYUM (Sedekah Anak Yatim Dhuafa Mandiri) adalah pilar program kepedulian untuk anak-anak yatim dhuafa dan santri tahfidz yang terdiri dari 3 program utama: Senyum Bahagia, Senyum Taqwa, dan Jumat Berbagi.',1,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(12,3,'senyum',NULL,'Apa perbedaan Senyum Bahagia dan Senyum Taqwa?','Senyum Bahagia berfokus memberikan bantuan pendidikan, kesehatan, dan kesejahteraan bagi adik-adik yatim dhuafa secara umum, sedangkan Senyum Taqwa dikhususkan bagi adik-adik santri tahfidz penghafal Al-Qur\'an.',2,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(13,3,'senyum',NULL,'Kegiatan apa saja yang dilakukan dalam Jumat Berbagi?','Jumat Berbagi diisi dengan kegiatan edukatif seperti storytelling, setoran hafalan surat pendek, serta berbagi makanan, bingkisan, dan paket alat tulis (ATK) untuk anak-anak yatim dhuafa dan tahfidz.',3,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(14,3,'senyum',NULL,'Bagaimana cara ikut berdonasi atau menjadi donatur rutin Program SENYUM?','Anda dapat menyalurkan sedekah yatim, infak, atau zakat melalui tombol Zakat Sekarang di website ini maupun melalui kanal donasi resmi LAZ Graha Dhuafa Indonesia.',4,'2026-11-30 04:44:34','2026-11-30 04:44:34'),(15,3,'senyum',NULL,'Apakah bisa ikut serta sebagai relawan dalam kegiatan Jumat Berbagi?','Tentu. Sahabat Baik dapat mendaftar sebagai relawan (Volunteer) melalui portal pendaftaran resmi di website LAZ Graha Dhuafa Indonesia untuk ikut mendampingi adik-adik yatim dan tahfidz.',5,'2026-11-30 04:44:34','2026-11-30 04:44:34');
/*!40000 ALTER TABLE `program_faq` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 14:31:40
