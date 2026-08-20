-- File SQL untuk menambahkan tabel statistik
-- Jalankan file ini di phpMyAdmin

USE db_madrasah;

-- Buat tabel statistik
CREATE TABLE IF NOT EXISTS statistik (
    id INT PRIMARY KEY,
    siswa_aktif INT NOT NULL DEFAULT 0,
    tenaga_pengajar INT NOT NULL DEFAULT 0,
    prestasi_diraih INT NOT NULL DEFAULT 0,
    tahun_berdiri INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Masukkan data awal
INSERT INTO statistik (id, siswa_aktif, tenaga_pengajar, prestasi_diraih, tahun_berdiri) 
VALUES (1, 350, 24, 40, 38)
ON DUPLICATE KEY UPDATE id=id;

-- Cek hasilnya
SELECT * FROM statistik;
