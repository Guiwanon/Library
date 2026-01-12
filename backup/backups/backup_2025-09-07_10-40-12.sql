-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: library_system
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
-- Current Database: `library_system`
--

/*!40000 DROP DATABASE IF EXISTS `library_system`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `library_system` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `library_system`;

--
-- Table structure for table `admin_password`
--

DROP TABLE IF EXISTS `admin_password`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_password` (
  `admin_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(1233) NOT NULL,
  `email` varchar(1233) NOT NULL,
  `username` varchar(1233) NOT NULL,
  `password` varchar(1233) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_password`
--

LOCK TABLES `admin_password` WRITE;
/*!40000 ALTER TABLE `admin_password` DISABLE KEYS */;
INSERT INTO `admin_password` VALUES (1,'Christian Guiwanon','christianguiwanon2@gmail.com','developer','scclibrary');
/*!40000 ALTER TABLE `admin_password` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `book_condition`
--

DROP TABLE IF EXISTS `book_condition`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `book_condition` (
  `condition_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `book_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `borrow_id` bigint(20) NOT NULL,
  `book_quantity` bigint(20) NOT NULL,
  `partial_quantity` bigint(20) NOT NULL,
  `book_condition` varchar(1233) NOT NULL,
  `remarks` varchar(123) NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`condition_id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_condition`
--

LOCK TABLES `book_condition` WRITE;
/*!40000 ALTER TABLE `book_condition` DISABLE KEYS */;
INSERT INTO `book_condition` VALUES (95,74,0,0,23,0,'unarchived','Marked as archived by admin','2025-09-01 13:40:33'),(96,75,0,0,223,0,'unarchived','Marked as archived by admin','2025-09-01 13:41:08'),(97,76,0,0,34,0,'unarchived','Marked as archived by admin','2025-09-01 13:48:57'),(98,77,0,0,23,0,'unarchived','Marked as archived by admin','2025-09-01 13:43:59'),(99,78,0,0,23,0,'unarchived','Marked as archived by admin','2025-09-01 13:49:00');
/*!40000 ALTER TABLE `book_condition` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `books` (
  `book_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `title` varchar(123) NOT NULL,
  `isbn` varchar(123) NOT NULL,
  `issn` varchar(123) NOT NULL,
  `classification_number` varchar(123) NOT NULL,
  `item_number` varchar(123) NOT NULL,
  `ddc_number` varchar(123) NOT NULL,
  `relator_term` varchar(123) NOT NULL,
  `corporate_name` varchar(123) NOT NULL,
  `edition` varchar(123) NOT NULL,
  `place_of_production` varchar(123) NOT NULL,
  `name_of_producer` varchar(123) NOT NULL,
  `date_of_production` varchar(123) NOT NULL,
  `copyright_notice` varchar(123) NOT NULL,
  `extent` varchar(123) NOT NULL,
  `dimensions` varchar(123) NOT NULL,
  `content_type_term` varchar(123) NOT NULL,
  `media_type_term` varchar(123) NOT NULL,
  `carrier_type_term` varchar(123) NOT NULL,
  `series_statement` varchar(123) NOT NULL,
  `personal_term` varchar(123) NOT NULL,
  `topical_term` varchar(123) NOT NULL,
  `uniform_title` varchar(123) NOT NULL,
  `status` varchar(123) NOT NULL,
  `date_added` datetime NOT NULL,
  `book_image` varchar(123) NOT NULL,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (76,'Database Systems Concepts','978-3456789012','3456-7890','QA76.9','003','005.74','Author','DataPub','3rd','Davao','Alice Tan','2019-08-20','© 2019 Alice Tan','500 pages','24x16 cm','Text','Print','33','Database Series','Alice Tan','Databases','Database Systems','available','2025-09-01 13:29:32','book_76_1756890277.png'),(78,'Artificial Intelligence Basics','978-5678901234','5678-9012','Q335','005','006.3','Author','AIPress','1st','Makati','Charlie Cruz','2022-02-25','© 2022 Charlie Cruz','450 pages','23x15 cm','Text','Print','42','AI Series','Charlie Cruz','Artificial Intelligence','AI Basics','available','2025-09-01 13:29:32','book5.png'),(79,'The book','91253221314344234557','23564545','232323','Gat','300','socrates','rex','limited edition','new york','scribider','2003','2003','123','21cm','text','unmediated','21','AI Series','Stuart Russell','Artificial Intelligence','AI Approach','available','2025-09-03 13:29:19','default_book.png');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `borrower`
--

DROP TABLE IF EXISTS `borrower`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `borrower` (
  `borrow_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `book_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `quantity` bigint(20) NOT NULL,
  `borrow_date` datetime NOT NULL,
  `return_date` datetime NOT NULL,
  `returned_quantity` bigint(20) NOT NULL,
  `status` varchar(1233) NOT NULL,
  `overdue_email_sent` bigint(20) NOT NULL,
  `last_email_sent_at` bigint(20) NOT NULL,
  `remarks` varchar(1233) NOT NULL,
  PRIMARY KEY (`borrow_id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borrower`
--

LOCK TABLES `borrower` WRITE;
/*!40000 ALTER TABLE `borrower` DISABLE KEYS */;
INSERT INTO `borrower` VALUES (70,76,4,0,'2025-09-03 15:54:44','2025-09-03 16:04:18',3,'returned',0,0,''),(71,76,4,1,'2025-09-04 11:18:54','2025-09-07 00:00:00',0,'borrowed',0,0,''),(72,78,1,1,'2025-09-07 10:19:25','2025-09-10 00:00:00',0,'borrowed',0,0,''),(73,78,1,1,'2025-09-07 10:20:01','2025-09-05 00:00:00',0,'borrowed',1,20250907102009,''),(74,78,5,1,'2025-09-07 10:31:02','2026-01-05 00:00:00',0,'borrowed',0,0,'');
/*!40000 ALTER TABLE `borrower` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin` varchar(1233) NOT NULL,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (15,1,1,'sd','2025-09-06 15:41:28',''),(16,1,1,'2','2025-09-06 15:44:25','yes');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `settings_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `student_barrowing_duration` varchar(1233) NOT NULL,
  `faculty_barrowing_duration` varchar(1233) NOT NULL,
  `background_image` varchar(1233) NOT NULL,
  `logo_image` varchar(1233) NOT NULL,
  PRIMARY KEY (`settings_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'3','120','background_1757164693_background.jpg','logo_1757089189_logo.png');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(123) NOT NULL,
  `email` varchar(123) NOT NULL,
  `contact_number` varchar(123) NOT NULL,
  `user_type` varchar(123) NOT NULL,
  `department` varchar(123) NOT NULL,
  `year` varchar(123) NOT NULL,
  `sf_id` varchar(123) NOT NULL,
  `status` varchar(123) NOT NULL,
  `sec_question` varchar(123) NOT NULL,
  `sec_answer` varchar(123) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `password` varchar(1233) NOT NULL,
  `profile_picture` varchar(123) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Christian Guiwanon','eogs.christian22@gmail.com','09195779572','Student','BSIT','4th year','2323-3123-1231-123','delinquent','What is the name of your first pet?','burger','2025-08-28 12:56:27','0000-00-00 00:00:00','$2y$10$F8S3ok/HFXus7mG8rpV./.LZ6REeFTDSjQtwh9PQbUJJf.JZ9Mh7.','user_4_1756694876.jpeg'),(5,'Honey Jane Bios','honey@gmail.com','09916807203','faculty','BSIT','4th year','12347954593243','active','What is the name of your first pet?','burger','2025-08-28 12:58:33','2025-08-28 12:59:11','$2y$10$tmj9M1uqaC7ex0uCAiAVjOdkpYmdmZmLCu19KhL7ByUewxlGt6GOu','user_5_1756695018.png'),(6,'John Roque Sidaya','Taguro@gmail.com','09453441213','Student','BSIT','4th year','78792234 57658643534','deactivated','What is your dream job?','AFP','2025-09-04 21:35:23','0000-00-00 00:00:00','$2y$10$W5ZR1J3JXuIrQdp/L5yz/uYYV7pojnV9UZpHIttwimfyEPwYs1DAe','captured_68b995d0a264e.png');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'library_system'
--

--
-- Dumping routines for database 'library_system'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-07 10:40:12
