-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: library_system
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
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
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` varchar(1233) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (11,1,'asdsad','asdsasda','active','2025-11-05 19:40:57'),(12,1,'adsadsadsa','dsadsad','active','2025-11-05 19:41:04'),(13,1,'sdsad','adsdasd','active','2025-11-06 20:48:06'),(14,1,'asdsad','adsadsad','active','2025-11-06 20:48:09'),(15,1,'asdasd','sadasdsd','active','2025-11-06 20:48:12'),(16,1,'hello','e uli na ang books','inactive','2025-11-23 15:11:31');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=119 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book_condition`
--

LOCK TABLES `book_condition` WRITE;
/*!40000 ALTER TABLE `book_condition` DISABLE KEYS */;
INSERT INTO `book_condition` VALUES (111,2,62,136,1,0,'fixed','Na basa man','2025-11-05 17:19:06'),(112,6,62,135,1,0,'fixed','Na guba','2025-11-05 17:19:09'),(113,7,62,138,1,0,'found','Found all 1 book(s) on Nov. 5, 2025 05:18 pm','2025-11-05 17:18:57'),(114,1,0,0,7,0,'unarchived','Marked as archived by admin','2025-11-05 20:07:14'),(115,6,62,139,1,0,'found','Found all 1 book(s) on Nov. 5, 2025 05:30 pm','2025-11-05 17:30:43'),(116,1,62,141,1,0,'found','Found all 1 book(s) on Nov. 5, 2025 06:15 pm','2025-11-05 18:15:03'),(117,6,62,137,1,0,'found','Found all 1 book(s) on Nov. 5, 2025 06:15 pm','2025-11-05 18:15:08'),(118,3,62,149,1,0,'found','Found all 1 book(s) on Nov. 17, 2025 02:11 pm','2025-11-17 14:11:32');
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
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (1,'Introduction to Programming with Python','9780135159941','','005.133','IT001','005','Author','Pearson Education','3rd Edition','New York','John Smith','','©2021','450 pages','24 cm','Text','Unmediated','8','IT Series','John Zelle','Programming','Python Basics','Archived','2025-10-24 20:25:45','python_book.jpg'),(2,'Database Systems: Design, Implementation, and Management','9781337627900','','005.74','IT002','005','Author','Cengage Learning','13th Edition','Boston','Carlos Coronel','','©2020','900 pages','27 cm','Text','Unmediated','6','Database Series','Carlos Coronel','Databases','DBMS Fundamentals','Available','2025-10-24 20:25:45','database_book.jpg'),(3,'Web Development and Design Foundations with HTML5','9780134801148','','006.7','IT003','006','Author','Pearson Education','9th Edition','London','Terry Felke-Morris','2022','©2022','800 pages','26 cm','Text','Unmediated','10','Web Dev Series','Terry Felke-Morris','Web Design','HTML5','Available','2025-10-24 20:25:45','webdev_book.jpg'),(4,'Data Structures and Algorithms in Java','9781118771334','','005.73','IT004','005','Author','Wiley','6th Edition','Singapore','Michael T. Goodrich','','©2019','720 pages','25 cm','Text','Unmediated','4','Java Series','Michael T. Goodrich','Algorithms','Java Programming','available','2025-10-24 20:25:45','ds_algo_java.jpg'),(5,'Operating System Concepts','9781119800361','','005.43','IT005','005','Author','Wiley','10th Edition','Hoboken','Abraham Silberschatz','2021','©2021','900 pages','26 cm','Text','Unmediated','6','OS Series','Abraham Silberschatz','Operating Systems','OS Concepts','Available','2025-10-24 20:25:45','os_concepts.jpg'),(6,'Computer Networks','9780137519873','','004.6','IT006','004','Author','Pearson Education','6th Edition','London','Andrew S. Tanenbaum','','©2022','960 pages','25 cm','Text','Unmediated','3','Networking Series','Andrew S. Tanenbaum','Networking','Data Communication','available','2025-10-24 20:25:45','computer_networks.jpg'),(7,'Artificial Intelligence: A Modern Approach','9780134610993','','006.3','IT007','006','Author','Pearson','4th Edition','New Jersey','Stuart Russell','','©2020','1152 pages','27 cm','Text','Unmediated','2','AI Series','Stuart Russell','Artificial Intelligence','AI Approach','Available','2025-10-24 20:25:45','ai_book.jpg'),(8,'Discrete Mathematics and Its Applications','9781260091991','','511','MATH001','511','Author','McGraw-Hill Education','8th Edition','New York','Kenneth Rosen','2019','©2019','1100 pages','26 cm','Text','Unmediated','7','Math Series','Kenneth Rosen','Discrete Math','Mathematics','Available','2025-10-24 20:25:45','discrete_math.jpg'),(9,'Introduction to Information Systems','9781119560562','','004','IT008','004','Author','Wiley','9th Edition','Singapore','R. Kelly Rainer','2021','©2021','480 pages','25 cm','Text','Unmediated','5','InfoSys Series','R. Kelly Rainer','Information Systems','Business IT','available','2025-10-24 20:25:45','info_systems.jpg'),(10,'Software Engineering: A Practitioner’s Approach','9780078022128','','005.1','IT009','005','Author','McGraw-Hill','8th Edition','New York','Roger S. Pressman','2020','©2020','1024 pages','27 cm','Text','Unmediated','11','SE Series','Roger S. Pressman','Software Engineering','Software Dev','Available','2025-10-24 20:25:45','software_engineering.jpg'),(99,'The dreamer','1002G','30B','.932','GAT','300','Beast','Rex','Limited Edition','Cebu City','Scribb','','©2020','1152 pages','30cm','Text','Unmediated','80','AI Series','Beast','Artificial Intelligence','The beast','Available for faculty/staff only','2025-11-06 18:16:13','book_99_1762424299.png');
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
) ENGINE=InnoDB AUTO_INCREMENT=179 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borrower`
--

LOCK TABLES `borrower` WRITE;
/*!40000 ALTER TABLE `borrower` DISABLE KEYS */;
INSERT INTO `borrower` VALUES (125,7,62,0,'2025-11-03 23:46:00','2025-11-03 23:46:33',1,'returned',0,0,''),(126,1,62,0,'2025-11-03 23:50:05','2025-11-03 23:50:38',1,'returned',0,0,''),(127,2,62,0,'2025-11-03 23:50:09','2025-11-03 23:50:41',1,'returned',0,0,''),(135,6,62,0,'2025-11-04 00:33:00','2025-11-04 01:03:59',0,'returned',0,0,'Na guba'),(136,2,62,0,'2025-11-04 00:33:36','2025-11-04 01:01:25',0,'returned',0,0,'Na basa man'),(137,6,62,0,'2025-11-04 00:33:50','2025-11-05 17:56:21',0,'returned',0,0,'lost'),(138,7,62,0,'2025-11-04 00:40:27','2025-11-05 16:45:35',0,'returned',0,0,'lost'),(139,6,62,0,'2025-11-04 00:40:33','2025-11-05 17:24:29',0,'returned',0,0,'lost'),(140,9,62,0,'2025-11-05 16:40:06','2025-11-05 17:13:43',1,'returned',1,20251105164014,''),(141,1,62,0,'2025-11-04 00:41:57','2025-11-05 17:52:53',0,'returned',0,0,'lost'),(143,6,62,0,'2025-11-05 17:31:53','2025-11-05 17:57:55',1,'returned',1,20251105173200,''),(149,3,62,0,'2025-11-06 21:11:55','2025-11-17 14:10:55',0,'returned',1,20251117094601,'lost'),(155,4,66,0,'2025-11-17 10:30:24','2025-11-17 10:31:18',1,'returned',0,0,''),(156,2,68,0,'2025-11-17 10:52:43','2025-11-17 10:54:42',2,'returned',0,0,''),(157,6,69,0,'2025-11-17 11:06:36','2025-11-17 11:07:29',1,'returned',0,0,''),(158,4,70,0,'2025-11-17 11:29:51','2025-11-17 11:31:16',3,'returned',0,0,''),(160,9,72,2,'2025-11-17 11:46:40','2026-11-12 04:46:30',0,'Borrowed',0,0,''),(162,6,73,1,'2025-11-17 14:05:23','2026-11-12 07:05:23',0,'Borrowed',0,0,''),(169,6,75,0,'2025-11-17 14:48:22','2025-11-17 14:49:24',1,'returned',0,0,''),(171,7,65,1,'2025-11-23 15:01:07','2025-11-26 08:00:54',0,'Borrowed',0,0,''),(172,4,65,0,'2025-11-23 15:03:56','2025-11-23 15:07:02',1,'returned',1,20251123150403,''),(176,2,65,2,'2025-11-23 15:08:44','0000-00-00 00:00:00',0,'Pending',0,0,''),(177,6,65,1,'2025-11-23 15:09:17','0000-00-00 00:00:00',0,'Pending',0,0,''),(178,9,65,1,'2025-11-23 15:09:35','0000-00-00 00:00:00',0,'Pending',0,0,'');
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
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`message_id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (47,66,1,'tfctfc','2025-11-17 02:31:57','',0),(48,1,66,'ygy','2025-11-17 02:32:14','yes',0),(49,68,1,'jfgfgfhgh','2025-11-17 02:50:23','',0),(50,1,68,'ddgfgfg','2025-11-17 02:50:38','yes',0),(51,68,1,'dfdf','2025-11-17 02:51:06','',0),(52,69,1,'trttrt','2025-11-17 03:04:05','',0),(54,1,70,'jbb','2025-11-17 03:28:06','yes',0),(56,1,72,'cgee','2025-11-17 03:45:58','yes',0),(57,73,1,'srrr','2025-11-17 06:08:36','',0),(58,74,1,'I would want to inquire if there is a 1987 Philippine Constitution book available. I hope this message will merit your favorable attention and response. Thank you.','2025-11-17 06:28:35','',0),(59,75,1,'hi','2025-11-17 06:50:04','',0);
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'3','360','background_1762433964_say.PNG','');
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
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (0,'John Roque Sidaya','michsidaya@gmail.com','09073161979','student','BSIT','4th Year','6434649434649','active','','2025-11-17 09:45:31','2025-11-17 02:48:33','$2y$10$lEDWWPD0RL6B39qNKkAdK.dkow/aUV4xlKA8K8w6I.F9Ql2CQBHi.','default.png'),(1,'Christian Guiwanon','christian.guiwanon@scc.edu.ph','09123456789','Student','BSIT','3rd Year','SF001','active','A1B2C3','2025-10-24 20:22:10','2025-10-24 20:22:10','$2y$10$R3ydyS1KfqyBJHKcYMomOe1WblfSBXhWVsh6TdDAA0ga0Gr7B0ltW','profile1.jpg'),(2,'Jade Lopez','jade.lopez@scc.edu.ph','09223456789','Student','BSEd','2nd Year','SF002','active','D4E5F6','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile2.jpg'),(3,'Joshua Dela Cruz','joshua.delacruz@scc.edu.ph','09333456789','Faculty','BSIT','','SF003','active','G7H8I9','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile3.jpg'),(4,'Armando Reyes','armando.reyes@scc.edu.ph','09443456789','Student','BSBA','1st Year','SF004','active','J1K2L3','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile4.jpg'),(5,'Rajie Santos','rajie.santos@scc.edu.ph','09553456789','Student','BSIT','4th Year','SF005','active','M4N5O6','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile5.jpg'),(6,'Frederick Ramos','frederick.ramos@scc.edu.ph','09663456789','Faculty','BSEd','','SF006','active','P7Q8R9','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile6.jpg'),(7,'Reygie Castillo','reygie.castillo@scc.edu.ph','09773456789','Staff','Library','','SF007','active','S1T2U3','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile7.jpg'),(8,'Estoy Cruz','estoy.cruz@scc.edu.ph','09883456789','Student','BSIT','2nd Year','SF008','active','V4W5X6','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile8.jpg'),(9,'Excel Manalo','excel.manalo@scc.edu.ph','09993456789','Student','BSHM','1st Year','SF009','active','Y7Z8A9','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile9.jpg'),(10,'Jeckel Lim','jeckel.lim@scc.edu.ph','09104567890','Student','BSIT','3rd Year','SF010','active','B1C2D3','2025-10-24 20:22:10','2025-10-24 20:22:10','password123','profile10.jpg'),(62,'Christian Guiwanon','eogs.christian22@gmail.com','09514667725','student','BSIT','4th Year','464745346574643','active','c9cd1f376acd50145f51e21172484ff6','2025-10-24 20:10:12','2025-11-06 22:05:57','$2y$10$9pMQRjukaMPmBnQxqI2SNu7MB7rfzvynXIfMWz1YQtN.fK0KHWcvG','user_62_1762434073.png'),(65,'Sharifa','sharifadiapana@gmail.com','09701451908','student','BSIT','4th Year','20220727124556','active','','2025-11-17 09:46:04','2025-11-17 02:51:39','$2y$10$sQqTRb/m7pzxZSMBh0CR3uPaJN/fmTN/bsUb7T1YAgoLWwK3hd5.y','default.png'),(66,'Janella Mendez','janellamendez8@gmail.com','09777832762','faculty','BEED','','67754','active','796847','2025-11-17 10:24:56','2025-11-17 03:26:32','$2y$10$73CFoB0EAY1tNBTBlNDxZuEVs4xrY1f4nVGHoGJgCv5n3mc7JRgOa','default.png'),(68,'Justine Mae A. Bermejo','jmab110718@gmail.com','09467637272','faculty','BSED','','1234','active','713469','2025-11-17 10:37:55','2025-11-17 10:47:03','$2y$10$SqyBJZ.sT0SOY5St9w1zEuaT5IB1hQjW7p62T3N23KWtEvyAW4Puq','default.png'),(69,'RACHELLE ROSE E.CUIN','rachellerosecuizon13@gmail.com','0954452776','faculty','BSED','','123456','active','','2025-11-17 10:59:03','2025-11-17 04:01:49','$2y$10$ebcVWUqH6gWXAentdYWj6.qSP2.2C3iBm49SfddMCNRR8d4jltoQ6','default.png'),(70,'MARIAN','personalmarian23@gmail.com','09503802827','faculty','BSIT','','235','active','','2025-11-17 11:20:42','2025-11-17 04:22:39','$2y$10$GKEyXDBS4inIx8pyHOpLUe6fcOJY/j2vrQDR5g5dujYpA/95yQOOu','default.png'),(71,'','kimbeemadrid@gmail.com','','','','','','unverified','798712','2025-11-17 11:37:29','2025-11-17 11:37:29','$2y$10$lOGg80yphytO7RvwyKMmpOp98V63eNUjODAX5Rshdu.AXTaWv/s16','default.png'),(72,'KIMBEE','kimbeemadrid6@gmail.com','09164463669','faculty','BSIT','','01234','active','','2025-11-17 11:38:19','2025-11-17 04:40:11','$2y$10$c4nv7PrJzcBLhUVT49Yyee5YmH594e2YraBT6h/oty/euLnP5da56','default.png'),(73,'Javan juario','scc.javanalexandre@gmail.com','09483434333','faculty','BSIT','','4343','active','','2025-11-17 13:55:27','2025-11-17 06:57:52','$2y$10$EXhSD.Ir/BBpPOmS2iJt8uoHQnMjC8CQK0TGpg2KlpbAZH7IgCtqq','default.png'),(74,'MICHELLE ANN S GUTANG','msgutang@gmail.com','0927294339','faculty','Others','','04051625006','active','','2025-11-17 14:20:32','2025-11-17 07:23:39','$2y$10$2Ux8k2Z/.RLhnDYvQt9/S.pMkw0UWJb2Bnp/oKQnIwsF.rwOFQRqS','default.png'),(75,'Weng','cantonrowena@gmail.com','09584395345','faculty','BSED','','574655675','active','','2025-11-17 14:41:08','2025-11-17 07:43:31','$2y$10$/WRrb/MgUN23l9Sd0J6sZOHqWMcoPX02fiKMmXe66ISfLSzda/VIS','default.png'),(76,'Ragecil Rentuma','ragecil07@gmail.com','09324234234','faculty','Others','','434234545434','active','','2025-11-17 14:56:13','2025-11-17 07:58:53','$2y$10$QPvUAibScBndqYBPF6p7e./4MB3uIGHpZoLfZJZsNOXkYSO6e/EQO','default.png');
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

-- Dump completed on 2025-11-23 15:13:17
