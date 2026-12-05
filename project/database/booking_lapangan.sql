-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: booking_lapangan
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
-- Table structure for table `daftar_sewa`
--

DROP TABLE IF EXISTS `daftar_sewa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daftar_sewa` (
  `id_daftar_sewa` int NOT NULL AUTO_INCREMENT,
  `id_lapangan` varchar(10) NOT NULL,
  `id_penyewa` varchar(10) NOT NULL,
  `tanggal_sewa` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  PRIMARY KEY (`id_daftar_sewa`),
  KEY `fk_sewa_penyewa` (`id_penyewa`),
  KEY `idx_jadwal_lapangan` (`id_lapangan`,`tanggal_sewa`,`jam_mulai`,`jam_selesai`),
  CONSTRAINT `fk_sewa_lapangan` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sewa_penyewa` FOREIGN KEY (`id_penyewa`) REFERENCES `penyewa` (`id_penyewa`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_jam_sewa` CHECK ((`jam_selesai` > `jam_mulai`))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `daftar_sewa`
--

LOCK TABLES `daftar_sewa` WRITE;
/*!40000 ALTER TABLE `daftar_sewa` DISABLE KEYS */;
INSERT INTO `daftar_sewa` VALUES (1,'L001','H001','2026-12-10','08:00:00','10:00:00'),(2,'L001','D001','2026-12-10','10:00:00','12:00:00'),(3,'L002','H007','2026-12-10','09:00:00','11:30:00'),(4,'L003','D002','2026-12-11','13:00:00','15:00:00'),(5,'L004','H012','2026-12-12','15:30:00','17:30:00');
/*!40000 ALTER TABLE `daftar_sewa` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_before_insert_sewa` BEFORE INSERT ON `daftar_sewa` FOR EACH ROW BEGIN
    IF EXISTS (
        SELECT 1 FROM daftar_sewa
        WHERE id_lapangan = NEW.id_lapangan
          AND tanggal_sewa = NEW.tanggal_sewa
          AND NEW.jam_mulai < jam_selesai
          AND NEW.jam_selesai > jam_mulai
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Gagal: Jadwal bentrok! Lapangan sudah digunakan pada waktu tersebut.';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_before_update_sewa` BEFORE UPDATE ON `daftar_sewa` FOR EACH ROW BEGIN
    IF EXISTS (
        SELECT 1 FROM daftar_sewa
        WHERE id_lapangan = NEW.id_lapangan
          AND tanggal_sewa = NEW.tanggal_sewa
          AND id_daftar_sewa <> OLD.id_daftar_sewa
          AND NEW.jam_mulai < jam_selesai
          AND NEW.jam_selesai > jam_mulai
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Gagal: Perubahan jadwal bentrok dengan pesanan lain.';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dosen` (
  `id_dosen` varchar(10) NOT NULL,
  `nama_dosen` varchar(100) NOT NULL,
  `fakultas_dosen` enum('FPMIPA','FIP') NOT NULL,
  PRIMARY KEY (`id_dosen`),
  CONSTRAINT `fk_dosen_penyewa` FOREIGN KEY (`id_dosen`) REFERENCES `penyewa` (`id_penyewa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen`
--

LOCK TABLES `dosen` WRITE;
/*!40000 ALTER TABLE `dosen` DISABLE KEYS */;
INSERT INTO `dosen` VALUES ('D001','Dr. Budi Santoso, M.Kom.','FPMIPA'),('D002','Prof. Siti Aminah, M.Pd.','FIP'),('D003','Andi Wijaya, M.Si.','FPMIPA'),('D004','Dr. Ratna Dewi, M.Psi.','FIP');
/*!40000 ALTER TABLE `dosen` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_before_insert_dosen` BEFORE INSERT ON `dosen` FOR EACH ROW BEGIN
    IF NEW.id_dosen NOT REGEXP '^D[0-9]{3}$' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Gagal: Format id_dosen harus diawali D diikuti 3 digit angka (contoh: D001).';
    END IF;

    INSERT INTO penyewa (id_penyewa, jenis_penyewa)
    VALUES (NEW.id_dosen, 'Dosen');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_after_delete_dosen` AFTER DELETE ON `dosen` FOR EACH ROW BEGIN
    DELETE FROM penyewa WHERE id_penyewa = OLD.id_dosen;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `ketua_himpunan`
--

DROP TABLE IF EXISTS `ketua_himpunan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ketua_himpunan` (
  `id_himpunan` varchar(10) NOT NULL,
  `nama_himpunan` varchar(100) NOT NULL,
  `nama_kahim` varchar(100) NOT NULL,
  PRIMARY KEY (`id_himpunan`),
  CONSTRAINT `fk_himpunan_penyewa` FOREIGN KEY (`id_himpunan`) REFERENCES `penyewa` (`id_penyewa`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ketua_himpunan`
--

LOCK TABLES `ketua_himpunan` WRITE;
/*!40000 ALTER TABLE `ketua_himpunan` DISABLE KEYS */;
INSERT INTO `ketua_himpunan` VALUES ('H001','KEMAKOM (Keluarga Mahasiswa Ilmu Komputer)','Rizky Pratama'),('H002','HIMATIKA (Himpunan Mahasiswa Matematika)','Fajar Nugraha'),('H003','HIMAFI (Himpunan Mahasiswa Fisika)','Nadia Putri'),('H004','HIMABIO (Himpunan Mahasiswa Biologi)','Aulia Rahman'),('H005','HMK (Himpunan Mahasiswa Kimia)','Salsaabila Azzahra'),('H006','HIMA IPA (Himpunan Mahasiswa Pendidikan IPA)','Bagas Setiawan'),('H007','BEM HIMA ADPEND (Administrasi Pendidikan)','Rafi Akbar'),('H008','HIMA BK (Bimbingan dan Konseling)','Nabila Khairunnisa'),('H009','BEM Kema Penmas (Pendidikan Masyarakat)','Ilham Maulana'),('H010','HIMA PKh (Pendidikan Khusus)','Anisa Rahmawati'),('H011','HIMA TEKPEND (Teknologi Pendidikan)','Daffa Alfarizi'),('H012','BEM Kema Psikologi (Psikologi)','Keisha Amanda'),('H013','BE Himapro PGSD (Pendidikan Guru Sekolah Dasar)','Galih Permana'),('H014','BE HIMA PGPAUD (Pendidikan Guru PAUD)','Dimas Saputra'),('H015','BEM Hima Perpusinfo (Perpustakaan dan Sains Informasi)','Tiara Maharani');
/*!40000 ALTER TABLE `ketua_himpunan` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_before_insert_himpunan` BEFORE INSERT ON `ketua_himpunan` FOR EACH ROW BEGIN
    IF NEW.id_himpunan NOT REGEXP '^H[0-9]{3}$' THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Gagal: Format id_himpunan harus diawali H diikuti 3 digit angka (contoh: H001).';
    END IF;

    INSERT INTO penyewa (id_penyewa, jenis_penyewa)
    VALUES (NEW.id_himpunan, 'Himpunan');
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_after_delete_himpunan` AFTER DELETE ON `ketua_himpunan` FOR EACH ROW BEGIN
    DELETE FROM penyewa WHERE id_penyewa = OLD.id_himpunan;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `lapangan`
--

DROP TABLE IF EXISTS `lapangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lapangan` (
  `id_lapangan` varchar(10) NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `jenis_lapangan` varchar(50) NOT NULL,
  `ukuran_lapangan` int NOT NULL,
  PRIMARY KEY (`id_lapangan`),
  CONSTRAINT `chk_id_lapangan` CHECK (regexp_like(`id_lapangan`,_utf8mb4'^L[0-9]{3}$'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lapangan`
--

LOCK TABLES `lapangan` WRITE;
/*!40000 ALTER TABLE `lapangan` DISABLE KEYS */;
INSERT INTO `lapangan` VALUES ('L001','Lapangan Futsal Utama','Futsal',800),('L002','GOR Basket Indoor','Basket',600),('L003','Lapangan Bulu Tangkis A','Badminton',160),('L004','Lapangan Voli Outdoor','Voli',162);
/*!40000 ALTER TABLE `lapangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penyewa`
--

DROP TABLE IF EXISTS `penyewa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penyewa` (
  `id_penyewa` varchar(10) NOT NULL,
  `jenis_penyewa` enum('Himpunan','Dosen') NOT NULL,
  PRIMARY KEY (`id_penyewa`),
  CONSTRAINT `chk_id_penyewa` CHECK (regexp_like(`id_penyewa`,_utf8mb4'^[HD][0-9]{3}$'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penyewa`
--

LOCK TABLES `penyewa` WRITE;
/*!40000 ALTER TABLE `penyewa` DISABLE KEYS */;
INSERT INTO `penyewa` VALUES ('D001','Dosen'),('D002','Dosen'),('D003','Dosen'),('D004','Dosen'),('H001','Himpunan'),('H002','Himpunan'),('H003','Himpunan'),('H004','Himpunan'),('H005','Himpunan'),('H006','Himpunan'),('H007','Himpunan'),('H008','Himpunan'),('H009','Himpunan'),('H010','Himpunan'),('H011','Himpunan'),('H012','Himpunan'),('H013','Himpunan'),('H014','Himpunan'),('H015','Himpunan');
/*!40000 ALTER TABLE `penyewa` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-05 15:29:44
