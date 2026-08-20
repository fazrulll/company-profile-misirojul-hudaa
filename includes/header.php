<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


try {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $page_url   = $_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'] ?? 'Unknown';
        $referrer   = $_SERVER['HTTP_REFERER'] ?? null;

        $stmt_track = $pdo->prepare("
            INSERT INTO visitor_logs (ip_address, user_agent, page_url, referrer) 
            VALUES (:ip_address, :user_agent, :page_url, :referrer)
        ");
        $stmt_track->execute([
            'ip_address' => $ip_address,
            'user_agent' => $user_agent,
            'page_url'   => $page_url,
            'referrer'   => $referrer
        ]);
    }
} catch (PDOException $e) {
    
}


$current_page = basename($_SERVER['PHP_SELF']);


try {
    $stmt_header = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil_header = $stmt_header->fetch();
    $nama_sekolah_header = $profil_header ? $profil_header['nama_sekolah'] : 'MI Sirojul Huda';
} catch (PDOException $e) {
    $profil_header = null;
    $nama_sekolah_header = 'MI Sirojul Huda';
}

$meta_desc = $profil_header['meta_description'] ?? "Selamat datang di $nama_sekolah_header. Madrasah unggul dengan nilai Islami, pendidikan berprestasi, dan bimbingan karakter.";
$meta_key = $profil_header['meta_keywords'] ?? "mi sirojul huda, madrasah bogor, sekolah islam tenjolaya, madrasah ibtidaiyah";


$logo_path = "img/logo.png";
if (!empty($profil_header['logo']) && file_exists(__DIR__ . "/../uploads/" . $profil_header['logo'])) {
    $logo_path = "uploads/" . $profil_header['logo'];
}


$favicon_path = "favicon.png";
if (!empty($profil_header['favicon']) && file_exists(__DIR__ . "/../uploads/" . $profil_header['favicon'])) {
    $favicon_path = "uploads/" . $profil_header['favicon'];
}


$theme_color = $profil_header['theme_color'] ?? '#0d9488';
$theme_color_dark = $profil_header['theme_color_dark'] ?? '#0f766e';
$theme_color_deep = $profil_header['theme_color_deep'] ?? '#115e59';


if (isset($profil_header['maintenance_mode']) && $profil_header['maintenance_mode'] == 1) {
    
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        include 'maintenance.php';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($meta_desc) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($meta_key) ?>">
    <title><?= htmlspecialchars($nama_sekolah_header) ?> - Unggul, Islami, dan Berkarakter</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="icon" type="image/png" href="<?= $favicon_path ?>">
    
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    
    <style>
        :root {
            --primary-color: <?= $theme_color ?> !important;
            --primary-dark: <?= $theme_color_dark ?> !important;
            --primary-deep: <?= $theme_color_deep ?> !important;
        }
    </style>
</head>
<body>

<?php if (isset($GLOBALS['db_is_mocked']) && $GLOBALS['db_is_mocked'] === true): ?>
    <div style="background: linear-gradient(90deg, #d97706, #b45309); color: white; text-align: center; padding: 8px 15px; font-size: 0.85rem; font-weight: 600; position: sticky; top: 0; z-index: 9999; display: flex; justify-content: center; align-items: center; gap: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <i class="fa-solid fa-database"></i> 
        <span>Mode Demo (MySQL Offline). Menggunakan data simulasi lokal. Hubungkan database untuk mode produksi.</span>
    </div>
<?php endif; ?>

    
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <img src="<?= $logo_path ?>" alt="Logo" class="logo-img">
                <div class="logo-text">
                    <?= htmlspecialchars($nama_sekolah_header) ?>
                    <span>Unggul, Islami & Berkarakter</span>
                </div>
            </a>
            
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">Home</a></li>
                <li><a href="profil.php" class="nav-link <?= ($current_page == 'profil.php') ? 'active' : '' ?>">Profil</a></li>
                <li><a href="informasi.php" class="nav-link <?= ($current_page == 'informasi.php' || $current_page == 'informasi-detail.php') ? 'active' : '' ?>">Informasi</a></li>
                <li><a href="galeri.php" class="nav-link <?= ($current_page == 'galeri.php') ? 'active' : '' ?>">Galeri</a></li>
                <li><a href="kontak.php" class="nav-link <?= ($current_page == 'kontak.php') ? 'active' : '' ?>">Kontak</a></li>
            </ul>

            
            <button class="dark-toggle" id="darkToggle" title="Ganti tema">
                <i class="fa-solid fa-moon" id="darkIcon"></i>
            </button>

            <div class="menu-toggle" id="menuToggle">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </nav>

    <script>
        // Toggle menu untuk tampilan mobile
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');

        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            const icon = menuToggle.querySelector('i');
            if (navMenu.classList.contains('active')) {
                icon.className = 'fa-solid fa-xmark';
            } else {
                icon.className = 'fa-solid fa-bars';
            }
        });

        // Dark Mode Toggle
        const darkToggle = document.getElementById('darkToggle');
        const darkIcon   = document.getElementById('darkIcon');
        const html       = document.documentElement;

        // Cek preferensi tersimpan
        if (localStorage.getItem('theme') === 'dark') {
            html.setAttribute('data-theme', 'dark');
            darkIcon.className = 'fa-solid fa-sun';
        }

        darkToggle.addEventListener('click', () => {
            const isDark = html.getAttribute('data-theme') === 'dark';
            if (isDark) {
                html.removeAttribute('data-theme');
                darkIcon.className = 'fa-solid fa-moon';
                localStorage.setItem('theme', 'light');
            } else {
                html.setAttribute('data-theme', 'dark');
                darkIcon.className = 'fa-solid fa-sun';
                localStorage.setItem('theme', 'dark');
            }
        });
    </script>
