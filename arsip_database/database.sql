-- database.sql
-- Database: db_madrasah

CREATE DATABASE IF NOT EXISTS db_madrasah;
USE db_madrasah;

-- 1. Table Users (Administrator)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password default: admin123 (hashed using PASSWORD_DEFAULT in PHP)
-- Hash: $2y$10$wT8KzQkGZ4QkI1eH7K4nO.662wH0y0K3/G5qWw19jU2dIu3l9s0W2
INSERT INTO users (id, username, password, nama_lengkap) VALUES
(1, 'admin', '$2y$10$wT8KzQkGZ4QkI1eH7K4nO.662wH0y0K3/G5qWw19jU2dIu3l9s0W2', 'Administrator Utama')
ON DUPLICATE KEY UPDATE id=id;


-- 2. Table Profil Madrasah
CREATE TABLE IF NOT EXISTS profil (
    id INT PRIMARY KEY,
    nama_sekolah VARCHAR(100) NOT NULL,
    sambutan_kepala TEXT NOT NULL,
    foto_kepala VARCHAR(255) NOT NULL,
    sejarah TEXT NOT NULL,
    visi TEXT NOT NULL,
    misi TEXT NOT NULL,
    alamat TEXT NOT NULL,
    email VARCHAR(100) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Profil Madrasah
INSERT INTO profil (id, nama_sekolah, sambutan_kepala, foto_kepala, sejarah, visi, misi, alamat, email, telepon) VALUES
(1, 'MI Sirojul Huda', 
'Assalamu\'alaikum Wr. Wb. Selamat datang di website resmi MI Sirojul Huda. Kami berkomitmen untuk menyelenggarakan pendidikan dasar bercirikan Islam yang unggul, moderat, dan adaptif terhadap perkembangan teknologi guna mencetak generasi robbani yang cerdas dan berakhlak mulia.', 
'kepsek.jpg', 
'MI Sirojul Huda didirikan pada tahun 1985 oleh para tokoh agama dan masyarakat setempat yang peduli akan pentingnya pendidikan dasar berbasis agama bagi anak-anak di wilayah Situdaun, Tenjolaya. Berawal dari bangunan sederhana dengan sarana seadanya, kini madrasah kami telah berkembang menjadi lembaga pendidikan terakreditasi yang dipercaya masyarakat. Dengan memadukan kurikulum nasional dan muatan keagamaan yang kuat, kami berkomitmen mencetak generasi unggul yang cerdas secara intelektual, kokoh dalam beriman, dan berakhlak mulia.', 
'Terwujudnya generasi Islam yang berakhlak mulia, cerdas, berprestasi, dan berwawasan lingkungan.', 
'1. Menyelenggarakan pendidikan dasar Islam yang seimbang antara IPTEK dan IMTAQ.\r\n2. Membina akhlak karimah melalui pembiasaan ibadah harian.\r\n3. Mengembangkan minat, bakat, dan potensi akademis maupun non-akademis peserta didik.\r\n4. Mewujudkan lingkungan sekolah yang bersih, sehat, rindang, dan bernuansa islami.', 
'Kp. Pasir Ipis Rt/Rw 017/004 Des. SituDaun Kec. Tenjolaya Kab. Bogor', 
'info@misirojulhuda.sch.id', 
'0251-8245678')
ON DUPLICATE KEY UPDATE id=id;


-- 3. Table Informasi / Berita / Kegiatan
CREATE TABLE IF NOT EXISTS informasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    konten TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    kategori ENUM('Berita', 'Pengumuman', 'Kegiatan') NOT NULL,
    tanggal_posting TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Informasi
INSERT INTO informasi (judul, slug, konten, gambar, kategori, tanggal_posting) VALUES
('Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 Telah Dibuka', 
'pendaftaran-peserta-didik-baru-ppdb-tahun-ajaran-2026-2027-telah-dibuka', 
'Kabar gembira untuk para orang tua! MI Sirojul Huda secara resmi membuka Pendaftaran Peserta Didik Baru (PPDB) untuk tahun ajaran 2026/2027. Kami menawarkan program kurikulum terintegrasi antara kurikulum nasional dan nilai-nilai keislaman, ditunjang dengan berbagai kegiatan ekstrakurikuler menarik seperti Pramuka, Robotik, dan Kaligrafi. Pendaftaran gelombang pertama berlangsung dari 1 April hingga 30 Juni 2026. Silakan kunjungi kantor sekretariat PPDB kami di jam kerja or hubungi panitia melalui kontak yang tersedia.', 
'ppdb.jpg', 
'Pengumuman', 
'2026-05-10 08:00:00'),

('Siswa MI Sirojul Huda Meraih Juara 1 Olimpiade Matematika Kategori Madrasah', 
'siswa-mi-sirojul-huda-meraih-juara-1-olimpiade-matematika-kategori-madrasah', 
'Prestasi membanggakan kembali diukir oleh salah satu siswa berprestasi kami, Ahmad Fauzan (Kelas V-A), yang sukses meraih Juara 1 dalam ajang Olimpiade Sains dan Matematika Madrasah tingkat kota yang diselenggarakan pada minggu lalu. Prestasi ini diraih berkat bimbingan intensif dari guru matematika serta kerja keras dan ketekunan ananda Fauzan dalam berlatih. Semoga prestasi ini memotivasi siswa-siswi lainnya untuk terus belajar dan berprestasi.', 
'olimpiade.jpg', 
'Berita', 
'2026-05-18 09:30:00'),

('Keseruan Kegiatan Outbound dan Edukasi di Kebun Raya Bogor', 
'keseruan-kegiatan-outbound-dan-edukasi-di-kebun-raya-bogor', 
'Pada hari Kamis kemarin, seluruh siswa kelas IV dan V melaksanakan kegiatan outbound dan karyawisata edukatif ke Kebun Raya Bogor. Kegiatan ini bertujuan untuk mengenalkan keanekaragaman flora kepada siswa sekaligus membangun kerja sama tim dan kemandirian melalui permainan outbound luar ruangan. Seluruh siswa tampak sangat antusias mengikuti setiap rangkaian acara yang dipandu oleh instruktur berpengalaman.', 
'outbound.jpg', 
'Kegiatan', 
'2026-05-22 14:00:00')
ON DUPLICATE KEY UPDATE id=id;


-- 4. Table Galeri Foto
CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    tanggal_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Galeri
INSERT INTO galeri (judul, nama_file, tanggal_upload) VALUES
('Gedung Utama Madrasah', 'galeri_gedung.jpg', '2026-05-01 10:00:00'),
('Kegiatan Sholat Dhuha Berjamaah', 'galeri_sholat.jpg', '2026-05-02 07:30:00'),
('Laboratorium Komputer', 'galeri_lab.jpg', '2026-05-03 11:00:00'),
('Pembagian Piala Juara Kelas', 'galeri_prestasi.jpg', '2026-05-04 13:00:00'),
('Perpustakaan Madrasah', 'galeri_perpus.jpg', '2026-05-05 09:00:00'),
('Latihan Ekstrakurikuler Pramuka', 'galeri_pramuka.jpg', '2026-05-06 15:30:00')
ON DUPLICATE KEY UPDATE id=id;


-- 5. Table Kontak (Pesan Masuk)
CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subjek VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    status ENUM('Belum Dibaca', 'Dibaca') DEFAULT 'Belum Dibaca',
    tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Kontak
INSERT INTO kontak (nama, email, subjek, pesan, tanggal_kirim) VALUES
('Budi Santoso', 'budi@gmail.com', 'Tanya PPDB', 'Halo, mau tanya apakah pendaftaran untuk kelas 1 gelombang pertama masih dibuka? Dan berapa biaya pendaftarannya? Terima kasih.', '2026-05-23 08:30:00'),
('Siti Aminah', 'siti@yahoo.com', 'Kerjasama Program Kaligrafi', 'Saya ingin menawarkan program kerjasama kurikulum kaligrafi berbasis metode visual yang menarik untuk para siswa. Apakah saya bisa bertemu dengan bagian kurikulum?', '2026-05-24 10:15:00')
ON DUPLICATE KEY UPDATE id=id;


-- 6. Table Statistik (Counter Angka di Homepage)
CREATE TABLE IF NOT EXISTS statistik (
    id INT PRIMARY KEY,
    siswa_aktif INT NOT NULL DEFAULT 0,
    tenaga_pengajar INT NOT NULL DEFAULT 0,
    prestasi_diraih INT NOT NULL DEFAULT 0,
    tahun_berdiri INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Statistik
INSERT INTO statistik (id, siswa_aktif, tenaga_pengajar, prestasi_diraih, tahun_berdiri) VALUES
(1, 350, 24, 40, 38)
ON DUPLICATE KEY UPDATE id=id;


-- 7. Table Visitor Logs (Pelacakan Pengunjung)
CREATE TABLE IF NOT EXISTS visitor_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    user_agent VARCHAR(255) NOT NULL,
    page_url VARCHAR(255) NOT NULL,
    referrer VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
