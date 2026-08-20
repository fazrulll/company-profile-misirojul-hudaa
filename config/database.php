<?php


$charset = 'utf8mb4';


$is_localhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || (strpos($_SERVER['HTTP_HOST'], '192.168.') === 0);

if ($is_localhost) {
    
    $host = 'localhost';
    $db   = 'db_madrasah';
    $user = 'root';
    $pass = '';
} else {
    
    
    $host = 'localhost';
    $db   = 'miss6769_sirhud'; 
    $user = 'miss6769_huda';
    $pass = 'Sirhud300905';
}

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$db_is_mocked = false;

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     
     try {
         $stmt_col = $pdo->query("SHOW COLUMNS FROM profil LIKE 'whatsapp'");
         if (!$stmt_col->fetch()) {
             $pdo->exec("ALTER TABLE profil ADD COLUMN whatsapp VARCHAR(20) DEFAULT '628123456789'");
         }
     } catch (\PDOException $mig_e) {
         
     }

     
     try {
         $stmt_col_kontak = $pdo->query("SHOW COLUMNS FROM kontak LIKE 'balasan'");
         if (!$stmt_col_kontak->fetch()) {
             $pdo->exec("ALTER TABLE kontak ADD COLUMN balasan TEXT DEFAULT NULL, ADD COLUMN tanggal_balas TIMESTAMP NULL DEFAULT NULL");
         }
     } catch (\PDOException $mig_e) {
         
     }

      
      try {
          $stmt_col_kontak_tel = $pdo->query("SHOW COLUMNS FROM kontak LIKE 'telepon'");
          if (!$stmt_col_kontak_tel->fetch()) {
              $pdo->exec("ALTER TABLE kontak ADD COLUMN telepon VARCHAR(20) DEFAULT NULL");
          }
      } catch (\PDOException $mig_e) {
          
      }

      
      try {
          $stmt_col_sets = $pdo->query("SHOW COLUMNS FROM profil LIKE 'theme_color'");
          if (!$stmt_col_sets->fetch()) {
              $pdo->exec("
                  ALTER TABLE profil 
                  ADD COLUMN theme_color VARCHAR(10) DEFAULT '#0d9488',
                  ADD COLUMN theme_color_dark VARCHAR(10) DEFAULT '#0f766e',
                  ADD COLUMN theme_color_deep VARCHAR(10) DEFAULT '#115e59',
                  ADD COLUMN meta_description TEXT DEFAULT NULL,
                  ADD COLUMN meta_keywords VARCHAR(255) DEFAULT NULL,
                  ADD COLUMN logo VARCHAR(255) DEFAULT NULL,
                  ADD COLUMN favicon VARCHAR(255) DEFAULT NULL,
                  ADD COLUMN maintenance_mode TINYINT DEFAULT 0
              ");
              
              $pdo->exec("
                  UPDATE profil SET 
                      meta_description = 'Selamat datang di MI Sirojul Huda. Madrasah unggul dengan nilai Islami, pendidikan berprestasi, dan bimbingan karakter.',
                      meta_keywords = 'mi sirojul huda, madrasah bogor, sekolah islam tenjolaya, madrasah ibtidaiyah'
                  WHERE id = 1
              ");
          }
      } catch (\PDOException $mig_e) {
          
      }
} catch (\PDOException $e) {
     $db_is_mocked = true;
     $GLOBALS['db_is_mocked'] = true;
     
     if (!class_exists('MockPDOStatement')) {
         class MockPDOStatement {
             private $sql;
             private $params = [];
             private $bindings = [];
             private $index = 0;

             public function __construct($sql) {
                 $this->sql = $sql;
             }

             public function execute($params = []) {
                 if (is_array($params)) {
                     foreach ($params as $k => $v) {
                         $key = ($k[0] === ':') ? $k : ':' . $k;
                         $this->params[$key] = $v;
                     }
                 }

                 $sql_clean = strtoupper(preg_replace('/\s+/', ' ', trim($this->sql)));

                 if (session_status() == PHP_SESSION_NONE) {
                     @session_start();
                 }

                 
                 if (strpos($sql_clean, 'INSERT INTO KONTAK') !== false) {
                     $nama = $this->params[':nama'] ?? '';
                     $email = $this->params[':email'] ?? '';
                     $telepon = $this->params[':telepon'] ?? '';
                     $subjek = $this->params[':subjek'] ?? '';
                     $pesan = $this->params[':pesan'] ?? '';
                     $_SESSION['mock_db']['kontak'][] = [
                         'id' => count($_SESSION['mock_db']['kontak'] ?? []) + 1,
                         'nama' => $nama,
                         'email' => $email,
                         'telepon' => $telepon,
                         'subjek' => $subjek,
                         'pesan' => $pesan,
                         'tanggal_kirim' => date('Y-m-d H:i:s'),
                         'status' => 'Belum Dibaca'
                     ];
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'INSERT INTO VISITOR_LOGS') !== false) {
                     $ip = $this->params[':ip_address'] ?? 'Unknown';
                     $_SESSION['mock_db']['visitor_logs'][] = [
                         'ip_address' => $ip,
                         'tanggal' => date('Y-m-d H:i:s')
                     ];
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'INSERT INTO INFORMASI') !== false) {
                     $judul = $this->params[':judul'] ?? '';
                     $kategori = $this->params[':kategori'] ?? '';
                     $konten = $this->params[':konten'] ?? '';
                     $gambar = $this->params[':gambar'] ?? '';
                     $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul), '-'));
                     $_SESSION['mock_db']['informasi'][] = [
                         'id' => count($_SESSION['mock_db']['informasi'] ?? []) + 1,
                         'slug' => $slug,
                         'judul' => $judul,
                         'kategori' => $kategori,
                         'tanggal_posting' => date('Y-m-d H:i:s'),
                         'gambar' => $gambar,
                         'konten' => $konten
                     ];
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'UPDATE INFORMASI') !== false) {
                     $id = $this->params[':id'] ?? 0;
                     if ($id > 0 && isset($_SESSION['mock_db']['informasi'])) {
                         foreach ($_SESSION['mock_db']['informasi'] as &$item) {
                             if ($item['id'] == $id) {
                                 if (isset($this->params[':judul'])) $item['judul'] = $this->params[':judul'];
                                 if (isset($this->params[':kategori'])) $item['kategori'] = $this->params[':kategori'];
                                 if (isset($this->params[':konten'])) $item['konten'] = $this->params[':konten'];
                                 if (isset($this->params[':gambar']) && !empty($this->params[':gambar'])) $item['gambar'] = $this->params[':gambar'];
                                 if (isset($this->params[':judul'])) {
                                     $item['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $this->params[':judul']), '-'));
                                 }
                             }
                         }
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'DELETE FROM INFORMASI') !== false) {
                     $id = $this->params[':id'] ?? 0;
                     if ($id > 0 && isset($_SESSION['mock_db']['informasi'])) {
                         $_SESSION['mock_db']['informasi'] = array_filter($_SESSION['mock_db']['informasi'], function($item) use ($id) {
                             return $item['id'] != $id;
                         });
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'INSERT INTO GALERI') !== false) {
                     $judul = $this->params[':judul'] ?? '';
                     $nama_file = $this->params[':nama_file'] ?? '';
                     $_SESSION['mock_db']['galeri'][] = [
                         'id' => count($_SESSION['mock_db']['galeri'] ?? []) + 1,
                         'judul' => $judul,
                         'tanggal_upload' => date('Y-m-d'),
                         'nama_file' => $nama_file
                     ];
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'DELETE FROM GALERI') !== false) {
                     $id = $this->params[':id'] ?? 0;
                     if ($id > 0 && isset($_SESSION['mock_db']['galeri'])) {
                         $_SESSION['mock_db']['galeri'] = array_filter($_SESSION['mock_db']['galeri'], function($item) use ($id) {
                             return $item['id'] != $id;
                         });
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'UPDATE PROFIL') !== false) {
                     if (isset($_SESSION['mock_db']['profil'])) {
                         $p = &$_SESSION['mock_db']['profil'];
                         if (isset($this->params[':nama_sekolah'])) $p['nama_sekolah'] = $this->params[':nama_sekolah'];
                         if (isset($this->params[':sejarah'])) $p['sejarah'] = $this->params[':sejarah'];
                         if (isset($this->params[':visi'])) $p['visi'] = $this->params[':visi'];
                         if (isset($this->params[':misi'])) $p['misi'] = $this->params[':misi'];
                         if (isset($this->params[':sambutan_kepala'])) $p['sambutan_kepala'] = $this->params[':sambutan_kepala'];
                         if (isset($this->params[':foto_kepala']) && !empty($this->params[':foto_kepala'])) $p['foto_kepala'] = $this->params[':foto_kepala'];
                         if (isset($this->params[':alamat'])) $p['alamat'] = $this->params[':alamat'];
                         if (isset($this->params[':email'])) $p['email'] = $this->params[':email'];
                         if (isset($this->params[':telepon'])) $p['telepon'] = $this->params[':telepon'];
                         if (isset($this->params[':whatsapp'])) $p['whatsapp'] = $this->params[':whatsapp'];
                         if (isset($this->params[':facebook'])) $p['facebook'] = $this->params[':facebook'];
                         if (isset($this->params[':instagram'])) $p['instagram'] = $this->params[':instagram'];
                         if (isset($this->params[':youtube'])) $p['youtube'] = $this->params[':youtube'];
                         if (isset($this->params[':theme_color'])) $p['theme_color'] = $this->params[':theme_color'];
                         if (isset($this->params[':theme_color_dark'])) $p['theme_color_dark'] = $this->params[':theme_color_dark'];
                         if (isset($this->params[':theme_color_deep'])) $p['theme_color_deep'] = $this->params[':theme_color_deep'];
                         if (isset($this->params[':meta_description'])) $p['meta_description'] = $this->params[':meta_description'];
                         if (isset($this->params[':meta_keywords'])) $p['meta_keywords'] = $this->params[':meta_keywords'];
                         if (isset($this->params[':logo'])) $p['logo'] = $this->params[':logo'];
                         if (isset($this->params[':favicon'])) $p['favicon'] = $this->params[':favicon'];
                         if (isset($this->params[':maintenance_mode'])) $p['maintenance_mode'] = $this->params[':maintenance_mode'];
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'UPDATE KONTAK') !== false) {
                     $id = $this->params[':id'] ?? 0;
                     if ($id > 0 && isset($_SESSION['mock_db']['kontak'])) {
                         foreach ($_SESSION['mock_db']['kontak'] as &$item) {
                             if ($item['id'] == $id) {
                                 if (isset($this->params[':status'])) $item['status'] = $this->params[':status'];
                                 if (isset($this->params[':balasan'])) $item['balasan'] = $this->params[':balasan'];
                                 if (isset($this->params[':tanggal_balas'])) $item['tanggal_balas'] = $this->params[':tanggal_balas'];
                             }
                         }
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'UPDATE STATISTIK') !== false) {
                     if (isset($_SESSION['mock_db']['statistik'])) {
                         $s = &$_SESSION['mock_db']['statistik'];
                         if (isset($this->params[':siswa_aktif'])) $s['siswa_aktif'] = $this->params[':siswa_aktif'];
                         if (isset($this->params[':tenaga_pengajar'])) $s['tenaga_pengajar'] = $this->params[':tenaga_pengajar'];
                         if (isset($this->params[':prestasi_diraih'])) $s['prestasi_diraih'] = $this->params[':prestasi_diraih'];
                         if (isset($this->params[':tahun_berdiri'])) $s['tahun_berdiri'] = $this->params[':tahun_berdiri'];
                     }
                     return true;
                 }

                 
                 if (strpos($sql_clean, 'UPDATE USERS') !== false) {
                     $id = $this->params[':id'] ?? 0;
                     if (isset($_SESSION['mock_db']['users'])) {
                         foreach ($_SESSION['mock_db']['users'] as &$user) {
                             if ($user['id'] == $id || $id === 0) {
                                 if (isset($this->params[':hash'])) $user['password'] = $this->params[':hash'];
                                 if (isset($this->params[':password'])) $user['password'] = $this->params[':password'];
                                 if (isset($this->params[':recovery_pin'])) $user['recovery_pin'] = $this->params[':recovery_pin'];
                             }
                         }
                     }
                     return true;
                 }

                 return true;
             }

             public function bindValue($param, $value, $type = null) {
                 $key = ($param[0] === ':') ? $param : ':' . $param;
                 $this->bindings[$key] = $value;
                 return true;
             }

             public function fetch() {
                 $results = $this->getResults();
                 if ($this->index < count($results)) {
                     return $results[$this->index++];
                 }
                 return false;
             }

             public function fetchAll() {
                 return $this->getResults();
             }

             public function fetchColumn() {
                 $results = $this->getResults();
                 if (count($results) > 0) {
                     $first_row = $results[0];
                     return reset($first_row);
                 }
                 return 0;
             }

             private function getResults() {
                 $profil_data = [
                     'id' => 1,
                     'nama_sekolah' => 'MI Sirojul Huda',
                     'sejarah' => "MI Sirojul Huda didirikan pada tahun 1985 oleh para tokoh agama dan masyarakat setempat yang peduli akan pentingnya pendidikan dasar berbasis agama bagi anak-anak di wilayah Situdaun, Tenjolaya. Berawal dari bangunan sederhana dengan sarana seadanya, kini madrasah kami telah berkembang menjadi lembaga pendidikan terakreditasi yang dipercaya masyarakat.\r\nDengan memadukan kurikulum nasional dan muatan keagamaan yang kuat, kami berkomitmen mencetak generasi unggul yang cerdas secara intelektual, kokoh dalam beriman, dan berakhlak mulia.",
                     'visi' => 'Terwujudnya generasi Islam yang berakhlak mulia, cerdas, berprestasi, dan berwawasan lingkungan.',
                     'misi' => "1. Menyelenggarakan pendidikan dasar Islam yang seimbang antara IPTEK dan IMTAQ.\r\n2. Membina akhlak karimah melalui pembiasaan ibadah harian.\r\n3. Mengembangkan minat, bakat, dan potensi akademis maupun non-akademis peserta didik.\r\n4. Mewujudkan lingkungan sekolah yang bersih, sehat, rindang, dan bernuansa islami.",
                     'foto_kepala' => '',
                     'sambutan_kepala' => 'Pendidikan adalah pondasi masa depan. Di MI Sirojul Huda, kami mendampingi putra-putri Anda untuk tumbuh menjadi pribadi yang berilmu, bertakwa, dan berkarakter mulia.',
                     'alamat' => 'Kp. Pasir Ipis Rt/Rw 017/004 Des. SituDaun Kec. Tenjolaya Kab. Bogor',
                     'email' => 'info@misirojulhuda.sch.id',
                     'telepon' => '0251-8245678',
                     'whatsapp' => '628123456789',
                     'facebook' => '#',
                     'instagram' => '#',
                     'youtube' => '#',
                     'theme_color' => '#0d9488',
                     'theme_color_dark' => '#0f766e',
                     'theme_color_deep' => '#115e59',
                     'meta_description' => 'Selamat datang di MI Sirojul Huda. Madrasah unggul dengan nilai Islami, pendidikan berprestasi, dan bimbingan karakter.',
                     'meta_keywords' => 'mi sirojul huda, madrasah bogor, sekolah islam tenjolaya, madrasah ibtidaiyah',
                     'logo' => '',
                     'favicon' => '',
                     'maintenance_mode' => 0
                 ];

                 $statistik_data = [
                     'siswa_aktif' => 350,
                     'tenaga_pengajar' => 24,
                     'prestasi_diraih' => 42,
                     'tahun_berdiri' => 38
                 ];

                 $informasi_list = [
                     [
                         'id' => 1,
                         'slug' => 'pembukaan-ppdb-2026-2027',
                         'judul' => 'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 Telah Dibuka',
                         'kategori' => 'Pengumuman',
                         'tanggal_posting' => '2026-06-10 08:00:00',
                         'gambar' => 'ppdb.jpg',
                         'konten' => "MI Sirojul Huda secara resmi membuka pendaftaran Penerimaan Peserta Didik Baru (PPDB) untuk Tahun Ajaran 2026/2027 mulai tanggal 1 Juni 2026.\n\nPendaftaran dapat dilakukan secara langsung di sekretariat panitia PPDB MI Sirojul Huda setiap hari kerja pukul 08.00 - 12.00 WIB, atau secara online melalui website resmi kami.\n\nPersyaratan administrasi meliputi fotokopi Akta Kelahiran, Kartu Keluarga, dan pas foto 3x4. Segera daftarkan putra-putri Anda karena kuota kelas terbatas."
                     ],
                     [
                         'id' => 2,
                         'slug' => 'juara-1-kegiatan-pramuka',
                         'judul' => 'Prestasi Gemilang: Pramuka MI Sirojul Huda Juara 1 Jambore Kecamatan',
                         'kategori' => 'Kegiatan',
                         'tanggal_posting' => '2026-05-25 14:30:00',
                         'gambar' => 'pramuka.jpg',
                         'konten' => "Tim Pramuka Penggalang MI Sirojul Huda berhasil meraih predikat Juara Umum dalam Jambore Ranting yang diselenggarakan di Buper Tenjolaya pekan lalu.\n\nDalam kompetisi tersebut, kontingen madrasah kita berhasil membawa pulang piala Juara 1 Lomba Ketangkasan Baris Berbaris (LKBB), Juara 1 Pionering, dan Juara 2 Sandi & Morse.\n\nKepala Madrasah menyampaikan rasa bangga dan apresiasi yang luar biasa atas kerja keras pembina serta ketekunan seluruh siswa yang terlibat."
                     ],
                     [
                         'id' => 3,
                         'slug' => 'kegiatan-pesantren-kilat-ramadhan',
                         'judul' => 'Pesantren Kilat Ramadhan: Memperdalam Ilmu Agama dan Karakter Mulia',
                         'kategori' => 'Kegiatan',
                         'tanggal_posting' => '2026-04-15 09:00:00',
                         'gambar' => 'sanlat.jpg',
                         'konten' => "Guna mengisi bulan suci dengan kegiatan produktif, MI Sirojul Huda menyelenggarakan Pesantren Kilat (Sanlat) bertema 'Membentuk Generasi Qur'ani'.\n\nKegiatan ini diikuti oleh seluruh siswa kelas 1 hingga kelas 6 dengan materi meliputi kajian fikih ibadah harian, hafalan surah-surah pendek, kisah keteladanan Nabi, serta bimbingan akhlak harian.\n\nDiharapkan melalui pesantren kilat ini, para siswa dapat lebih mandiri, berbakti kepada orang tua, dan rajin beribadah."
                     ],
                     [
                         'id' => 4,
                         'slug' => 'persiapan-ujian-akhir-madrasah',
                         'judul' => 'Doa Bersama dan Istighosah Menjelang Asesmen Madrasah Kelas 6',
                         'kategori' => 'Pengumuman',
                         'tanggal_posting' => '2026-04-10 10:00:00',
                         'gambar' => 'istighosah.jpg',
                         'konten' => "Seluruh siswa kelas 6 beserta orang tua mengikuti kegiatan istighosah dan doa bersama di mushola sekolah dalam rangka persiapan mental menghadapi Asesmen Madrasah.\n\nSelain ikhtiar belajar intensif di kelas, kegiatan spiritual ini penting untuk melatih ketenangan hati dan kepasrahan kepada Allah SWT.\n\nMari kita doakan bersama agar seluruh peserta didik kelas 6 diberikan kemudahan dan kelulusan dengan nilai yang memuaskan."
                     ],
                     [
                         'id' => 5,
                         'slug' => 'kunjungan-edukatif-museum',
                         'judul' => 'Kunjungan Edukatif ke Museum Nasional dan Planetarium',
                         'kategori' => 'Kegiatan',
                         'tanggal_posting' => '2026-03-20 07:30:00',
                         'gambar' => 'museum.jpg',
                         'konten' => "Siswa-siswi kelas 4 dan 5 MI Sirojul Huda melakukan kunjungan edukatif (study tour) ke Museum Nasional dan Planetarium di Jakarta.\n\nKegiatan luar kelas ini bertujuan untuk memperluas wawasan siswa tentang sejarah perjuangan bangsa, kebudayaan nusantara, serta sains astronomi secara interaktif.\n\nSelama kunjungan, siswa tampak sangat antusias mengamati benda bersejarah dan pertunjukan simulator langit."
                     ],
                     [
                         'id' => 6,
                         'slug' => 'pembagian-raport-semester-1',
                         'judul' => 'Pembagian Raport Semester Ganjil dan Gelar Karya Proyek P5',
                         'kategori' => 'Berita',
                         'tanggal_posting' => '2025-12-20 09:00:00',
                         'gambar' => 'raport.jpg',
                         'konten' => "Kegiatan pembagian raport semester ganjil tahun ajaran ini dimeriahkan dengan pameran Gelar Karya P5RA (Proyek Penguatan Profil Pelajar Pancasila Rahmatan Lil Alamin).\n\nKarya kerajinan daur ulang sampah plastik, makanan tradisional olahan pisang, dan pentas seni rebana ditampilkan langsung oleh para siswa.\n\nOrang tua murid menyambut hangat dan mengapresiasi kreativitas anak-anak mereka."
                     ]
                 ];

                 $galeri_list = [
                     [
                         'id' => 1,
                         'judul' => 'Kegiatan Belajar di Kelas',
                         'tanggal_upload' => '2026-06-08',
                         'nama_file' => 'kelas.jpg'
                     ],
                     [
                         'id' => 2,
                         'judul' => 'Upacara Bendera Hari Senin',
                         'tanggal_upload' => '2026-06-01',
                         'nama_file' => 'upacara.jpg'
                     ],
                     [
                         'id' => 3,
                         'judul' => 'Ekstrakurikuler Rebana',
                         'tanggal_upload' => '2026-05-28',
                         'nama_file' => 'rebana.jpg'
                     ],
                     [
                         'id' => 4,
                         'judul' => 'Peringatan Hari Besar Islam',
                         'tanggal_upload' => '2026-05-15',
                         'nama_file' => 'phbi.jpg'
                     ],
                     [
                         'id' => 5,
                         'judul' => 'Pembiasaan Shalat Dhuha Bersama',
                         'tanggal_upload' => '2026-05-10',
                         'nama_file' => 'dhuha.jpg'
                     ],
                     [
                         'id' => 6,
                         'judul' => 'Penghargaan Siswa Berprestasi',
                         'tanggal_upload' => '2026-05-05',
                         'nama_file' => 'prestasi.jpg'
                     ]
                 ];

                 $users_list = [
                     [
                         'id' => 1,
                         'username' => 'admin',
                         'password' => password_hash('password123', PASSWORD_DEFAULT),
                         'nama_lengkap' => 'Administrator Sirojul Huda',
                         'recovery_pin' => '123456'
                     ]
                 ];

                 $kontak_list = [
                     [
                         'id' => 1,
                         'nama' => 'Ahmad Fauzi',
                         'email' => 'ahmad@example.com',
                         'telepon' => '081234567890',
                         'subjek' => 'Tanya Jadwal Pendaftaran PPDB',
                         'pesan' => 'Saya mau tanya kapan pendaftaran PPDB offline ditutup? Dan apakah ada tes tertulisnya?',
                         'tanggal_kirim' => '2026-06-12 10:15:00',
                         'status' => 'Belum Dibaca'
                     ],
                     [
                         'id' => 2,
                         'nama' => 'Siti Aminah',
                         'email' => 'siti@example.com',
                         'telepon' => '085712345678',
                         'subjek' => 'Biaya Masuk Madrasah',
                         'pesan' => 'Mohon info rincian biaya pendaftaran dan seragam untuk murid baru kelas 1.',
                         'tanggal_kirim' => '2026-06-11 15:40:00',
                         'status' => 'Belum Dibaca'
                     ],
                     [
                         'id' => 3,
                         'nama' => 'Budi Santoso',
                         'email' => 'budi@example.com',
                         'telepon' => '089912345678',
                         'subjek' => 'Ekstrakurikuler Panahan',
                         'pesan' => 'Apakah di madrasah ini ada ekstrakurikuler panahan atau berkuda?',
                         'tanggal_kirim' => '2026-06-10 09:20:00',
                         'status' => 'Dibaca'
                     ]
                 ];

                 if (session_status() == PHP_SESSION_NONE) {
                     @session_start();
                 }

                 if (!isset($_SESSION['mock_db'])) {
                     $_SESSION['mock_db'] = [
                         'profil' => $profil_data,
                         'statistik' => $statistik_data,
                         'informasi' => $informasi_list,
                         'galeri' => $galeri_list,
                         'users' => $users_list,
                         'kontak' => $kontak_list,
                         'visitor_logs' => []
                     ];
                 }

                 $db_mock = &$_SESSION['mock_db'];

                 $sql_clean = strtoupper(preg_replace('/\s+/', ' ', trim($this->sql)));

                 if (strpos($sql_clean, 'FROM PROFIL') !== false) {
                     if (strpos($sql_clean, 'SELECT NAMA_SEKOLAH') !== false) {
                         return [[ 'nama_sekolah' => $db_mock['profil']['nama_sekolah'] ]];
                     }
                     if (strpos($sql_clean, 'SELECT ALAMAT, TELEPON, EMAIL') !== false) {
                         return [[
                             'nama_sekolah' => $db_mock['profil']['nama_sekolah'],
                             'alamat' => $db_mock['profil']['alamat'],
                             'telepon' => $db_mock['profil']['telepon'],
                             'email' => $db_mock['profil']['email']
                         ]];
                     }
                     return [ $db_mock['profil'] ];
                 }

                 if (strpos($sql_clean, 'FROM STATISTIK') !== false) {
                     return [ $db_mock['statistik'] ];
                 }

                 if (strpos($sql_clean, 'SHOW COLUMNS FROM USERS') !== false) {
                     return [[ 'Field' => 'recovery_pin' ]];
                 }

                 if (strpos($sql_clean, 'FROM GALERI') !== false) {
                     if (strpos($sql_clean, 'COUNT(*)') !== false) {
                         return [[ 'COUNT(*)' => count($db_mock['galeri']) ]];
                     }
                     $limit = $this->params[':limit'] ?? $this->bindings[':limit'] ?? 12;
                     $offset = $this->params[':offset'] ?? $this->bindings[':offset'] ?? 0;
                     return array_slice($db_mock['galeri'], (int)$offset, (int)$limit);
                 }

                 if (strpos($sql_clean, 'FROM INFORMASI') !== false) {
                     if (strpos($sql_clean, 'SLUG = :SLUG') !== false || strpos($sql_clean, 'SLUG =') !== false) {
                         $slug = $this->params[':slug'] ?? $this->bindings[':slug'] ?? $this->params['slug'] ?? '';
                         if ($slug !== '') {
                             foreach ($db_mock['informasi'] as $item) {
                                 if ($item['slug'] === $slug) {
                                     return [ $item ];
                                 }
                             }
                         }
                         return [];
                     }

                     if (strpos($sql_clean, 'ID != :ID') !== false) {
                         $id = $this->params[':id'] ?? $this->bindings[':id'] ?? $this->params['id'] ?? 0;
                         $filtered_recent = [];
                         foreach ($db_mock['informasi'] as $item) {
                             if ($item['id'] != $id) {
                                 $filtered_recent[] = $item;
                             }
                         }
                         usort($filtered_recent, function($a, $b) {
                             return strcmp($b['tanggal_posting'], $a['tanggal_posting']);
                         });
                         return array_slice($filtered_recent, 0, 4);
                     }

                     $filtered = $db_mock['informasi'];

                     $cat = $this->params[':kategori'] ?? $this->bindings[':kategori'] ?? $this->params['kategori'] ?? '';
                     if ($cat !== '') {
                         $filtered = array_filter($filtered, function($item) use ($cat) {
                             return strcasecmp($item['kategori'], $cat) === 0;
                         });
                     }

                     $search = $this->params[':search'] ?? $this->bindings[':search'] ?? $this->params['search'] ?? $this->params[':search_judul'] ?? $this->bindings[':search_judul'] ?? '';
                     if ($search !== '') {
                         $search = trim($search, '%');
                         if ($search !== '') {
                             $filtered = array_filter($filtered, function($item) use ($search) {
                                 return (strpos(strtolower($item['judul']), strtolower($search)) !== false) 
                                     || (strpos(strtolower($item['konten']), strtolower($search)) !== false);
                             });
                         }
                     }

                     if (strpos($sql_clean, 'COUNT(*)') !== false) {
                         return [[ 'COUNT(*)' => count($filtered) ]];
                     }

                     usort($filtered, function($a, $b) {
                         return strcmp($b['tanggal_posting'], $a['tanggal_posting']);
                     });

                     $limit = $this->params[':limit'] ?? $this->bindings[':limit'] ?? 6;
                     $offset = $this->params[':offset'] ?? $this->bindings[':offset'] ?? 0;
                     return array_slice($filtered, (int)$offset, (int)$limit);
                 }

                 if (strpos($sql_clean, 'FROM USERS') !== false) {
                     if (strpos($sql_clean, 'COUNT(*)') !== false) {
                         return [[ 'COUNT(*)' => count($db_mock['users']) ]];
                     }
                     $username = $this->params[':username'] ?? $this->bindings[':username'] ?? $this->params['username'] ?? '';
                     if ($username !== '') {
                         foreach ($db_mock['users'] as $user) {
                             if ($user['username'] === $username) {
                                 return [ $user ];
                             }
                         }
                     }
                     return $db_mock['users'];
                 }

                 if (strpos($sql_clean, 'FROM KONTAK') !== false) {
                     $unread_count = 0;
                     foreach ($db_mock['kontak'] as $k) {
                         if ($k['status'] === 'Belum Dibaca') $unread_count++;
                     }
                     if (strpos($sql_clean, 'COUNT(*)') !== false) {
                         return [[ 'COUNT(*)' => $unread_count ]];
                     }
                     return $db_mock['kontak'];
                 }

                 if (strpos($sql_clean, 'FROM VISITOR_LOGS') !== false) {
                     if (strpos($sql_clean, 'COUNT(DISTINCT IP_ADDRESS)') !== false) {
                         return [[ 'COUNT(DISTINCT ip_address)' => 78 + count($db_mock['visitor_logs']) ]];
                     }
                     return [];
                 }

                 return [];
             }
         }
     }

     if (!class_exists('MockPDO')) {
         class MockPDO {
             private $errorMsg;
             public function __construct($errorMsg) {
                 $this->errorMsg = $errorMsg;
             }
             public function query($sql) {
                 return new MockPDOStatement($sql);
             }
             public function prepare($sql) {
                 return new MockPDOStatement($sql);
             }
             public function exec($sql) {
                 return true;
             }
             public function lastInsertId() {
                 return 1;
             }
         }
     }

     $pdo = new MockPDO($e->getMessage());
}
?>
