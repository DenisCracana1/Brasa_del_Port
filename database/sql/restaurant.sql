-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: restaurant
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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `position` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Entrants','Per obrir la gana i compartir.',1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,'Arrossos','Mínim 2 persones. Preu per persona.',2,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,'Brasa','Carns i peixos fets a la brasa de carbó d\'alzina.',3,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,'Postres','Fetes cada dia a casa.',4,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(5,'Begudes',NULL,5,'2026-12-18 17:32:31','2026-12-18 17:32:31');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dining_tables`
--

DROP TABLE IF EXISTS `dining_tables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dining_tables` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `location` varchar(50) DEFAULT NULL,
  `min_capacity` tinyint(3) unsigned NOT NULL,
  `max_capacity` tinyint(3) unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dining_tables_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dining_tables`
--

LOCK TABLES `dining_tables` WRITE;
/*!40000 ALTER TABLE `dining_tables` DISABLE KEYS */;
INSERT INTO `dining_tables` VALUES (1,'T01','Sala',1,2,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,'T02','Sala',2,4,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,'T03','Sala',2,4,0,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,'T04','Sala',4,6,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(5,'T05','Terrassa',2,4,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(6,'T06','Terrassa',6,10,1,'2026-12-18 17:32:31','2026-12-18 17:32:31');
/*!40000 ALTER TABLE `dining_tables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dishes`
--

DROP TABLE IF EXISTS `dishes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dishes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `allergens` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dishes_category_id_foreign` (`category_id`),
  CONSTRAINT `dishes_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dishes`
--

LOCK TABLES `dishes` WRITE;
/*!40000 ALTER TABLE `dishes` DISABLE KEYS */;
INSERT INTO `dishes` VALUES (1,1,'Pa amb tomàquet','Pa de pagès torrat amb tomàquet i oli d\'oliva verge extra.',3.50,'Gluten. Apte per a vegans.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,1,'Croquetes de pernil','Sis croquetes casolanes de pernil ibèric.',8.50,'Gluten, lactis, ous.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,1,'Amanida de burrata','Burrata, tomàquet de temporada, alfàbrega i pesto.',11.00,'Lactis, fruits secs (pinyons). Vegetariana.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,1,'Calamars a la romana','Calamars frescos arrebossats amb allioli suau.',12.50,'Gluten, ous, mol·luscs.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(5,2,'Arròs negre','Arròs amb sípia i la seva tinta, servit amb allioli.',17.00,'Mol·luscs, ous, peix.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(6,2,'Arròs de verdures','Arròs sec amb verdures de temporada a la brasa.',15.00,'Apte per a vegans. Sense gluten.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(7,3,'Entrecot de vedella','300 g de vedella de la comarca amb patates i pebrots.',22.00,'Sense gluten.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(8,3,'Llobarro a la brasa','Llobarro sencer amb verdures i oli de llimona.',19.50,'Peix. Sense gluten.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(9,3,'Botifarra amb mongetes','Botifarra artesana amb mongetes del ganxet.',13.00,'Pot contenir sulfits.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(10,4,'Crema catalana','Crema cremada al moment.',5.50,'Lactis, ous.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(11,4,'Coulant de xocolata','Amb gelat de vainilla.',6.50,'Gluten, lactis, ous, soja.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(12,4,'Fruita de temporada','Fruita fresca tallada.',4.00,'Apte per a vegans. Sense gluten.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(13,5,'Aigua mineral (50 cl)',NULL,2.00,NULL,NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(14,5,'Refresc','Cola, llimona o taronja.',2.80,NULL,NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(15,5,'Copa de vi negre DO Empordà',NULL,3.80,'Conté sulfits.',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31');
/*!40000 ALTER TABLE `dishes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_18_164055_add_profile_fields_to_users_table',1),(5,'2026_12_18_164055_create_categories_table',1),(6,'2026_12_18_164056_create_dishes_table',1),(7,'2026_12_18_182959_create_dining_tables_table',1),(8,'2026_12_18_183001_create_shifts_table',1),(9,'2026_12_18_183004_create_reservations_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `locator` varchar(12) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `dining_table_id` bigint(20) unsigned DEFAULT NULL,
  `shift_id` bigint(20) unsigned DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `duration_minutes` smallint(5) unsigned NOT NULL,
  `party_size` smallint(5) unsigned NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_surname` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `table_name` varchar(20) DEFAULT NULL,
  `table_min_capacity` tinyint(3) unsigned DEFAULT NULL,
  `table_max_capacity` tinyint(3) unsigned DEFAULT NULL,
  `shift_name` varchar(50) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'confirmed',
  `source` varchar(20) NOT NULL DEFAULT 'web',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_locator_unique` (`locator`),
  KEY `reservations_user_id_foreign` (`user_id`),
  KEY `reservations_shift_id_foreign` (`shift_id`),
  KEY `reservations_dining_table_id_starts_at_ends_at_index` (`dining_table_id`,`starts_at`,`ends_at`),
  CONSTRAINT `reservations_dining_table_id_foreign` FOREIGN KEY (`dining_table_id`) REFERENCES `dining_tables` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_shift_id_foreign` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,'JOLLT4CU',2,1,2,'2026-12-19 20:30:00','2026-12-19 22:00:00',90,2,'Joan','Client Prova','client@labrasa.test','600 000 002','T01',1,2,'Sopar 1 · 20:30–22:00','confirmed','web','2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,'HMMSJLEA',NULL,2,2,'2026-12-19 20:30:00','2026-12-19 22:00:00',90,4,'Marta','Puig Serra','marta@example.test','611 111 111','T02',2,4,'Sopar 1 · 20:30–22:00','confirmed','web','2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,'KZWW2LHK',NULL,4,1,'2026-12-19 13:00:00','2026-12-19 14:30:00',90,6,'Pau','Vidal Roca','pau@example.test','622 222 222','T04',4,6,'Dinar · 13:00–14:30','confirmed','web','2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,'KOORUMLN',NULL,2,3,'2026-12-19 22:00:00','2026-12-20 00:30:00',150,3,'Laia','Ferrer Mas','laia@example.test','633 333 333','T02',2,4,'Sopar 2 · 22:00–00:30 (+1)','confirmed','web','2026-12-18 17:32:31','2026-12-18 17:32:31'),(5,'H0ILE02Q',2,2,2,'2026-12-11 20:30:00','2026-12-11 22:00:00',90,2,'Joan','Client Prova','client@labrasa.test','600 000 002','T02',2,4,'Sopar 1 · 20:30–22:00','confirmed','web','2026-12-18 17:32:31','2026-12-18 17:32:31');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shifts`
--

DROP TABLE IF EXISTS `shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shifts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `start_time` time NOT NULL,
  `duration_minutes` smallint(5) unsigned NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,'Dinar','13:00:00',90,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,'Sopar 1','20:30:00',90,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,'Sopar 2','22:00:00',150,1,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,'Sopar antic','20:00:00',120,0,'2026-12-18 17:32:31','2026-12-18 17:32:31');
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `surname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Anna','Admin Prova','admin@labrasa.test','600 000 001','admin','2026-12-18 17:32:31','$2y$12$mp94QihkeMzqRIu5m.L1VuMo8wzNR9KTP8UGoLUWmhXuX6PaKK4k2',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(2,'Joan','Client Prova','client@labrasa.test','600 000 002','client','2026-12-18 17:32:31','$2y$12$vL8QNT9BAYhzT/QLD6gbzuj/0kAFka0Yh6nCWL0cShHt4Bg/ro1sa',NULL,'2026-12-18 17:32:31','2026-12-18 17:32:31'),(3,'Nora','Sepúlveda Vaca','pcanales@example.com','667 066 375','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','aLs8l7xxDy','2026-12-18 17:32:31','2026-12-18 17:32:31'),(4,'Ismael','Valdez Ocampo','juan62@example.com','664 284 792','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','WcHsj0D3Qu','2026-12-18 17:32:31','2026-12-18 17:32:31'),(5,'Miguel','Valdivia Toledo','sanchez.mario@example.org','613 477 404','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','3JA45wbd8N','2026-12-18 17:32:31','2026-12-18 17:32:31'),(6,'Carlos','Saldivar Mora','david74@example.com','673 187 578','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','mwrXGppZN5','2026-12-18 17:32:31','2026-12-18 17:32:31'),(7,'Santiago','Alcántar Olivo','mochoa@example.net','623 985 245','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','HoK5UcICeP','2026-12-18 17:32:31','2026-12-18 17:32:31'),(8,'Rubén','Calvo Briones','aina.longoria@example.net','691 424 646','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','OtajA0ghuE','2026-12-18 17:32:31','2026-12-18 17:32:31'),(9,'Valentina','Soliz Bermúdez','galindo.nadia@example.org','687 195 121','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','i7lfIvycrd','2026-12-18 17:32:31','2026-12-18 17:32:31'),(10,'Erik','Amador Escalante','marta.arias@example.com','667 747 003','client','2026-12-18 17:32:31','$2y$12$2s7X5s81tQ2kBv4hdD5UyebSsjHQrIO9JoMXB1OV17h6APnpfIj1O','KbwtmIlp7m','2026-12-18 17:32:31','2026-12-18 17:32:31');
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

-- Dump completed on 2026-12-18 18:32:31
