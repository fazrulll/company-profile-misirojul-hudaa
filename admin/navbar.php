<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$active_sub = basename($_SERVER['PHP_SELF']);


$unread_count = 0;
try {
    $unread_count = (int)$pdo->query("SELECT COUNT(*) FROM kontak WHERE status = 'Belum Dibaca'")->fetchColumn();
} catch (PDOException $e) {
    
}

$page_titles = [
    'index.php'          => 'Dashboard Overview',
    'profil.php'         => 'Pengaturan Profil Madrasah',
    'settings.php'       => 'Pengaturan Website',
    'informasi.php'      => 'Kelola Informasi & Kegiatan',
    'galeri.php'         => 'Kelola Galeri Foto',
    'kontak.php'         => 'Pesan & Hubungi Kami',
    'statistik.php'      => 'Kelola Statistik Counter',
    'visitor_stats.php'  => 'Statistik Pengunjung Website',
    'ganti_password.php' => 'Ganti Password Administrator',
];
$page_title = $page_titles[$active_sub] ?? 'Dashboard Admin';


try {
    $stmt_nav = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil_nav = $stmt_nav->fetch();
    $nama_sekolah_nav = $profil_nav ? $profil_nav['nama_sekolah'] : 'MI Sirojul Huda';
} catch (PDOException $e) {
    $profil_nav = null;
    $nama_sekolah_nav = 'MI Sirojul Huda';
}

$logo_path_nav = "../img/logo.png";
if ($profil_nav && !empty($profil_nav['logo']) && file_exists("../uploads/" . $profil_nav['logo'])) {
    $logo_path_nav = "../uploads/" . $profil_nav['logo'];
}

$theme_color = $profil_nav['theme_color'] ?? '#0d9488';
$theme_color_dark = $profil_nav['theme_color_dark'] ?? '#0f766e';
$theme_color_deep = $profil_nav['theme_color_deep'] ?? '#115e59';

function hexToRgb($hex) {
    $hex = str_replace("#", "", $hex);
    if(strlen($hex) == 3) {
        $r = hexdec(substr($hex,0,1).substr($hex,0,1));
        $g = hexdec(substr($hex,1,1).substr($hex,1,1));
        $b = hexdec(substr($hex,2,1).substr($hex,2,1));
    } else {
        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));
    }
    return "$r, $g, $b";
}
?>

<style>
    :root {
        --primary-color: <?= $theme_color ?> !important;
        --primary-dark: <?= $theme_color_dark ?> !important;
        --primary-deep: <?= $theme_color_deep ?> !important;
        --primary-light: <?= $theme_color ?> !important;
        --bg-tint: rgba(<?= hexToRgb($theme_color) ?>, 0.06) !important;
    }
</style>



<aside class="admin-sidebar">
    <div class="sidebar-header">
        <img src="<?= $logo_path_nav ?>" alt="Logo" style="height: 38px; width: auto; object-fit: contain; border-radius: 6px; background: white; padding: 3px; border: 1px solid rgba(0,0,0,0.05); flex-shrink: 0;">
        <div>
            <h3>Admin Panel</h3>
            <span><?= htmlspecialchars($nama_sekolah_nav) ?></span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-item <?= ($active_sub == 'index.php') ? 'active' : '' ?>">
            <a href="index.php" class="menu-link">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'informasi.php') ? 'active' : '' ?>">
            <a href="informasi.php" class="menu-link">
                <i class="fa-solid fa-newspaper"></i>
                <span>Kelola Berita</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'galeri.php') ? 'active' : '' ?>">
            <a href="galeri.php" class="menu-link">
                <i class="fa-solid fa-images"></i>
                <span>Kelola Galeri</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'kontak.php') ? 'active' : '' ?>">
            <a href="kontak.php" class="menu-link" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="fa-solid fa-envelope-open-text"></i>
                    <span>Pesan Masuk</span>
                </div>
                <?php if ($unread_count > 0): ?>
                    <span style="background-color: var(--danger); color: white; font-size: 0.75rem; padding: 2px 8px; border-radius: 10px; font-weight: 700; line-height: 1;">
                        <?= $unread_count ?>
                    </span>
                <?php endif; ?>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'profil.php') ? 'active' : '' ?>">
            <a href="profil.php" class="menu-link">
                <i class="fa-solid fa-school"></i>
                <span>Kelola Profil</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'statistik.php') ? 'active' : '' ?>">
            <a href="statistik.php" class="menu-link">
                <i class="fa-solid fa-chart-line"></i>
                <span>Kelola Statistik</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'visitor_stats.php') ? 'active' : '' ?>">
            <a href="visitor_stats.php" class="menu-link">
                <i class="fa-solid fa-users"></i>
                <span>Statistik Pengunjung</span>
            </a>
        </li>
        <li class="menu-item <?= ($active_sub == 'settings.php') ? 'active' : '' ?>">
            <a href="settings.php" class="menu-link">
                <i class="fa-solid fa-gears"></i>
                <span>Pengaturan Website</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Log Out</span>
        </a>
    </div>
</aside>


<div class="admin-main">

    
    <header class="admin-header">
        <div class="header-title">
            <h2><?= $page_title ?></h2>
        </div>
        <div class="header-user">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['admin_username'], 0, 1)) ?>
            </div>
            <span>Halo, <?= htmlspecialchars($_SESSION['admin_nama']) ?></span>
        </div>
    </header>

    <?php if (isset($GLOBALS['db_is_mocked']) && $GLOBALS['db_is_mocked'] === true): ?>
        <div style="background: linear-gradient(90deg, #d97706, #b45309); color: white; text-align: center; padding: 10px 20px; font-size: 0.88rem; font-weight: 600; margin: 20px 20px 0; border-radius: 8px; display: flex; justify-content: center; align-items: center; gap: 10px; box-shadow: 0 2px 12px rgba(217,119,6,0.15); z-index: 999;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span><strong>Mode Demo (MySQL Offline):</strong> Koneksi database gagal. Perubahan hanya disimpan sementara di session browser dan tidak disimpan secara permanen.</span>
        </div>
    <?php endif; ?>

    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Interseptor aksi hapus secara global
            document.addEventListener('click', function(e) {
                const deleteBtn = e.target.closest('.btn-action-delete');
                if (deleteBtn) {
                    e.preventDefault();
                    const href = deleteBtn.getAttribute('href');
                    // Deteksi pesan konfirmasi kustom jika ada
                    let confirmMsg = deleteBtn.getAttribute('data-confirm-message') || 'Apakah Anda yakin ingin menghapus data ini?';
                    if (deleteBtn.getAttribute('onclick')) {
                        const match = deleteBtn.getAttribute('onclick').match(/confirm\('([^']+)'\)/);
                        if (match && match[1]) {
                            confirmMsg = match[1];
                        }
                    }
                    
                    Swal.fire({
                        title: 'Konfirmasi Tindakan',
                        text: confirmMsg,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'swal2-glass-card'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = href;
                        }
                    });
                }
            });
        });
    </script>
