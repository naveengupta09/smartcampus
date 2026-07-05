-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: bcacollege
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
-- Table structure for table `academic_contents`
--

DROP TABLE IF EXISTS `academic_contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `academic_contents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `academic_contents`
--

LOCK TABLES `academic_contents` WRITE;
/*!40000 ALTER TABLE `academic_contents` DISABLE KEYS */;
INSERT INTO `academic_contents` VALUES (1,'syllabus','Programming Foundation','Master the basics of computer logic with programming in C, C++, Data Structures, and Algorithms.','fa-solid fa-code',NULL,1,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(2,'syllabus','Object Oriented Java','Learn advanced OOPS concepts, Java desktop applications, multi-threading, and enterprise programming.','fa-solid fa-cubes',NULL,2,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(3,'syllabus','Database Systems','Understand relational models, SQL query optimization, database design, and management using Oracle & MySQL.','fa-solid fa-database',NULL,3,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(4,'syllabus','Web Technologies','Build dynamic, interactive web applications using HTML5, CSS3, JavaScript, PHP, and modern frameworks.','fa-solid fa-globe',NULL,4,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(5,'syllabus','Networking & Security','Explore data communication, TCP/IP architectures, routing protocols, and fundamental cyber security practices.','fa-solid fa-network-wired',NULL,5,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(6,'syllabus','Artificial Intelligence','Introduction to machine learning models, search algorithms, data analytics, and modern AI tools.','fa-solid fa-brain',NULL,6,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(7,'methodology','Practical-First Learning','We emphasize hands-on lab sessions for every theory lecture. Students write and execute code in our high-tech labs daily.','01',NULL,1,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(8,'methodology','Project-Based Approach','Every semester includes mini-projects where students build real-world software, dynamic websites, or database systems from scratch.','02',NULL,2,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(9,'methodology','Industry Collaboration','Regular expert workshops, tech seminars, and industrial visits ensure that students stay updated with current IT trends.','03',NULL,3,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(10,'methodology','One-on-One Mentorship','Personalized attention with dedicated faculty mentors to help students solve academic, personal, and career-oriented queries.','04',NULL,4,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(11,'policy','75% Attendance Rule','Students must maintain a minimum of 75% attendance in both lectures and practical lab sessions to be eligible to appear in university end-semester examinations.','fa-solid fa-clock-rotate-left',NULL,1,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(12,'policy','Internal Evaluation','Continuous internal assessment (CIA) accounts for 30% of the total semester marks, evaluated via assignments, midterm unit tests, laboratory files, and viva-voce.','fa-solid fa-square-poll-vertical',NULL,2,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(13,'policy','Practical Lab Appraisals','All practical laboratory records must be maintained, checked, and signed weekly. Unchecked records will result in negative marking during practical final exams.','fa-solid fa-laptop-file',NULL,3,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(14,'download','Download BCA Syllabus (PDF)',NULL,'fa-solid fa-file-pdf',NULL,1,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(15,'download','Academic Calendar 2026',NULL,'fa-solid fa-calendar-days',NULL,2,'2026-05-24 01:35:41','2026-05-24 01:35:41'),(16,'download','Assignment Guidelines',NULL,'fa-solid fa-bullhorn',NULL,3,'2026-05-24 01:35:41','2026-05-24 01:35:41');
/*!40000 ALTER TABLE `academic_contents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admissions`
--

DROP TABLE IF EXISTS `admissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `course_id` bigint(20) unsigned DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admissions`
--

LOCK TABLES `admissions` WRITE;
/*!40000 ALTER TABLE `admissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `admissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `board_members`
--

DROP TABLE IF EXISTS `board_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `board_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `institutional_role` varchar(255) DEFAULT NULL,
  `mobile_no` varchar(255) DEFAULT NULL,
  `email_id` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `board_members`
--

LOCK TABLES `board_members` WRITE;
/*!40000 ALTER TABLE `board_members` DISABLE KEYS */;
INSERT INTO `board_members` VALUES (1,'adc','KESHAV KUMAR (MISHRA)','Chairperson',NULL,'9709059007','letscraftfuture@gmail.com',1,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(2,'adc','GURIYA MISHRA','Convener',NULL,'9709059007','letscraftfuture@gmail.com',2,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(3,'adc','DEEPTI MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',3,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(4,'adc','YASH MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',4,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(5,'adc','RAUSHAN KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',5,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(6,'adc','RAHUL KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',6,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(7,'adc','GAUTAM KUMAR JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',7,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(8,'adc','KHUSHBOO JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',8,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(9,'arc','KESHAV KUMAR (MISHRA)','Chairperson',NULL,'9709059007','letscraftfuture@gmail.com',1,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(10,'arc','GURIYA MISHRA','Convener',NULL,'9709059007','letscraftfuture@gmail.com',2,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(11,'arc','DEEPTI MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',3,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(12,'arc','YASH MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',4,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(13,'arc','RAUSHAN KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',5,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(14,'arc','RAHUL KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',6,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(15,'arc','GAUTAM KUMAR JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',7,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(16,'arc','KHUSHBOO JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',8,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(17,'gsc','KESHAV KUMAR (MISHRA)','Chairperson',NULL,'9709059007','letscraftfuture@gmail.com',1,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(18,'gsc','GURIYA MISHRA','Convener',NULL,'9709059007','letscraftfuture@gmail.com',2,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(19,'gsc','DEEPTI MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',3,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(20,'gsc','YASH MISHRA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',4,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(21,'gsc','RAUSHAN KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',5,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(22,'gsc','RAHUL KUMAR','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',6,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(23,'gsc','GAUTAM KUMAR JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',7,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(24,'gsc','KHUSHBOO JHA','MEMBER',NULL,'9709059007','letscraftfuture@gmail.com',8,'2026-05-24 01:26:52','2026-05-24 01:26:52'),(25,'iqac','KESHAV KUMAR (MISHRA)','Chairperson','Principal/HOD',NULL,NULL,1,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(26,'iqac','RAUSHAN KUMAR','Patron / Management Member','Chairman',NULL,NULL,2,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(27,'iqac','GURIYA MISHRA','Coordinator','Assistant Professor',NULL,NULL,3,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(28,'iqac','DEEPTI MISHRA','Senior Teacher Member','Assistant Professor',NULL,NULL,4,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(29,'iqac','YASH MISHRA','Member','Assistant Professor',NULL,NULL,5,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(30,'iqac','RAHUL KUMAR','Member','Assistant Professor',NULL,NULL,6,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(31,'iqac','GAUTAM KUMAR JHA','Member','Administrative Staff',NULL,NULL,7,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(32,'iqac','KHUSHBOO JHA','Member','Administrative Staff',NULL,NULL,8,'2026-05-24 02:02:21','2026-05-24 02:02:21');
/*!40000 ALTER TABLE `board_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
INSERT INTO `contact_messages` VALUES (1,'AYUSH KUMAR JAISWAL','letscraftfuture@gmail.com','9333001800',NULL,'when course start',1,'2026-05-23 11:45:27','2026-05-23 19:53:46');
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `top_badge_text` varchar(255) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `eligibility` varchar(255) DEFAULT NULL,
  `fee` varchar(255) DEFAULT NULL,
  `intake` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `btn_text` varchar(255) NOT NULL DEFAULT 'Explore',
  `btn_link` varchar(255) DEFAULT NULL,
  `tag1` varchar(255) DEFAULT NULL,
  `tag2` varchar(255) DEFAULT NULL,
  `tag3` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `badge` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `highlight1` varchar(255) DEFAULT NULL,
  `highlight2` varchar(255) DEFAULT NULL,
  `highlight3` varchar(255) DEFAULT NULL,
  `highlight4` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,'BCA (Undergraduate)',NULL,'BCA','Learn computer fundamentals, basic programming (C, Python), and core IT concepts. Build a strong foundation for your tech career.',NULL,'3 Years','10+2 with Math/Computer','2,62,000',60,'2026-05-23 20:45:39','2026-05-23 20:45:39','Explore',NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL),(2,'MCA (Postgraduate)',NULL,'MCA','Master advanced computing, software engineering, and emerging technologies like AI/ML for leadership roles in the IT industry.',NULL,'2 Years','BCA or equivalent','2,13,400',60,'2026-05-23 20:45:39','2026-05-23 20:45:39','Explore',NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL),(3,'MBA (Postgraduate)',NULL,'MBA','Develop strategic management skills, business analytics, and leadership qualities to excel in the corporate business world.',NULL,'2 Years','Graduation in any stream','2,33,400',60,'2026-05-23 20:45:39','2026-05-23 20:45:39','Explore',NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `curricula`
--

DROP TABLE IF EXISTS `curricula`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `curricula` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `professional_program_id` bigint(20) unsigned NOT NULL,
  `semester_name` varchar(255) NOT NULL,
  `subjects` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `curricula_professional_program_id_foreign` (`professional_program_id`),
  CONSTRAINT `curricula_professional_program_id_foreign` FOREIGN KEY (`professional_program_id`) REFERENCES `professional_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `curricula`
--

LOCK TABLES `curricula` WRITE;
/*!40000 ALTER TABLE `curricula` DISABLE KEYS */;
INSERT INTO `curricula` VALUES (1,1,'Semester 1','BCA-101 COMMUNICATIVE ENGLISH \r\nBCA-102 BASIC MATHEMATICS\r\nBCA-103 INFORMATION TECHNOLOGY AND APPLICATION\r\nBCA-104 PRINCIPLES OF MANAGEMENT & ORGANIZATION\r\nBCA-105 Python Programming\r\nBCA-106 LAB: (103)\r\nBCA-106 LAB: (105)',1,'2026-05-23 20:58:06','2026-05-23 22:54:38'),(2,1,'Semester 2','BCA-201 MATHEMATICS\nBCA-202 DATA BASE MANAGEMENT SYSTEM (DBMS)\nBCA-203 DATA STRUCTURE USING C\nBCA-204 OPERATING SYSTEM\nBCA-205 BUSINESS COMMUNICATION\nBCA-206 LAB: (202)\nBCA-207 LAB: (203)',2,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(3,1,'Semester 3','BCA-301 OBJECT ORIENTED PROGRAMMING USING C++\nBCA-302 INTERNET & WEB DESIGNING\nBCA-303 JAVA PROGRAMMING\nBCA-304 COMPUTER ORGANIZATION & ARCHITECTURE\nBCA-305 SYSTEM ANALYSIS & DESIGN\nBCA-306 LAB: (301)\nBCA-307 LAB: (302)',3,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(4,1,'Semester 4','BCA-401 DATA COMMUNICATION & COMPUTER NETWORK\nBCA-402 SOFTWARE ENGINEERING\nBCA-403 E-COMMERCE\nBCA-404 RDBMS\nBCA-405 MANAGEMENT INFORMATION SYSTEM (MIS)\nBCA-406 LAB: (403)\nBCA-407 LAB: (404)',4,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(5,1,'Semester 5','BCA-501 COMPUTER GRAPHICS\nBCA-502 ENTERPRISE RESOURCE PLANNING (ERP)\nBCA-503 MULTIMEDIA & APPLICATION\nBCA-504 PHP & MYSQL\nBCA-505 INFORMATION SECURITY\nBCA-506 LAB: (501)\nBCA-507 LAB: (504)',5,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(6,1,'Semester 6','BCA-601 PROJECT WORK\nBCA-602 SEMINAR\nBCA-603 COMPREHENSIVE VIVA',6,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(7,2,'Semester 1','BBA-101 Principles of Management\nBBA-102 Business Mathematics\nBBA-103 Financial Accounting\nBBA-104 Business Economics\nBBA-105 Business Communication\nBBA-106 Computer Fundamentals',1,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(8,2,'Semester 2','BBA-201 Organizational Behavior\nBBA-202 Business Statistics\nBBA-203 Cost Accounting\nBBA-204 Macroeconomics\nBBA-205 Marketing Management\nBBA-206 IT Applications in Business',2,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(9,2,'Semester 3','BBA-301 Human Resource Management\nBBA-302 Financial Management\nBBA-303 Business Law\nBBA-304 Management Accounting\nBBA-305 Research Methodology\nBBA-306 E-Business',3,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(10,2,'Semester 4','BBA-401 Operations Management\nBBA-402 Business Environment\nBBA-403 Taxation Law\nBBA-404 Consumer Behavior\nBBA-405 Entrepreneurship Development\nBBA-406 Summer Internship Project',4,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(11,2,'Semester 5','BBA-501 Strategic Management\nBBA-502 International Business\nBBA-503 Financial Markets\nBBA-504 Elective I (Marketing/Finance/HR)\nBBA-505 Elective II (Marketing/Finance/HR)\nBBA-506 Minor Project',5,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(12,2,'Semester 6','BBA-601 Business Ethics & CSR\nBBA-602 Management Control Systems\nBBA-603 Elective III (Marketing/Finance/HR)\nBBA-604 Elective IV (Marketing/Finance/HR)\nBBA-605 Major Project\nBBA-606 Comprehensive Viva',6,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(13,3,'Semester 1','MCA-101 Mathematical Foundations of Computer Science\nMCA-102 Advanced Data Structures\nMCA-103 Advanced Computer Architecture\nMCA-104 Advanced Database Management Systems\nMCA-105 Object-Oriented Software Engineering\nMCA-106 LAB: Data Structures\nMCA-107 LAB: DBMS',1,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(14,3,'Semester 2','MCA-201 Design and Analysis of Algorithms\nMCA-202 Advanced Java Programming\nMCA-203 Operating Systems & System Programming\nMCA-204 Advanced Computer Networks\nMCA-205 Artificial Intelligence\nMCA-206 LAB: Java Programming\nMCA-207 LAB: OS & Networks',2,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(15,3,'Semester 3','MCA-301 Machine Learning\nMCA-302 Cloud Computing\nMCA-303 Data Science & Big Data Analytics\nMCA-304 Web Technologies & Frameworks\nMCA-305 Elective I\nMCA-306 LAB: Machine Learning\nMCA-307 LAB: Web Technologies',3,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(16,3,'Semester 4','MCA-401 Major Project\nMCA-402 Seminar\nMCA-403 Comprehensive Viva',4,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(17,4,'Semester 1','MBA-101 Management Concepts & Organizational Behavior\nMBA-102 Managerial Economics\nMBA-103 Financial Accounting & Analysis\nMBA-104 Quantitative Techniques for Management\nMBA-105 Marketing Management\nMBA-106 Human Resource Management\nMBA-107 Business Communication',1,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(18,4,'Semester 2','MBA-201 Financial Management\nMBA-202 Operations Management\nMBA-203 Business Research Methods\nMBA-204 Management Information Systems\nMBA-205 Business Law & Ethics\nMBA-206 Strategic Management\nMBA-207 Entrepreneurship & Innovation',2,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(19,4,'Semester 3','MBA-301 Supply Chain Management\nMBA-302 Total Quality Management\nMBA-303 Elective I (Major)\nMBA-304 Elective II (Major)\nMBA-305 Elective I (Minor)\nMBA-306 Elective II (Minor)\nMBA-307 Summer Internship Project',3,'2026-05-23 20:58:06','2026-05-23 20:58:06'),(20,4,'Semester 4','MBA-401 Corporate Governance & Social Responsibility\r\nMBA-402 International Business Management\r\nMBA-403 Elective III (Major)\r\nMBA-404 Elective IV (Major)\r\nMBA-405 Elective III (Minor)\r\nMBA-406 Comprehensive Project\r\nMBA-407 Comprehensive voice Viva',4,'2026-05-23 20:58:06','2026-05-23 22:32:34');
/*!40000 ALTER TABLE `curricula` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `documents`
--

DROP TABLE IF EXISTS `documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Regulatory Approvals',
  `file_path` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `documents`
--

LOCK TABLES `documents` WRITE;
/*!40000 ALTER TABLE `documents` DISABLE KEYS */;
INSERT INTO `documents` VALUES (1,'AICTE (LoA)','Official LoA report for academic session 2025-26.','Regulatory Approvals','assets/files/dummy.pdf','<i class=\"fa-solid fa-file-pdf\"></i>',1,1,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(2,'Affiliation Letter','Provisional affiliation granted by Letscraft Future University.','University Affiliation','assets/files/dummy.pdf','<i class=\"fa-solid fa-file-pdf\"></i>',1,1,'2026-05-24 02:02:21','2026-05-24 02:02:21'),(3,'Admission Form 2026-29','Official registration and admission form for BCA applicants.','Admissions & Forms','assets/files/dummy.pdf','<i class=\"fa-solid fa-file-pdf\"></i>',1,1,'2026-05-24 02:02:21','2026-05-24 02:02:21');
/*!40000 ALTER TABLE `documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `document_categories`
--

DROP TABLE IF EXISTS `document_categories`;
CREATE TABLE `document_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(140) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(120) NOT NULL DEFAULT 'fa-solid fa-folder',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `document_categories`
--

LOCK TABLES `document_categories` WRITE;
/*!40000 ALTER TABLE `document_categories` DISABLE KEYS */;
INSERT INTO `document_categories` VALUES (1,'Regulatory Approvals','regulatory-approvals','AICTE, regulatory body approvals, and official sanctions','fa-solid fa-building-shield',1,1,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(2,'University Affiliation','university-affiliation','University affiliation letters and related approvals','fa-solid fa-graduation-cap',1,2,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(3,'Admissions & Forms','admissions-forms','Admission forms, student forms, and related downloads','fa-solid fa-file-invoice',1,3,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(4,'Mandatory Disclosures','mandatory-disclosures','Mandatory public disclosure documents','fa-solid fa-scale-balanced',1,4,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(5,'IIQA Documents','iiqa-documents','IIQA and NAAC quality assessment documents','fa-solid fa-award',1,5,'2026-06-13 00:00:00','2026-06-13 00:00:00');
/*!40000 ALTER TABLE `document_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES (1,'main','Advanced Computer Lab','The College has well-designed, state-of-the-art Computer Labs that cater to the computing and communication needs of students. The entire campus is a Wi-Fi-enabled zone, allowing students to access internet resources anywhere, anytime.\n\nThe labs are equipped with 50 high-end computer systems that are fully networked. Uninterrupted power supply (UPS) and soundless generators further enhance the efficiency and reliability of the Computer Labs, ensuring smooth practical classes and exams.',NULL,'<i class=\"fa-solid fa-laptop-code\"></i> Technology','assets/images/computer_lab_ai.png',1,1,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(2,'main','Rich Learning Library','The College Library plays a vital role in supporting the academic and professional development of BCA students. It serves as a central hub for learning, research, and intellectual growth, encouraging strong reading habits and continuous skill development.\n\nThe Library is well-stocked with a wide collection of textbooks, reference books, journals, and magazines related to computer science, information technology, and allied subjects. Designed to support both students and faculty, the Library provides an ideal environment for quiet study and academic exploration.',NULL,'<i class=\"fa-solid fa-book-open\"></i> Knowledge','assets/images/library_no_lfc.png',1,2,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(3,'main','Smart Classrooms','Our lecture halls are architecturally designed with optimal acoustics and ergonomic seating to facilitate focused learning. They are equipped with smart interactive display systems, projectors, and modern instructional audio-visual aids.\n\nThe digital learning environments foster interactive discussions, student presentations, and a highly engaging pedagogy. High-speed Wi-Fi coverage ensures that digital learning materials are accessible in real-time during lectures.',NULL,'<i class=\"fa-solid fa-chalkboard-user\"></i> Classrooms','assets/images/smart_classroom_ai.png',1,3,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(4,'main','Seminar Hall & Auditorium','The college features a spacious, air-conditioned Seminar Hall and Auditorium. It serves as the primary venue for hosting academic workshops, coding hackathons, guest lectures from IT industry veterans, and campus placement drives.\n\nWith modern surround-sound systems, professional lighting, and high-definition projections, it provides an outstanding platform for students to present their projects, participate in technical debates, and display their talents during cultural programs.',NULL,'<i class=\"fa-solid fa-users\"></i> Auditorium','assets/images/seminar_hall_ai.png',1,4,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(5,'amenity','24/7 Wi-Fi Campus','High-speed internet network covering classrooms, labs, and the library for uninterrupted study resources.','<i class=\"fa-solid fa-wifi\"></i>',NULL,NULL,1,1,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(6,'amenity','CCTV Surveillance','Fully secure campus monitored 24/7 by continuous high-definition security camera systems.','<i class=\"fa-solid fa-video\"></i>',NULL,NULL,1,2,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(7,'amenity','BSCC Help Desk','Dedicated cell assisting students with paperwork and registration for the Bihar Student Credit Card scheme.','<i class=\"fa-solid fa-id-card\"></i>',NULL,NULL,1,3,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(8,'amenity','Student Cafeteria','Hygienic hangout zone serving fresh, healthy meals, snacks, and beverages at affordable prices.','<i class=\"fa-solid fa-utensils\"></i>',NULL,NULL,1,4,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(9,'amenity','RO Drinking Water','Safe, clean, and chilled drinking water stations equipped with multiple RO-UV purification systems.','<i class=\"fa-solid fa-faucet-drip\"></i>',NULL,NULL,1,5,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(10,'amenity','24/7 Power Backup','Heavy-duty, silent generators that ensure uninterrupted operations for computers, servers, and fans.','<i class=\"fa-solid fa-plug-circle-bolt\"></i>',NULL,NULL,1,6,'2026-05-24 01:48:48','2026-05-24 01:48:48');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faculties`
--

DROP TABLE IF EXISTS `faculties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faculties` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faculties`
--

LOCK TABLES `faculties` WRITE;
/*!40000 ALTER TABLE `faculties` DISABLE KEYS */;
INSERT INTO `faculties` VALUES (1,'KESHAV KUMAR','Principal/HOD','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',1),(2,'AMRIT RANJAN','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',2),(3,'DHEERAJ KUMAR CHOUDHARY','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',3),(4,'DEEPTI MISHRA','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',4),(5,'RAUSHAN KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',5),(6,'SALONI KUMARI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',6),(7,'AGRIMA KUMARI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',7),(8,'SARVAN KUMAR PODDAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',8),(9,'PRINCE KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',9),(10,'VICKY KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',10),(11,'AMITESH VATS','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',11),(12,'SHILPI RAI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',12);
/*!40000 ALTER TABLE `faculties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL DEFAULT 'about',
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'about','Which is the best college for professional courses?','Letscraft Future College is widely recognized as the premier institute for IT and Management courses, offering a modern curriculum, state-of-the-art facilities, and exceptional placement support.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(2,'about','Is there any No.1 College here?','Yes, Letscraft Future College ranks as the No.1 professional college for IT and Management courses due to its affiliation and industry-focused training.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(3,'about','Why should I study Professional Courses from Letscraft Future College?','Studying courses like BCA, BBA, MCA, or MBA at Letscraft Future College ensures you get hands-on practical learning, exposure to the latest industry trends, dedicated mentorship, and guaranteed placement assistance.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(4,'career','Is there a bright future after doing professional courses?','Absolutely. Our alumni are successfully working in top IT and corporate companies globally. The practical foundation built here ensures a highly lucrative and secure future.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(5,'career','Are professional courses like BCA or BBA a good career option?','Yes, these are highly promising career options. They open doors to roles in Software Development, Business Management, Data Analytics, and Corporate Leadership in a rapidly growing economy.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(6,'course','Are these courses good after 12th?','Yes, they are highly recommended for students, providing direct pathways into the corporate and IT sectors right after 12th, saving time compared to traditional degrees.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(7,'course','What subjects are covered in these courses?','Our courses cover a wide range of subjects from programming and database management (BCA/MCA) to finance, marketing, HR, and business analytics (BBA/MBA).',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(8,'course','Can I apply without maths?','Yes, students from Arts, Commerce, or Biology backgrounds without Mathematics in 12th are also eligible to pursue BCA and BBA at Letscraft Future College.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(9,'placement','Does the college provide campus placement in MNCs?','Yes, Letscraft Future College has a dedicated placement cell that actively organizes campus drives, ensuring our graduates are placed in top Multinational Corporations (MNCs) and leading firms.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(10,'placement','What job will I get after completing my course?','You can secure jobs as a Software Engineer, Business Analyst, HR Manager, Web Developer, Financial Consultant, or Corporate Executive.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(11,'admission','What is the admission process for professional courses?','The admission process is simple: 1. Fill out the online application form on our website or visit the campus. 2. Submit required documents (10th/12th marksheets, ID proof). 3. Undergo a brief interview/counseling session. 4. Complete the fee deposit to secure your seat.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00'),(12,'admission','What is the eligibility criteria for BCA and BBA courses?','For admission to BCA or BBA, candidates must have passed the 10+2 (12th Grade) examination in Arts, Science, or Commerce from a recognized board. Mathematics in 12th is not mandatory for BCA.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00'),(13,'admission','What documents are required at the time of admission?','You will need: 1. 10th and 12th Marksheets and Passing Certificates. 2. School/College Leaving Certificate (SLC/CLC). 3. Migration Certificate. 4. Character Certificate. 5. Aadhar Card copy. 6. Passport-sized photographs.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `footer_links`
--

DROP TABLE IF EXISTS `footer_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `footer_links` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_links`
--

LOCK TABLES `footer_links` WRITE;
/*!40000 ALTER TABLE `footer_links` DISABLE KEYS */;
INSERT INTO `footer_links` VALUES (1,'Anti Discrimination Cell','board#discrimination',1,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(2,'Anti-Ragging Committee','board#ragging',2,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(3,'Gender Sensitization Cell','board#gender',3,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(4,'Student Grievance Form','grievance',4,1,'2026-05-23 12:19:43','2026-05-23 12:19:43');
/*!40000 ALTER TABLE `footer_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Main College Building','assets/images/lfccollegebuilding.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(2,'College Courtyard','assets/images/ind_campus_2.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(3,'Main Entrance Gate','assets/images/ind_campus_3.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(4,'Campus Pathway','assets/images/ind_campus_4.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(5,'Main Library','assets/images/library_no_lfc.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(6,'Library Reading Hall','assets/images/ind_library_2.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(7,'Students Studying','assets/images/ind_library_3.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(8,'Digital Bookshelves','assets/images/ind_library_4.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(9,'Computer Programming Lab','assets/images/computer_lab_ai.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(10,'Smart Classroom Tech','assets/images/smart_classroom_ai.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(11,'Advanced IT Lab','assets/images/ai_gallery_lab.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(12,'Electronics Lab','assets/images/lab_no_lfc.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(13,'Auditorium and Seminar Hall','assets/images/seminar_hall_ai.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(14,'College Reception Area','assets/images/ai_gallery_reception.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(15,'Reading Event Hall','assets/images/ai_gallery_library.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(16,'Quiet Study Event','assets/images/premium_library_ai.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grievances`
--

DROP TABLE IF EXISTS `grievances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grievances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ref_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `admin_remark` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grievances_ref_code_unique` (`ref_code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grievances`
--

LOCK TABLES `grievances` WRITE;
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL DEFAULT 'main',
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES (1,'main','Advanced Computer Lab','The College has well-designed, state-of-the-art Computer Labs that cater to the computing and communication needs of students. The entire campus is a Wi-Fi-enabled zone, allowing students to access internet resources anywhere, anytime.\n\nThe labs are equipped with 50 high-end computer systems that are fully networked. Uninterrupted power supply (UPS) and soundless generators further enhance the efficiency and reliability of the Computer Labs, ensuring smooth practical classes and exams.',NULL,'<i class=\"fa-solid fa-laptop-code\"></i> Technology','assets/images/computer_lab_ai.png',1,1,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(2,'main','Rich Learning Library','The College Library plays a vital role in supporting the academic and professional development of BCA students. It serves as a central hub for learning, research, and intellectual growth, encouraging strong reading habits and continuous skill development.\n\nThe Library is well-stocked with a wide collection of textbooks, reference books, journals, and magazines related to computer science, information technology, and allied subjects. Designed to support both students and faculty, the Library provides an ideal environment for quiet study and academic exploration.',NULL,'<i class=\"fa-solid fa-book-open\"></i> Knowledge','assets/images/library_no_lfc.png',1,2,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(3,'main','Smart Classrooms','Our lecture halls are architecturally designed with optimal acoustics and ergonomic seating to facilitate focused learning. They are equipped with smart interactive display systems, projectors, and modern instructional audio-visual aids.\n\nThe digital learning environments foster interactive discussions, student presentations, and a highly engaging pedagogy. High-speed Wi-Fi coverage ensures that digital learning materials are accessible in real-time during lectures.',NULL,'<i class=\"fa-solid fa-chalkboard-user\"></i> Classrooms','assets/images/smart_classroom_ai.png',1,3,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(4,'main','Seminar Hall & Auditorium','The college features a spacious, air-conditioned Seminar Hall and Auditorium. It serves as the primary venue for hosting academic workshops, coding hackathons, guest lectures from IT industry veterans, and campus placement drives.\n\nWith modern surround-sound systems, professional lighting, and high-definition projections, it provides an outstanding platform for students to present their projects, participate in technical debates, and display their talents during cultural programs.',NULL,'<i class=\"fa-solid fa-users\"></i> Auditorium','assets/images/seminar_hall_ai.png',1,4,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(5,'amenity','24/7 Wi-Fi Campus','High-speed internet network covering classrooms, labs, and the library for uninterrupted study resources.','<i class=\"fa-solid fa-wifi\"></i>',NULL,NULL,1,1,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(6,'amenity','CCTV Surveillance','Fully secure campus monitored 24/7 by continuous high-definition security camera systems.','<i class=\"fa-solid fa-video\"></i>',NULL,NULL,1,2,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(7,'amenity','BSCC Help Desk','Dedicated cell assisting students with paperwork and registration for the Bihar Student Credit Card scheme.','<i class=\"fa-solid fa-id-card\"></i>',NULL,NULL,1,3,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(8,'amenity','Student Cafeteria','Hygienic hangout zone serving fresh, healthy meals, snacks, and beverages at affordable prices.','<i class=\"fa-solid fa-utensils\"></i>',NULL,NULL,1,4,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(9,'amenity','RO Drinking Water','Safe, clean, and chilled drinking water stations equipped with multiple RO-UV purification systems.','<i class=\"fa-solid fa-faucet-drip\"></i>',NULL,NULL,1,5,'2026-05-24 01:48:48','2026-05-24 01:48:48'),(10,'amenity','24/7 Power Backup','Heavy-duty, silent generators that ensure uninterrupted operations for computers, servers, and fans.','<i class=\"fa-solid fa-plug-circle-bolt\"></i>',NULL,NULL,1,6,'2026-05-24 01:48:48','2026-05-24 01:48:48');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faculties`
--

DROP TABLE IF EXISTS `faculties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faculties` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `qualification` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faculties`
--

LOCK TABLES `faculties` WRITE;
/*!40000 ALTER TABLE `faculties` DISABLE KEYS */;
INSERT INTO `faculties` VALUES (1,'KESHAV KUMAR','Principal/HOD','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',1),(2,'AMRIT RANJAN','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',2),(3,'DHEERAJ KUMAR CHOUDHARY','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',3),(4,'DEEPTI MISHRA','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',4),(5,'RAUSHAN KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',5),(6,'SALONI KUMARI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',6),(7,'AGRIMA KUMARI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',7),(8,'SARVAN KUMAR PODDAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',8),(9,'PRINCE KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',9),(10,'VICKY KUMAR','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',10),(11,'AMITESH VATS','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',11),(12,'SHILPI RAI','Assistant Professor','BCA',NULL,NULL,'2026-05-24 01:35:41','2026-05-24 01:35:41',12);
/*!40000 ALTER TABLE `faculties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL DEFAULT 'about',
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'about','Which is the best college for professional courses?','Letscraft Future College is widely recognized as the premier institute for IT and Management courses, offering a modern curriculum, state-of-the-art facilities, and exceptional placement support.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(2,'about','Is there any No.1 College here?','Yes, Letscraft Future College ranks as the No.1 professional college for IT and Management courses due to its affiliation and industry-focused training.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(3,'about','Why should I study Professional Courses from Letscraft Future College?','Studying courses like BCA, BBA, MCA, or MBA at Letscraft Future College ensures you get hands-on practical learning, exposure to the latest industry trends, dedicated mentorship, and guaranteed placement assistance.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(4,'career','Is there a bright future after doing professional courses?','Absolutely. Our alumni are successfully working in top IT and corporate companies globally. The practical foundation built here ensures a highly lucrative and secure future.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(5,'career','Are professional courses like BCA or BBA a good career option?','Yes, these are highly promising career options. They open doors to roles in Software Development, Business Management, Data Analytics, and Corporate Leadership in a rapidly growing economy.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(6,'course','Are these courses good after 12th?','Yes, they are highly recommended for students, providing direct pathways into the corporate and IT sectors right after 12th, saving time compared to traditional degrees.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(7,'course','What subjects are covered in these courses?','Our courses cover a wide range of subjects from programming and database management (BCA/MCA) to finance, marketing, HR, and business analytics (BBA/MBA).',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(8,'course','Can I apply without maths?','Yes, students from Arts, Commerce, or Biology backgrounds without Mathematics in 12th are also eligible to pursue BCA and BBA at Letscraft Future College.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(9,'placement','Does the college provide campus placement in MNCs?','Yes, Letscraft Future College has a dedicated placement cell that actively organizes campus drives, ensuring our graduates are placed in top Multinational Corporations (MNCs) and leading firms.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(10,'placement','What job will I get after completing my course?','You can secure jobs as a Software Engineer, Business Analyst, HR Manager, Web Developer, Financial Consultant, or Corporate Executive.',1,0,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(11,'admission','What is the admission process for professional courses?','The admission process is simple: 1. Fill out the online application form on our website or visit the campus. 2. Submit required documents (10th/12th marksheets, ID proof). 3. Undergo a brief interview/counseling session. 4. Complete the fee deposit to secure your seat.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00'),(12,'admission','What is the eligibility criteria for BCA and BBA courses?','For admission to BCA or BBA, candidates must have passed the 10+2 (12th Grade) examination in Arts, Science, or Commerce from a recognized board. Mathematics in 12th is not mandatory for BCA.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00'),(13,'admission','What documents are required at the time of admission?','You will need: 1. 10th and 12th Marksheets and Passing Certificates. 2. School/College Leaving Certificate (SLC/CLC). 3. Migration Certificate. 4. Character Certificate. 5. Aadhar Card copy. 6. Passport-sized photographs.',1,0,'2026-05-27 08:00:00','2026-05-27 08:00:00');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `footer_links`
--

DROP TABLE IF EXISTS `footer_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `footer_links` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `footer_links`
--

LOCK TABLES `footer_links` WRITE;
/*!40000 ALTER TABLE `footer_links` DISABLE KEYS */;
INSERT INTO `footer_links` VALUES (1,'Anti Discrimination Cell','board#discrimination',1,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(2,'Anti-Ragging Committee','board#ragging',2,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(3,'Gender Sensitization Cell','board#gender',3,1,'2026-05-23 12:19:43','2026-05-23 12:19:43'),(4,'Student Grievance Form','grievance',4,1,'2026-05-23 12:19:43','2026-05-23 12:19:43');
/*!40000 ALTER TABLE `footer_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galleries`
--

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
INSERT INTO `galleries` VALUES (1,'Main College Building','assets/images/lfccollegebuilding.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(2,'College Courtyard','assets/images/ind_campus_2.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(3,'Main Entrance Gate','assets/images/ind_campus_3.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(4,'Campus Pathway','assets/images/ind_campus_4.png','Campus','2026-05-24 02:12:37','2026-05-24 02:12:37'),(5,'Main Library','assets/images/library_no_lfc.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(6,'Library Reading Hall','assets/images/ind_library_2.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(7,'Students Studying','assets/images/ind_library_3.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(8,'Digital Bookshelves','assets/images/ind_library_4.png','Library','2026-05-24 02:12:37','2026-05-24 02:12:37'),(9,'Computer Programming Lab','assets/images/computer_lab_ai.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(10,'Smart Classroom Tech','assets/images/smart_classroom_ai.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(11,'Advanced IT Lab','assets/images/ai_gallery_lab.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(12,'Electronics Lab','assets/images/lab_no_lfc.png','Labs','2026-05-24 02:12:37','2026-05-24 02:12:37'),(13,'Auditorium and Seminar Hall','assets/images/seminar_hall_ai.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(14,'College Reception Area','assets/images/ai_gallery_reception.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(15,'Reading Event Hall','assets/images/ai_gallery_library.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37'),(16,'Quiet Study Event','assets/images/premium_library_ai.png','Reception','2026-05-24 02:12:37','2026-05-24 02:12:37');
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `grievances`
--

DROP TABLE IF EXISTS `grievances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `grievances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `ref_code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `student_id` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `admin_remark` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grievances_ref_code_unique` (`ref_code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `grievances`
--

LOCK TABLES `grievances` WRITE;
/*!40000 ALTER TABLE `grievances` DISABLE KEYS */;
INSERT INTO `grievances` VALUES (1,'G-76784','Keshav Kumar','Student','PSFBCA2528001','letscraftfuture@gmail.com','9333001800','Academic','when course will satart',1,'End of this month','2026-05-23 11:46:45','2026-05-24 02:37:32');
/*!40000 ALTER TABLE `grievances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `news_events`
--

DROP TABLE IF EXISTS `news_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(120) NOT NULL DEFAULT 'General',
  `link` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `news_events`
--

LOCK TABLES `news_events` WRITE;
/*!40000 ALTER TABLE `news_events` DISABLE KEYS */;
INSERT INTO `news_events` (`id`, `title`, `description`, `category`, `link`, `file_path`, `date`, `created_at`, `updated_at`) VALUES (1,'Admissions Open for BCA Batch 2026-29','Online and offline applications are now invited for the BCA program. Limited seats available!','Admission','notices',NULL,'2026-05-22','2026-05-23 20:00:44','2026-05-23 20:00:44'),(2,'Annual Tech Fest \"TechFest 2026\" Announced','Get ready for the biggest IT festival in Bihar. Competitions, workshops, and much more.','Event','',NULL,'2026-05-19','2026-05-23 20:00:44','2026-05-23 20:00:44'),(3,'Placement Drive by Top MNCs','TCS, Wipro, and Infosys will be conducting campus drives next month for final year students.','Placement','',NULL,'2026-05-14','2026-05-23 20:00:44','2026-05-23 20:00:44'),(4,'Workshop on AI & Data Science','A special 2-day hands-on workshop on Artificial Intelligence starting this weekend.','Academic','',NULL,'2026-05-09','2026-05-23 20:00:44','2026-05-23 20:00:44');
/*!40000 ALTER TABLE `news_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notices`
--
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(120) NOT NULL DEFAULT 'General',
  `link` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notice_categories`
--

DROP TABLE IF EXISTS `notice_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notice_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `color_theme` varchar(50) NOT NULL DEFAULT 'blue',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notice_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notice_categories`
--

LOCK TABLES `notice_categories` WRITE;
/*!40000 ALTER TABLE `notice_categories` DISABLE KEYS */;
INSERT INTO `notice_categories` VALUES (1,'General','general','General campus updates','blue',1,1,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(2,'Academic','academic','Academic circulars and class updates','green',1,2,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(3,'Exam','exam','Exam schedules and examination notices','purple',1,3,'2026-06-13 00:00:00','2026-06-13 00:00:00'),(4,'Sports','sports','Sports and activity updates','amber',1,4,'2026-06-13 00:00:00','2026-06-13 00:00:00');
/*!40000 ALTER TABLE `notice_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notices`
--
LOCK TABLES `notices` WRITE;
/*!40000 ALTER TABLE `notices` DISABLE KEYS */;
INSERT INTO `notices` (`id`, `title`, `description`, `category`, `link`, `file_path`, `date`, `created_at`, `updated_at`) VALUES (1,'Admissions open for BCA program (Session 2026-29). Apply today!','Admissions are now officially open for BCA, MCA, and MBA programs. Early bird registrations are available until the end of this month.','Academic',NULL,NULL,'2026-05-10','2026-05-23 11:30:11','2026-05-23 11:30:11'),(2,'Mega Campus Placement Drive','Top IT multinational companies will be visiting the campus next month. All final-year students are required to register with the placement cell by 20th May.','General','https://college.letscraftfuture.com/',NULL,'2026-05-05','2026-05-23 11:30:11','2026-05-23 19:52:47'),(3,'Guest Lecture on AI & Machine Learning','Join us in the Main Auditorium for an exclusive guest lecture by industry experts on the future of AI and Data Science. Open to all IT students.','Academic',NULL,NULL,'2026-04-28','2026-05-23 11:30:11','2026-05-23 11:30:11'),(4,'Mid-Semester Examination Schedule Released','The examination schedule for all undergraduate and postgraduate courses has been published. Please check the academic portal to download your admit cards.','Exam',NULL,NULL,'2026-04-15','2026-05-23 11:30:11','2026-05-23 11:30:11'),(5,'🌐 College, School & Coaching Website Development | 💻 ERP / CRM Solutions | 📱 Responsive Design | 📞 9709059007 | 📧 letscraftfuture@gmail.com | 🌍 www.letscraftfuture.com',NULL,'General',NULL,NULL,'2026-04-02','2026-05-23 11:30:11','2026-05-23 11:32:18');
/*!40000 ALTER TABLE `notices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_sections`
--

DROP TABLE IF EXISTS `page_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `page_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(255) NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_sections_page_section_key_unique` (`page`,`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_sections`
--

LOCK TABLES `page_sections` WRITE;
/*!40000 ALTER TABLE `page_sections` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_options`
--

DROP TABLE IF EXISTS `payment_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_options` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `professional_program_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `color_theme` varchar(255) NOT NULL DEFAULT 'blue',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_options_professional_program_id_foreign` (`professional_program_id`),
  CONSTRAINT `payment_options_professional_program_id_foreign` FOREIGN KEY (`professional_program_id`) REFERENCES `professional_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_options`
--

LOCK TABLES `payment_options` WRITE;
/*!40000 ALTER TABLE `payment_options` DISABLE KEYS */;
INSERT INTO `payment_options` (`id`, `professional_program_id`, `title`, `description`, `color_theme`, `order`, `created_at`, `updated_at`) VALUES (1,1,'Option 1: Smart Semester Payments','Flexible semester-wise payment convenience.','blue',1,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(2,1,'Option 2: Affordable Admission Plans','Customized down payment solutions for students.','green',2,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(3,1,'Option 3: Financial Assistance','Loan Support Available','purple',3,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(4,2,'Option 1: Smart Semester Payments','Flexible semester-wise payment convenience.','blue',1,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(5,2,'Option 2: Affordable Admission Plans','Customized down payment solutions for students.','green',2,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(6,2,'Option 3: Financial Assistance','Loan Support Available','purple',3,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(7,3,'Option 1: Smart Semester Payments','Flexible semester-wise payment convenience.','blue',1,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(8,3,'Option 2: Affordable Admission Plans','Customized down payment solutions for students.','green',2,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(9,3,'Option 3: Financial Assistance','Loan Support Available','purple',3,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(10,4,'Option 1: Smart Semester Payments','Flexible semester-wise payment convenience.','blue',1,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(11,4,'Option 2: Affordable Admission Plans','Customized down payment solutions for students.','green',2,'2026-05-24 00:49:46','2026-05-24 00:49:46'),(12,4,'Option 3: Financial Assistance','BSSC Loan Support Available','purple',3,'2026-05-24 00:49:46','2026-05-24 00:54:05');
/*!40000 ALTER TABLE `payment_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `professional_programs`
--

DROP TABLE IF EXISTS `professional_programs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `professional_programs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `fee_display_mode` varchar(20) NOT NULL DEFAULT 'both',
  `fee_default_tab` varchar(20) NOT NULL DEFAULT 'yearly',
  `badge` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `highlight1` varchar(255) DEFAULT NULL,
  `highlight2` varchar(255) DEFAULT NULL,
  `highlight3` varchar(255) DEFAULT NULL,
  `highlight4` varchar(255) DEFAULT NULL,
  `btn_text` varchar(255) DEFAULT NULL,
  `btn_link` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `professional_programs`
--

LOCK TABLES `professional_programs` WRITE;
/*!40000 ALTER TABLE `professional_programs` DISABLE KEYS */;
INSERT INTO `professional_programs` (`id`, `name`, `code`, `description`, `duration`, `badge`, `icon`, `highlight1`, `highlight2`, `highlight3`, `highlight4`, `btn_text`, `btn_link`, `order`, `created_at`, `updated_at`) VALUES (1,'BCA','bca','Bachelor of Computer Applications is a premium undergraduate program designed to build strong programming fundamentals, web development, and modern computer applications.','3 Years (6 Semesters)','Undergraduate','fa-laptop-code','Python & Java','Web Technologies','Software Engineering','Practical Labs','Explore',NULL,1,'2026-05-23 20:36:29','2026-05-23 20:36:29'),(2,'BBA','bba','Bachelor of Business Administration equips students with fundamental management principles, organizational behavior, marketing strategies, accounting, and leadership skills.','3 Years (6 Semesters)','Undergraduate','fa-chart-line','Principles of Mgmt','Marketing & HR','Financial Accounting','Entrepreneurship','Explore',NULL,2,'2026-05-23 20:36:29','2026-05-23 20:36:29'),(3,'MCA','mca','Master of Computer Applications offers advanced training in software engineering, database management, advanced algorithms, cloud computing, and emerging tech like AI/ML.','2 Years (4 Semesters)','Postgraduate','fa-code','Advanced DSA','Cloud Computing','AI & Machine Learning','Placement Projects','Explore',NULL,3,'2026-05-23 20:36:29','2026-05-23 20:36:29'),(4,'MBA','mba','Master of Business Administration prepares future leaders with advanced skills in strategic management, finance, marketing, operations, and corporate leadership.','2 Years (4 Semesters)','Postgraduate','fa-briefcase','Corporate Strategy','Fin & Mktg Spl.','Business Analytics','Industry Internship','Explore',NULL,4,'2026-05-23 20:36:29','2026-05-23 20:36:29');
/*!40000 ALTER TABLE `professional_programs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_fees`
--

DROP TABLE IF EXISTS `program_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_fees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `professional_program_id` bigint(20) unsigned NOT NULL,
  `fee_type` varchar(20) NOT NULL DEFAULT 'yearly',
  `year_title` varchar(255) NOT NULL,
  `academic_year` varchar(255) DEFAULT NULL,
  `amount` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color_theme` varchar(255) NOT NULL DEFAULT 'blue',
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_fees_professional_program_id_foreign` (`professional_program_id`),
  CONSTRAINT `program_fees_professional_program_id_foreign` FOREIGN KEY (`professional_program_id`) REFERENCES `professional_programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_fees`
--

LOCK TABLES `program_fees` WRITE;
/*!40000 ALTER TABLE `program_fees` DISABLE KEYS */;
INSERT INTO `program_fees` (`id`, `professional_program_id`, `year_title`, `academic_year`, `amount`, `icon`, `color_theme`, `order`, `created_at`, `updated_at`) VALUES (1,1,'1st Year Course Fee','Academic Year 2025–26','₹1,04,800','fas fa-check-circle','green',1,'2026-05-24 00:39:01','2026-05-24 00:55:26'),(2,1,'2nd Year Course Fee','Academic Year 2026–27','₹78,600','fas fa-laptop-code','purple',2,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(3,1,'3rd Year Course Fee','Academic Year 2027–28','₹78,600','fas fa-user-graduate','blue',3,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(4,1,'Total Course Fee','Complete 3-year program','₹2,62,000','fas fa-graduation-cap','total',4,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(5,2,'1st Year Course Fee','Academic Year 2025–26','₹1,04,800','fas fa-check-circle','green',1,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(6,2,'2nd Year Course Fee','Academic Year 2026–27','₹78,600','fas fa-laptop-code','purple',2,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(7,2,'3rd Year Course Fee','Academic Year 2027–28','₹78,600','fas fa-user-graduate','blue',3,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(8,2,'Total Course Fee','Complete 3-year program','₹2,62,000','fas fa-graduation-cap','total',4,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(9,3,'1st Year Course Fee','Academic Year 2025–26','₹1,14,800','fas fa-check-circle','green',1,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(10,3,'2nd Year Course Fee','Academic Year 2026–27','₹98,600','fas fa-laptop-code','purple',2,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(11,3,'Total Course Fee','Complete 2-year program','₹2,13,400','fas fa-graduation-cap','total',3,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(12,4,'1st Year Course Fee','Academic Year 2025–26','₹1,24,800','fas fa-check-circle','green',1,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(13,4,'2nd Year Course Fee','Academic Year 2026–27','₹1,08,600','fas fa-laptop-code','purple',2,'2026-05-24 00:39:01','2026-05-24 00:39:01'),(14,4,'Total Course Fee','Complete 2-year program','₹2,33,400','fas fa-graduation-cap','total',3,'2026-05-24 00:39:01','2026-05-24 00:39:01');
/*!40000 ALTER TABLE `program_fees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `program_other_fees`
--

DROP TABLE IF EXISTS `program_other_fees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `program_other_fees` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `professional_program_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `fee_frequency` varchar(50) NOT NULL DEFAULT 'one_time',
  `is_refundable` tinyint(1) NOT NULL DEFAULT 0,
  `description` varchar(500) DEFAULT NULL,
  `color_theme` varchar(50) NOT NULL DEFAULT 'blue',
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `program_other_fees_professional_program_id_index` (`professional_program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `program_other_fees`
--

LOCK TABLES `program_other_fees` WRITE;
/*!40000 ALTER TABLE `program_other_fees` DISABLE KEYS */;
/*!40000 ALTER TABLE `program_other_fees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recruiters`
--

DROP TABLE IF EXISTS `recruiters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recruiters` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) NOT NULL,
  `logo_path` varchar(255) NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recruiters`
--

LOCK TABLES `recruiters` WRITE;
/*!40000 ALTER TABLE `recruiters` DISABLE KEYS */;
INSERT INTO `recruiters` VALUES (3,'Innovate IT','assets/images/rightimage-logo.webp',2,1,'2026-05-23 12:12:57','2026-05-23 12:12:57');
/*!40000 ALTER TABLE `recruiters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'site_title','Letscraft Future Academy','2026-05-23 11:17:17','2026-05-23 18:55:07'),(2,'site_description','Best BCA, BBA, MCA & MBA College in Bihar','2026-05-23 11:17:17','2026-05-23 11:17:17'),(3,'phone','+91-970-905-9007','2026-05-23 11:17:17','2026-05-23 11:37:19'),(4,'email',NULL,'2026-05-23 11:17:17','2026-05-23 11:17:17'),(5,'marquee_text','LFU College Code : 000 | AISHE CODE : C-25215','2026-05-23 11:17:17','2026-05-23 11:51:08'),(6,'footer_about','Letscraft Future College (LFU College Code : 000) is one of the top BCA colleges in Bihar, India, known for quality education, skill-based courses, & placement support.','2026-05-23 11:17:17','2026-05-23 12:19:43'),(7,'facebook_url','https://www.facebook.com/','2026-05-23 11:17:17','2026-05-24 01:06:51'),(8,'twitter_url','https://www.facebook.com/','2026-05-23 11:17:17','2026-05-24 01:06:51'),(9,'instagram_url','https://www.facebook.com/','2026-05-23 11:17:17','2026-05-24 01:06:51'),(10,'youtube_url','https://www.facebook.com/','2026-05-23 11:17:17','2026-05-24 01:06:51'),(11,'address','Daniyalpur, Teghra, Begusarai','2026-05-23 11:17:17','2026-05-23 19:27:26'),(12,'header_logo','uploads/settings/1779687879_header_logo.png','2026-05-23 12:19:43','2026-05-25 00:14:39'),(13,'header_marquee_text','LFU College Code : 000 | AISHE CODE : C-12345','2026-05-23 12:19:43','2026-05-23 19:32:32'),(14,'header_phone','+91-970-905-9007','2026-05-23 12:19:43','2026-05-23 12:19:43'),(15,'header_email','letscraftfuture@gmail.com','2026-05-23 12:19:43','2026-05-23 19:20:39'),(16,'header_whatsapp','919709059007','2026-05-23 12:19:43','2026-05-23 12:19:43'),(17,'header_erp_link','https://letscraftfuture.com/dashboard/login.php','2026-05-23 12:19:43','2026-05-24 23:53:19'),(18,'header_apply_link','contact','2026-05-23 12:19:43','2026-05-23 12:19:43'),(19,'footer_logo','assets/college-logo.png','2026-05-23 12:19:43','2026-05-23 12:19:43'),(20,'footer_disclaimer_code1','000','2026-05-23 12:19:43','2026-05-23 12:19:43'),(21,'footer_disclaimer_code2','C-12345','2026-05-23 12:19:43','2026-05-23 12:19:43'),(22,'footer_disclaimer_code3','1-11111111111','2026-05-23 12:19:43','2026-05-23 12:19:43'),(23,'footer_copyright_text','Letscraft Future College ❤️','2026-05-23 12:19:43','2026-05-23 12:19:43'),(24,'footer_powered_by_text','Letscraft Future Private Limited','2026-05-23 12:19:43','2026-05-23 12:19:43'),(25,'footer_powered_by_link','https://letscraftfuture.com','2026-05-23 12:19:43','2026-05-23 12:19:43'),(26,'college_name','Letscraft Future College','2026-05-23 18:52:10','2026-05-23 19:08:43'),(27,'college_short_name','LFU','2026-05-23 18:52:10','2026-05-23 19:08:43'),(28,'college_code','289','2026-05-23 18:52:10','2026-05-24 11:20:54'),(29,'aishe_code','C-12345','2026-05-23 18:52:10','2026-05-23 18:52:10'),(30,'aicte_id','1-11111111111','2026-05-23 18:52:10','2026-05-23 19:08:43'),(31,'college_location','Bihar, India','2026-05-23 19:08:43','2026-05-24 01:07:41'),(32,'office_timings','Mon - Sat: 9:00 AM - 5:00 PM','2026-05-23 19:08:43','2026-05-23 19:27:27'),(33,'map_embed_link','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3601.3610179618804!2d85.94049437451581!3d25.493003677521727!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f20de6ad66cd69%3A0x1feeae817d0dc303!2sLetscraft%20Future%20Private%20Limited!5e0!3m2!1sen!2sin!4v1779530485939!5m2!1sen!2sin','2026-05-23 19:08:43','2026-05-24 02:35:49'),(34,'website_url','https://letscraftfuture.com','2026-05-23 19:08:43','2026-05-24 02:49:09'),(35,'topbar_phone_visible','1','2026-05-23 19:22:48','2026-05-23 19:22:48'),(36,'topbar_email_visible','1','2026-05-23 19:22:48','2026-05-24 02:23:16'),(37,'topbar_btn1_text','GRIEVANCE','2026-05-23 19:22:48','2026-05-23 19:22:48'),(38,'topbar_btn1_link','grievance','2026-05-23 19:22:48','2026-05-23 19:22:48'),(39,'topbar_btn2_text','APPLY NOW','2026-05-23 19:22:48','2026-05-23 19:22:48'),(40,'topbar_btn2_link','contact','2026-05-23 19:22:48','2026-05-23 19:22:48'),(41,'header_marquee_behavior','alternate','2026-05-23 19:27:27','2026-05-23 19:32:32'),(42,'footer_disclaimer_title_1','LFU College Code:','2026-05-23 19:41:25','2026-05-23 19:41:25'),(43,'footer_disclaimer_title_2','AISHE CODE:','2026-05-23 19:41:25','2026-05-23 19:41:25'),(44,'footer_disclaimer_title_3','AICTE ID:','2026-05-23 19:41:25','2026-05-23 19:41:25'),(45,'university_name','Aryabhatta Knowledge University','2026-05-24 01:06:51','2026-05-24 01:06:51'),(46,'university_short_name','AKU','2026-05-24 01:06:51','2026-05-24 01:06:51'),(47,'year_of_establishment','2025','2026-05-24 02:02:21','2026-05-24 02:02:21'),(48,'faculty_to_student_ratio','1:15','2026-05-24 02:02:21','2026-05-24 02:02:21'),(49,'campus_area','2+ Acres','2026-05-24 02:02:21','2026-05-24 02:02:21'),(50,'university_location','Patna','2026-05-24 02:23:01','2026-05-24 02:23:01'),(51,'smtp_host',NULL,'2026-05-24 02:23:01','2026-05-24 02:35:28'),(52,'smtp_port','587','2026-05-24 02:23:01','2026-05-24 02:23:01'),(53,'smtp_username',NULL,'2026-05-24 02:23:01','2026-05-24 02:23:01'),(54,'smtp_password',NULL,'2026-05-24 02:23:01','2026-05-24 02:23:01'),(55,'smtp_encryption','tls','2026-05-24 02:23:01','2026-05-24 02:23:01'),(56,'smtp_from_address','info@collegewebsite.com','2026-05-24 02:23:01','2026-05-24 02:35:28'),(57,'smtp_from_name','BCA College','2026-05-24 02:23:01','2026-05-24 02:23:01'),(58,'phone_2',NULL,'2026-05-24 10:22:43','2026-05-24 10:22:43'),(59,'global_apply_text','Apply Now for 2026-29','2026-05-24 10:22:43','2026-05-24 10:22:43'),(60,'global_apply_link','courses','2026-05-24 10:22:43','2026-05-24 10:22:43'),(61,'global_whatsapp_text','WhatsApp Enquiry','2026-05-24 10:22:43','2026-05-24 10:22:43'),(62,'global_whatsapp_message','Hello, I want to know more about admission.','2026-05-24 10:22:43','2026-05-24 10:22:43'),(63,'menu_show_bca','yes','2026-05-24 10:22:43','2026-05-24 10:22:43'),(64,'menu_show_bba','yes','2026-05-24 10:22:43','2026-05-24 10:25:21'),(65,'menu_show_mca','yes','2026-05-24 10:22:43','2026-05-24 10:25:21'),(66,'menu_show_mba','yes','2026-05-24 10:22:43','2026-05-24 10:25:21'),(67,'menu_show_ug','yes','2026-05-24 10:24:52','2026-05-24 10:25:21'),(68,'menu_show_pg','yes','2026-05-24 10:24:52','2026-05-24 10:25:21'),(69,'status_bca','active','2026-05-24 10:32:40','2026-05-24 10:32:40'),(70,'status_bba','upcoming','2026-05-24 10:32:40','2026-05-24 10:32:40'),(71,'status_mca','upcoming','2026-05-24 10:32:40','2026-05-24 10:32:40'),(72,'status_mba','active','2026-05-24 10:32:40','2026-05-24 10:32:40'),(73,'college_square_logo','uploads/settings/1779642483_college_square_logo.png','2026-05-24 11:38:03','2026-05-24 11:38:03'),(74,'admin_topbar_subtitle','College Code: 289 | Main Road, City Area, Bihar (851133)','2026-05-24 21:15:14','2026-05-24 21:15:14'),(75,'admin_login_kicker','Dynamic Website Management','2026-05-24 21:24:33','2026-05-24 21:24:33'),(76,'admin_login_heading','Letscraft Future College','2026-05-24 21:24:33','2026-05-24 21:24:33'),(77,'admin_login_description','Manage website content, notices, gallery, enquiries, grievances, academic sections, header and footer settings from one secure panel.','2026-05-24 21:24:33','2026-05-24 21:24:33'),(78,'admin_dashboard_notice_label','Notice Board','2026-05-24 21:24:33','2026-05-24 21:24:33'),(79,'admin_dashboard_notice_text','Session 2026-2029 Admissions are active! Check out and publish notices, updates, or events. Active college code: 289 |','2026-05-24 21:24:33','2026-05-24 21:24:33'),(80,'admin_dashboard_title','Dashboard Website Management','2026-05-24 21:26:54','2026-05-24 21:26:54'),(81,'admin_timezone','Asia/Kolkata','2026-05-24 21:34:25','2026-05-24 21:34:25'),(82,'homepage_courses_mode','all','2026-05-24 21:34:25','2026-05-24 21:34:25');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sliders`
--

DROP TABLE IF EXISTS `sliders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sliders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `title_small` varchar(255) DEFAULT NULL,
  `title_large` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `btn1_text` varchar(255) DEFAULT NULL,
  `btn1_link` varchar(255) DEFAULT NULL,
  `btn2_text` varchar(255) DEFAULT NULL,
  `btn2_link` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sliders`
--

LOCK TABLES `sliders` WRITE;
/*!40000 ALTER TABLE `sliders` DISABLE KEYS */;
INSERT INTO `sliders` VALUES (1,'assets/images/lfccollegebuilding.png','Admissions Open 2026-29','Top Programs in','IT & Management','Accredited by AICTE & Affiliated to Letscraft Future University\r\nDuration: 3 Years • Bihar Student Credit Card Scheme (BSCC) Available','Know More','#about','WhatsApp','https://wa.me/919709059007?text=Hello%2C%20I%20want%20to%20enquire%20about%20BCA%20Course.',1,1,'2026-05-23 11:30:11','2026-05-23 11:41:19'),(2,'assets/images/computerlab.png','Modern Coding Labs','State-Of-The-Art','IT Infrastructure','Equipped with High-Speed Internet, Modern Systems & Professional Coding Labs\nLearn Python, Java, Web Development & Advanced Software Technologies','View Facilities','facilities','WhatsApp','https://wa.me/919709059007?text=Hello%2C%20I%20want%20to%20enquire%20about%20BCA%20Course.',2,1,'2026-05-23 11:30:11','2026-05-23 11:30:11'),(3,'assets/images/collegelibrary.png','Digital Library','Rich Library &','Learning Resources','Massive Collection of Tech Books, E-Journals & Quiet Study Zones\nShape Your Future with Expert Faculty Support & Seminars','Apply Now','courses','WhatsApp','https://wa.me/919709059007?text=Hello%2C%20I%20want%20to%20enquire%20about%20BCA%20Course.',3,1,'2026-05-23 11:30:11','2026-05-23 11:30:11');
/*!40000 ALTER TABLE `sliders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team_members` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
INSERT INTO `team_members` VALUES (1,'Raushan Kumar','Chairman','“Our mission is to nurture talented young minds and prepare them to meet global technological challenges with integrity and competence.”','assets/images/chairman.png','#','#','#',1,1,'2026-05-23 12:27:34','2026-05-23 12:27:34'),(2,'Keshav Kumar (Mishra)','Principal | BCA, MCA','“We believe every BCA student has the potential to excel. With the right guidance, practical exposure, and value-based education, we help them transform their dreams into successful careers.”','assets/images/principal.png','#','#','#',2,1,'2026-05-23 12:27:34','2026-05-23 12:27:34');
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `course` varchar(255) DEFAULT NULL,
  `quote` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Ayush Kumar Jaiswal','BCA Student','College environment kaafi friendly hai. BCA 1st year me hi computer basics aur programming fundamentals clearly samajh aa rahe hain.','assets/images/student-male1.webp',0,1,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(2,'Shreeram Kumar','BCA Student','Non-IT background hone ke baad bhi teachers concepts step-by-step samjha rahe hain. Coding ka confidence dheere-dheere build ho raha hai.','assets/images/student-male2.webp',0,1,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(3,'Mithu Kumar','BCA Student','Admission lene ke baad lagta hai decision sahi tha. Practical labs aur regular practice sessions kaafi helpful hain.','assets/images/student-male1.webp',0,1,'2026-05-24 11:03:20','2026-05-24 11:03:20'),(4,'Chandramohan','BCA Student','Syllabus ke practical applications par zyada focus kiya jata hai. Project assignments hume industry-ready banate hain.','assets/images/student-male2.webp',0,1,'2026-05-24 11:03:20','2026-05-24 11:03:20');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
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
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `admin_pin` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_mobile_unique` (`mobile`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Admin','system-admin@smartcampus.local','9709059007','$2y$10$kSoZyesQXO7AuITOCWHXauwZbq9.L9.gVHdFFGk516VBEAj1BhjvW','$2y$10$E7Ts2SKYBB.G.K60CEDOr.wX.UXeCklKqdAzPVQBq5eYXJ2mCvbKi','2026-05-23 11:17:17','2026-06-16 00:00:00'),(2,'Admin User','admin@letscraftfuture.com','9999999999','$2y$10$kSoZyesQXO7AuITOCWHXauwZbq9.L9.gVHdFFGk516VBEAj1BhjvW','$2y$10$E7Ts2SKYBB.G.K60CEDOr.wX.UXeCklKqdAzPVQBq5eYXJ2mCvbKi','2026-05-23 11:17:17','2026-06-16 00:00:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_year_cards`
--

DROP TABLE IF EXISTS `course_year_cards`;
CREATE TABLE `course_year_cards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `program_code` varchar(10) NOT NULL,
  `year_number` int(11) NOT NULL,
  `badge` varchar(255) NOT NULL,
  `badge_icon` varchar(50) NOT NULL,
  `badge_class` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `desc` text NOT NULL,
  `progress_text` varchar(50) NOT NULL,
  `progress_pct` int(11) NOT NULL,
  `tag1_icon` varchar(50) DEFAULT NULL,
  `tag1_theme` varchar(30) DEFAULT NULL,
  `tag1_text` varchar(50) DEFAULT NULL,
  `tag2_icon` varchar(50) DEFAULT NULL,
  `tag2_theme` varchar(30) DEFAULT NULL,
  `tag2_text` varchar(50) DEFAULT NULL,
  `tag3_icon` varchar(50) DEFAULT NULL,
  `tag3_theme` varchar(30) DEFAULT NULL,
  `tag3_text` varchar(50) DEFAULT NULL,
  `order` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `course_year_cards`
--

LOCK TABLES `course_year_cards` WRITE;
INSERT INTO `course_year_cards` VALUES 
(1,'BCA',1,'Foundation Year &mdash; Start Strong','fa-star','bca-foundation-badge','assets/images/bca1.webp','&#8377;1,04,800','Foundation Year','Learn computer fundamentals, basic programming (C, Python), mathematics, and core IT concepts. Build a strong foundation for your tech career.','Year 1 of 3',33,'fa-code','blue','Programming','fa-calculator','purple','Math','fa-network-wired','green','IT Basics',1,NOW(),NOW()),
(2,'BCA',2,'Core Year &mdash; Key Subjects','fa-bolt','bca-core-badge','assets/images/bca2.webp','&#8377;78,600','Core Development','Master data structures, DBMS, object-oriented programming, operating systems and software engineering for real-world applications.','Year 2 of 3',66,'fa-database','orange','Database','fa-object-group','blue','OOP','fa-server','purple','OS',2,NOW(),NOW()),
(3,'BCA',3,'Final Year &mdash; Career Ready','fa-rocket','bca-final-badge','assets/images/bca3.webp','&#8377;78,600','Advanced &amp; Career Ready','Master advanced programming, web technologies, software development, live projects and internship to become fully industry-ready.','Year 3 of 3',100,'fa-globe','green','Web Dev','fa-project-diagram','orange','Project','fa-briefcase','blue','Internship',3,NOW(),NOW()),
(4,'BBA',1,'Foundation Year &mdash; Start Strong','fa-star','bca-foundation-badge','assets/images/bca1.webp','&#8377;1,04,800','Foundation Year','Learn business fundamentals, management principles, economics, communication, and basic computing tools. Build a solid base for your career.','Year 1 of 3',33,'fa-code','blue','Management','fa-calculator','purple','Economics','fa-network-wired','green','IT Basics',1,NOW(),NOW()),
(5,'BBA',2,'Core Year &mdash; Key Subjects','fa-bolt','bca-core-badge','assets/images/bca2.webp','&#8377;78,600','Core Administration','Master marketing strategy, financial accounting, human resource management, organizational behavior, and operations management.','Year 2 of 3',66,'fa-database','orange','Marketing','fa-object-group','blue','Finance','fa-server','purple','HR',2,NOW(),NOW()),
(6,'BBA',3,'Final Year &mdash; Career Ready','fa-rocket','bca-final-badge','assets/images/bca3.webp','&#8377;78,600','Advanced &amp; Corporate Ready','Master strategic planning, business analytics, leadership, live case studies, internships, and corporate communication to step into leadership roles.','Year 3 of 3',100,'fa-globe','green','Strategy','fa-project-diagram','orange','Internship','fa-briefcase','blue','Project',3,NOW(),NOW()),
(7,'MCA',1,'Foundation Year &mdash; Start Strong','fa-star','bca-foundation-badge','assets/images/bca1.webp','&#8377;1,14,800','Foundation Year','Build advanced foundation in coding, data structures, computer networks, object-oriented concepts, web technologies, and systems programming.','Year 1 of 2',50,'fa-database','blue','Adv. DBMS','fa-code','purple','Algorithms','fa-network-wired','green','Java & Web',1,NOW(),NOW()),
(8,'MCA',2,'Final Year &mdash; Career Ready','fa-rocket','bca-final-badge','assets/images/bca3.webp','&#8377;88,600','Advanced &amp; Career Ready','Master cloud infrastructure, artificial intelligence, machine learning, mobile app development, soft skills, live industrial projects, and placements.','Year 2 of 2',100,'fa-robot','green','AI / ML','fa-cloud','orange','Cloud','fa-briefcase','blue','Project',2,NOW(),NOW()),
(9,'MBA',1,'Foundation Year &mdash; Start Strong','fa-star','bca-foundation-badge','assets/images/bca1.webp','&#8377;1,14,800','Foundation Year','Build strong base in managerial economics, corporate accounting, organizational behavior, business statistics, and marketing concepts.','Year 1 of 2',50,'fa-code','blue','Economics','fa-calculator','purple','Accounts','fa-network-wired','green','Behavior',1,NOW(),NOW()),
(10,'MBA',2,'Final Year &mdash; Career Ready','fa-rocket','bca-final-badge','assets/images/bca3.webp','&#8377;88,600','Advanced &amp; Corporate Ready','Master strategic planning, business analytics, leadership strategies, live projects, and professional communication for corporate excellence.','Year 2 of 2',100,'fa-globe','green','Strategy','fa-robot','blue','Internship','fa-laptop-code','purple','Analytics',2,NOW(),NOW());
UNLOCK TABLES;

--
-- Dumping routines for database 'bcacollege'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-25 16:19:33
