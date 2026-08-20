<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

try {
    
    
    
    if (isset($GLOBALS['db_is_mocked']) && $GLOBALS['db_is_mocked'] === true) {
        $sql_dump = "-- -----------------------------------------------------\n";
        $sql_dump .= "-- CADANGAN DATABASE (MODE DEMO OFFLINE MOCK)\n";
        $sql_dump .= "-- Tanggal Pembuatan: " . date('d-M-Y H:i:s') . " WIB\n";
        $sql_dump .= "-- -----------------------------------------------------\n\n";
        
        $structures = [
            'users' => "CREATE TABLE `users` (\n  `id` int(11) NOT NULL AUTO_INCREMENT,\n  `username` varchar(50) NOT NULL,\n  `password` varchar(255) NOT NULL,\n  `nama_lengkap` varchar(100) NOT NULL,\n  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),\n  `recovery_pin` varchar(6) DEFAULT '123456',\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `username` (`username`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'profil' => "CREATE TABLE `profil` (\n  `id` int(11) NOT NULL,\n  `nama_sekolah` varchar(100) NOT NULL,\n  `sambutan_kepala` text NOT NULL,\n  `foto_kepala` varchar(255) NOT NULL,\n  `sejarah` text NOT NULL,\n  `visi` text NOT NULL,\n  `misi` text NOT NULL,\n  `alamat` text NOT NULL,\n  `email` varchar(100) NOT NULL,\n  `telepon` varchar(20) NOT NULL,\n  `whatsapp` varchar(20) DEFAULT '628123456789',\n  `facebook` varchar(255) DEFAULT '#',\n  `instagram` varchar(255) DEFAULT '#',\n  `youtube` varchar(255) DEFAULT '#',\n  `theme_color` varchar(10) DEFAULT '#0d9488',\n  `theme_color_dark` varchar(10) DEFAULT '#0f766e',\n  `theme_color_deep` varchar(10) DEFAULT '#115e59',\n  `meta_description` text DEFAULT NULL,\n  `meta_keywords` varchar(255) DEFAULT NULL,\n  `logo` varchar(255) DEFAULT NULL,\n  `favicon` varchar(255) DEFAULT NULL,\n  `maintenance_mode` tinyint(4) DEFAULT 0,\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'informasi' => "CREATE TABLE `informasi` (\n  `id` int(11) NOT NULL AUTO_INCREMENT,\n  `judul` varchar(255) NOT NULL,\n  `slug` varchar(255) NOT NULL,\n  `konten` text NOT NULL,\n  `gambar` varchar(255) NOT NULL,\n  `kategori` enum('Berita','Pengumuman','Kegiatan') NOT NULL,\n  `tanggal_posting` timestamp NOT NULL DEFAULT current_timestamp(),\n  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),\n  PRIMARY KEY (`id`),\n  UNIQUE KEY `slug` (`slug`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'galeri' => "CREATE TABLE `galeri` (\n  `id` int(11) NOT NULL AUTO_INCREMENT,\n  `judul` varchar(100) NOT NULL,\n  `nama_file` varchar(255) NOT NULL,\n  `tanggal_upload` timestamp NOT NULL DEFAULT current_timestamp(),\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'kontak' => "CREATE TABLE `kontak` (\n  `id` int(11) NOT NULL AUTO_INCREMENT,\n  `nama` varchar(100) NOT NULL,\n  `email` varchar(100) DEFAULT NULL,\n  `telepon` varchar(20) DEFAULT NULL,\n  `subjek` varchar(150) NOT NULL,\n  `pesan` text NOT NULL,\n  `status` enum('Belum Dibaca','Dibaca') DEFAULT 'Belum Dibaca',\n  `balasan` text DEFAULT NULL,\n  `tanggal_balas` timestamp NULL DEFAULT NULL,\n  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp(),\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'statistik' => "CREATE TABLE `statistik` (\n  `id` int(11) NOT NULL,\n  `siswa_aktif` int(11) NOT NULL,\n  `tenaga_pengajar` int(11) NOT NULL,\n  `prestasi_diraih` int(11) NOT NULL,\n  `tahun_berdiri` int(11) NOT NULL,\n  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;",
            'visitor_logs' => "CREATE TABLE `visitor_logs` (\n  `id` int(11) NOT NULL AUTO_INCREMENT,\n  `ip_address` varchar(45) NOT NULL,\n  `user_agent` varchar(255) NOT NULL,\n  `page_url` varchar(255) NOT NULL,\n  `referrer` varchar(255) DEFAULT NULL,\n  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),\n  PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;"
        ];

        foreach ($structures as $tbl => $create_sql) {
            $sql_dump .= "\n-- -----------------------------------------------------\n";
            $sql_dump .= "-- Struktur Tabel untuk `$tbl` \n";
            $sql_dump .= "-- -----------------------------------------------------\n";
            $sql_dump .= "DROP TABLE IF EXISTS `$tbl`;\n";
            $sql_dump .= $create_sql . "\n\n";

            $data_source = [];
            if ($tbl === 'profil') {
                $data_source = [ $_SESSION['mock_db']['profil'] ];
            } elseif ($tbl === 'statistik') {
                $data_source = [ $_SESSION['mock_db']['statistik'] ];
            } else {
                $data_source = $_SESSION['mock_db'][$tbl] ?? [];
            }

            if (count($data_source) > 0) {
                
                $col_orders = [
                    'users' => ['id', 'username', 'password', 'nama_lengkap', 'created_at', 'recovery_pin'],
                    'profil' => ['id', 'nama_sekolah', 'sambutan_kepala', 'foto_kepala', 'sejarah', 'visi', 'misi', 'alamat', 'email', 'telepon', 'whatsapp', 'facebook', 'instagram', 'youtube', 'theme_color', 'theme_color_dark', 'theme_color_deep', 'meta_description', 'meta_keywords', 'logo', 'favicon', 'maintenance_mode'],
                    'informasi' => ['id', 'judul', 'slug', 'konten', 'gambar', 'kategori', 'tanggal_posting', 'updated_at'],
                    'galeri' => ['id', 'judul', 'nama_file', 'tanggal_upload'],
                    'kontak' => ['id', 'nama', 'email', 'telepon', 'subjek', 'pesan', 'status', 'balasan', 'tanggal_balas', 'tanggal_kirim'],
                    'statistik' => ['id', 'siswa_aktif', 'tenaga_pengajar', 'prestasi_diraih', 'tahun_berdiri', 'updated_at'],
                    'visitor_logs' => ['id', 'ip_address', 'user_agent', 'page_url', 'referrer', 'created_at']
                ];

                $cols = $col_orders[$tbl] ?? array_keys($data_source[0]);
                $sql_dump .= "-- Data untuk Tabel `$tbl` \n";
                
                $row_idx = 1;
                foreach ($data_source as $row) {
                    
                    if ($tbl === 'visitor_logs') {
                        $row['id'] = $row_idx++;
                        if (!isset($row['ip_address'])) $row['ip_address'] = '127.0.0.1';
                        if (!isset($row['user_agent'])) $row['user_agent'] = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36';
                        if (!isset($row['page_url'])) $row['page_url'] = '/index.php';
                        if (!isset($row['referrer'])) $row['referrer'] = null;
                        if (!isset($row['created_at'])) $row['created_at'] = $row['tanggal'] ?? date('Y-m-d H:i:s');
                    }
                    if ($tbl === 'statistik') {
                        $row['id'] = 1;
                        if (!isset($row['updated_at'])) $row['updated_at'] = date('Y-m-d H:i:s');
                    }
                    
                    $values = [];
                    foreach ($cols as $col) {
                        $val = isset($row[$col]) ? $row[$col] : null;
                        if ($val === null) {
                            $values[] = "NULL";
                        } else {
                            $escaped = str_replace(array("\\", "\x00", "\n", "\r", "'", '"', "\x1a"), array("\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"), $val);
                            $values[] = "'" . $escaped . "'";
                        }
                    }
                    $sql_dump .= "INSERT INTO `$tbl` (" . implode(", ", array_map(function($c){return "`$c`";}, $cols)) . ") VALUES (" . implode(", ", $values) . ");\n";
                }
                $sql_dump .= "\n";
            }
        }

        $filename = "backup_database_madrasah_demo_" . date('Y-m-d') . ".sql";
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        echo $sql_dump;
        exit;
    }

    $tables = ['users', 'profil', 'informasi', 'galeri', 'kontak', 'statistik', 'visitor_logs'];
    
    $sql_dump = "-- -----------------------------------------------------\n";
    $sql_dump .= "-- CADANGAN DATABASE\n";
    $sql_dump .= "-- Tanggal Pembuatan: " . date('d-M-Y H:i:s') . " WIB\n";
    $sql_dump .= "-- -----------------------------------------------------\n\n";

    foreach ($tables as $table) {
        
        $stmt_struct = $pdo->prepare("SHOW CREATE TABLE `$table`");
        $stmt_struct->execute();
        $row_struct = $stmt_struct->fetch(PDO::FETCH_NUM);
        
        if ($row_struct) {
            $sql_dump .= "\n-- -----------------------------------------------------\n";
            $sql_dump .= "-- Struktur Tabel untuk `$table` \n";
            $sql_dump .= "-- -----------------------------------------------------\n";
            $sql_dump .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql_dump .= $row_struct[1] . ";\n\n";
        }

        
        $stmt_data = $pdo->prepare("SELECT * FROM `$table`");
        $stmt_data->execute();
        $rows = $stmt_data->fetchAll(PDO::FETCH_NUM);

        if (count($rows) > 0) {
            $sql_dump .= "-- Data untuk Tabel `$table` \n";
            foreach ($rows as $row) {
                $values = [];
                foreach ($row as $val) {
                    if ($val === null) {
                        $values[] = "NULL";
                    } else {
                        
                        $values[] = $pdo->quote($val);
                    }
                }
                $sql_dump .= "INSERT INTO `$table` VALUES (" . implode(", ", $values) . ");\n";
            }
            $sql_dump .= "\n";
        }
    }

    
    $filename = "backup_database_madrasah_" . date('Y-m-d') . ".sql";
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo $sql_dump;
    exit;

} catch (PDOException $e) {
    echo "Gagal mencadangkan database. Error: " . $e->getMessage();
}
?>
