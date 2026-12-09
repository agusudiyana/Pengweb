-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: sewajas
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Current Database: `sewajas`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `sewajas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `sewajas`;

--
-- Table structure for table `tb_admin`
--

DROP TABLE IF EXISTS `tb_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_admin` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_admin`
--

LOCK TABLES `tb_admin` WRITE;
/*!40000 ALTER TABLE `tb_admin` DISABLE KEYS */;
INSERT INTO `tb_admin` VALUES (1,'Bayu','bayu@gmail.com'),(2,'dekagus','dekagus@gmail.com'),(3,'adit','adit@gmail.com'),(4,'desta','desta@gmail.com'),(5,'camat','camat@gmail.com');
/*!40000 ALTER TABLE `tb_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_customer`
--

DROP TABLE IF EXISTS `tb_customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_customer` (
  `id_customer` int NOT NULL AUTO_INCREMENT,
  `nama_customer` varchar(200) NOT NULL,
  `no_hp` varchar(30) NOT NULL,
  `KTP` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_customer`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_customer`
--

LOCK TABLES `tb_customer` WRITE;
/*!40000 ALTER TABLE `tb_customer` DISABLE KEYS */;
INSERT INTO `tb_customer` VALUES (3,'surya','937479340','87654567898'),(4,'bayu','98373746','373637'),(5,'desta','87654321','98756'),(6,'Adit','948758','2936567'),(7,'mamat','9876','928376'),(8,'agus','9876','67890'),(9,'agus','9876','67890'),(10,'agus','12345','54321'),(11,'dian','56789','98765'),(12,'bayu','98765','56789'),(13,'agus','812345678','868009645'),(14,'Desta','812345678','98754345'),(15,'jshk','827364','987735'),(16,'surya','8287363','09382'),(20,'alip','9826','0976378'),(21,'putra','082434627','5271758296'),(22,'bayuputrayasa','082146789679','uploads/identitas/id_1793857723_9f6c3f12.png'),(23,'debayu','087825258736','uploads/identitas/id_1793703169_b62d75ae.png'),(24,'odading','0837326829','uploads/identitas/id_1793857989_1f8c4697.png'),(25,'pak yan','0827353782','uploads/identitas/id_1793858432_bc783d10.png'),(26,'putrayasa','82020398','uploads/identitas/id_1793858704_0794289c.png');
/*!40000 ALTER TABLE `tb_customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_detail_transaksi`
--

DROP TABLE IF EXISTS `tb_detail_transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_detail_transaksi` (
  `id_detail` int NOT NULL AUTO_INCREMENT,
  `id_order` int NOT NULL COMMENT 'Referensi ke tb_order',
  `id_jas` int DEFAULT NULL COMMENT 'Referensi ke tb_jas (snapshot saat sewa)',
  `nama_jas` varchar(100) NOT NULL COMMENT 'Nama jas saat transaksi (snapshot)',
  `ukuran` varchar(20) NOT NULL COMMENT 'Ukuran yang disewa',
  `warna` varchar(50) DEFAULT NULL COMMENT 'Warna jas',
  `harga_sewa` decimal(15,2) NOT NULL COMMENT 'Harga sewa per unit saat transaksi',
  `lama_sewa` int NOT NULL DEFAULT '1' COMMENT 'Lama sewa dalam hari',
  `subtotal` decimal(15,2) NOT NULL COMMENT 'harga_sewa × lama_sewa',
  `keterangan` text COMMENT 'Catatan tambahan item',
  PRIMARY KEY (`id_detail`),
  KEY `fk_detail_order` (`id_order`),
  KEY `fk_detail_jas` (`id_jas`),
  CONSTRAINT `fk_detail_jas` FOREIGN KEY (`id_jas`) REFERENCES `tb_jas` (`id_jas`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_order` FOREIGN KEY (`id_order`) REFERENCES `tb_order` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Rincian item setiap transaksi order sewa jas';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_detail_transaksi`
--

LOCK TABLES `tb_detail_transaksi` WRITE;
/*!40000 ALTER TABLE `tb_detail_transaksi` DISABLE KEYS */;
INSERT INTO `tb_detail_transaksi` VALUES (1,25,16353649,'bling bling','-','Silver',150000.00,3,450000.00,NULL),(2,26,16353649,'bling bling','-','Silver',150000.00,1,150000.00,NULL),(3,27,16353649,'bling bling','-','Silver',150000.00,1,150000.00,NULL),(4,35,16353649,'bling bling','S','Silver',150000.00,3,450000.00,NULL),(5,23,16353651,'dinner suits','-','hitam',155000.00,3,465000.00,NULL),(6,24,16353651,'dinner suits','-','hitam',155000.00,3,465000.00,NULL),(7,31,16353653,'Tailor- Made','-','cream',175000.00,3,525000.00,NULL),(8,30,16353654,'gold','-','emas',145000.00,3,435000.00,NULL),(9,36,16353654,'gold','S','emas',145000.00,3,435000.00,NULL);
/*!40000 ALTER TABLE `tb_detail_transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_jas`
--

DROP TABLE IF EXISTS `tb_jas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_jas` (
  `id_jas` int NOT NULL AUTO_INCREMENT,
  `Nama_jas` varchar(100) NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kategori` varchar(50) NOT NULL DEFAULT 'Formal',
  `Ukuran_jas` varchar(50) NOT NULL,
  `Warna_jas` varchar(50) NOT NULL,
  `Harga_sewa` float NOT NULL,
  `Stok` int NOT NULL,
  PRIMARY KEY (`id_jas`)
) ENGINE=InnoDB AUTO_INCREMENT=16353656 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_jas`
--

LOCK TABLES `tb_jas` WRITE;
/*!40000 ALTER TABLE `tb_jas` DISABLE KEYS */;
INSERT INTO `tb_jas` VALUES (16353649,'bling bling','gbr.jas2.jpeg','Pernikahan','S, M, L, XL, XXL','Silver',150000,6),(16353650,'Demon','gbr.jas3.jpeg','Tuxedo','S, M, L, XL, XXL','Navy',130000,5),(16353651,'dinner suits','gbr.jas1.jpeg','Tuxedo','S, M, L, XL, XXL','hitam',155000,6),(16353652,'rosed','gbr.jas4.jpeg','Wisuda','S, M, L, XL, XXL','Merah',145000,2),(16353653,'Tailor- Made','gbr.jas5.jpeg','Formal','S, M, L, XL, XXL','cream',175000,5),(16353654,'gold','gbr.jas2.jpeg','Pernikahan','S, M, L, XL, XXL','emas',145000,5);
/*!40000 ALTER TABLE `tb_jas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_order`
--

DROP TABLE IF EXISTS `tb_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_order` (
  `id_order` int NOT NULL AUTO_INCREMENT,
  `id_customer` int NOT NULL,
  `id_jas` int DEFAULT NULL,
  `ukuran_sewa` varchar(20) DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `tanggal_sewa` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `status` enum('diproses','disewa','selesai','dikembalikan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `total_harga` decimal(65,0) NOT NULL,
  `tipe_pembayaran` varchar(20) NOT NULL DEFAULT 'lunas',
  `metode_pembayaran` varchar(50) NOT NULL DEFAULT 'toko',
  `nominal_bayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status_pembayaran` varchar(50) NOT NULL DEFAULT 'menunggu_konfirmasi',
  PRIMARY KEY (`id_order`),
  KEY `fk_order_customer` (`id_customer`),
  KEY `fk_order_jas` (`id_jas`),
  KEY `fk_order_user` (`id_user`),
  CONSTRAINT `fk_order_customer` FOREIGN KEY (`id_customer`) REFERENCES `tb_customer` (`id_customer`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_order_jas` FOREIGN KEY (`id_jas`) REFERENCES `tb_jas` (`id_jas`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_order_user` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_order`
--

LOCK TABLES `tb_order` WRITE;
/*!40000 ALTER TABLE `tb_order` DISABLE KEYS */;
INSERT INTO `tb_order` VALUES (5,4,NULL,NULL,NULL,'2026-05-05','2026-05-07','disewa',200000,'lunas','toko',200000.00,'menunggu_konfirmasi'),(6,3,NULL,NULL,NULL,'2026-05-05','2026-05-05','selesai',100000,'lunas','toko',100000.00,'menunggu_konfirmasi'),(21,10,NULL,NULL,NULL,'2026-05-12','2026-05-14','diproses',150000,'lunas','toko',150000.00,'menunggu_konfirmasi'),(23,12,16353651,NULL,NULL,'2026-05-12','2026-05-14','diproses',155000,'lunas','toko',155000.00,'menunggu_konfirmasi'),(24,13,16353651,NULL,NULL,'2026-05-12','2026-05-14','diproses',155000,'lunas','toko',155000.00,'menunggu_konfirmasi'),(25,14,16353649,NULL,NULL,'2026-05-13','2026-05-15','diproses',150000,'lunas','toko',150000.00,'menunggu_konfirmasi'),(26,15,16353649,NULL,NULL,'2026-05-13','2026-05-13','diproses',150000,'lunas','toko',150000.00,'menunggu_konfirmasi'),(27,16,16353649,NULL,NULL,'2026-09-23','2026-09-23','diproses',150000,'lunas','toko',150000.00,'menunggu_konfirmasi'),(30,20,16353654,NULL,NULL,'2026-11-03','2026-11-05','disewa',145000,'lunas','toko',145000.00,'menunggu_konfirmasi'),(31,21,16353653,NULL,NULL,'2026-11-03','2026-11-05','disewa',175000,'lunas','toko',175000.00,'menunggu_konfirmasi'),(35,22,16353649,'S',NULL,'2026-11-03','2026-11-05','dikembalikan',150000,'dp','toko',75000.00,'lunas'),(36,23,16353654,'S',NULL,'2026-11-03','2026-11-05','disewa',145000,'dp','toko',72500.00,'belum_bayar'),(37,22,16353653,'M',NULL,'2026-11-04','2026-11-06','diproses',175000,'lunas','toko',175000.00,'belum_bayar'),(38,22,16353652,'M',NULL,'2026-11-05','2026-11-07','diproses',145000,'dp','toko',72500.00,'belum_bayar'),(39,25,16353652,'M',NULL,'2026-11-05','2026-11-07','dikembalikan',145000,'dp','toko',72500.00,'belum_bayar');
/*!40000 ALTER TABLE `tb_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_pengembalian`
--

DROP TABLE IF EXISTS `tb_pengembalian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_pengembalian` (
  `id_pengembalian` int NOT NULL AUTO_INCREMENT,
  `id_order` int NOT NULL,
  `tanggal_dikembalikan` date NOT NULL,
  `kondisi_jas` enum('baik','kotor','rusak','hilang') NOT NULL DEFAULT 'baik',
  `denda` decimal(15,2) NOT NULL DEFAULT '0.00',
  `catatan` text,
  PRIMARY KEY (`id_pengembalian`),
  KEY `fk_pengembalian_order` (`id_order`),
  CONSTRAINT `fk_pengembalian_order` FOREIGN KEY (`id_order`) REFERENCES `tb_order` (`id_order`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_pengembalian`
--

LOCK TABLES `tb_pengembalian` WRITE;
/*!40000 ALTER TABLE `tb_pengembalian` DISABLE KEYS */;
INSERT INTO `tb_pengembalian` VALUES (1,6,'2026-10-28','baik',0.00,'Pengembalian tepat waktu kondisi mulus');
/*!40000 ALTER TABLE `tb_pengembalian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_user`
--

DROP TABLE IF EXISTS `tb_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_user`
--

LOCK TABLES `tb_user` WRITE;
/*!40000 ALTER TABLE `tb_user` DISABLE KEYS */;
INSERT INTO `tb_user` VALUES (1,'admin1','222'),(3,'admin','admin');
/*!40000 ALTER TABLE `tb_user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 11:39:57
