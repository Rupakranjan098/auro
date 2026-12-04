/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for osx10.20 (arm64)
--
-- Host: localhost    Database: aura_restaurant
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Table structure for table `admin_audit_logs`
--

DROP TABLE IF EXISTS `admin_audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_audit_logs_user_id_foreign` (`user_id`),
  KEY `admin_audit_logs_module_index` (`module`),
  KEY `admin_audit_logs_action_index` (`action`),
  KEY `admin_audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `admin_audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_audit_logs`
--

LOCK TABLES `admin_audit_logs` WRITE;
/*!40000 ALTER TABLE `admin_audit_logs` DISABLE KEYS */;
INSERT INTO `admin_audit_logs` VALUES
(1,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 03:28:41','2026-11-22 03:28:41'),
(2,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 03:28:41','2026-11-22 03:28:41'),
(3,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 03:28:41','2026-11-22 03:28:41'),
(4,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 04:28:53','2026-11-22 04:28:53'),
(5,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 04:28:53','2026-11-22 04:28:53'),
(6,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 04:28:53','2026-11-22 04:28:53'),
(7,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 04:46:48','2026-11-22 04:46:48'),
(8,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 04:46:48','2026-11-22 04:46:48'),
(9,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 04:46:48','2026-11-22 04:46:48'),
(10,1,'Aura General Manager','admin_login','security','{\"user\":\"admin@aurarestaurant.com\"}','127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-11-22 04:47:15','2026-11-22 04:47:15'),
(11,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 05:06:07','2026-11-22 05:06:07'),
(12,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 05:06:07','2026-11-22 05:06:07'),
(13,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 05:06:07','2026-11-22 05:06:07'),
(14,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 05:22:16','2026-11-22 05:22:16'),
(15,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 05:22:16','2026-11-22 05:22:16'),
(16,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 05:22:16','2026-11-22 05:22:16'),
(17,1,'Aura General Manager','admin_logout','security','[]','127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-11-22 05:32:54','2026-11-22 05:32:54'),
(18,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 05:43:19','2026-11-22 05:43:19'),
(19,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 05:43:19','2026-11-22 05:43:19'),
(20,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 05:43:20','2026-11-22 05:43:20'),
(21,1,'Aura General Manager','admin_login','security','{\"user\":\"admin@aurarestaurant.com\"}','127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-11-22 05:47:47','2026-11-22 05:47:47'),
(22,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 05:57:31','2026-11-22 05:57:31'),
(23,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 05:57:31','2026-11-22 05:57:31'),
(24,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 05:57:31','2026-11-22 05:57:31'),
(25,1,'Aura General Manager','updated_reservation_status','reservations','{\"reference\":\"AURA-RES-DEMO01\",\"status\":\"confirmed\"}','127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','2026-11-22 05:58:14','2026-11-22 05:58:14'),
(26,1,'Aura General Manager','updated_payment_gateway','payments','{\"gateway\":\"razorpay\",\"mode\":\"test\",\"is_active\":true,\"has_key_id\":true,\"has_secret\":\"[ENCRYPTED_OR_HIDDEN]\"}','127.0.0.1','Symfony','2026-11-22 06:17:06','2026-11-22 06:17:06'),
(27,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"stripe\"}','127.0.0.1','Symfony','2026-11-22 06:17:06','2026-11-22 06:17:06'),
(28,1,'Aura General Manager','set_default_payment_gateway','payments','{\"gateway\":\"razorpay\"}','127.0.0.1','Symfony','2026-11-22 06:17:06','2026-11-22 06:17:06');
/*!40000 ALTER TABLE `admin_audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES
('aura-restaurant-cache-setting_gemini_api_key','N;',2110707083),
('aura-restaurant-cache-setting_google_analytics_id','s:13:\"G-AURA2026DEV\";',2110703956),
('aura-restaurant-cache-setting_google_review_url','s:72:\"https://search.google.com/local/writereview?placeid=ChIJ-AURA-RESTAURANT\";',2110703956),
('aura-restaurant-cache-setting_google_search_console','s:26:\"gsc-aura-verify-code-token\";',2110703956),
('aura-restaurant-cache-setting_opening_hours','s:34:\"Mon – Sun: 11:30 AM – 11:30 PM\";',2110703956),
('aura-restaurant-cache-setting_restaurant_address','s:45:\"Plot 42, Emerald Promenade, Central Boulevard\";',2110703956),
('aura-restaurant-cache-setting_restaurant_email','s:31:\"reservations@aurarestaurant.com\";',2110703956),
('aura-restaurant-cache-setting_restaurant_name','s:15:\"AURA Restaurant\";',2110703956),
('aura-restaurant-cache-setting_restaurant_phone','s:15:\"+91 98765 43210\";',2110703956),
('aura-restaurant-cache-setting_restaurant_tagline','s:46:\"Opulent Dining & Handcrafted Culinary Artistry\";',2110703975),
('aura-restaurant-cache-setting_restaurant_whatsapp','s:12:\"919876543210\";',2110703956),
('aura-restaurant-cache-setting_seo_keywords','s:130:\"Aura Restaurant, fine dining, luxury restaurant, best food in town, romantic dinner, family dining, tandoori grill, gourmet indian\";',2110703956),
('aura-restaurant-cache-setting_seo_meta_description','s:179:\"Experience unforgettable culinary excellence in our plush emerald velvet ambience. Serving artisanal Indian gourmet, sizzling grills, fragrant biryanis, and handcrafted cocktails.\";',2110703956),
('aura-restaurant-cache-setting_seo_meta_title','s:56:\"AURA Restaurant – Luxury Fine Dining & Gourmet Cuisine\";',2110703956);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Starters & Small Plates','starters','Crisp, fiery and delicate bites prepared fresh to awaken your palate.',NULL,1,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(2,'Clay Oven & Tandoor Grills','tandoor-grills','Signature char-grilled creations roasted in traditional earthen ovens.',NULL,2,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(3,'Chef’s Signature Curries','curries','Simmered slow in copper degs to extract deep velvety textures and royal aromas.',NULL,3,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(4,'Dum Biryanis & Fragrant Rice','biryani-rice','Fragrant aged basmati sealed in clay pots with saffron, mint, and pure ghee.',NULL,4,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(5,'Artisanal Breads','breads','Hand-stretched dough baked fresh inside tandoor ovens.',NULL,5,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(6,'Decadent Desserts','desserts','Sweet finales crafted by our pastry masters.',NULL,6,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(7,'Mocktails & Elixirs','beverages','Handcrafted botanical concoctions and refreshing chilled sodas.',NULL,7,1,'2026-11-22 03:25:05','2026-11-22 03:25:05');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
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
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discounted_price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `dietary_type` enum('veg','non-veg','vegan','egg') NOT NULL DEFAULT 'veg',
  `is_spicy` tinyint(1) NOT NULL DEFAULT 0,
  `is_chef_special` tinyint(1) NOT NULL DEFAULT 0,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menu_items_slug_unique` (`slug`),
  KEY `menu_items_category_id_foreign` (`category_id`),
  CONSTRAINT `menu_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_items`
--

LOCK TABLES `menu_items` WRITE;
/*!40000 ALTER TABLE `menu_items` DISABLE KEYS */;
INSERT INTO `menu_items` VALUES
(1,1,'Truffle Malai Paneer Tikka','truffle-malai-paneer-tikka','Cottage cheese marinated in rich hung curd, white pepper, royal cream, and infused with Italian black truffle oil.',380.00,NULL,'images/dishes/truffle-malai-paneer-tikka.jpg','veg',0,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(2,1,'Galouti Kebab on Ulte Tawe Ka Paratha','galouti-kebab-on-ulte-tawe-ka-paratha','Melt-in-mouth smoked lamb patties infused with 24 Awadhi aromatic spices, served on miniature saffron parathas.',495.00,NULL,'images/dishes/galouti-kebab.jpg','non-veg',0,1,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(3,1,'Crispy Lotus Stem in Sweet Chilli Plum','crispy-lotus-stem-in-sweet-chilli-plum','Wok-tossed crunchy lotus stem tossed in a vibrant sweet plum and scallion glaze.',340.00,NULL,'images/dishes/crispy-lotus-stem.jpg','vegan',1,0,1,3,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(4,1,'Bhatti Da Murgh Tikka','bhatti-da-murgh-tikka','Tender chicken morsels steeped in crushed coriander, dried pomegranate, and charcoal roasted.',440.00,NULL,'images/dishes/bhatti-da-murgh-tikka.jpg','non-veg',1,0,1,4,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(5,2,'Aura Royal Tandoori Platter','aura-royal-tandoori-platter','Chef’s assortment of Zafrani Murgh, Lamb Seekh, Amritsari Fish Tikka, and Paneer Angara with mint dip.',890.00,790.00,'images/dishes/aura-royal-tandoori-platter.jpg','non-veg',1,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(6,2,'Tandoori Smoked Stuffed Mushrooms','tandoori-smoked-stuffed-mushrooms','Button mushrooms filled with herb cheddar, bell peppers, and coated with spiced tandoori marinade.',360.00,NULL,'images/dishes/tandoori-stuffed-mushrooms.jpg','veg',0,0,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(7,2,'Kasundi Mustard Charred Prawns','kasundi-mustard-charred-prawns','Jumbo bay prawns marinated in artisanal Bengali Kasundi mustard and yellow chilli.',620.00,NULL,'images/dishes/kasundi-charred-prawns.jpg','non-veg',1,1,1,3,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(8,3,'Aura Signature Dal Makhani','aura-signature-dal-makhani','Black lentils slow cooked overnight over charcoal embers, finished with butter and clotted cream.',390.00,NULL,'images/dishes/dal-makhani.jpg','veg',0,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(9,3,'Old Delhi Butter Chicken (1950s Recipe)','old-delhi-butter-chicken-1950s-recipe','Tandoor-pulled chicken braised in a silky reduction of ripe tomatoes, Kashmiri chillies, and fresh fenugreek leaves.',520.00,NULL,'images/dishes/butter-chicken.jpg','non-veg',0,1,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(10,3,'Raan Rogan Josh (Kashmiri Slow Braise)','raan-rogan-josh-kashmiri-slow-braise','Tender lamb shank stewed in ratanjot infused Kashmiri chilli gravy with mace and dry ginger.',640.00,NULL,'images/dishes/rogan-josh.jpg','non-veg',1,1,1,3,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(11,3,'Paneer Lababdar Makhana','paneer-lababdar-makhana','Soft paneer cubes simmered in a spiced tomato-cashew satin gravy with popped lotus seeds.',430.00,NULL,'images/dishes/paneer-lababdar.jpg','veg',0,0,1,4,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(12,4,'Lucknowi Gosht Dum Biryani','lucknowi-gosht-dum-biryani','Prime cut mutton steeped in saffron milk, cooked in purdah with long-grain basmati and rose water.',580.00,NULL,'images/dishes/lucknowi-biryani.jpg','non-veg',0,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(13,4,'Subz-E-Nawabi Dum Biryani','subz-e-nawabi-dum-biryani','Garden fresh vegetables, baby corn, and paneer layered with fragrant saffron rice and caramelized onions.',420.00,NULL,'images/dishes/veg-dum-biryani.jpg','veg',0,0,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(14,5,'Garlic & Herb Butter Naan','garlic-herb-butter-naan','Refined flour bread topped with minced roasted garlic and fresh coriander butter.',95.00,NULL,'images/dishes/garlic-naan.jpg','veg',0,0,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(15,5,'Chur-Chur Truffle Paratha','chur-chur-truffle-paratha','Multi-layered flaky crushed paratha laced with butter and roasted cumin.',130.00,NULL,'images/dishes/chur-chur-kulcha.jpg','veg',0,1,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(16,6,'Gulab Jamun Flambé with Rabdi Parfait','gulab-jamun-flambe-with-rabdi-parfait','Gold-leaf adorned warm gulab jamun flambéed with orange zest liqueur, resting on chilled saffron rabdi.',280.00,NULL,'images/dishes/shahi-tukda.jpg','veg',0,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(17,6,'Baked Rasmalai Tres Leches','baked-rasmalai-tres-leches','Sponge soaked in three fragrant saffron-cardamom milks, topped with slivered pistachios.',310.00,NULL,'images/dishes/saffron-phirni.jpg','veg',0,1,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(18,7,'Aura Emerald Velvet Cooler','aura-emerald-velvet-cooler','Kiwi purée, crushed fresh mint, cucumber ribbons, elderflower tonic, and sparkling lime soda.',240.00,NULL,'images/dishes/emerald-mocktail.jpg','veg',0,1,1,1,'2026-11-22 03:25:05','2026-11-22 05:02:46'),
(19,7,'Royal Saffron Rose Shikanji','royal-saffron-rose-shikanji','Crushed rock salt, fresh lemon juice, Kashmiri rose water, and strands of pure saffron.',210.00,NULL,'images/dishes/saffron-thandai.jpg','veg',0,0,1,2,'2026-11-22 03:25:05','2026-11-22 05:02:46');
/*!40000 ALTER TABLE `menu_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_22_000001_add_fields_to_users_table',1),
(5,'2026_11_22_000002_create_settings_table',1),
(6,'2026_11_22_000003_create_categories_table',1),
(7,'2026_11_22_000004_create_menu_items_table',1),
(8,'2026_11_22_000005_create_reservations_table',1),
(9,'2026_11_22_000006_create_orders_table',1),
(10,'2026_11_22_000007_create_order_items_table',1),
(11,'2026_11_22_000008_create_payment_tables',1),
(12,'2026_11_22_000009_create_qr_and_reviews_tables',1),
(13,'2026_11_22_000010_create_admin_audit_logs_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `menu_item_id` bigint(20) unsigned DEFAULT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_menu_item_id_foreign` (`menu_item_id`),
  CONSTRAINT `order_items_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `order_type` enum('dine-in','takeaway','delivery') NOT NULL DEFAULT 'dine-in',
  `table_number` varchar(255) DEFAULT NULL,
  `delivery_address` text DEFAULT NULL,
  `delivery_city` varchar(255) DEFAULT NULL,
  `delivery_pincode` varchar(255) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `order_status` enum('received','preparing','ready','delivered','cancelled') NOT NULL DEFAULT 'received',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'TEST-ORD-999',NULL,'Test Diner',NULL,'9876543210','dine-in',NULL,NULL,NULL,NULL,500.00,25.00,0.00,0.00,525.00,'paid','RAZORPAY (TEST MODE)','received',NULL,'2026-11-22 03:28:49','2026-11-22 03:28:49');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `payment_gateways`
--

DROP TABLE IF EXISTS `payment_gateways`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_gateways` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `key_id` varchar(255) DEFAULT NULL,
  `encrypted_secret_key` text DEFAULT NULL,
  `encrypted_webhook_secret` text DEFAULT NULL,
  `mode` enum('test','live') NOT NULL DEFAULT 'test',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `extra_config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_config`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_gateways_provider_index` (`provider`),
  KEY `payment_gateways_is_active_index` (`is_active`),
  KEY `payment_gateways_is_default_index` (`is_default`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_gateways`
--

LOCK TABLES `payment_gateways` WRITE;
/*!40000 ALTER TABLE `payment_gateways` DISABLE KEYS */;
INSERT INTO `payment_gateways` VALUES
(1,'Razorpay Custom Secure','razorpay','rzp_test_NEW_KEY_123','eyJpdiI6IlI5NmpsaUhjaHBrYUVrS1BnWDJhNWc9PSIsInZhbHVlIjoiUURvS1N0Z3JKN0lFdnVaVUZtODZDTzMxUEYva3pBNFFPWjJ3ZUpRankrTT0iLCJtYWMiOiI5MTVhZDYwY2IyNGM3MWU2ZWM0NGU5YWIyMjAzOWJhODRlMDk1Y2Q1MDgyNzk2M2VkZGFhMWE2NDdkMTAyZDA4IiwidGFnIjoiIn0=','eyJpdiI6InAyUVN6SzdTRGJBanVBaU1MWnZLZUE9PSIsInZhbHVlIjoiU3FXU2srejdHR203MFlVODJ3ZE1kQkVLR21YTTZ0cDdHVHZPb1lONzlvZz0iLCJtYWMiOiJjYzAxZDZlMDUwZGNlZDMzY2UwYmFmOTY5MWE4NzllYzU4NWM1MThmZjc2MzA1Yzg5OTE1YWY2YzVhNDdjNmU5IiwidGFnIjoiIn0=','test',1,1,NULL,'2026-11-22 03:25:05','2026-11-22 06:17:06'),
(2,'Stripe (International Cards & Wallets)','stripe','pk_test_AURA99STRIPEDEMOKEY','eyJpdiI6IllYbFUrNGl0a2kvN1pjVk8wZ2NNREE9PSIsInZhbHVlIjoidnpQd1BEUFQ1UGdYU1ppSjM1aDJDeWpwSkIxWUJqWWNMNzZiMVhTMmowRT0iLCJtYWMiOiIxYTU5YjY0ODUxOWU2N2I3MmNhYWZmODQwODk1N2NmNWU0NzMzZWQzNTE0ZTc3ODQ3NDBhYjgzMmRiZmJiOWYyIiwidGFnIjoiIn0=',NULL,'test',1,0,NULL,'2026-11-22 03:25:05','2026-11-22 06:17:06'),
(3,'Cashfree (UPI, Cards & NetBanking)','cashfree','CF_APP_ID_AURA99TEST','eyJpdiI6IjNCM3RWQm9YTUZ0a0Vxblp6QzBTNXc9PSIsInZhbHVlIjoiVXFqQUlsMDhjVTAwUmd2SGdGWnhVaUF4K3lUcjlqWVd1cDRCbXI1a2RuWT0iLCJtYWMiOiI3MjUwNzU1MTNhMTA3OWUwZmVmYzViZjc5YzE2YzBjMDI4OGI2NGQxZWVlMTM3ZmQ5MmIxYzYxMmU5NTUxZTAwIiwidGFnIjoiIn0=',NULL,'test',0,0,NULL,'2026-11-22 03:25:05','2026-11-22 06:17:06');
/*!40000 ALTER TABLE `payment_gateways` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_webhooks`
--

DROP TABLE IF EXISTS `payment_webhooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_webhooks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `gateway` varchar(255) NOT NULL,
  `event_id` varchar(255) DEFAULT NULL,
  `event_type` varchar(255) DEFAULT NULL,
  `payload` longtext DEFAULT NULL,
  `processing_status` enum('received','processed','ignored','failed') NOT NULL DEFAULT 'received',
  `processed_at` timestamp NULL DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_webhooks_gateway_index` (`gateway`),
  KEY `payment_webhooks_event_id_index` (`event_id`),
  KEY `payment_webhooks_processing_status_index` (`processing_status`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_webhooks`
--

LOCK TABLES `payment_webhooks` WRITE;
/*!40000 ALTER TABLE `payment_webhooks` DISABLE KEYS */;
INSERT INTO `payment_webhooks` VALUES
(1,'razorpay','evt_test_unique_1795337929','payment.captured','{\"event_id\":\"evt_test_unique_1795337929\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 03:28:49',NULL,'2026-11-22 03:28:49','2026-11-22 03:28:49'),
(2,'razorpay','evt_test_unique_1795341542','payment.captured','{\"event_id\":\"evt_test_unique_1795341542\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 04:29:02',NULL,'2026-11-22 04:29:02','2026-11-22 04:29:02'),
(3,'razorpay','evt_test_unique_1795342616','payment.captured','{\"event_id\":\"evt_test_unique_1795342616\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 04:46:56',NULL,'2026-11-22 04:46:56','2026-11-22 04:46:56'),
(4,'razorpay','evt_test_unique_1795343775','payment.captured','{\"event_id\":\"evt_test_unique_1795343775\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 05:06:15',NULL,'2026-11-22 05:06:15','2026-11-22 05:06:15'),
(5,'razorpay','evt_test_unique_1795344744','payment.captured','{\"event_id\":\"evt_test_unique_1795344744\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 05:22:24',NULL,'2026-11-22 05:22:24','2026-11-22 05:22:24'),
(6,'razorpay','evt_test_unique_1795346008','payment.captured','{\"event_id\":\"evt_test_unique_1795346008\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 05:43:28',NULL,'2026-11-22 05:43:28','2026-11-22 05:43:28'),
(7,'razorpay','evt_test_unique_1795346859','payment.captured','{\"event_id\":\"evt_test_unique_1795346859\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 05:57:39',NULL,'2026-11-22 05:57:39','2026-11-22 05:57:39'),
(8,'razorpay','evt_test_unique_1795348034','payment.captured','{\"event_id\":\"evt_test_unique_1795348034\",\"event\":\"payment.captured\",\"amount\":50000}','processed','2026-11-22 06:17:14',NULL,'2026-11-22 06:17:14','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `payment_webhooks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `order_id` bigint(20) unsigned DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `gateway` varchar(255) NOT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'INR',
  `status` enum('pending','processing','successful','failed','refunded') NOT NULL DEFAULT 'pending',
  `gateway_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gateway_response`)),
  `paid_at` timestamp NULL DEFAULT NULL,
  `refund_amount` decimal(10,2) DEFAULT NULL,
  `refund_reason` text DEFAULT NULL,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_order_id_index` (`order_id`),
  KEY `payments_transaction_id_index` (`transaction_id`),
  KEY `payments_status_index` (`status`),
  KEY `payments_gateway_index` (`gateway`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES
(1,NULL,1,'TXN_TEST_1795337929','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T08:58:49.643132Z\",\"test_reference\":\"TEST_SIM_7FC363AAB855\"}','2026-11-22 03:28:49',NULL,NULL,NULL,'2026-11-22 03:28:49','2026-11-22 03:28:49'),
(2,NULL,1,'TXN_TEST_1795341542','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T09:59:02.226551Z\",\"test_reference\":\"TEST_SIM_3E2BD49CB81D\"}','2026-11-22 04:29:02',NULL,NULL,NULL,'2026-11-22 04:29:02','2026-11-22 04:29:02'),
(3,NULL,1,'TXN_TEST_1795342616','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T10:16:56.437434Z\",\"test_reference\":\"TEST_SIM_9E7A81556AAA\"}','2026-11-22 04:46:56',NULL,NULL,NULL,'2026-11-22 04:46:56','2026-11-22 04:46:56'),
(4,NULL,1,'TXN_TEST_1795343776','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T10:36:16.072802Z\",\"test_reference\":\"TEST_SIM_A33279FF0CF1\"}','2026-11-22 05:06:16',NULL,NULL,NULL,'2026-11-22 05:06:16','2026-11-22 05:06:16'),
(5,NULL,1,'TXN_TEST_1795344744','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T10:52:24.309594Z\",\"test_reference\":\"TEST_SIM_40D645ADC048\"}','2026-11-22 05:22:24',NULL,NULL,NULL,'2026-11-22 05:22:24','2026-11-22 05:22:24'),
(6,NULL,1,'TXN_TEST_1795346008','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T11:13:28.223532Z\",\"test_reference\":\"TEST_SIM_5EDDABB6FCE6\"}','2026-11-22 05:43:28',NULL,NULL,NULL,'2026-11-22 05:43:28','2026-11-22 05:43:28'),
(7,NULL,1,'TXN_TEST_1795346859','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T11:27:39.868121Z\",\"test_reference\":\"TEST_SIM_B7B2F2F69F2E\"}','2026-11-22 05:57:39',NULL,NULL,NULL,'2026-11-22 05:57:39','2026-11-22 05:57:39'),
(8,NULL,1,'TXN_TEST_1795348034','razorpay','Test Simulation UPI',525.00,'INR','successful','{\"simulated_test_mode\":true,\"verified_at\":\"2026-11-22T11:47:14.322260Z\",\"test_reference\":\"TEST_SIM_D4D2781FEB8B\"}','2026-11-22 06:17:14',NULL,NULL,NULL,'2026-11-22 06:17:14','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qr_codes`
--

DROP TABLE IF EXISTS `qr_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `qr_codes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('general','table','bill') NOT NULL DEFAULT 'table',
  `table_number` varchar(255) DEFAULT NULL,
  `target_url` varchar(255) NOT NULL,
  `scan_count` int(10) unsigned NOT NULL DEFAULT 0,
  `review_count` int(10) unsigned NOT NULL DEFAULT 0,
  `google_clicks` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `qr_codes_code_unique` (`code`),
  KEY `qr_codes_code_index` (`code`),
  KEY `qr_codes_table_number_index` (`table_number`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qr_codes`
--

LOCK TABLES `qr_codes` WRITE;
/*!40000 ALTER TABLE `qr_codes` DISABLE KEYS */;
INSERT INTO `qr_codes` VALUES
(1,'AURA-GEN-REVIEW','Main Restaurant Standee QR','general',NULL,'http://localhost:8000/review/AURA-GEN-REVIEW',142,88,64,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(2,'AURA-T01','Table 1 Velvet Booth','table','1','http://localhost:8000/review/AURA-T01',37,27,12,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(3,'AURA-T02','Table 2 Velvet Booth','table','2','http://localhost:8000/review/AURA-T02',28,29,20,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(4,'AURA-T03','Table 3 Velvet Booth','table','3','http://localhost:8000/review/AURA-T03',27,16,17,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(5,'AURA-T04','Table 4 Velvet Booth','table','4','http://localhost:8000/review/AURA-T04',51,24,8,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(6,'AURA-T05','Table 5 Velvet Booth','table','5','http://localhost:8000/review/AURA-T05',33,16,16,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(7,'TEST-T99','Table 99 Test Standee','table',NULL,'http://localhost:8000/review/TEST-T99',8,8,0,1,'2026-11-22 03:28:49','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `qr_codes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `qr_scans`
--

DROP TABLE IF EXISTS `qr_scans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `qr_scans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `qr_code_id` bigint(20) unsigned NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `scanned_at` timestamp NOT NULL,
  `converted_to_review` tinyint(1) NOT NULL DEFAULT 0,
  `clicked_google_review` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `qr_scans_qr_code_id_index` (`qr_code_id`),
  KEY `qr_scans_scanned_at_index` (`scanned_at`),
  CONSTRAINT `qr_scans_qr_code_id_foreign` FOREIGN KEY (`qr_code_id`) REFERENCES `qr_codes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `qr_scans`
--

LOCK TABLES `qr_scans` WRITE;
/*!40000 ALTER TABLE `qr_scans` DISABLE KEYS */;
INSERT INTO `qr_scans` VALUES
(1,7,'127.0.0.1','Symfony','2026-11-22 03:28:49',1,0,'2026-11-22 03:28:49','2026-11-22 03:28:49'),
(2,7,'127.0.0.1','Symfony','2026-11-22 04:29:02',1,0,'2026-11-22 04:29:02','2026-11-22 04:29:02'),
(3,7,'127.0.0.1','Symfony','2026-11-22 04:46:56',1,0,'2026-11-22 04:46:56','2026-11-22 04:46:56'),
(4,7,'127.0.0.1','Symfony','2026-11-22 05:06:15',1,0,'2026-11-22 05:06:15','2026-11-22 05:06:15'),
(5,7,'127.0.0.1','Symfony','2026-11-22 05:22:24',1,0,'2026-11-22 05:22:24','2026-11-22 05:22:24'),
(6,7,'127.0.0.1','Symfony','2026-11-22 05:43:28',1,0,'2026-11-22 05:43:28','2026-11-22 05:43:28'),
(7,7,'127.0.0.1','Symfony','2026-11-22 05:57:39',1,0,'2026-11-22 05:57:39','2026-11-22 05:57:39'),
(8,7,'127.0.0.1','Symfony','2026-11-22 06:17:14',1,0,'2026-11-22 06:17:14','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `qr_scans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_reference` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `guest_count` int(10) unsigned NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `table_preference` varchar(255) NOT NULL DEFAULT 'Velvet Booth',
  `special_requests` text DEFAULT NULL,
  `status` enum('pending','confirmed','seated','completed','cancelled') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_booking_reference_unique` (`booking_reference`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(1,'AURA-RES-DEMO01','Ananya Deshmukh','ananya@example.com','+91 98330 12345',4,'2026-11-23','19:30:00','Velvet Booth by the Window','Family birthday celebration, would love a quiet corner.','confirmed','Decorate table with fresh carnations. Noted anniversary complimentary dessert.','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(2,'AURA-RES-98EAD1','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 03:28:49','2026-11-22 03:28:49'),
(3,'AURA-RES-629611','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 04:29:02','2026-11-22 04:29:02'),
(4,'AURA-RES-85BC8A','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 04:46:56','2026-11-22 04:46:56'),
(5,'AURA-RES-002DBA','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 05:06:16','2026-11-22 05:06:16'),
(6,'AURA-RES-83C77B','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 05:22:24','2026-11-22 05:22:24'),
(7,'AURA-RES-828CC7','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 05:43:28','2026-11-22 05:43:28'),
(8,'AURA-RES-BC5020','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 05:57:39','2026-11-22 05:57:39'),
(9,'AURA-RES-2409D7','Royal Guest','guest@aurarestaurant.com','+919876543210',4,'2026-11-23','19:30:00','Emerald Velvet Booth',NULL,'pending',NULL,'2026-11-22 06:17:14','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `qr_code_id` bigint(20) unsigned DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `topics` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`topics`)),
  `suggested_review` text DEFAULT NULL,
  `final_review` text DEFAULT NULL,
  `language` varchar(20) NOT NULL DEFAULT 'en',
  `clicked_google_review` tinyint(1) NOT NULL DEFAULT 0,
  `is_approved` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_qr_code_id_foreign` (`qr_code_id`),
  KEY `reviews_rating_index` (`rating`),
  KEY `reviews_is_featured_index` (`is_featured`),
  KEY `reviews_clicked_google_review_index` (`clicked_google_review`),
  CONSTRAINT `reviews_qr_code_id_foreign` FOREIGN KEY (`qr_code_id`) REFERENCES `qr_codes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES
(1,1,'Vikramaditya Roy','+91 98201 11223',5,'[\"Restaurant Ambience\",\"Food Quality\",\"Overall Experience\"]','Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding food made our visit truly unforgettable.','Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding food made our visit truly unforgettable. The Truffle Paneer and Old Delhi Butter Chicken are absolute masterpieces. Highly recommended!','en',1,1,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(2,1,'Pooja Agarwal','+91 97112 33445',5,'[\"Taste & Flavour\",\"Service Quality\"]','AURA Restaurant ka experience ekdum next level tha! Interior aur ambience bohot aesthetic hai.','AURA Restaurant ka experience ekdum next level tha! Interior aur ambience bohot aesthetic hai. Food quality aur taste 10/10 tha, especially Dal Makhani and Chur Chur Paratha. Staff was also very courteous and polite!','hinglish',1,1,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(3,1,'Rajesh Sharma','+91 94150 99887',5,'[\"Cleanliness\",\"Staff Behaviour\",\"Taste & Flavour\"]','AURA Restaurant में खाना और अनुभव वाकई लाजवाब था! यहाँ का माहौल बहुत शांत और सुंदर है।','AURA Restaurant में खाना और अनुभव वाकई लाजवाब था! यहाँ का माहौल बहुत शांत और सुंदर है, और स्टाफ का व्यवहार भी बेहद विनम्र था। खासकर मुर्ग टिक्का और दम बिरयानी ने हमारा दिल जीत लिया। फैमिली के साथ आने के लिए बेहतरीन जगह!','hi',1,1,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(4,1,'Meera Nair','+91 98450 44556',5,'[\"Restaurant Ambience\",\"Service Quality\"]','A true culinary gem! From the elegant interior decor to the delectable gourmet dishes, AURA Restaurant sets a whole new benchmark.','A true culinary gem! From the elegant green velvet decor to the delectable gourmet dishes, AURA Restaurant sets a whole new benchmark in fine dining. Celebrated our anniversary here and the staff made it feel extra special.','en',1,1,1,'2026-11-22 03:25:05','2026-11-22 03:25:05'),
(5,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 03:28:49','2026-11-22 03:28:49'),
(6,NULL,'Guest Diner',NULL,5,'[\"Food Quality\",\"Taste & Flavour\",\"Service Quality\"]',NULL,'Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding Food Quality, Taste & Flavour, Service Quality made our visit truly unforgettable. Everything was served fresh and flavorful. Highly recommended!','en',0,1,1,'2026-11-22 03:43:58','2026-11-22 03:43:58'),
(7,NULL,'Guest Diner',NULL,5,'[\"Food Quality\",\"Taste & Flavour\",\"Service Quality\"]',NULL,'Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding Food Quality, Taste & Flavour, Service Quality made our visit truly unforgettable. Everything was served fresh and flavorful. Highly recommended!','en',0,1,1,'2026-11-22 03:44:04','2026-11-22 03:44:04'),
(8,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 04:29:02','2026-11-22 04:29:02'),
(9,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 04:46:56','2026-11-22 04:46:56'),
(10,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 05:06:15','2026-11-22 05:06:15'),
(11,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 05:22:24','2026-11-22 05:22:24'),
(12,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 05:43:28','2026-11-22 05:43:28'),
(13,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 05:57:39','2026-11-22 05:57:39'),
(14,7,'Royal Maharani','9812345678',5,'[\"Restaurant Ambience\",\"Food Quality\"]',NULL,'Outstanding emerald decor and delicious kebabs!','en',0,1,1,'2026-11-22 06:17:14','2026-11-22 06:17:14');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
INSERT INTO `sessions` VALUES
('1lH8bdTscUdupxDFTqT5kwXLCH53rF9tHXMyPZnK',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJWV1lWdERzODJEUTByRkpBNVRkbmhkTDlkWE5zR2xHUE8ySk5ycUZ2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795343956),
('6nICXiFlErskdGQB56yboCrHaHMMMojHe6zqTYGw',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJGWW5ZNWxOaThwSHdIZ0lsTXRKWkZmbG5QQ0JEcnVUYjZNcjJ3T2pSIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346900),
('FLyJujDKakhg42XSrvaIo0FVtQmY1WPuUFp3y02k',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJidVlUaTBzckRzejN0b3ZSVkt2SzBxbUQwZEVCcW5vVkdDNHR4WVU1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346037),
('FQm04TKRmUTsFsozoHaZ1zVU4ZwRkqBnjR7zRDFW',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJWMUM4MElCNW96SUgzTHd4MUZXWWVCZnhhT0twRjVvUU9pbzFGRlNHIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346975),
('HcTH4U0oucm7MXXCc0mifzZmaj5s0YELD5lHGp9e',1,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJlWW5oOG9vMHI0dGJyY3NZWGRRdG1BbzZ2ZUFDZURUeExlY3dEMGRkIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImhvbWUifSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiMTZkM2YwNDY4MThjNjRhYTU3NjlmNjI3OTZiZWRhYTE2MzlkYTBlNTU1ODMzYjM2YzEwMmQ0MmMwMDcwYmVhZiJ9',1795347809),
('lxnOEJ2LlAjjkgIVLaN5u9m00expq95N1msT9U7K',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJhdnlaaHZ6NE83SUZ5YzUxS1lyclhhS0x2VlhTT2pXcERLeE91TWlpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795342590),
('nDMdSt433em0i7sH6GQ2vn3uQdn82pZOsHvFzCzz',NULL,'::1','curl/8.7.1','eyJfdG9rZW4iOiJXRUM0M3hsN0N0WjFYVk1QUFNZT3BVaDZwejBqM3B6NG1TZExWWWk5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvQVVSQSUyMFJFU1RBVVJBTlRcL3B1YmxpY1wvYWRtaW5cL2xvZ2luIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795342598),
('pGAEQFUQKIVdObZ64m25PpacEhwLBPEnwVJjn5Hk',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJiR2lWenFGeUV5NGphQlU0WUdlelFwNE1JNFJ1NFFjRVN4U2JSMENxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346037),
('pJv9m7qcIocJPlsrZNVc3eWXWxyp42aNHbsNLSTM',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJkUUp0T2k2cElUM015d3ljT3A0MDhqVmpkWVhwMU14S3c2eWVLd2UyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346502),
('SEYG8Iu9GFyFVhlyGoi79fdPm8ptiNBhQ6prZAwI',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJaNHdmVmM2ZmJBVlhnMVdOT3ZGbmw4TUJlcGFMeHhoYTA0M2xZekNiIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9zZXR0aW5nc1wvcGF5bWVudC1nYXRld2F5cyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9zZXR0aW5nc1wvcGF5bWVudC1nYXRld2F5cyIsInJvdXRlIjoiYWRtaW4uc2V0dGluZ3MucGF5bWVudC1nYXRld2F5cyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795346900),
('SRIX59USyGS3jSqJZDOPTFsEtVFH1s3hbfGjSOOn',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiI5Tlp0UGVsWmxQazBPQ05Wc0dDWk1BWTVMaGk2VjR2TWFZUnhFYkxuIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346900),
('TMdlK1sA4KTeWOmyBSg91HiHAC9SOnWVPsssXowR',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJreGVLUVlQM0IxeGVYRzdyWmRES1JaaVBLSnlXb2RCOU51NVZZbTN4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795348047),
('VdmRveJkXoWyEYZCenPrcImUmRMqZmKFQDCEJKUq',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiIyWW1FZlMwZWpnTnVIV1VJbGY2WTMxZlIxRnlMSW5RWklleXdZOVZkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795346037),
('WBC7nB8EcBZ2AMUtPQRSV1av5MKRrEyNPLNGNozV',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiIwWVZ6TUZZMERJVHgyanFLUWxIVnZzNDM4WmlSakVOVDQ4bmpPR29KIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795344766),
('wO8HDvvpHedoI8cUxrE3TMf0g3lQ9iNDpDspUXFf',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJtbG9idjgzSG1kcW1jQmZGeFc3T1B6NWlNZ0t4V3JldTZ0WGJzd1I0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9tZW51Iiwicm91dGUiOiJtZW51In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795348048),
('z43S6WLMAfhCZaBd2YLQN71jfPimg3WiquJPxtU8',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJXM1FQRWZmQ3dCTjZKU0NtZHBYWlFscGoxOVBMTDZxNzVMMExZeU1qIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795341555),
('znngpH6wk4IsVeHSk8jeghfPGz8EdrXfaDhQqLvk',NULL,'127.0.0.1','curl/8.7.1','eyJfdG9rZW4iOiJKczFDWmd2YkNDUVlCbWhiUHhQYTNMTWFuS3lWNmIybmMwWGM4Vk1BIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795342590);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'restaurant_name','AURA Restaurant','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(2,'restaurant_tagline','Opulent Dining & Handcrafted Culinary Artistry','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(3,'restaurant_phone','+91 98765 43210','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(4,'restaurant_whatsapp','919876543210','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(5,'restaurant_email','reservations@aurarestaurant.com','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(6,'restaurant_address','Plot 42, Emerald Promenade, Central Boulevard','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(7,'opening_hours','Mon – Sun: 11:30 AM – 11:30 PM','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(8,'google_review_url','https://search.google.com/local/writereview?placeid=ChIJ-AURA-RESTAURANT','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(9,'google_analytics_id','G-AURA2026DEV','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(10,'google_search_console','gsc-aura-verify-code-token','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(11,'seo_meta_title','AURA Restaurant – Luxury Fine Dining & Gourmet Cuisine','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(12,'seo_meta_description','Experience unforgettable culinary excellence in our plush emerald velvet ambience. Serving artisanal Indian gourmet, sizzling grills, fragrant biryanis, and handcrafted cocktails.','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(13,'seo_keywords','Aura Restaurant, fine dining, luxury restaurant, best food in town, romantic dinner, family dining, tandoori grill, gourmet indian','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(14,'currency_symbol','₹','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(15,'currency_code','INR','general','2026-11-22 03:25:05','2026-11-22 03:25:05'),
(16,'tax_rate_percentage','5','general','2026-11-22 03:25:05','2026-11-22 03:25:05');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'customer',
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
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
INSERT INTO `users` VALUES
(1,'Aura General Manager','admin@aurarestaurant.com','admin','+91 98765 43210',NULL,'$2y$12$bl1dqYDSaVyupVNf5wmr7uXIcpzLP9/RoXYiKmJM.s4vNsZS4NJwy','qcbvPbWbcTu3QuILAHMbXOLmZBo1NbT9nn0BHKwM9bYELOAHUmjw9K03uF9V','2026-11-22 03:25:05','2026-11-22 03:25:05');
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

-- Dump completed on 2026-11-22 17:17:40
