-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: db_warung_kembar_crm
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.28-MariaDB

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `actor_type` varchar(20) NOT NULL DEFAULT 'system',
  `actor_id` int(10) unsigned DEFAULT NULL,
  `actor_name` varchar(120) NOT NULL DEFAULT 'System',
  `actor_role` varchar(20) NOT NULL DEFAULT 'system',
  `module` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL,
  `target_table` varchar(60) DEFAULT NULL,
  `target_id` int(10) unsigned DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `changes_json` text DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL DEFAULT '127.0.0.1',
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `module_created_at` (`module`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,'staff',1,'Owner Warung','owner','staff','setup_staff',NULL,NULL,'Menyiapkan akun Admin Warung dan Tim CS / Sales (@cs & @cs_rani).',NULL,'127.0.0.1',NULL,'2026-12-14 22:12:57'),(2,'staff',3,'Sari Customer Care','cs','komplain','reply_complaint',NULL,NULL,'Menanggapi tiket komplain KMP-20261215-001 milik Rina Kartika.',NULL,'127.0.0.1',NULL,'2026-12-15 02:12:57');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `arus_kas`
--

DROP TABLE IF EXISTS `arus_kas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `arus_kas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `jenis` enum('masuk','keluar') NOT NULL DEFAULT 'masuk',
  `kategori` enum('penjualan','pelunasan_bon','kulakan','operasional','lainnya') NOT NULL DEFAULT 'penjualan',
  `referensi_kode` varchar(40) DEFAULT NULL,
  `keterangan` varchar(255) NOT NULL,
  `nominal` int(10) unsigned NOT NULL DEFAULT 0,
  `dicatat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tanggal_jenis` (`tanggal`,`jenis`),
  KEY `kategori` (`kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `arus_kas`
--

LOCK TABLES `arus_kas` WRITE;
/*!40000 ALTER TABLE `arus_kas` DISABLE KEYS */;
INSERT INTO `arus_kas` VALUES (1,'2026-12-13','masuk','penjualan','WKB-20261213-001','Penjualan WKB-20261213-001 - Budi Santoso',114000,2,'2026-12-13 03:12:57'),(2,'2026-12-06','masuk','penjualan','WKB-20261206-002','Penjualan WKB-20261206-002 - Budi Santoso',104000,2,'2026-12-06 03:12:57'),(3,'2026-11-24','masuk','penjualan','WKB-20261124-003','Penjualan WKB-20261124-003 - Budi Santoso',84500,2,'2026-11-24 03:12:57'),(4,'2026-11-07','masuk','penjualan','WKB-20261107-004','Penjualan WKB-20261107-004 - Budi Santoso',99000,2,'2026-11-07 03:12:57'),(5,'2026-10-18','masuk','penjualan','WKB-20261018-005','Penjualan WKB-20261018-005 - Budi Santoso',83000,2,'2026-10-18 03:12:57'),(6,'2026-09-24','masuk','penjualan','WKB-20260924-006','Penjualan WKB-20260924-006 - Budi Santoso',95000,2,'2026-09-24 03:12:57'),(7,'2026-08-25','masuk','penjualan','WKB-20260825-007','Penjualan WKB-20260825-007 - Budi Santoso',91000,2,'2026-08-25 03:12:57'),(8,'2026-07-26','masuk','penjualan','WKB-20260726-008','Penjualan WKB-20260726-008 - Budi Santoso',110000,2,'2026-07-26 03:12:57'),(9,'2026-12-15','masuk','penjualan','WKB-20261215-009','Penjualan WKB-20261215-009 - Budi Santoso',67000,2,'2026-12-15 03:12:57'),(10,'2026-12-05','masuk','penjualan','WKB-20261205-010','Penjualan WKB-20261205-010 - Rina Kartika',90000,2,'2026-12-05 03:12:57'),(11,'2026-11-19','masuk','penjualan','WKB-20261119-011','Penjualan WKB-20261119-011 - Rina Kartika',49500,2,'2026-11-19 03:12:57'),(12,'2026-10-28','masuk','penjualan','WKB-20261028-012','Penjualan WKB-20261028-012 - Rina Kartika',68000,2,'2026-10-28 03:12:57'),(13,'2026-10-01','masuk','penjualan','WKB-20261001-013','Penjualan WKB-20261001-013 - Rina Kartika',51000,2,'2026-10-01 03:12:57'),(14,'2026-08-29','masuk','penjualan','WKB-20260829-014','Penjualan WKB-20260829-014 - Rina Kartika',57000,2,'2026-08-29 03:12:57'),(15,'2026-11-27','masuk','penjualan','WKB-20261127-016','Penjualan WKB-20261127-016 - Doni Pratama',49000,2,'2026-11-27 03:12:57'),(16,'2026-11-03','masuk','penjualan','WKB-20261103-017','Penjualan WKB-20261103-017 - Doni Pratama',46000,2,'2026-11-03 03:12:57'),(17,'2026-10-08','masuk','penjualan','WKB-20261008-018','Penjualan WKB-20261008-018 - Doni Pratama',35500,2,'2026-10-08 03:12:57'),(18,'2026-10-31','masuk','penjualan','WKB-20261031-019','Penjualan WKB-20261031-019 - Siti Rahma',35500,2,'2026-10-31 03:12:57'),(19,'2026-09-14','masuk','penjualan','WKB-20260914-020','Penjualan WKB-20260914-020 - Siti Rahma',42500,2,'2026-09-14 03:12:57'),(20,'2026-09-11','masuk','penjualan','WKB-20260911-021','Penjualan WKB-20260911-021 - Agus Wijaya',25000,2,'2026-09-11 03:12:57'),(21,'2026-12-13','masuk','pelunasan_bon','BON-20261210-002','Cicilan bon Budi Santoso (TUNAI)',35000,2,'2026-12-13 03:12:57'),(22,'2026-12-03','masuk','pelunasan_bon','BON-20261127-003','Pelunasan bon Rina Kartika (TRANSFER)',54000,2,'2026-12-03 03:12:57'),(23,'2026-12-09','keluar','kulakan','KLK-20261209-001','Kulakan Beras Pulen Premium 5 Kg (5 pack)',340000,1,'2026-12-09 03:12:57'),(24,'2026-12-12','keluar','kulakan','KLK-20261212-002','Kulakan Keripik Singkong Balado 500 gr (10 bungkus)',140000,2,'2026-12-12 03:12:57'),(25,'2026-12-14','keluar','operasional','OPS-001','Beli plastik kemasan & token listrik warung',45000,2,'2026-12-14 03:12:57');
/*!40000 ALTER TABLE `arus_kas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaint_replies`
--

DROP TABLE IF EXISTS `complaint_replies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaint_replies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` int(10) unsigned NOT NULL,
  `sender_type` enum('member','staff') NOT NULL DEFAULT 'member',
  `sender_id` int(10) unsigned DEFAULT NULL,
  `sender_name` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `pesan` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_id` (`complaint_id`),
  CONSTRAINT `complaint_replies_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaint_replies`
--

LOCK TABLES `complaint_replies` WRITE;
/*!40000 ALTER TABLE `complaint_replies` DISABLE KEYS */;
INSERT INTO `complaint_replies` VALUES (1,1,'member',2,'Rina Kartika','Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?','2026-12-15 00:12:57'),(2,1,'staff',3,'Sari Customer Care','Baik Kak Rina, bukti bayar sudah masuk antrean pengecekan Penjaga Warung dan siap diantar kurir maksimal 1 jam ke depan.','2026-12-15 02:12:57'),(3,2,'member',2,'Rina Kartika','Saya lanjut WA juga ya kak, tolong minyak gorengnya dibungkus plastik terpisah agar aman.','2026-12-15 02:22:57'),(4,3,'member',1,'Budi Santoso','Pesanan kemarin kerupuk plastiknya sedikit sobek di sudut, mohon ke depan dibungkus lebih rapi.','2026-12-13 03:12:57'),(5,3,'staff',3,'Sari Customer Care','Mohon maaf atas ketidaknyamanannya Pak Budi. Sudah kami sampaikan ke tim pengemasan dan kami tambahkan plastik ganda untuk pesanan Bapak berikutnya.','2026-12-14 03:12:57');
/*!40000 ALTER TABLE `complaint_replies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nomor_tiket` varchar(40) NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `pesanan_id` int(10) unsigned DEFAULT NULL,
  `assigned_to` int(10) unsigned DEFAULT NULL,
  `merged_into_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('portal','whatsapp','instagram','email','live_chat','warung') NOT NULL DEFAULT 'portal',
  `pelapor_nama` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `pelapor_email` varchar(150) DEFAULT NULL,
  `pelapor_hp` varchar(40) DEFAULT NULL,
  `pelapor_sosmed` varchar(100) DEFAULT NULL,
  `kategori_masalah` varchar(80) NOT NULL DEFAULT 'Layanan Warung',
  `judul` varchar(180) NOT NULL,
  `deskripsi` text NOT NULL,
  `prioritas` enum('normal','tinggi','mendesak') NOT NULL DEFAULT 'normal',
  `status` enum('terbuka','diproses','selesai') NOT NULL DEFAULT 'terbuka',
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_tiket` (`nomor_tiket`),
  KEY `complaints_pesanan_id_foreign` (`pesanan_id`),
  KEY `complaints_assigned_to_foreign` (`assigned_to`),
  KEY `member_id_status` (`member_id`,`status`),
  CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `complaints_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'KMP-20261215-001',2,15,3,NULL,'instagram','Rina Kartika','rina@member.local','081234560002','@rina.kartika','Pengiriman','Konfirmasi waktu antar pesanan sembako','Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?','tinggi','diproses',NULL,'2026-12-15 00:12:57','2026-12-15 02:12:57'),(2,'KMP-20261215-002',2,15,3,NULL,'whatsapp','Rina Kartika','rina@member.local','081234560002',NULL,'Barang Kurang / Salah','Tambahan catatan kemasan minyak goreng','Saya lanjut WA juga ya kak, tolong minyak gorengnya dibungkus plastik terpisah agar aman.','normal','terbuka',NULL,'2026-12-15 02:22:57','2026-12-15 02:22:57'),(3,'KMP-20261215-003',1,9,3,NULL,'portal','Budi Santoso','budi@member.local','081234560001',NULL,'Kualitas Produk','Kemasan snack agak penyok saat pengiriman sebelumnya','Pesanan kemarin kerupuk plastiknya sedikit sobek di sudut, mohon ke depan dibungkus lebih rapi.','normal','selesai','2026-12-14 03:12:57','2026-12-13 03:12:57','2026-12-14 03:12:57');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_interactions`
--

DROP TABLE IF EXISTS `customer_interactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_interactions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `staff_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('web','whatsapp','instagram','email','telepon','warung') NOT NULL DEFAULT 'warung',
  `interaction_type` enum('chat','komplain','janji','follow_up','penawaran','pembayaran') NOT NULL DEFAULT 'chat',
  `ringkasan` text NOT NULL,
  `hasil_komitmen` varchar(255) DEFAULT NULL,
  `follow_up_at` datetime DEFAULT NULL,
  `status_tindak_lanjut` enum('perlu_tindak_lanjut','dalam_proses','selesai') NOT NULL DEFAULT 'perlu_tindak_lanjut',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_interactions_staff_id_foreign` (`staff_id`),
  KEY `member_id_created_at` (`member_id`,`created_at`),
  CONSTRAINT `customer_interactions_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `customer_interactions_staff_id_foreign` FOREIGN KEY (`staff_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_interactions`
--

LOCK TABLES `customer_interactions` WRITE;
/*!40000 ALTER TABLE `customer_interactions` DISABLE KEYS */;
INSERT INTO `customer_interactions` VALUES (1,1,3,'whatsapp','janji','Pak Budi pesan beras pulen 5 kg (2 pack) untuk diantar besok pagi jam 08.00 WIB.','Disisihkan stok beras di rak depan untuk pengiriman pagi.','2026-12-16 08:00:00','dalam_proses','2026-12-14 03:12:57','2026-12-15 03:12:56'),(2,3,3,'warung','penawaran','Doni menanyakan harga paket snack & kue basah untuk acara pengajian 30 kotak.','Kirim rincian harga grosir via WhatsApp sore ini.','2026-12-15 16:00:00','perlu_tindak_lanjut','2026-12-14 23:12:57','2026-12-15 03:12:56'),(3,4,2,'whatsapp','pembayaran','Ibu Siti mengonfirmasi akan mencicil sisa buku bon minggu ini.','Catat pembayaran saat ibu Siti datang ke warung.','2026-12-17 10:00:00','perlu_tindak_lanjut','2026-12-13 03:12:57','2026-12-15 03:12:56');
/*!40000 ALTER TABLE `customer_interactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `email_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned DEFAULT NULL,
  `automation_type` varchar(50) NOT NULL DEFAULT 'manual_broadcast',
  `recipient_email` varchar(150) NOT NULL,
  `recipient_name` varchar(120) NOT NULL DEFAULT 'Pelanggan',
  `subject` varchar(180) NOT NULL,
  `body_preview` varchar(255) DEFAULT NULL,
  `body_html` longtext NOT NULL,
  `delivery_mode` enum('smtp','outbox_preview','outbox_only') NOT NULL DEFAULT 'outbox_preview',
  `status` enum('sent','logged','failed') NOT NULL DEFAULT 'logged',
  `error_message` text DEFAULT NULL,
  `triggered_by` int(10) unsigned DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `email_logs_member_id_foreign` (`member_id`),
  KEY `email_logs_triggered_by_foreign` (`triggered_by`),
  KEY `automation_type_created_at` (`automation_type`,`created_at`),
  CONSTRAINT `email_logs_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `email_logs_triggered_by_foreign` FOREIGN KEY (`triggered_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_logs`
--

LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hutang_pelanggan`
--

DROP TABLE IF EXISTS `hutang_pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hutang_pelanggan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_bon` varchar(35) NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `pesanan_id` int(10) unsigned DEFAULT NULL,
  `nama_pelanggan` varchar(120) NOT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `rincian_barang` text NOT NULL,
  `total_hutang` int(10) unsigned NOT NULL DEFAULT 0,
  `total_dibayar` int(10) unsigned NOT NULL DEFAULT 0,
  `sisa_hutang` int(10) unsigned NOT NULL DEFAULT 0,
  `tanggal_hutang` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `status` enum('belum_lunas','dicicil','lunas') NOT NULL DEFAULT 'belum_lunas',
  `catatan` varchar(255) DEFAULT NULL,
  `dicatat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_bon` (`kode_bon`),
  KEY `member_id` (`member_id`),
  KEY `status` (`status`),
  KEY `jatuh_tempo` (`jatuh_tempo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hutang_pelanggan`
--

LOCK TABLES `hutang_pelanggan` WRITE;
/*!40000 ALTER TABLE `hutang_pelanggan` DISABLE KEYS */;
INSERT INTO `hutang_pelanggan` VALUES (1,'BON-20261203-001',4,NULL,'Siti Rahma','081234560004','Minyak Goreng 1L (1), Gula Pasir 1Kg (1), Snack Renceng Anak (1)',45500,0,45500,'2026-12-03','2026-12-12','belum_lunas','Bon kebutuhan dapur mingguan.',2,'2026-12-03 03:12:57','2026-12-03 03:12:57'),(2,'BON-20261210-002',1,NULL,'Budi Santoso','081234560001','Beras Pulen Premium 5Kg (1)',75000,35000,40000,'2026-12-10','2026-12-17','dicicil','Sudah dicicil sebagian, sisa dibayar akhir pekan.',2,'2026-12-10 03:12:57','2026-12-13 03:12:57'),(3,'BON-20261127-003',2,NULL,'Rina Kartika','081234560002','Nugget & Sosis Frozen (1), Paket Teh & Kopi (1)',54000,54000,0,'2026-11-27','2026-12-04','lunas','Dilunasi tepat waktu.',2,'2026-11-27 03:12:57','2026-12-03 03:12:57');
/*!40000 ALTER TABLE `hutang_pelanggan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hutang_pembayaran`
--

DROP TABLE IF EXISTS `hutang_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hutang_pembayaran` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `hutang_id` int(10) unsigned NOT NULL,
  `nominal` int(10) unsigned NOT NULL DEFAULT 0,
  `metode` enum('tunai','transfer','qris') NOT NULL DEFAULT 'tunai',
  `tanggal_bayar` date NOT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `dicatat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hutang_id` (`hutang_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hutang_pembayaran`
--

LOCK TABLES `hutang_pembayaran` WRITE;
/*!40000 ALTER TABLE `hutang_pembayaran` DISABLE KEYS */;
INSERT INTO `hutang_pembayaran` VALUES (1,2,35000,'tunai','2026-12-13','Cicilan pertama di warung',2,'2026-12-13 03:12:57'),(2,3,54000,'transfer','2026-12-03','Pelunasan penuh via transfer',2,'2026-12-03 03:12:57');
/*!40000 ALTER TABLE `hutang_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `keranjang_aktif`
--

DROP TABLE IF EXISTS `keranjang_aktif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_aktif` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned NOT NULL,
  `cart_json` longtext NOT NULL,
  `jumlah_item` int(10) unsigned NOT NULL DEFAULT 0,
  `subtotal` int(10) unsigned NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keranjang_aktif`
--

LOCK TABLES `keranjang_aktif` WRITE;
/*!40000 ALTER TABLE `keranjang_aktif` DISABLE KEYS */;
INSERT INTO `keranjang_aktif` VALUES (1,3,'[{\"id\":1,\"kdproduk\":\"WKB-001\",\"nmproduk\":\"Beras Pulen Premium 5 Kg\",\"harga\":75000,\"qty\":1,\"gambar\":\"uploads\\/produk\\/wk-beras.svg\"},{\"id\":9,\"kdproduk\":\"WKB-009\",\"nmproduk\":\"Keripik Singkong Balado 500 gr\",\"harga\":18000,\"qty\":2,\"gambar\":\"uploads\\/produk\\/wk-keripik.svg\"}]',3,111000,'2026-12-15 00:12:57');
/*!40000 ALTER TABLE `keranjang_aktif` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kulakan_stok`
--

DROP TABLE IF EXISTS `kulakan_stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kulakan_stok` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_kulakan` varchar(35) NOT NULL,
  `produk_id` int(10) unsigned DEFAULT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `supplier` varchar(120) NOT NULL DEFAULT 'xyz',
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `satuan` varchar(25) NOT NULL DEFAULT 'pcs',
  `harga_satuan` int(10) unsigned NOT NULL DEFAULT 0,
  `total_biaya` int(10) unsigned NOT NULL DEFAULT 0,
  `tanggal_kulakan` date NOT NULL,
  `tanggal_expired_baru` date DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `dicatat_oleh` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_kulakan` (`kode_kulakan`),
  KEY `produk_id` (`produk_id`),
  KEY `tanggal_kulakan` (`tanggal_kulakan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kulakan_stok`
--

LOCK TABLES `kulakan_stok` WRITE;
/*!40000 ALTER TABLE `kulakan_stok` DISABLE KEYS */;
INSERT INTO `kulakan_stok` VALUES (1,'KLK-20261209-001',1,'Beras Pulen Premium 5 Kg','xyz',5,'pack',68000,340000,'2026-12-09','2027-06-13','Restok beras mingguan',1,'2026-12-09 03:12:57'),(2,'KLK-20261212-002',9,'Keripik Singkong Balado 500 gr','xyz',10,'bungkus',14000,140000,'2026-12-12','2027-02-13','Belanja stok snack kiloan',2,'2026-12-12 03:12:57');
/*!40000 ALTER TABLE `kulakan_stok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kupon`
--

DROP TABLE IF EXISTS `kupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kupon` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `judul` varchar(120) NOT NULL DEFAULT '',
  `deskripsi` varchar(255) DEFAULT NULL,
  `jenis` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `nilai` int(10) unsigned NOT NULL DEFAULT 0,
  `maks_diskon` int(10) unsigned NOT NULL DEFAULT 0,
  `min_belanja` int(10) unsigned NOT NULL DEFAULT 0,
  `kuota` int(10) unsigned NOT NULL DEFAULT 0,
  `terpakai` int(10) unsigned NOT NULL DEFAULT 0,
  `target_segment` enum('all','non_member','champions','loyal','potential','at_risk','lost') NOT NULL DEFAULT 'all',
  `mulai_tanggal` date DEFAULT NULL,
  `sampai_tanggal` date DEFAULT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kupon`
--

LOCK TABLES `kupon` WRITE;
/*!40000 ALTER TABLE `kupon` DISABLE KEYS */;
INSERT INTO `kupon` VALUES (1,'KEMBAR10','Promo Belanja Hemat Warung Kembar 10%','Berlaku untuk semua pelanggan dengan minimal belanja Rp 30.000.','persen',10,15000,30000,200,5,'all','2026-11-01','2027-03-31','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(2,'NONMEMBER2K','Potongan Pembeli Langsung Rp 2.000','Khusus pembeli non-member di Kasir Warung Kembar.','nominal',2000,2000,15000,150,3,'non_member','2026-12-01','2027-03-31','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(3,'CHAMP15','Diskon Eksklusif Champions 15%','Khusus member segmen Champions sebagai apresiasi pelanggan paling loyal.','persen',15,30000,50000,100,2,'champions','2026-12-01','2027-03-31','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(4,'LOYAL12','Bonus Loyal Customers 12%','Potongan 12% khusus member segmen Loyal Customers.','persen',12,20000,40000,100,1,'loyal','2026-12-01','2027-03-31','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(5,'POTEN5K','Voucher Semangat Belanja Rp 5.000','Khusus member Potential Loyalist agar makin rutin berbelanja.','nominal',5000,5000,25000,100,0,'potential','2026-12-01','2027-03-31','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(6,'WINBACK10K','Promo Kangen Warung Kembar Rp 10.000','Khusus member At Risk untuk belanja kembali di Warung Kembar.','nominal',10000,10000,30000,50,0,'at_risk','2026-12-01','2027-02-28','Y','2026-12-15 03:12:56','2026-12-15 03:12:56');
/*!40000 ALTER TABLE `kupon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(150) NOT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `poin` int(11) NOT NULL DEFAULT 0,
  `limit_bon` int(10) unsigned NOT NULL DEFAULT 150000,
  `kategori_pelanggan` enum('Baru','Loyal','VIP') DEFAULT 'Baru',
  `pipeline_stage` enum('prospek','negosiasi','deal','loyal') DEFAULT 'prospek',
  `pipeline_notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `members`
--

LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES (1,'Budi Santoso','budi','budi@member.local','081234560001','Gang Melati No. 12, Sekitar Warung Kembar','1992-05-14','$2y$10$hTBSE1hni6ktOdwvBVqKRuHniUixhUTnu9jjgBtqnWFP6uFja2.SK',240,250000,'VIP','loyal','Langganan beras & telur rutin tiap minggu.','2026-07-18 03:12:57','2026-12-15 03:12:56'),(2,'Rina Kartika','rina','rina@member.local','081234560002','Jl. Kenanga Blok B4','1995-08-21','$2y$10$hTBSE1hni6ktOdwvBVqKRuHniUixhUTnu9jjgBtqnWFP6uFja2.SK',115,200000,'Loyal','loyal','Aktif pesan via web & Instagram.','2026-08-17 03:12:57','2026-12-15 03:12:56'),(3,'Doni Pratama','doni','doni@member.local','081234560003','Perumahan Asri No. 8','1998-12-15','$2y$10$hTBSE1hni6ktOdwvBVqKRuHniUixhUTnu9jjgBtqnWFP6uFja2.SK',45,150000,'Loyal','deal','Sedang negosiasi paket jajanan acara keluarga.','2026-12-11 03:12:57','2026-12-15 03:12:56'),(4,'Siti Rahma','siti','siti@member.local','081234560004','Dusun II RT 03','1990-11-02','$2y$10$hTBSE1hni6ktOdwvBVqKRuHniUixhUTnu9jjgBtqnWFP6uFja2.SK',22,100000,'Baru','negosiasi','Sudah >30 hari belum belanja, target promo kangen.','2026-08-27 03:12:57','2026-12-15 03:12:56'),(5,'Agus Wijaya','agus','agus@member.local','081234560005','Jl. Baru No. 21','1988-03-19','$2y$10$hTBSE1hni6ktOdwvBVqKRuHniUixhUTnu9jjgBtqnWFP6uFja2.SK',8,100000,'Baru','prospek','Baru tanya harga minyak goreng grosir.','2026-12-13 03:12:57','2026-12-15 03:12:56');
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (9,'2026-12-14-000001','App\\Database\\Migrations\\CreateWarungKembarCrmSchema','default','App',1797279175,1),(10,'2026-12-15-000001','App\\Database\\Migrations\\UpgradeWarungKembarEcrm','default','App',1797279176,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `recipient_role` varchar(20) NOT NULL DEFAULT 'admin',
  `recipient_id` int(10) unsigned DEFAULT NULL,
  `judul` varchar(140) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `tipe` varchar(20) NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `recipient_role_recipient_id_is_read` (`recipient_role`,`recipient_id`,`is_read`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,'admin',NULL,'Pesanan Menunggu Verifikasi Bukti','Rina Kartika telah mengunggah bukti transfer. Silakan periksa dan verifikasi pembayaran.','http://localhost:8080/admin/transaksi/15','warning',0,'2026-12-15 03:12:56'),(2,'admin',NULL,'Pengingat Bon Lewat Jatuh Tempo','Bon atas nama Siti Rahma sebesar Rp 45.500 sudah melewati jatuh tempo.','http://localhost:8080/admin/hutang?status=overdue','danger',0,'2026-12-15 03:12:56'),(3,'owner',NULL,'Peringatan Stok & Kedaluwarsa Produk','Terdapat produk stok menipis dan jajanan mendekati/lewat tanggal expired.','http://localhost:8080/owner/produk?filter=expired','danger',0,'2026-12-15 03:12:56'),(4,'member',1,'Pesanan Sedang Diantar','Pesanan Anda sedang menuju alamat. Klik \"Pesanan Diterima\" jika sudah sampai.','http://localhost:8080/pesanan/9','info',0,'2026-12-15 03:12:56'),(5,'member',1,'Pengingat Jatuh Tempo Bon','Sisa bon Rp 40.000 jatuh tempo dalam 2 hari. Cek rincian di menu Buku Bon Saya.','http://localhost:8080/member/hutang','warning',0,'2026-12-15 03:12:56'),(6,'cs',NULL,'Tiket Komplain Baru Perlu Ditangani','Rina Kartika menghubungi via Instagram & WhatsApp terkait pengantaran telur.','http://localhost:8080/cs/komplain','warning',0,'2026-12-15 03:12:56');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `omnichannel_messages`
--

DROP TABLE IF EXISTS `omnichannel_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `omnichannel_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `member_id` int(10) unsigned DEFAULT NULL,
  `session_key` varchar(64) DEFAULT NULL,
  `channel` enum('live_chat','contact_form','whatsapp','instagram','email') NOT NULL DEFAULT 'contact_form',
  `sender_name` varchar(120) NOT NULL,
  `sender_email` varchar(150) DEFAULT NULL,
  `sender_phone` varchar(40) DEFAULT NULL,
  `sender_handle` varchar(100) DEFAULT NULL,
  `subject` varchar(160) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('baru','dibaca','dibalas','tiket_komplain') NOT NULL DEFAULT 'baru',
  `reply_text` text DEFAULT NULL,
  `replied_by` int(10) unsigned DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `converted_complaint_id` int(10) unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `omnichannel_messages_member_id_foreign` (`member_id`),
  KEY `omnichannel_messages_replied_by_foreign` (`replied_by`),
  KEY `omnichannel_messages_converted_complaint_id_foreign` (`converted_complaint_id`),
  KEY `channel_status` (`channel`,`status`),
  KEY `session_key` (`session_key`),
  CONSTRAINT `omnichannel_messages_converted_complaint_id_foreign` FOREIGN KEY (`converted_complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `omnichannel_messages_replied_by_foreign` FOREIGN KEY (`replied_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `omnichannel_messages`
--

LOCK TABLES `omnichannel_messages` WRITE;
/*!40000 ALTER TABLE `omnichannel_messages` DISABLE KEYS */;
INSERT INTO `omnichannel_messages` VALUES (1,5,NULL,'contact_form','Agus Wijaya','agus@member.local','081234560005',NULL,'Tanya harga grosir minyak goreng','Apakah pembelian minyak goreng 1 dus mendapat harga khusus di Warung Kembar?','baru',NULL,NULL,NULL,NULL,'2026-12-15 01:12:57','2026-12-15 01:12:57'),(2,1,NULL,'live_chat','Budi Santoso','budi@member.local','081234560001',NULL,'Live Chat Website','Siang kak, stok kue basah hari ini masih ada?','dibalas','Masih ready lengkap Pak Budi, silakan langsung checkout sebelum jam 15.00 ya.',3,'2026-12-15 02:27:57',NULL,'2026-12-15 02:17:57','2026-12-15 02:27:57'),(3,2,NULL,'instagram','Rina Kartika','rina@member.local','081234560002','@rina.kartika','Konfirmasi waktu antar pesanan sembako','Halo kak, saya sudah upload bukti transfer pesanan sore tadi, kira-kira diantar jam berapa ya?','tiket_komplain',NULL,NULL,NULL,1,'2026-12-15 00:12:57','2026-12-15 00:12:57');
/*!40000 ALTER TABLE `omnichannel_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_invoice` varchar(35) NOT NULL,
  `member_id` int(10) unsigned DEFAULT NULL,
  `nama_pelanggan` varchar(120) DEFAULT NULL,
  `no_hp_pelanggan` varchar(30) DEFAULT NULL,
  `kupon_id` int(10) unsigned DEFAULT NULL,
  `channel` enum('online','kasir') NOT NULL DEFAULT 'online',
  `metode_pemenuhan` enum('pickup','antar') NOT NULL DEFAULT 'pickup',
  `kurir` varchar(100) DEFAULT NULL,
  `ongkir` int(10) unsigned NOT NULL DEFAULT 0,
  `alamat` text DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `pembayaran` varchar(20) NOT NULL DEFAULT 'cod',
  `bank_tujuan` varchar(40) DEFAULT NULL,
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_bayar` enum('unpaid','paid','bon') NOT NULL DEFAULT 'unpaid',
  `kode_kupon` varchar(30) DEFAULT NULL,
  `subtotal` int(10) unsigned NOT NULL DEFAULT 0,
  `diskon` int(10) unsigned NOT NULL DEFAULT 0,
  `poin_dipakai` int(10) unsigned NOT NULL DEFAULT 0,
  `total` int(10) unsigned NOT NULL DEFAULT 0,
  `poin_didapat` int(10) unsigned NOT NULL DEFAULT 0,
  `status` varchar(35) NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `catatan_tracking` varchar(255) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_invoice` (`kode_invoice`),
  KEY `member_id` (`member_id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan`
--

LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES (1,'WKB-20261213-001',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'qris',NULL,NULL,'paid',NULL,111000,0,0,114000,11,'Selesai','Pesanan telah diterima pelanggan.','2026-12-13 03:12:57','2026-12-13 03:12:57','2026-12-13 03:12:57','2026-12-13 03:12:57'),(2,'WKB-20261206-002',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,104000,0,0,104000,10,'Selesai','Pesanan telah diterima pelanggan.','2026-12-06 03:12:57','2026-12-06 03:12:57','2026-12-06 03:12:57','2026-12-06 03:12:57'),(3,'WKB-20261124-003',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri',NULL,'paid',NULL,81500,0,0,84500,8,'Selesai','Pesanan telah diterima pelanggan.','2026-11-24 03:12:57','2026-11-24 03:12:57','2026-11-24 03:12:57','2026-11-24 03:12:57'),(4,'WKB-20261107-004',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,99000,0,0,99000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-11-07 03:12:57','2026-11-07 03:12:57','2026-11-07 03:12:57','2026-11-07 03:12:57'),(5,'WKB-20261018-005',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri',NULL,'paid',NULL,80000,0,0,83000,8,'Selesai','Pesanan telah diterima pelanggan.','2026-10-18 03:12:57','2026-10-18 03:12:57','2026-10-18 03:12:57','2026-10-18 03:12:57'),(6,'WKB-20260924-006',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,95000,0,0,95000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-09-24 03:12:57','2026-09-24 03:12:57','2026-09-24 03:12:57','2026-09-24 03:12:57'),(7,'WKB-20260825-007',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'qris',NULL,NULL,'paid',NULL,88000,0,0,91000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-08-25 03:12:57','2026-08-25 03:12:57','2026-08-25 03:12:57','2026-08-25 03:12:57'),(8,'WKB-20260726-008',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,110000,0,0,110000,11,'Selesai','Pesanan telah diterima pelanggan.','2026-07-26 03:12:57','2026-07-26 03:12:57','2026-07-26 03:12:57','2026-07-26 03:12:57'),(9,'WKB-20261215-009',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri','uploads/bukti/demo-bukti-transfer.svg','paid',NULL,64000,0,0,67000,6,'Dikirim','Sedang diantar kurir warung.','2026-12-15 03:12:57',NULL,'2026-12-15 03:12:57','2026-12-15 03:12:57'),(10,'WKB-20261205-010',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri',NULL,'paid',NULL,87000,0,0,90000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-12-05 03:12:57','2026-12-05 03:12:57','2026-12-05 03:12:57','2026-12-05 03:12:57'),(11,'WKB-20261119-011',2,'Rina Kartika','081234560002',NULL,'kasir','pickup',NULL,0,'Jl. Kenanga Blok B4',NULL,'tunai',NULL,NULL,'paid',NULL,49500,0,0,49500,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-19 03:12:57','2026-11-19 03:12:57','2026-11-19 03:12:57','2026-11-19 03:12:57'),(12,'WKB-20261028-012',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'qris',NULL,NULL,'paid',NULL,65000,0,0,68000,6,'Selesai','Pesanan telah diterima pelanggan.','2026-10-28 03:12:57','2026-10-28 03:12:57','2026-10-28 03:12:57','2026-10-28 03:12:57'),(13,'WKB-20261001-013',2,'Rina Kartika','081234560002',NULL,'kasir','pickup',NULL,0,'Jl. Kenanga Blok B4',NULL,'tunai',NULL,NULL,'paid',NULL,51000,0,0,51000,5,'Selesai','Pesanan telah diterima pelanggan.','2026-10-01 03:12:57','2026-10-01 03:12:57','2026-10-01 03:12:57','2026-10-01 03:12:57'),(14,'WKB-20260829-014',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri',NULL,'paid',NULL,54000,0,0,57000,5,'Selesai','Pesanan telah diterima pelanggan.','2026-08-29 03:12:57','2026-08-29 03:12:57','2026-08-29 03:12:57','2026-08-29 03:12:57'),(15,'WKB-20261215-015',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri','uploads/bukti/demo-bukti-transfer.svg','unpaid',NULL,61000,0,0,64000,6,'Menunggu Konfirmasi','Menunggu pengecekan admin.',NULL,NULL,'2026-12-15 03:12:57','2026-12-15 03:12:57'),(16,'WKB-20261127-016',3,'Doni Pratama','081234560003',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Perumahan Asri No. 8',NULL,'cod',NULL,NULL,'paid',NULL,46000,0,0,49000,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-27 03:12:57','2026-11-27 03:12:57','2026-11-27 03:12:57','2026-11-27 03:12:57'),(17,'WKB-20261103-017',3,'Doni Pratama','081234560003',NULL,'kasir','pickup',NULL,0,'Perumahan Asri No. 8',NULL,'tunai',NULL,NULL,'paid',NULL,46000,0,0,46000,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-03 03:12:57','2026-11-03 03:12:57','2026-11-03 03:12:57','2026-11-03 03:12:57'),(18,'WKB-20261008-018',3,'Doni Pratama','081234560003',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Perumahan Asri No. 8',NULL,'transfer','bri',NULL,'paid',NULL,32500,0,0,35500,3,'Selesai','Pesanan telah diterima pelanggan.','2026-10-08 03:12:57','2026-10-08 03:12:57','2026-10-08 03:12:57','2026-10-08 03:12:57'),(19,'WKB-20261031-019',4,'Siti Rahma','081234560004',NULL,'kasir','pickup',NULL,0,'Dusun II RT 03',NULL,'tunai',NULL,NULL,'paid',NULL,35500,0,0,35500,3,'Selesai','Pesanan telah diterima pelanggan.','2026-10-31 03:12:57','2026-10-31 03:12:57','2026-10-31 03:12:57','2026-10-31 03:12:57'),(20,'WKB-20260914-020',4,'Siti Rahma','081234560004',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Dusun II RT 03',NULL,'cod',NULL,NULL,'paid',NULL,39500,0,0,42500,4,'Selesai','Pesanan telah diterima pelanggan.','2026-09-14 03:12:57','2026-09-14 03:12:57','2026-09-14 03:12:57','2026-09-14 03:12:57'),(21,'WKB-20260911-021',5,'Agus Wijaya','081234560005',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Baru No. 21',NULL,'cod',NULL,NULL,'paid',NULL,22000,0,0,25000,2,'Selesai','Pesanan telah diterima pelanggan.','2026-09-11 03:12:57','2026-09-11 03:12:57','2026-09-11 03:12:57','2026-09-11 03:12:57');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesanan_item`
--

DROP TABLE IF EXISTS `pesanan_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesanan_item` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(10) unsigned NOT NULL,
  `produk_id` int(10) unsigned NOT NULL,
  `nmproduk` varchar(120) NOT NULL,
  `harga` int(10) unsigned NOT NULL DEFAULT 0,
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `subtotal_item` int(10) unsigned NOT NULL DEFAULT 0,
  `catatan_item` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pesanan_id` (`pesanan_id`),
  KEY `produk_id` (`produk_id`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesanan_item`
--

LOCK TABLES `pesanan_item` WRITE;
/*!40000 ALTER TABLE `pesanan_item` DISABLE KEYS */;
INSERT INTO `pesanan_item` VALUES (1,1,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(2,1,2,'Minyak Goreng Kemasan 1 Liter',18000,1,18000,NULL),(3,1,9,'Keripik Singkong Balado 500 gr',18000,1,18000,NULL),(4,2,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(5,2,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),(6,3,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,2,64000,NULL),(7,3,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),(8,4,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(9,4,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),(10,5,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,2,44000,NULL),(11,5,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),(12,6,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(13,6,7,'Snack Renceng Anak Mix (10 Sachet)',10000,2,20000,NULL),(14,7,4,'Telur Ayam Negeri 1 Kg',29000,2,58000,NULL),(15,7,10,'Kacang Bawang Gurih 250 gr',15000,2,30000,NULL),(16,8,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(17,8,3,'Gula Pasir Kristal 1 Kg',17500,2,35000,NULL),(18,9,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),(19,9,9,'Keripik Singkong Balado 500 gr',18000,1,18000,NULL),(20,9,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL),(21,10,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),(22,10,5,'Risol Mayo & Sayur (Isi 5)',12000,1,12000,NULL),(23,11,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,1,32000,NULL),(24,11,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),(25,12,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),(26,12,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),(27,13,2,'Minyak Goreng Kemasan 1 Liter',18000,2,36000,NULL),(28,13,10,'Kacang Bawang Gurih 250 gr',15000,1,15000,NULL),(29,14,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,2,44000,NULL),(30,14,7,'Snack Renceng Anak Mix (10 Sachet)',10000,1,10000,NULL),(31,15,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,1,32000,NULL),(32,15,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),(33,16,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),(34,16,7,'Snack Renceng Anak Mix (10 Sachet)',10000,1,10000,NULL),(35,17,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL),(36,17,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),(37,18,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),(38,18,10,'Kacang Bawang Gurih 250 gr',15000,1,15000,NULL),(39,19,2,'Minyak Goreng Kemasan 1 Liter',18000,1,18000,NULL),(40,19,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),(41,20,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),(42,20,8,'Wafer Cokelat Renceng (10 Pcs)',10500,1,10500,NULL),(43,21,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL);
/*!40000 ALTER TABLE `pesanan_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kdproduk` varchar(20) NOT NULL,
  `nmproduk` varchar(120) NOT NULL,
  `kategori` varchar(60) NOT NULL,
  `satuan` varchar(25) NOT NULL DEFAULT 'pcs',
  `harga_beli` int(10) unsigned NOT NULL DEFAULT 0,
  `harga` int(10) unsigned NOT NULL DEFAULT 0,
  `stok` int(11) NOT NULL DEFAULT 0,
  `min_stok` int(11) NOT NULL DEFAULT 5,
  `tanggal_expired` date DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) NOT NULL DEFAULT 'noimage.jpg',
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kdproduk` (`kdproduk`),
  KEY `kategori` (`kategori`),
  KEY `tanggal_expired` (`tanggal_expired`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (1,'WKB-001','Beras Pulen Premium 5 Kg','Sembako','pack',68000,75000,18,5,'2027-06-13','Beras pulen bersih cocok untuk kebutuhan harian keluarga.','wk-beras.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(2,'WKB-002','Minyak Goreng Kemasan 1 Liter','Sembako','pack',15500,18000,4,8,'2027-05-14','Minyak goreng jernih kemasan pouch 1 liter.','wk-minyak.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(3,'WKB-003','Gula Pasir Kristal 1 Kg','Sembako','kg',15000,17500,24,6,'2027-08-12','Gula pasir manis higienis kemasan 1 kg.','wk-gula.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(4,'WKB-004','Telur Ayam Negeri 1 Kg','Sembako','kg',26000,29000,3,6,'2026-12-25','Telur ayam segar pilihan langsung dari peternak lokal.','wk-telur.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(5,'WKB-005','Risol Mayo & Sayur (Isi 5)','Jajanan Pasar & Kue Basah','mika',9000,12000,15,5,'2026-12-17','Jajanan pasar favorit, gurih dan renyah isi 5 pcs per mika.','wk-risol.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(6,'WKB-006','Lemper Ayam & Kue Lapis (Isi 6)','Jajanan Pasar & Kue Basah','mika',11000,15000,10,4,'2026-12-14','Kue basah tradisional buatan pagi hari, cocok untuk sarapan & arisan.','wk-lemper.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(7,'WKB-007','Snack Renceng Anak Mix (10 Sachet)','Jajanan Anak & Renceng','renceng',7500,10000,30,8,'2027-03-15','Jajanan anak renceng isi 10 sachet rasa keju & jagung bakar.','wk-chiki.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(8,'WKB-008','Wafer Cokelat Renceng (10 Pcs)','Jajanan Anak & Renceng','renceng',8000,10500,26,6,'2026-12-27','Wafer krim cokelat favorit anak-anak dalam kemasan renceng hemat.','wk-wafer.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(9,'WKB-009','Keripik Singkong Balado 500 gr','Snack Kiloan & Kemasan','bungkus',14000,18000,22,5,'2027-02-13','Snack kiloan kemasan standing pouch 500 gr, pedas manis renyah.','wk-keripik.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(10,'WKB-010','Kacang Bawang Gurih 250 gr','Snack Kiloan & Kemasan','bungkus',11500,15000,19,5,'2027-02-28','Kacang bawang renyah wangi daun jeruk untuk camilan santai.','wk-kacang.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(11,'WKB-011','Paket Teh Botol & Kopi Sachet (6 Pcs)','Minuman','pack',18000,22000,25,6,'2027-04-14','Minuman dingin siap minum dan paket kopi sachet hemat.','wk-teh.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56'),(12,'WKB-012','Nugget Ayam & Sosis Frozen 500 gr','Frozen Food & Siap Santap','pack',27000,32000,14,4,'2027-03-20','Makanan beku praktis siap goreng untuk lauk harian & bekal sekolah.','wk-nugget.svg','Y','2026-12-15 03:12:56','2026-12-15 03:12:56');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_toko`
--

DROP TABLE IF EXISTS `profil_toko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_toko` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_toko` varchar(150) NOT NULL DEFAULT 'Warung Kembar',
  `nama_pemilik` varchar(120) NOT NULL DEFAULT 'xyz',
  `nmid` varchar(60) NOT NULL DEFAULT 'xyz',
  `alamat` text DEFAULT NULL,
  `maps_url` varchar(255) NOT NULL DEFAULT 'xyz',
  `jam_buka` varchar(120) NOT NULL DEFAULT 'xyz',
  `no_wa` varchar(30) NOT NULL DEFAULT 'xyz',
  `contact_email` varchar(150) DEFAULT NULL,
  `contact_instagram` varchar(100) DEFAULT NULL,
  `rekening_json` longtext DEFAULT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `foto_outlet` varchar(255) DEFAULT NULL,
  `foto_owner` varchar(255) DEFAULT NULL,
  `foto_suasana` varchar(255) DEFAULT NULL,
  `sejarah_singkat` text DEFAULT NULL,
  `visi_misi` text DEFAULT NULL,
  `rfm_config_json` longtext DEFAULT NULL,
  `automation_config_json` longtext DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_toko`
--

LOCK TABLES `profil_toko` WRITE;
/*!40000 ALTER TABLE `profil_toko` DISABLE KEYS */;
INSERT INTO `profil_toko` VALUES (1,'Warung Kembar','xyz','xyz','xyz','xyz','xyz','xyz','halo@warungkembar.id','@warungkembar.id','[{\"kode\":\"bri\",\"bank\":\"Bank BRI\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"},{\"kode\":\"bca\",\"bank\":\"Bank BCA\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"},{\"kode\":\"mandiri\",\"bank\":\"Bank Mandiri\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"}]','uploads/toko/qris.svg','uploads/toko/doc-outlet.svg','uploads/toko/doc-owner.svg','uploads/toko/doc-suasana.svg','xyz','xyz','{\"recency\":{\"s5\":7,\"s4\":14,\"s3\":30,\"s2\":60},\"frequency\":{\"s5\":8,\"s4\":5,\"s3\":3,\"s2\":2},\"monetary\":{\"s5\":500000,\"s4\":250000,\"s3\":100000,\"s2\":40000}}','{\"enabled\":true,\"inactive_days\":30,\"birthday_enabled\":true,\"birthday_voucher_code\":\"KEMBAR10\",\"winback_enabled\":true,\"winback_voucher_code\":\"WINBACK10K\",\"payment_reminder_enabled\":true,\"smtp_enabled\":false,\"smtp_host\":\"smtp.gmail.com\",\"smtp_port\":587,\"smtp_crypto\":\"tls\",\"smtp_user\":\"\",\"smtp_pass\":\"\",\"from_name\":\"Warung Kembar\",\"from_email\":\"halo@warungkembar.id\",\"last_daily_run\":\"\"}','2026-12-15 03:12:56');
/*!40000 ALTER TABLE `profil_toko` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `target_penjualan`
--

DROP TABLE IF EXISTS `target_penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `target_penjualan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tahun` smallint(4) unsigned NOT NULL,
  `bulan` tinyint(2) unsigned NOT NULL,
  `target_nominal` bigint(20) unsigned NOT NULL DEFAULT 0,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tahun_bulan` (`tahun`,`bulan`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `target_penjualan`
--

LOCK TABLES `target_penjualan` WRITE;
/*!40000 ALTER TABLE `target_penjualan` DISABLE KEYS */;
INSERT INTO `target_penjualan` VALUES (1,2026,7,500000,1,'2026-12-15 03:12:56'),(2,2026,8,550000,1,'2026-12-15 03:12:56'),(3,2026,9,600000,1,'2026-12-15 03:12:56'),(4,2026,10,650000,1,'2026-12-15 03:12:56'),(5,2026,11,700000,1,'2026-12-15 03:12:56'),(6,2026,12,1000000,1,'2026-12-15 03:12:56');
/*!40000 ALTER TABLE `target_penjualan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasan_pesanan`
--

DROP TABLE IF EXISTS `ulasan_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasan_pesanan` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pesanan_id` int(10) unsigned NOT NULL,
  `member_id` int(10) unsigned NOT NULL,
  `rating` tinyint(1) unsigned NOT NULL,
  `ulasan` text DEFAULT NULL,
  `balasan_admin` text DEFAULT NULL,
  `dibalas_oleh` int(10) unsigned DEFAULT NULL,
  `role_pembalas` varchar(20) DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesanan_id` (`pesanan_id`),
  KEY `member_id` (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan_pesanan`
--

LOCK TABLES `ulasan_pesanan` WRITE;
/*!40000 ALTER TABLE `ulasan_pesanan` DISABLE KEYS */;
INSERT INTO `ulasan_pesanan` VALUES (1,1,1,5,'Berasnya pulen, keripik balado renyah, dan pengantaran cepat sekali!','Terima kasih banyak Pak Budi! Ditunggu pesanan berikutnya di Warung Kembar.',2,'admin','2026-12-14 03:12:57','2026-12-13 03:12:57'),(2,10,2,5,'Sangat praktis bisa pesan sembako & jajanan pasar lewat web tanpa antre.','Terima kasih Ibu Rina atas kepercayaannya kepada Warung Kembar!',1,'owner','2026-12-07 03:12:57','2026-12-06 03:12:57'),(3,16,3,4,'Snack kiloannya lengkap dan harganya ramah di kantong.',NULL,NULL,NULL,NULL,'2026-11-28 03:12:57');
/*!40000 ALTER TABLE `ulasan_pesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `role` enum('owner','admin','cs') DEFAULT 'admin',
  `password` varchar(255) NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'xyz','owner','owner@warungkembar.local','xyz','owner','$2y$10$2vqziJiqyXRvm7hN9XiBnuD8vD7b8GAw2ttWKKAscQxbjxNrFQzfu','Y',NULL,'2026-12-15 03:12:56','2026-12-15 03:12:56'),(2,'Penjaga Warung Kembar','admin','admin@warungkembar.local','xyz','admin','$2y$10$MpgYpvdJStz4q8frccfCFOO0teCn/sOK0SCNx.MMl.dSgKVCj1Oc.','Y',NULL,'2026-12-15 03:12:56','2026-12-15 03:12:56'),(3,'Sari Customer Care','cs','cs@warungkembar.local','081299001122','cs','$2y$10$DhHt6Ftm429p9DLCU6PnQebw3ifAmvAFC/xanMqUWz8UB4NNZym7G','Y',NULL,'2026-12-15 03:12:56','2026-12-15 03:12:56'),(4,'Rani Sales Warung','cs_rani','rani.cs@warungkembar.local','081299001133','cs','$2y$10$HYhZrEXUslw1W2plJXzMn.nYd0.5cA0hSNCYRtKLMKACyDlLMzme6','Y',NULL,'2026-12-15 03:12:56','2026-12-15 03:12:56');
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

-- Dump completed on 2026-12-15  3:12:57
