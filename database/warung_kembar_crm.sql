/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-11.8.9-MariaDB, for debian-linux-gnu (aarch64)
--
-- Host: localhost    Database: db_warung_kembar_crm
-- ------------------------------------------------------
-- Server version	11.8.9-MariaDB-0+deb13u1 from Debian

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `arus_kas`
--

DROP TABLE IF EXISTS `arus_kas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `arus_kas` WRITE;
/*!40000 ALTER TABLE `arus_kas` DISABLE KEYS */;
INSERT INTO `arus_kas` VALUES
(1,'2026-12-12','masuk','penjualan','WKB-20261212-001','Penjualan WKB-20261212-001 - Budi Santoso',114000,2,'2026-12-12 20:57:41'),
(2,'2026-12-05','masuk','penjualan','WKB-20261205-002','Penjualan WKB-20261205-002 - Budi Santoso',104000,2,'2026-12-05 20:57:41'),
(3,'2026-11-23','masuk','penjualan','WKB-20261123-003','Penjualan WKB-20261123-003 - Budi Santoso',84500,2,'2026-11-23 20:57:41'),
(4,'2026-11-06','masuk','penjualan','WKB-20261106-004','Penjualan WKB-20261106-004 - Budi Santoso',99000,2,'2026-11-06 20:57:41'),
(5,'2026-10-17','masuk','penjualan','WKB-20261017-005','Penjualan WKB-20261017-005 - Budi Santoso',83000,2,'2026-10-17 20:57:41'),
(6,'2026-09-23','masuk','penjualan','WKB-20260923-006','Penjualan WKB-20260923-006 - Budi Santoso',95000,2,'2026-09-23 20:57:41'),
(7,'2026-08-24','masuk','penjualan','WKB-20260824-007','Penjualan WKB-20260824-007 - Budi Santoso',91000,2,'2026-08-24 20:57:41'),
(8,'2026-07-25','masuk','penjualan','WKB-20260725-008','Penjualan WKB-20260725-008 - Budi Santoso',110000,2,'2026-07-25 20:57:41'),
(9,'2026-12-14','masuk','penjualan','WKB-20261214-009','Penjualan WKB-20261214-009 - Budi Santoso',67000,2,'2026-12-14 20:57:41'),
(10,'2026-12-04','masuk','penjualan','WKB-20261204-010','Penjualan WKB-20261204-010 - Rina Kartika',90000,2,'2026-12-04 20:57:41'),
(11,'2026-11-18','masuk','penjualan','WKB-20261118-011','Penjualan WKB-20261118-011 - Rina Kartika',49500,2,'2026-11-18 20:57:41'),
(12,'2026-10-27','masuk','penjualan','WKB-20261027-012','Penjualan WKB-20261027-012 - Rina Kartika',68000,2,'2026-10-27 20:57:42'),
(13,'2026-09-30','masuk','penjualan','WKB-20260930-013','Penjualan WKB-20260930-013 - Rina Kartika',51000,2,'2026-09-30 20:57:42'),
(14,'2026-08-28','masuk','penjualan','WKB-20260828-014','Penjualan WKB-20260828-014 - Rina Kartika',57000,2,'2026-08-28 20:57:42'),
(15,'2026-11-26','masuk','penjualan','WKB-20261126-016','Penjualan WKB-20261126-016 - Doni Pratama',49000,2,'2026-11-26 20:57:42'),
(16,'2026-11-02','masuk','penjualan','WKB-20261102-017','Penjualan WKB-20261102-017 - Doni Pratama',46000,2,'2026-11-02 20:57:42'),
(17,'2026-10-07','masuk','penjualan','WKB-20261007-018','Penjualan WKB-20261007-018 - Doni Pratama',35500,2,'2026-10-07 20:57:42'),
(18,'2026-10-30','masuk','penjualan','WKB-20261030-019','Penjualan WKB-20261030-019 - Siti Rahma',35500,2,'2026-10-30 20:57:42'),
(19,'2026-09-13','masuk','penjualan','WKB-20260913-020','Penjualan WKB-20260913-020 - Siti Rahma',42500,2,'2026-09-13 20:57:42'),
(20,'2026-09-10','masuk','penjualan','WKB-20260910-021','Penjualan WKB-20260910-021 - Agus Wijaya',25000,2,'2026-09-10 20:57:42'),
(21,'2026-12-12','masuk','pelunasan_bon','BON-20261209-002','Cicilan bon Budi Santoso (TUNAI)',35000,2,'2026-12-12 20:57:42'),
(22,'2026-12-02','masuk','pelunasan_bon','BON-20261126-003','Pelunasan bon Rina Kartika (TRANSFER)',54000,2,'2026-12-02 20:57:42'),
(23,'2026-12-08','keluar','kulakan','KLK-20261208-001','Kulakan Beras Pulen Premium 5 Kg (5 pack)',340000,1,'2026-12-08 20:57:42'),
(24,'2026-12-11','keluar','kulakan','KLK-20261211-002','Kulakan Keripik Singkong Balado 500 gr (10 bungkus)',140000,2,'2026-12-11 20:57:42'),
(25,'2026-12-13','keluar','operasional','OPS-001','Beli plastik kemasan & token listrik warung',45000,2,'2026-12-13 20:57:42');
/*!40000 ALTER TABLE `arus_kas` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `hutang_pelanggan`
--

DROP TABLE IF EXISTS `hutang_pelanggan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `hutang_pelanggan` WRITE;
/*!40000 ALTER TABLE `hutang_pelanggan` DISABLE KEYS */;
INSERT INTO `hutang_pelanggan` VALUES
(1,'BON-20261202-001',4,NULL,'Siti Rahma','081234560004','Minyak Goreng 1L (1), Gula Pasir 1Kg (1), Snack Renceng Anak (1)',45500,0,45500,'2026-12-02','2026-12-11','belum_lunas','Bon kebutuhan dapur mingguan.',2,'2026-12-02 20:57:42','2026-12-02 20:57:42'),
(2,'BON-20261209-002',1,NULL,'Budi Santoso','081234560001','Beras Pulen Premium 5Kg (1)',75000,35000,40000,'2026-12-09','2026-12-16','dicicil','Sudah dicicil sebagian, sisa dibayar akhir pekan.',2,'2026-12-09 20:57:42','2026-12-12 20:57:42'),
(3,'BON-20261126-003',2,NULL,'Rina Kartika','081234560002','Nugget & Sosis Frozen (1), Paket Teh & Kopi (1)',54000,54000,0,'2026-11-26','2026-12-03','lunas','Dilunasi tepat waktu.',2,'2026-11-26 20:57:42','2026-12-02 20:57:42');
/*!40000 ALTER TABLE `hutang_pelanggan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `hutang_pembayaran`
--

DROP TABLE IF EXISTS `hutang_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `hutang_pembayaran` WRITE;
/*!40000 ALTER TABLE `hutang_pembayaran` DISABLE KEYS */;
INSERT INTO `hutang_pembayaran` VALUES
(1,2,35000,'tunai','2026-12-12','Cicilan pertama di warung',2,'2026-12-12 20:57:42'),
(2,3,54000,'transfer','2026-12-02','Pelunasan penuh via transfer',2,'2026-12-02 20:57:42');
/*!40000 ALTER TABLE `hutang_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `keranjang_aktif`
--

DROP TABLE IF EXISTS `keranjang_aktif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `keranjang_aktif` WRITE;
/*!40000 ALTER TABLE `keranjang_aktif` DISABLE KEYS */;
INSERT INTO `keranjang_aktif` VALUES
(1,3,'[{\"id\":1,\"kdproduk\":\"WKB-001\",\"nmproduk\":\"Beras Pulen Premium 5 Kg\",\"harga\":75000,\"qty\":1,\"gambar\":\"uploads\\/produk\\/wk-beras.svg\"},{\"id\":9,\"kdproduk\":\"WKB-009\",\"nmproduk\":\"Keripik Singkong Balado 500 gr\",\"harga\":18000,\"qty\":2,\"gambar\":\"uploads\\/produk\\/wk-keripik.svg\"}]',3,111000,'2026-12-14 17:57:42');
/*!40000 ALTER TABLE `keranjang_aktif` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `kulakan_stok`
--

DROP TABLE IF EXISTS `kulakan_stok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `kulakan_stok` WRITE;
/*!40000 ALTER TABLE `kulakan_stok` DISABLE KEYS */;
INSERT INTO `kulakan_stok` VALUES
(1,'KLK-20261208-001',1,'Beras Pulen Premium 5 Kg','xyz',5,'pack',68000,340000,'2026-12-08','2027-06-12','Restok beras mingguan',1,'2026-12-08 20:57:42'),
(2,'KLK-20261211-002',9,'Keripik Singkong Balado 500 gr','xyz',10,'bungkus',14000,140000,'2026-12-11','2027-02-12','Belanja stok snack kiloan',2,'2026-12-11 20:57:42');
/*!40000 ALTER TABLE `kulakan_stok` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `kupon`
--

DROP TABLE IF EXISTS `kupon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `kupon` WRITE;
/*!40000 ALTER TABLE `kupon` DISABLE KEYS */;
INSERT INTO `kupon` VALUES
(1,'KEMBAR10','Promo Belanja Hemat Warung Kembar 10%','Berlaku untuk semua pelanggan dengan minimal belanja Rp 30.000.','persen',10,15000,30000,200,5,'all','2026-11-01','2027-03-31','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(2,'NONMEMBER2K','Potongan Pembeli Langsung Rp 2.000','Khusus pembeli non-member di Kasir Warung Kembar.','nominal',2000,2000,15000,150,3,'non_member','2026-12-01','2027-03-31','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(3,'CHAMP15','Diskon Eksklusif Champions 15%','Khusus member segmen Champions sebagai apresiasi pelanggan paling loyal.','persen',15,30000,50000,100,2,'champions','2026-12-01','2027-03-31','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(4,'LOYAL12','Bonus Loyal Customers 12%','Potongan 12% khusus member segmen Loyal Customers.','persen',12,20000,40000,100,1,'loyal','2026-12-01','2027-03-31','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(5,'POTEN5K','Voucher Semangat Belanja Rp 5.000','Khusus member Potential Loyalist agar makin rutin berbelanja.','nominal',5000,5000,25000,100,0,'potential','2026-12-01','2027-03-31','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(6,'WINBACK10K','Promo Kangen Warung Kembar Rp 10.000','Khusus member At Risk untuk belanja kembali di Warung Kembar.','nominal',10000,10000,30000,50,0,'at_risk','2026-12-01','2027-02-28','Y','2026-12-14 20:57:40','2026-12-14 20:57:40');
/*!40000 ALTER TABLE `kupon` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(150) NOT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `poin` int(11) NOT NULL DEFAULT 0,
  `limit_bon` int(10) unsigned NOT NULL DEFAULT 150000,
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `members` WRITE;
/*!40000 ALTER TABLE `members` DISABLE KEYS */;
INSERT INTO `members` VALUES
(1,'Budi Santoso','budi','budi@member.local','081234560001','Gang Melati No. 12, Sekitar Warung Kembar','$2y$12$hz7GObugiJUbgP2bI6nrzugDHYSfE1uQER.WSJJWUgTaKuZ717nrG',240,250000,'2026-07-17 20:57:41','2026-12-14 20:57:40'),
(2,'Rina Kartika','rina','rina@member.local','081234560002','Jl. Kenanga Blok B4','$2y$12$hz7GObugiJUbgP2bI6nrzugDHYSfE1uQER.WSJJWUgTaKuZ717nrG',115,200000,'2026-08-16 20:57:41','2026-12-14 20:57:40'),
(3,'Doni Pratama','doni','doni@member.local','081234560003','Perumahan Asri No. 8','$2y$12$hz7GObugiJUbgP2bI6nrzugDHYSfE1uQER.WSJJWUgTaKuZ717nrG',45,150000,'2026-10-15 20:57:41','2026-12-14 20:57:40'),
(4,'Siti Rahma','siti','siti@member.local','081234560004','Dusun II RT 03','$2y$12$hz7GObugiJUbgP2bI6nrzugDHYSfE1uQER.WSJJWUgTaKuZ717nrG',22,100000,'2026-08-26 20:57:41','2026-12-14 20:57:40'),
(5,'Agus Wijaya','agus','agus@member.local','081234560005','Jl. Baru No. 21','$2y$12$hz7GObugiJUbgP2bI6nrzugDHYSfE1uQER.WSJJWUgTaKuZ717nrG',8,100000,'2026-08-06 20:57:41','2026-12-14 20:57:40');
/*!40000 ALTER TABLE `members` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(3,'2026-12-14-000001','App\\Database\\Migrations\\CreateWarungKembarCrmSchema','default','App',1797256659,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES
(1,'admin',NULL,'Pesanan Menunggu Verifikasi Bukti','Rina Kartika telah mengunggah bukti transfer. Silakan periksa dan verifikasi pembayaran.','http://localhost:8080/admin/transaksi/15','warning',0,'2026-12-14 20:57:40'),
(2,'admin',NULL,'Pengingat Bon Lewat Jatuh Tempo','Bon atas nama Siti Rahma sebesar Rp 45.500 sudah melewati jatuh tempo.','http://localhost:8080/admin/hutang?status=overdue','danger',0,'2026-12-14 20:57:40'),
(3,'owner',NULL,'Peringatan Stok & Kedaluwarsa Produk','Terdapat produk stok menipis dan jajanan mendekati/lewat tanggal expired.','http://localhost:8080/owner/produk?filter=expired','danger',0,'2026-12-14 20:57:40'),
(4,'member',1,'Pesanan Sedang Diantar','Pesanan Anda sedang menuju alamat. Klik \"Pesanan Diterima\" jika sudah sampai.','http://localhost:8080/pesanan/9','info',0,'2026-12-14 20:57:40'),
(5,'member',1,'Pengingat Jatuh Tempo Bon','Sisa bon Rp 40.000 jatuh tempo dalam 2 hari. Cek rincian di menu Buku Bon Saya.','http://localhost:8080/member/hutang','warning',0,'2026-12-14 20:57:40');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pesanan`
--

DROP TABLE IF EXISTS `pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pesanan` WRITE;
/*!40000 ALTER TABLE `pesanan` DISABLE KEYS */;
INSERT INTO `pesanan` VALUES
(1,'WKB-20261212-001',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'qris',NULL,NULL,'paid',NULL,111000,0,0,114000,11,'Selesai','Pesanan telah diterima pelanggan.','2026-12-12 20:57:41','2026-12-12 20:57:41','2026-12-12 20:57:41','2026-12-12 20:57:41'),
(2,'WKB-20261205-002',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,104000,0,0,104000,10,'Selesai','Pesanan telah diterima pelanggan.','2026-12-05 20:57:41','2026-12-05 20:57:41','2026-12-05 20:57:41','2026-12-05 20:57:41'),
(3,'WKB-20261123-003',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri',NULL,'paid',NULL,81500,0,0,84500,8,'Selesai','Pesanan telah diterima pelanggan.','2026-11-23 20:57:41','2026-11-23 20:57:41','2026-11-23 20:57:41','2026-11-23 20:57:41'),
(4,'WKB-20261106-004',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,99000,0,0,99000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-11-06 20:57:41','2026-11-06 20:57:41','2026-11-06 20:57:41','2026-11-06 20:57:41'),
(5,'WKB-20261017-005',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri',NULL,'paid',NULL,80000,0,0,83000,8,'Selesai','Pesanan telah diterima pelanggan.','2026-10-17 20:57:41','2026-10-17 20:57:41','2026-10-17 20:57:41','2026-10-17 20:57:41'),
(6,'WKB-20260923-006',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,95000,0,0,95000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-09-23 20:57:41','2026-09-23 20:57:41','2026-09-23 20:57:41','2026-09-23 20:57:41'),
(7,'WKB-20260824-007',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'qris',NULL,NULL,'paid',NULL,88000,0,0,91000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-08-24 20:57:41','2026-08-24 20:57:41','2026-08-24 20:57:41','2026-08-24 20:57:41'),
(8,'WKB-20260725-008',1,'Budi Santoso','081234560001',NULL,'kasir','pickup',NULL,0,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'tunai',NULL,NULL,'paid',NULL,110000,0,0,110000,11,'Selesai','Pesanan telah diterima pelanggan.','2026-07-25 20:57:41','2026-07-25 20:57:41','2026-07-25 20:57:41','2026-07-25 20:57:41'),
(9,'WKB-20261214-009',1,'Budi Santoso','081234560001',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Gang Melati No. 12, Sekitar Warung Kembar',NULL,'transfer','bri','uploads/bukti/demo-bukti-transfer.svg','paid',NULL,64000,0,0,67000,6,'Dikirim','Sedang diantar kurir warung.','2026-12-14 20:57:41',NULL,'2026-12-14 20:57:41','2026-12-14 20:57:41'),
(10,'WKB-20261204-010',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri',NULL,'paid',NULL,87000,0,0,90000,9,'Selesai','Pesanan telah diterima pelanggan.','2026-12-04 20:57:41','2026-12-04 20:57:41','2026-12-04 20:57:41','2026-12-04 20:57:41'),
(11,'WKB-20261118-011',2,'Rina Kartika','081234560002',NULL,'kasir','pickup',NULL,0,'Jl. Kenanga Blok B4',NULL,'tunai',NULL,NULL,'paid',NULL,49500,0,0,49500,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-18 20:57:41','2026-11-18 20:57:41','2026-11-18 20:57:41','2026-11-18 20:57:41'),
(12,'WKB-20261027-012',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'qris',NULL,NULL,'paid',NULL,65000,0,0,68000,6,'Selesai','Pesanan telah diterima pelanggan.','2026-10-27 20:57:42','2026-10-27 20:57:42','2026-10-27 20:57:42','2026-10-27 20:57:42'),
(13,'WKB-20260930-013',2,'Rina Kartika','081234560002',NULL,'kasir','pickup',NULL,0,'Jl. Kenanga Blok B4',NULL,'tunai',NULL,NULL,'paid',NULL,51000,0,0,51000,5,'Selesai','Pesanan telah diterima pelanggan.','2026-09-30 20:57:42','2026-09-30 20:57:42','2026-09-30 20:57:42','2026-09-30 20:57:42'),
(14,'WKB-20260828-014',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri',NULL,'paid',NULL,54000,0,0,57000,5,'Selesai','Pesanan telah diterima pelanggan.','2026-08-28 20:57:42','2026-08-28 20:57:42','2026-08-28 20:57:42','2026-08-28 20:57:42'),
(15,'WKB-20261214-015',2,'Rina Kartika','081234560002',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Kenanga Blok B4',NULL,'transfer','bri','uploads/bukti/demo-bukti-transfer.svg','unpaid',NULL,61000,0,0,64000,6,'Menunggu Konfirmasi','Menunggu pengecekan admin.',NULL,NULL,'2026-12-14 20:57:42','2026-12-14 20:57:42'),
(16,'WKB-20261126-016',3,'Doni Pratama','081234560003',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Perumahan Asri No. 8',NULL,'cod',NULL,NULL,'paid',NULL,46000,0,0,49000,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-26 20:57:42','2026-11-26 20:57:42','2026-11-26 20:57:42','2026-11-26 20:57:42'),
(17,'WKB-20261102-017',3,'Doni Pratama','081234560003',NULL,'kasir','pickup',NULL,0,'Perumahan Asri No. 8',NULL,'tunai',NULL,NULL,'paid',NULL,46000,0,0,46000,4,'Selesai','Pesanan telah diterima pelanggan.','2026-11-02 20:57:42','2026-11-02 20:57:42','2026-11-02 20:57:42','2026-11-02 20:57:42'),
(18,'WKB-20261007-018',3,'Doni Pratama','081234560003',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Perumahan Asri No. 8',NULL,'transfer','bri',NULL,'paid',NULL,32500,0,0,35500,3,'Selesai','Pesanan telah diterima pelanggan.','2026-10-07 20:57:42','2026-10-07 20:57:42','2026-10-07 20:57:42','2026-10-07 20:57:42'),
(19,'WKB-20261030-019',4,'Siti Rahma','081234560004',NULL,'kasir','pickup',NULL,0,'Dusun II RT 03',NULL,'tunai',NULL,NULL,'paid',NULL,35500,0,0,35500,3,'Selesai','Pesanan telah diterima pelanggan.','2026-10-30 20:57:42','2026-10-30 20:57:42','2026-10-30 20:57:42','2026-10-30 20:57:42'),
(20,'WKB-20260913-020',4,'Siti Rahma','081234560004',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Dusun II RT 03',NULL,'cod',NULL,NULL,'paid',NULL,39500,0,0,42500,4,'Selesai','Pesanan telah diterima pelanggan.','2026-09-13 20:57:42','2026-09-13 20:57:42','2026-09-13 20:57:42','2026-09-13 20:57:42'),
(21,'WKB-20260910-021',5,'Agus Wijaya','081234560005',NULL,'online','antar','Antar Sekitar Warung (15–30 mnt)',3000,'Jl. Baru No. 21',NULL,'cod',NULL,NULL,'paid',NULL,22000,0,0,25000,2,'Selesai','Pesanan telah diterima pelanggan.','2026-09-10 20:57:42','2026-09-10 20:57:42','2026-09-10 20:57:42','2026-09-10 20:57:42');
/*!40000 ALTER TABLE `pesanan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pesanan_item`
--

DROP TABLE IF EXISTS `pesanan_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pesanan_item` WRITE;
/*!40000 ALTER TABLE `pesanan_item` DISABLE KEYS */;
INSERT INTO `pesanan_item` VALUES
(1,1,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(2,1,2,'Minyak Goreng Kemasan 1 Liter',18000,1,18000,NULL),
(3,1,9,'Keripik Singkong Balado 500 gr',18000,1,18000,NULL),
(4,2,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(5,2,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),
(6,3,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,2,64000,NULL),
(7,3,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),
(8,4,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(9,4,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),
(10,5,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,2,44000,NULL),
(11,5,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),
(12,6,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(13,6,7,'Snack Renceng Anak Mix (10 Sachet)',10000,2,20000,NULL),
(14,7,4,'Telur Ayam Negeri 1 Kg',29000,2,58000,NULL),
(15,7,10,'Kacang Bawang Gurih 250 gr',15000,2,30000,NULL),
(16,8,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(17,8,3,'Gula Pasir Kristal 1 Kg',17500,2,35000,NULL),
(18,9,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),
(19,9,9,'Keripik Singkong Balado 500 gr',18000,1,18000,NULL),
(20,9,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL),
(21,10,1,'Beras Pulen Premium 5 Kg',75000,1,75000,NULL),
(22,10,5,'Risol Mayo & Sayur (Isi 5)',12000,1,12000,NULL),
(23,11,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,1,32000,NULL),
(24,11,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),
(25,12,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),
(26,12,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),
(27,13,2,'Minyak Goreng Kemasan 1 Liter',18000,2,36000,NULL),
(28,13,10,'Kacang Bawang Gurih 250 gr',15000,1,15000,NULL),
(29,14,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,2,44000,NULL),
(30,14,7,'Snack Renceng Anak Mix (10 Sachet)',10000,1,10000,NULL),
(31,15,12,'Nugget Ayam & Sosis Frozen 500 gr',32000,1,32000,NULL),
(32,15,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),
(33,16,9,'Keripik Singkong Balado 500 gr',18000,2,36000,NULL),
(34,16,7,'Snack Renceng Anak Mix (10 Sachet)',10000,1,10000,NULL),
(35,17,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL),
(36,17,5,'Risol Mayo & Sayur (Isi 5)',12000,2,24000,NULL),
(37,18,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),
(38,18,10,'Kacang Bawang Gurih 250 gr',15000,1,15000,NULL),
(39,19,2,'Minyak Goreng Kemasan 1 Liter',18000,1,18000,NULL),
(40,19,3,'Gula Pasir Kristal 1 Kg',17500,1,17500,NULL),
(41,20,4,'Telur Ayam Negeri 1 Kg',29000,1,29000,NULL),
(42,20,8,'Wafer Cokelat Renceng (10 Pcs)',10500,1,10500,NULL),
(43,21,11,'Paket Teh Botol & Kopi Sachet (6 Pcs)',22000,1,22000,NULL);
/*!40000 ALTER TABLE `pesanan_item` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES
(1,'WKB-001','Beras Pulen Premium 5 Kg','Sembako','pack',68000,75000,18,5,'2027-06-12','Beras pulen bersih cocok untuk kebutuhan harian keluarga.','wk-beras.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(2,'WKB-002','Minyak Goreng Kemasan 1 Liter','Sembako','pack',15500,18000,4,8,'2027-05-13','Minyak goreng jernih kemasan pouch 1 liter.','wk-minyak.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(3,'WKB-003','Gula Pasir Kristal 1 Kg','Sembako','kg',15000,17500,24,6,'2027-08-11','Gula pasir manis higienis kemasan 1 kg.','wk-gula.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(4,'WKB-004','Telur Ayam Negeri 1 Kg','Sembako','kg',26000,29000,3,6,'2026-12-24','Telur ayam segar pilihan langsung dari peternak lokal.','wk-telur.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(5,'WKB-005','Risol Mayo & Sayur (Isi 5)','Jajanan Pasar & Kue Basah','mika',9000,12000,15,5,'2026-12-16','Jajanan pasar favorit, gurih dan renyah isi 5 pcs per mika.','wk-risol.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(6,'WKB-006','Lemper Ayam & Kue Lapis (Isi 6)','Jajanan Pasar & Kue Basah','mika',11000,15000,10,4,'2026-12-13','Kue basah tradisional buatan pagi hari, cocok untuk sarapan & arisan.','wk-lemper.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(7,'WKB-007','Snack Renceng Anak Mix (10 Sachet)','Jajanan Anak & Renceng','renceng',7500,10000,30,8,'2027-03-14','Jajanan anak renceng isi 10 sachet rasa keju & jagung bakar.','wk-chiki.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(8,'WKB-008','Wafer Cokelat Renceng (10 Pcs)','Jajanan Anak & Renceng','renceng',8000,10500,26,6,'2026-12-26','Wafer krim cokelat favorit anak-anak dalam kemasan renceng hemat.','wk-wafer.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(9,'WKB-009','Keripik Singkong Balado 500 gr','Snack Kiloan & Kemasan','bungkus',14000,18000,22,5,'2027-02-12','Snack kiloan kemasan standing pouch 500 gr, pedas manis renyah.','wk-keripik.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(10,'WKB-010','Kacang Bawang Gurih 250 gr','Snack Kiloan & Kemasan','bungkus',11500,15000,19,5,'2027-02-27','Kacang bawang renyah wangi daun jeruk untuk camilan santai.','wk-kacang.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(11,'WKB-011','Paket Teh Botol & Kopi Sachet (6 Pcs)','Minuman','pack',18000,22000,25,6,'2027-04-13','Minuman dingin siap minum dan paket kopi sachet hemat.','wk-teh.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(12,'WKB-012','Nugget Ayam & Sosis Frozen 500 gr','Frozen Food & Siap Santap','pack',27000,32000,14,4,'2027-03-19','Makanan beku praktis siap goreng untuk lauk harian & bekal sekolah.','wk-nugget.svg','Y','2026-12-14 20:57:40','2026-12-14 20:57:40');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `profil_toko`
--

DROP TABLE IF EXISTS `profil_toko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_toko` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_toko` varchar(150) NOT NULL DEFAULT 'Warung Kembar',
  `nama_pemilik` varchar(120) NOT NULL DEFAULT 'xyz',
  `nmid` varchar(60) NOT NULL DEFAULT 'xyz',
  `alamat` text DEFAULT NULL,
  `maps_url` varchar(255) NOT NULL DEFAULT 'xyz',
  `jam_buka` varchar(120) NOT NULL DEFAULT 'xyz',
  `no_wa` varchar(30) NOT NULL DEFAULT 'xyz',
  `rekening_json` longtext DEFAULT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `foto_outlet` varchar(255) DEFAULT NULL,
  `foto_owner` varchar(255) DEFAULT NULL,
  `foto_suasana` varchar(255) DEFAULT NULL,
  `sejarah_singkat` text DEFAULT NULL,
  `visi_misi` text DEFAULT NULL,
  `rfm_config_json` longtext DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_toko`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `profil_toko` WRITE;
/*!40000 ALTER TABLE `profil_toko` DISABLE KEYS */;
INSERT INTO `profil_toko` VALUES
(1,'Warung Kembar','xyz','xyz','xyz','xyz','xyz','xyz','[{\"kode\":\"bri\",\"bank\":\"Bank BRI\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"},{\"kode\":\"bca\",\"bank\":\"Bank BCA\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"},{\"kode\":\"mandiri\",\"bank\":\"Bank Mandiri\",\"nomor\":\"xyz\",\"atas_nama\":\"xyz\"}]','uploads/toko/qris.svg','uploads/toko/doc-outlet.svg','uploads/toko/doc-owner.svg','uploads/toko/doc-suasana.svg','xyz','xyz','{\"recency\":{\"s5\":7,\"s4\":14,\"s3\":30,\"s2\":60},\"frequency\":{\"s5\":8,\"s4\":5,\"s3\":3,\"s2\":2},\"monetary\":{\"s5\":500000,\"s4\":250000,\"s3\":100000,\"s2\":40000}}','2026-12-14 20:57:40');
/*!40000 ALTER TABLE `profil_toko` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `target_penjualan`
--

DROP TABLE IF EXISTS `target_penjualan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `target_penjualan` WRITE;
/*!40000 ALTER TABLE `target_penjualan` DISABLE KEYS */;
INSERT INTO `target_penjualan` VALUES
(1,2026,7,500000,1,'2026-12-14 20:57:40'),
(2,2026,8,550000,1,'2026-12-14 20:57:40'),
(3,2026,9,600000,1,'2026-12-14 20:57:40'),
(4,2026,10,650000,1,'2026-12-14 20:57:40'),
(5,2026,11,700000,1,'2026-12-14 20:57:40'),
(6,2026,12,1000000,1,'2026-12-14 20:57:40');
/*!40000 ALTER TABLE `target_penjualan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `ulasan_pesanan`
--

DROP TABLE IF EXISTS `ulasan_pesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ulasan_pesanan` WRITE;
/*!40000 ALTER TABLE `ulasan_pesanan` DISABLE KEYS */;
INSERT INTO `ulasan_pesanan` VALUES
(1,1,1,5,'Berasnya pulen, keripik balado renyah, dan pengantaran cepat sekali!','Terima kasih banyak Pak Budi! Ditunggu pesanan berikutnya di Warung Kembar.',2,'admin','2026-12-13 20:57:42','2026-12-12 20:57:42'),
(2,10,2,5,'Sangat praktis bisa pesan sembako & jajanan pasar lewat web tanpa antre.','Terima kasih Ibu Rina atas kepercayaannya kepada Warung Kembar!',1,'owner','2026-12-06 20:57:42','2026-12-05 20:57:42'),
(3,16,3,4,'Snack kiloannya lengkap dan harganya ramah di kantong.',NULL,NULL,NULL,NULL,'2026-11-27 20:57:42');
/*!40000 ALTER TABLE `ulasan_pesanan` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(120) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `role` enum('owner','admin') NOT NULL DEFAULT 'admin',
  `password` varchar(255) NOT NULL,
  `aktif` enum('Y','N') NOT NULL DEFAULT 'Y',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'xyz','owner','owner@warungkembar.local','xyz','owner','$2y$12$pCdN711/8TI90xPMFPl0YOPSvbEPR.bd5Sh4l7CZhHVkdxcUCPOnC','Y','2026-12-14 20:57:40','2026-12-14 20:57:40'),
(2,'Penjaga Warung Kembar','admin','admin@warungkembar.local','xyz','admin','$2y$12$54ONNoPoSfk5QWWASO0wsuMalUT6pVkDUM4t9EgNPbtv66VWzwx66','Y','2026-12-14 20:57:40','2026-12-14 20:57:40');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Dumping routines for database 'db_warung_kembar_crm'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-14 13:57:42
