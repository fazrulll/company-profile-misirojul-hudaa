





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





DROP TABLE IF EXISTS `galeri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galeri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(100) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `galeri` WRITE;
/*!40000 ALTER TABLE `galeri` DISABLE KEYS */;
INSERT INTO `galeri` VALUES (1,'Gedung Utama Madrasah','galeri_gedung.jpg','2026-05-01 03:00:00'),(2,'Kegiatan Sholat Dhuha Berjamaah','galeri_sholat.jpg','2026-05-02 00:30:00'),(3,'Laboratorium Komputer','galeri_lab.jpg','2026-05-03 04:00:00'),(4,'Pembagian Piala Juara Kelas','galeri_prestasi.jpg','2026-05-04 06:00:00'),(5,'Perpustakaan Madrasah','galeri_perpus.jpg','2026-05-05 02:00:00'),(6,'Latihan Ekstrakurikuler Pramuka','galeri_pramuka.jpg','2026-05-06 08:30:00');
/*!40000 ALTER TABLE `galeri` ENABLE KEYS */;
UNLOCK TABLES;





DROP TABLE IF EXISTS `informasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `informasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `kategori` enum('Berita','Pengumuman','Kegiatan') NOT NULL,
  `tanggal_posting` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `informasi` WRITE;
/*!40000 ALTER TABLE `informasi` DISABLE KEYS */;
INSERT INTO `informasi` VALUES (1,'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 Telah Dibuka','pendaftaran-peserta-didik-baru-ppdb-tahun-ajaran-2026-2027-telah-dibuka','Kabar gembira untuk para orang tua! MI Sirojul Huda secara resmi membuka Pendaftaran Peserta Didik Baru (PPDB) untuk tahun ajaran 2026/2027. Kami menawarkan program kurikulum terintegrasi antara kurikulum nasional dan nilai-nilai keislaman, ditunjang dengan berbagai kegiatan ekstrakurikuler menarik seperti Pramuka, Robotik, dan Kaligrafi. Pendaftaran gelombang pertama berlangsung dari 1 April hingga 30 Juni 2026. Silakan kunjungi kantor sekretariat PPDB kami di jam kerja or hubungi panitia melalui kontak yang tersedia.','ppdb.jpg','Pengumuman','2026-05-10 01:00:00','2026-06-12 10:44:53'),(2,'Siswa MI Sirojul Huda Meraih Juara 1 Olimpiade Matematika Kategori Madrasah','siswa-mi-sirojul-huda-meraih-juara-1-olimpiade-matematika-kategori-madrasah','Prestasi membanggakan kembali diukir oleh salah satu siswa berprestasi kami, Ahmad Fauzan (Kelas V-A), yang sukses meraih Juara 1 dalam ajang Olimpiade Sains dan Matematika Madrasah tingkat kota yang diselenggarakan pada minggu lalu. Prestasi ini diraih berkat bimbingan intensif dari guru matematika serta kerja keras dan ketekunan ananda Fauzan dalam berlatih. Semoga prestasi ini memotivasi siswa-siswi lainnya untuk terus belajar dan berprestasi.','olimpiade.jpg','Berita','2026-05-18 02:30:00','2026-06-12 10:44:53'),(3,'Keseruan Kegiatan Outbound dan Edukasi di Kebun Raya Bogor','keseruan-kegiatan-outbound-dan-edukasi-di-kebun-raya-bogor','Pada hari Kamis kemarin, seluruh siswa kelas IV dan V melaksanakan kegiatan outbound dan karyawisata edukatif ke Kebun Raya Bogor. Kegiatan ini bertujuan untuk mengenalkan keanekaragaman flora kepada siswa sekaligus membangun kerja sama tim dan kemandirian melalui permainan outbound luar ruangan. Seluruh siswa tampak sangat antusias mengikuti setiap rangkaian acara yang dipandu oleh instruktur berpengalaman.','outbound.jpg','Kegiatan','2026-05-22 07:00:00','2026-06-12 10:44:53');
/*!40000 ALTER TABLE `informasi` ENABLE KEYS */;
UNLOCK TABLES;





DROP TABLE IF EXISTS `kontak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kontak` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('Belum Dibaca','Dibaca') DEFAULT 'Belum Dibaca',
  `balasan` text DEFAULT NULL,
  `tanggal_balas` timestamp NULL DEFAULT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `kontak` WRITE;
/*!40000 ALTER TABLE `kontak` DISABLE KEYS */;
INSERT INTO `kontak` VALUES (1,'Budi Santoso','budi@gmail.com','081234567890','Tanya PPDB','Halo, mau tanya apakah pendaftaran untuk kelas 1 gelombang pertama masih dibuka? Dan berapa biaya pendaftarannya? Terima kasih.','Belum Dibaca',NULL,NULL,'2026-05-23 01:30:00'),(2,'Siti Aminah','siti@yahoo.com','085712345678','Kerjasama Program Kaligrafi','Saya ingin menawarkan program kerjasama kurikulum kaligrafi berbasis metode visual yang menarik untuk para siswa. Apakah saya bisa bertemu dengan bagian kurikulum?','Belum Dibaca',NULL,NULL,'2026-05-24 03:15:00');
/*!40000 ALTER TABLE `kontak` ENABLE KEYS */;
UNLOCK TABLES;





DROP TABLE IF EXISTS `profil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profil` (
  `id` int(11) NOT NULL,
  `nama_sekolah` varchar(100) NOT NULL,
  `sambutan_kepala` text NOT NULL,
  `foto_kepala` varchar(255) NOT NULL,
  `sejarah` text NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `whatsapp` varchar(20) DEFAULT '628123456789',
  `facebook` varchar(255) DEFAULT '#',
  `instagram` varchar(255) DEFAULT '#',
  `youtube` varchar(255) DEFAULT '#',
  `theme_color` varchar(10) DEFAULT '#0d9488',
  `theme_color_dark` varchar(10) DEFAULT '#0f766e',
  `theme_color_deep` varchar(10) DEFAULT '#115e59',
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `maintenance_mode` tinyint(4) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `profil` WRITE;
/*!40000 ALTER TABLE `profil` DISABLE KEYS */;
INSERT INTO `profil` VALUES (1,'MI Sirojul Huda','Assalamu\'alaikum Wr. Wb. Selamat datang di website resmi MI Sirojul Huda. Kami berkomitmen untuk menyelenggarakan pendidikan dasar bercirikan Islam yang unggul, moderat, dan adaptif terhadap perkembangan teknologi guna mencetak generasi robbani yang cerdas dan berakhlak mulia.','kepsek.jpg','MI Sirojul Huda didirikan pada tahun 1985 oleh para tokoh agama dan masyarakat setempat yang pedily akan pentingnya pendidikan dasar berbasis agama bagi anak-anak di wilayah Situdaun, Tenjolaya. Berawal dari bangunan sederhana dengan sarana seadanya, kini madrasah kami telah berkembang menjadi lembaga pendidikan terakreditasi yang dipercaya masyarakat. Dengan memadukan kurikulum nasional dan muatan keagamaan yang kuat, kami berkomitmen mencetak generasi unggul yang cerdas secara intelektual, kokoh dalam beriman, dan berakhlak mulia.','Terwujudnya generasi Islam yang berakhlak mulia, cerdas, berprestasi, dan berwawasan lingkungan.','1. Menyelenggarakan pendidikan dasar Islam yang seimbang antara IPTEK dan IMTAQ.\r\n2. Membina akhlak karimah melalui pembiasaan ibadah harian.\r\n3. Mengembangkan minat, bakat, dan potensi akademis maupun non-akademis peserta didik.\r\n4. Mewujudkan lingkungan sekolah yang bersih, sehat, rindang, dan bernuansa islami.','Kp. Pasir Ipis Rt/Rw 017/004 Des. SituDaun Kec. Tenjolaya Kab. Bogor','info@misirojulhuda.sch.id','0251-8245678','628123456789','#','#','#','#0d9488','#0f766e','#115e59','Selamat datang di MI Sirojul Huda. Madrasah unggul dengan nilai Islami, pendidikan berprestasi, dan bimbingan karakter.','mi sirojul huda, madrasah bogor, sekolah islam tenjolaya, madrasah ibtidaiyah',NULL,NULL,0,'2026-06-12 10:44:53');
/*!40000 ALTER TABLE `profil` ENABLE KEYS */;
UNLOCK TABLES;





DROP TABLE IF EXISTS `statistik`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `statistik` (
  `id` int(11) NOT NULL,
  `siswa_aktif` int(11) NOT NULL DEFAULT 0,
  `tenaga_pengajar` int(11) NOT NULL DEFAULT 0,
  `prestasi_diraih` int(11) NOT NULL DEFAULT 0,
  `tahun_berdiri` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `statistik` WRITE;
/*!40000 ALTER TABLE `statistik` DISABLE KEYS */;
INSERT INTO `statistik` VALUES (1,350,24,40,38,'2026-06-12 10:44:53');
/*!40000 ALTER TABLE `statistik` ENABLE KEYS */;
UNLOCK TABLES;





DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `recovery_pin` varchar(6) DEFAULT '123456',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;





LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$X9aTHyNKeZQsQRR34VhineseI6aP0C7HfPdw/MWkoO4xa2E2eqRQu','Administrator Utama','2026-06-12 10:44:53','123456');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;




DROP TABLE IF EXISTS `visitor_logs`;
CREATE TABLE `visitor_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `page_url` varchar(255) NOT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


