# 🕌 Website Profile MI Sirojul Huda

Website resmi **Madrasah Ibtidaiyah (MI) Sirojul Huda** — Kp. Pasir Ipis, Desa SituDaun, Kecamatan Tenjolaya, Kabupaten Bogor. Dibangun menggunakan PHP Native dengan desain modern, responsif, dan mendukung **Dark Mode**.

---

## ✨ Fitur Utama

### 🌐 Halaman Publik (Frontend)
| Halaman | Deskripsi |
|---|---|
| **Beranda** | Hero section, sambutan kepala madrasah, statistik animasi counter (siswa, guru, prestasi, tahun berdiri), keunggulan madrasah, cuplikan berita & galeri terbaru |
| **Profil** | Sejarah singkat, visi & misi madrasah, serta daftar fasilitas/sarana prasarana |
| **Informasi** | Daftar berita, pengumuman, & kegiatan dengan fitur **pencarian**, **filter kategori** (Berita / Pengumuman / Kegiatan), dan **pagination** |
| **Detail Informasi** | Halaman detail artikel lengkap dengan sidebar (berita terkait, CTA kontak), dan tombol **share ke WhatsApp & Facebook** |
| **Galeri** | Grid foto dokumentasi kegiatan dengan **lightbox** (klik untuk perbesar) dan **pagination** |
| **Kontak** | Formulir kirim pesan (tersimpan ke database), integrasi **Google Maps**, dan tombol **Kirim via WhatsApp** langsung |

### 🔒 Panel Admin (Backend)
| Fitur Admin | Deskripsi |
|---|---|
| **Dashboard** | Ringkasan statistik website |
| **Kelola Informasi** | CRUD berita, pengumuman, dan kegiatan (dengan upload gambar) |
| **Kelola Galeri** | CRUD foto dokumentasi (dengan upload gambar) |
| **Kelola Profil** | Edit identitas sekolah (nama, sejarah, visi misi, alamat, kontak, foto kepala sekolah) |
| **Kelola Statistik** | Edit data counter (siswa aktif, tenaga pengajar, prestasi, tahun berdiri) |
| **Kelola Kontak Masuk** | Baca dan kelola pesan yang masuk dari halaman kontak |
| **Statistik Pengunjung** | Log kunjungan pengunjung website (IP, user agent, halaman, referrer) |
| **Pengaturan Website** | Upload logo & favicon, kustomisasi warna tema, SEO (meta description & keywords), link media sosial, dan toggle **Maintenance Mode** |
| **Ganti Password** | Ubah password akun admin |
| **Backup Database** | Export/backup database langsung dari panel admin |

### 🎨 Fitur Tambahan
- **🌙 Dark Mode** — Toggle tema gelap/terang, preferensi tersimpan di `localStorage`
- **📱 Responsif** — Desain mobile-friendly dengan hamburger menu
- **🖼️ Lightbox** — Klik gambar untuk melihat dalam ukuran penuh
- **⬆️ Scroll to Top** — Tombol kembali ke atas yang muncul saat scroll ke bawah
- **🎨 Tema Dinamis** — Warna utama website bisa diubah dari panel admin
- **🔧 Maintenance Mode** — Aktifkan mode pemeliharaan dari admin, pengunjung akan melihat halaman khusus sementara admin tetap bisa mengakses website
- **💬 Integrasi WhatsApp** — Kirim pesan kontak langsung via WhatsApp
- **🔐 Login dengan Recovery PIN** — Lupa password? Reset menggunakan PIN pemulihan
- **👤 Auto Seeding** — Akun admin default otomatis dibuat saat pertama kali dijalankan
- **🗄️ Auto Migration** — Kolom database baru ditambahkan secara otomatis jika belum ada
- **📊 Visitor Tracking** — Setiap kunjungan halaman publik tercatat otomatis ke database
- **🔄 Dual Database Config** — Deteksi otomatis environment localhost atau hosting online

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| **Frontend** | HTML5, CSS3 (Custom + Dark Mode), JavaScript (Vanilla) |
| **Backend** | PHP 7.4+ (PDO untuk akses database) |
| **Database** | MySQL / MariaDB |
| **Font** | Google Fonts (Inter, Outfit) |
| **Icon** | Font Awesome 6 |
| **Notifikasi** | SweetAlert2 |

---

## 🚀 Cara Instalasi

### Prasyarat
- Web server lokal: **XAMPP**, **MAMP**, atau **WAMP**
- PHP 7.4 atau lebih baru
- MySQL / MariaDB

### Langkah Instalasi

1. **Clone atau ekstrak** folder project ke document root web server:
   ```
   # XAMPP (Windows)
   C:\xampp\htdocs\Mi_Sirojul_Huda

   # XAMPP (Mac)
   /Applications/XAMPP/xamppfiles/htdocs/Mi_Sirojul_Huda
   ```

2. **Buat database** baru di phpMyAdmin (`http://localhost/phpmyadmin`):
   - Nama database: `db_madrasah`
   - Collation: `utf8mb4_general_ci`

3. **Import file SQL**:
   - Pilih database `db_madrasah`
   - Klik tab **Import** → pilih file `db_sirojul_huda.sql` → klik **Go**

4. **Cek konfigurasi database** di `config/database.php` (biasanya tidak perlu diubah untuk XAMPP default):
   ```php
   $host = 'localhost';
   $db   = 'db_madrasah';
   $user = 'root';
   $pass = '';
   ```

5. **Buka di browser**:
   - Website: `http://localhost/Mi_Sirojul_Huda`
   - Admin: `http://localhost/Mi_Sirojul_Huda/login.php`

### Login Admin Default
| Username | Password | Recovery PIN |
|---|---|---|
| `admin` | `password123` | `123456` |

> ⚠️ **Penting:** Segera ubah password dan recovery PIN setelah login pertama kali!

---

## 📁 Struktur Direktori

```
Mi_Sirojul_Huda/
├── admin/                  # Panel admin (dashboard, CRUD konten)
│   ├── index.php           # Dashboard admin
│   ├── informasi.php       # Kelola berita & kegiatan
│   ├── galeri.php           # Kelola galeri foto
│   ├── profil.php           # Kelola profil madrasah
│   ├── statistik.php        # Kelola data statistik
│   ├── kontak.php           # Kelola pesan masuk
│   ├── settings.php         # Pengaturan website (tema, logo, SEO, maintenance)
│   ├── visitor_stats.php    # Log pengunjung
│   ├── ganti_password.php   # Ubah password admin
│   ├── backup_db.php        # Backup database
│   ├── navbar.php           # Sidebar navigasi admin
│   ├── auth_check.php       # Middleware autentikasi
│   └── logout.php           # Logout admin
├── assets/
│   ├── css/                # Stylesheet utama frontend
│   └── js/                 # JavaScript (lightbox, dll)
├── config/
│   └── database.php        # Koneksi database + auto migration
├── css/
│   ├── style.css           # Stylesheet tambahan
│   └── admin.css           # Stylesheet panel admin
├── img/                    # Gambar statis (logo, dll)
├── includes/
│   ├── header.php          # Header, navbar, dark mode, visitor tracking
│   └── footer.php          # Footer, scroll-to-top, lightbox
├── uploads/                # File gambar yang diunggah
│   ├── informasi/          # Gambar berita
│   ├── galeri/             # Foto galeri
│   └── profil/             # Foto kepala sekolah
├── index.php               # Halaman beranda
├── profil.php              # Halaman profil madrasah
├── informasi.php           # Halaman daftar berita
├── informasi-detail.php    # Halaman detail berita
├── galeri.php              # Halaman galeri foto
├── kontak.php              # Halaman kontak
├── login.php               # Halaman login admin
├── maintenance.php         # Halaman maintenance mode
├── db_sirojul_huda.sql     # File dump database
└── favicon.png             # Favicon website
```

---

## 🗃️ Struktur Database

Database terdiri dari **6 tabel**:

| Tabel | Fungsi |
|---|---|
| `profil` | Data identitas madrasah (nama, visi misi, kontak, tema, logo, SEO, maintenance mode) |
| `informasi` | Artikel berita, pengumuman, dan kegiatan |
| `galeri` | Foto-foto dokumentasi |
| `kontak` | Pesan masuk dari pengunjung |
| `statistik` | Data counter (siswa, guru, prestasi, tahun) |
| `users` | Akun admin (username, password hash, recovery PIN) |
| `visitor_logs` | Log kunjungan pengunjung (IP, user agent, halaman, referrer) |

---

## 📝 Catatan Penting

- Pastikan folder `uploads/` beserta subfoldernya memiliki **permission write** agar upload gambar berfungsi dengan baik.
- File `config/database.php` sudah mendukung **deteksi otomatis** antara localhost dan hosting online — cukup isi kredensial hosting di bagian yang sudah disediakan.
- Website sudah mendukung **auto migration** — kolom database baru akan ditambahkan otomatis saat diakses pertama kali setelah update.
