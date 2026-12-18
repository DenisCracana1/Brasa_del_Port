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
INSERT INTO `categories` VALUES (1,'Entrants','Per obrir la gana i compartir.',1,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(2,'Arrossos','Mínim 2 persones. Preu per persona.',2,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(3,'Brasa','Carns i peixos fets a la brasa de carbó d\'alzina.',3,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(4,'Postres','Fetes cada dia a casa.',4,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(5,'Begudes',NULL,5,'2026-12-18 15:41:24','2026-12-18 15:41:24');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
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
INSERT INTO `dishes` VALUES (1,1,'Pa amb tomàquet','Pa de pagès torrat amb tomàquet i oli d\'oliva verge extra.',3.50,'Gluten. Apte per a vegans.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(2,1,'Croquetes de pernil','Sis croquetes casolanes de pernil ibèric.',8.50,'Gluten, lactis, ous.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(3,1,'Amanida de burrata','Burrata, tomàquet de temporada, alfàbrega i pesto.',11.00,'Lactis, fruits secs (pinyons). Vegetariana.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(4,1,'Calamars a la romana','Calamars frescos arrebossats amb allioli suau.',12.50,'Gluten, ous, mol·luscs.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(5,2,'Arròs negre','Arròs amb sípia i la seva tinta, servit amb allioli.',17.00,'Mol·luscs, ous, peix.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(6,2,'Arròs de verdures','Arròs sec amb verdures de temporada a la brasa.',15.00,'Apte per a vegans. Sense gluten.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(7,3,'Entrecot de vedella','300 g de vedella de la comarca amb patates i pebrots.',22.00,'Sense gluten.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(8,3,'Llobarro a la brasa','Llobarro sencer amb verdures i oli de llimona.',19.50,'Peix. Sense gluten.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(9,3,'Botifarra amb mongetes','Botifarra artesana amb mongetes del ganxet.',13.00,'Pot contenir sulfits.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(10,4,'Crema catalana','Crema cremada al moment.',5.50,'Lactis, ous.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(11,4,'Coulant de xocolata','Amb gelat de vainilla.',6.50,'Gluten, lactis, ous, soja.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(12,4,'Fruita de temporada','Fruita fresca tallada.',4.00,'Apte per a vegans. Sense gluten.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(13,5,'Aigua mineral (50 cl)',NULL,2.00,NULL,NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(14,5,'Refresc','Cola, llimona o taronja.',2.80,NULL,NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(15,5,'Copa de vi negre DO Empordà',NULL,3.80,'Conté sulfits.',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_18_164055_add_profile_fields_to_users_table',1),(5,'2026_12_18_164055_create_categories_table',1),(6,'2026_12_18_164056_create_dishes_table',1);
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
INSERT INTO `sessions` VALUES ('7zdJXrDE7jQtqEvlpBhaHRZlAOGBMVxYSSCbBo4l',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWoyQ0phUEpla3hQWnNoNGJ6V0JlaUxpdlhTUXZvaXdrcGNaWjVObCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODEyMy9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797612111),('GMPhzpzHsiwZDfLcQWxQq5UCopjKeauomAP6O1Et',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXBJQ2x6SXhadW5TMTNoMWlmcU80Z1NhTVNBaVZCSUg0Z1gyMWZtaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODEyMyI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797612110),('IM90b7PzZpXZrKSOJcIHHKeSbAnQYNiJHZkZ3ffl',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzlNV3FJeFI4M1RUbW01M05lY3hXYlVlemVqcUIweDZ2QTdidGpETyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODEyMy9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1797612112),('xhTTsWExWf4nMswgJqkERUmwYgTBuV1VRsZ9HNQF',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMlVqbURvOHdRbFhYNTY2azBKSUszZmhxMUtiUzU4MzM1RGVudGdETyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODEyMy9yZXNlcnZlcyI7czo1OiJyb3V0ZSI7czoxMjoicmVzZXJ2YXRpb25zIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797612110),('zwSdgyqi6yzNtOdKkKK62y5KAKvO1om2QeCuIQaS',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.10248','YTozOntzOjY6Il90b2tlbiI7czo0MDoicTJmcmE0QWtGcUVSQTZvWmwxQm9JcERHM1I2akNUQmRxaENWUVJiYyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODEyMy9jYXJ0YSI7czo1OiJyb3V0ZSI7czo0OiJtZW51Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1797612110);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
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
INSERT INTO `users` VALUES (1,'Anna','Admin Prova','admin@labrasa.test','600 000 001','admin','2026-12-18 15:41:24','$2y$12$OOQ55B4ymgabpyU3q9S8g.XKkCmP7bo55eRkIV27yCHDL5sgebcdW',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(2,'Joan','Client Prova','client@labrasa.test','600 000 002','client','2026-12-18 15:41:24','$2y$12$RR2g2th3Mk7Z8PyWpOM8v.sDHlDQsPVYo8Djt4uCsXcs75Ku6dyWK',NULL,'2026-12-18 15:41:24','2026-12-18 15:41:24'),(3,'Jan','Garica Valdés','eduardo.castillo@example.net','601 073 909','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','GaQjwKgw85','2026-12-18 15:41:24','2026-12-18 15:41:24'),(4,'Manuel','Alvarado Navarro','blanca.navarro@example.net','691 937 590','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','uBah1eN1Tb','2026-12-18 15:41:24','2026-12-18 15:41:24'),(5,'Candela','Franco Soria','santacruz.lorena@example.com','629 437 817','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','NVhp8LTmNz','2026-12-18 15:41:24','2026-12-18 15:41:24'),(6,'Arnau','Grijalva Duarte','salvador.aitor@example.org','643 844 019','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','CRXuergoo8','2026-12-18 15:41:24','2026-12-18 15:41:24'),(7,'Rocío','Casas Patiño','hllorente@example.com','698 998 116','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','MlCHxlAjt2','2026-12-18 15:41:24','2026-12-18 15:41:24'),(8,'Encarnación','Pelayo Noriega','lidia.alicea@example.net','673 207 499','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','qFgKzkJqXn','2026-12-18 15:41:24','2026-12-18 15:41:24'),(9,'Mario','Robledo Aguilera','aurora85@example.org','660 355 825','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','QwaxpXCqbu','2026-12-18 15:41:24','2026-12-18 15:41:24'),(10,'Rocío','Marco Vázquez','unai.abreu@example.net','691 927 783','client','2026-12-18 15:41:24','$2y$12$bJOWA5mHOvBy5B6YfUmZ4.8jAOvL/U/GM65XIlmrO2hmI62wdKnUu','C6EznSTicA','2026-12-18 15:41:24','2026-12-18 15:41:24');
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

-- Dump completed on 2026-12-18 17:41:52
