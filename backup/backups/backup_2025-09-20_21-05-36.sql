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
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_condition`
--

LOCK TABLES `book_condition` WRITE;
/*!40000 ALTER TABLE `book_condition` DISABLE KEYS */;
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
INSERT INTO `books` VALUES (1,'Introduction to Programming','9781234567890','1234-5678','QA76.6','IT-001','005.1','Author','TechBooks Inc.','2nd Edition','New York','TechBooks Inc.','2020','©2020','450 pages','24 cm','text','unmediated','3','Computer Science Series','Smith','Programming','Intro to CS','Available','2025-09-20 12:56:21','book1.jpg'),(2,'Database Systems','9780987654321','9876-5432','QA76.9.D3','DB-002','005.74','Author','DB Publishers','1st Edition','London','DB Publishers','2019','©2019','520 pages','25 cm','text','unmediated','5','Information Systems Series','Johnson','Databases','DB Fundamentals','Available','2025-09-20 12:56:21','book2.jpg'),(3,'Networking Essentials','9781122334455','1122-3344','TK5105.5','NET-003','004.6','Author','NetWorld Press','3rd Edition','Singapore','NetWorld Press','2021','©2021','380 pages','23 cm','text','unmediated','2','IT Networking Series','Williams','Networking','Net Basics','Available','2025-09-20 12:56:21','book3.jpg'),(4,'Web Development Guide','9782233445566','2233-4455','TK5105.888','WEB-004','006.7','Author','WebWorld Ltd.','4th Edition','Toronto','WebWorld Ltd.','2022','©2022','600 pages','26 cm','text','unmediated','4','Developer Series','Brown','Web Development','Web Dev Handbook','Available','2025-09-20 12:56:21','book4.jpg'),(5,'Operating Systems Concepts','9783344556677','3344-5566','QA76.76.O63','OS-005','005.43','Author','SysTech Publishing','9th Edition','Sydney','SysTech Publishing','2018','©2018','720 pages','27 cm','text','unmediated','6','Computer Systems Series','Taylor','Operating Systems','OS Concepts','Available','2025-09-20 12:56:21','book5.jpg'),(6,'Data Structures and Algorithms','9784455667788','4455-6677','QA76.9.D35','DSA-006','005.73','Author','AlgoBooks Co.','3rd Edition','Manila','AlgoBooks Co.','2021','©2021','500 pages','24 cm','text','unmediated','3','Algorithm Series','Anderson','Algorithms','DSA Guide','Available','2025-09-20 12:56:21','book6.jpg'),(7,'Artificial Intelligence Basics','9785566778899','5566-7788','Q335','AI-007','006.3','Author','AIPress','1st Edition','Tokyo','AIPress','2020','©2020','410 pages','25 cm','text','unmediated','2','AI Series','Thomas','Artificial Intelligence','AI Fundamentals','available','2025-09-20 12:56:21','book7.jpg'),(8,'Software Engineering Principles','9786677889900','6677-8899','QA76.758','SE-008','005.1','Author','SoftEng Books','2nd Edition','Berlin','SoftEng Books','2017','©2017','650 pages','26 cm','text','unmediated','7','Engineering Series','Martinez','Software Engineering','SE Concepts','Available','2025-09-20 12:56:21','book8.jpg'),(9,'Computer Graphics','9787788990011','7788-9900','T385','CG-009','006.6','Author','GraphicsWorld','5th Edition','Paris','GraphicsWorld','2019','©2019','480 pages','25 cm','text','unmediated','1','Graphics Series','Lee','Computer Graphics','CG Handbook','available','2025-09-20 12:56:21','book9.jpg'),(10,'Cybersecurity Essentials','9788899001122','8899-0011','TK5105.59','CY-010','005.8','Author','CyberSafe Press','2nd Edition','Dubai','CyberSafe Press','2022','©2022','550 pages','24 cm','text','unmediated','5','Security Series','Garcia','Cybersecurity','Cyber Essentials','available','2025-09-20 12:56:21','book10.jpg'),(76,'Database Systems Concepts','978-3456789012','3456-7890','QA76.9','003','005.74','Author','DataPub','3rd','Davao','Alice Tan','2019-08-20','© 2019 Alice Tan','500 pages','24x16 cm','Text','Print','25','Database Series','Alice Tan','Databases','Database Systems','available','2025-09-01 13:29:32','book_76_1756890277.png'),(78,'Artificial Intelligence Basics','978-5678901234','5678-9012','Q335','005','006.3','Author','AIPress','1st','Makati','Charlie Cruz','2022-02-25','© 2022 Charlie Cruz','450 pages','23x15 cm','Text','Print','35','AI Series','Charlie Cruz','Artificial Intelligence','AI Basics','available','2025-08-01 13:29:32','book5.png'),(79,'The book','91253221314344234557','23564545','232323','Gat','300','socrates','rex','limited edition','new york','scribider','2003','2003','123','21cm','text','unmediated','21','AI Series','Stuart Russell','Artificial Intelligence','AI Approach','available','2025-09-03 13:29:19','default_book.png');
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
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borrower`
--

LOCK TABLES `borrower` WRITE;
/*!40000 ALTER TABLE `borrower` DISABLE KEYS */;
INSERT INTO `borrower` VALUES (79,76,6,2,'2025-09-09 22:11:22','2025-09-12 00:00:00',0,'borrowed',0,0,''),(80,76,7,3,'2025-09-09 22:11:49','2025-09-12 00:00:00',0,'borrowed',0,0,''),(81,78,7,3,'2025-09-09 22:12:36','2025-09-12 00:00:00',0,'borrowed',0,0,''),(82,76,37,0,'2025-09-15 00:40:19','2025-09-15 00:45:39',2,'returned',0,0,''),(83,76,37,0,'2025-09-15 00:49:11','2025-09-20 14:02:34',12,'returned',1,20250920131703,''),(84,9,37,0,'2025-09-20 07:44:57','2025-09-20 17:48:27',1,'returned',0,0,''),(85,7,37,0,'2025-09-20 07:45:22','2025-09-20 17:48:30',1,'returned',0,0,''),(86,7,37,0,'2025-09-20 07:53:23','2025-09-20 17:48:32',1,'returned',0,0,''),(87,9,37,0,'2025-09-20 07:53:42','2025-09-20 17:48:35',1,'returned',0,0,''),(88,76,37,0,'2025-09-20 07:53:59','2025-09-20 17:48:37',1,'returned',0,0,''),(89,10,37,0,'2025-09-20 11:39:33','2025-09-20 17:48:41',1,'returned',0,0,''),(90,76,37,0,'2025-09-20 11:43:23','2025-09-20 17:48:44',5,'returned',0,0,''),(91,76,37,0,'2025-09-20 11:49:05','2025-09-20 17:50:20',4,'returned',0,0,''),(92,79,37,0,'2025-09-20 11:50:51','2025-09-20 18:02:25',2,'returned',0,0,''),(93,9,37,0,'2025-09-20 11:58:36','2025-09-20 18:02:28',2,'returned',0,0,''),(94,9,37,2,'2025-09-20 12:15:20','0000-00-00 00:00:00',0,'borrowed',0,0,''),(95,78,37,2,'2025-09-20 19:21:22','2025-09-23 13:21:20',0,'Borrowed',0,0,''),(96,78,37,5,'2025-09-20 20:27:05','2025-09-23 14:27:02',0,'Borrowed',0,0,'');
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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (17,5,1,'hi','2025-09-07 03:19:14','');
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
  `sec_code` varchar(123) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `password` varchar(1233) NOT NULL,
  `profile_picture` varchar(123) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (37,'Christian Guiwanon','eogs.christian22@gmail.com','09123123223','student','BSIT','4th year','122326545664442342342','active','','2025-09-14 03:28:18','2025-09-20 19:27:01','$2y$10$WOU5o4Si69kYK9.Sme7.s.X1cmleX5xHC542xTiNf4/I6BUAe28RS','user_37_1758370911.png'),(38,'Juan Dela Cruz','juan.delacruz@example.com','09171234567','student','BSIT','1st Year','SF001','active','SEC123','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(39,'Maria Santos','maria.santos@example.com','09181234567','student','BSBA','2nd Year','SF002','active','SEC124','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(40,'Pedro Reyes','pedro.reyes@example.com','09201234567','faculty','BSIT','','SF003','active','SEC125','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(41,'Ana Lopez','ana.lopez@example.com','09211234567','staff','Library','','SF004','active','SEC126','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(42,'Carlos Mendoza','carlos.mendoza@example.com','09301234567','student','BSCRIM','3rd Year','SF005','active','SEC127','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(43,'Sofia Cruz','sofia.cruz@example.com','09311234567','student','BSED','4th Year','SF006','active','SEC128','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(44,'Mark Villanueva','mark.villanueva@example.com','09401234567','faculty','BSBA','','SF007','active','SEC129','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(45,'Liza Ramos','liza.ramos@example.com','09411234567','staff','Registrar','','SF008','active','SEC130','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(46,'Jose Garcia','jose.garcia@example.com','09501234567','student','BSIT','2nd Year','SF009','active','SEC131','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png'),(47,'Emily Flores','emily.flores@example.com','09511234567','student','BSA','1st Year','SF010','active','SEC132','2025-09-20 18:28:34','2025-09-20 18:28:34','ef92b778bafe771e89245b89ecbc08a44a4e166c06659911881f383d4473e94f','default_user.png');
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

-- Dump completed on 2025-09-20 21:05:36
