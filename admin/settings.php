<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';


try {
    $stmt = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil = $stmt->fetch();
} catch (PDOException $e) {
    $profil = null;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_sekolah = isset($_POST['nama_sekolah']) ? trim($_POST['nama_sekolah']) : '';
    $meta_keywords = isset($_POST['meta_keywords']) ? trim($_POST['meta_keywords']) : '';
    $meta_description = isset($_POST['meta_description']) ? trim($_POST['meta_description']) : '';
    $theme_color = isset($_POST['theme_color']) ? trim($_POST['theme_color']) : '#0d9488';
    $theme_color_dark = isset($_POST['theme_color_dark']) ? trim($_POST['theme_color_dark']) : '#0f766e';
    $theme_color_deep = isset($_POST['theme_color_deep']) ? trim($_POST['theme_color_deep']) : '#115e59';
    $maintenance_mode = isset($_POST['maintenance_mode']) ? (int)$_POST['maintenance_mode'] : 0;

    if ($nama_sekolah === '' || $meta_keywords === '' || $meta_description === '') {
        $error = 'Nama sekolah, meta keywords, dan meta description wajib diisi.';
    } else {
        try {
            $logo = $profil['logo'] ?? '';
            $favicon = $profil['favicon'] ?? '';

            
            $upload_dir = '../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            
            if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['logo_file']['name'];
                $file_tmp = $_FILES['logo_file']['tmp_name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png'];

                if (in_array($file_ext, $allowed_exts)) {
                    $new_logo_name = 'logo_' . time() . '.' . $file_ext;
                    if (move_uploaded_file($file_tmp, $upload_dir . $new_logo_name)) {
                        
                        if (!empty($logo) && file_exists($upload_dir . $logo)) {
                            unlink($upload_dir . $logo);
                        }
                        $logo = $new_logo_name;
                    }
                } else {
                    $error = 'Format Logo harus berupa JPG, JPEG, atau PNG.';
                }
            }

            
            if (isset($_FILES['favicon_file']) && $_FILES['favicon_file']['error'] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['favicon_file']['name'];
                $file_tmp = $_FILES['favicon_file']['tmp_name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png', 'ico'];

                if (in_array($file_ext, $allowed_exts)) {
                    $new_fav_name = 'favicon_' . time() . '.' . $file_ext;
                    if (move_uploaded_file($file_tmp, $upload_dir . $new_fav_name)) {
                        
                        if (!empty($favicon) && file_exists($upload_dir . $favicon)) {
                            unlink($upload_dir . $favicon);
                        }
                        $favicon = $new_fav_name;
                    }
                } else {
                    $error = 'Format Favicon harus berupa ICO, PNG, JPG, atau JPEG.';
                }
            }

            if ($error === '') {
                
                $stmt_update = $pdo->prepare("
                    UPDATE profil SET 
                        nama_sekolah = :nama_sekolah,
                        meta_keywords = :meta_keywords,
                        meta_description = :meta_description,
                        theme_color = :theme_color,
                        theme_color_dark = :theme_color_dark,
                        theme_color_deep = :theme_color_deep,
                        logo = :logo,
                        favicon = :favicon,
                        maintenance_mode = :maintenance_mode
                    WHERE id = 1
                ");

                $stmt_update->execute([
                    'nama_sekolah' => $nama_sekolah,
                    'meta_keywords' => $meta_keywords,
                    'meta_description' => $meta_description,
                    'theme_color' => $theme_color,
                    'theme_color_dark' => $theme_color_dark,
                    'theme_color_deep' => $theme_color_deep,
                    'logo' => $logo,
                    'favicon' => $favicon,
                    'maintenance_mode' => $maintenance_mode
                ]);

                $success = 'Pengaturan website berhasil diperbarui!';

                
                $stmt_refresh = $pdo->query("SELECT * FROM profil WHERE id = 1");
                $profil = $stmt_refresh->fetch();
            }
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan pengaturan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Website - Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
    <style>
        .preset-color-container {
            display: flex;
            gap: 15px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .preset-color-card {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            background: var(--white);
            user-select: none;
        }

        .preset-color-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-color: var(--primary-color);
        }

        .preset-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 1px solid rgba(0,0,0,0.1);
        }

        .color-inputs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 15px;
        }

        .color-picker-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .color-picker-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--white);
            border: 1px solid var(--border-color);
            padding: 8px 12px;
            border-radius: 8px;
        }

        .color-picker-wrapper input[type="color"] {
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 4px;
            cursor: pointer;
            background: none;
        }

        .color-picker-wrapper input[type="text"] {
            border: none;
            width: 100%;
            font-size: 0.9rem;
            outline: none;
            background: transparent;
        }
    </style>
</head>
<body>

    <?php include 'navbar.php'; ?>

        <div class="admin-body">
            
            <?php if ($success !== ''): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: <?= json_encode($success) ?>,
                            icon: 'success',
                            confirmButtonColor: '#0d9488'
                        });
                    });
                </script>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Gagal!',
                            text: <?= json_encode($error) ?>,
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    });
                </script>
            <?php endif; ?>

            <form action="settings.php" method="POST" enctype="multipart/form-data">
                
                
                <div class="card-wrapper" style="margin-bottom: 24px;">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-globe"></i> Pengaturan Website & SEO</h3>
                    </div>
                    <div style="padding: 30px;">
                        <div class="admin-form-group">
                            <label for="nama_sekolah">Nama Sekolah / Judul Web</label>
                            <input type="text" id="nama_sekolah" name="nama_sekolah" value="<?= htmlspecialchars($profil['nama_sekolah']) ?>" class="admin-form-control" placeholder="Masukkan nama sekolah..." required>
                        </div>
                        <div class="admin-form-group">
                            <label for="meta_keywords">Kata Kunci SEO (Meta Keywords)</label>
                            <input type="text" id="meta_keywords" name="meta_keywords" value="<?= htmlspecialchars($profil['meta_keywords'] ?? '') ?>" class="admin-form-control" placeholder="Contoh: mi sirojul huda, madrasah bogor, pendaftaran sekolah..." required>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">Pisahkan dengan tanda koma. Digunakan oleh mesin pencari seperti Google untuk mengindeks halaman.</span>
                        </div>
                        <div class="admin-form-group" style="margin-bottom: 0;">
                            <label for="meta_description">Deskripsi SEO (Meta Description)</label>
                            <textarea id="meta_description" name="meta_description" class="admin-form-control" style="min-height: 80px;" placeholder="Tulis deskripsi ringkas tentang sekolah untuk pencarian Google..." required><?= htmlspecialchars($profil['meta_description'] ?? '') ?></textarea>
                            <span style="font-size: 0.8rem; color: var(--text-muted);">Rekomendasi 150-160 karakter agar tampil rapi pada hasil pencarian Google.</span>
                        </div>
                    </div>
                </div>

                
                <div class="card-wrapper" style="margin-bottom: 24px;">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-palette"></i> Identitas Visual & Tema Warna</h3>
                    </div>
                    <div style="padding: 30px;">
                        
                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="logo_file">Logo Madrasah (PNG/JPG, Maks 2MB)</label>
                                <input type="file" id="logo_file" name="logo_file" class="admin-form-control" accept="image/*">
                                <?php 
                                    $logo_img = "../uploads/" . ($profil['logo'] ?? '');
                                    $logo_src = (!empty($profil['logo']) && file_exists($logo_img)) ? $logo_img : "../img/logo.png";
                                ?>
                                <div style="margin-top: 10px; display: flex; align-items: center; gap: 15px;">
                                    <img src="<?= $logo_src ?>" alt="Logo Madrasah" style="height: 60px; object-fit: contain; border: 1px solid var(--border-color); padding: 5px; border-radius: 8px; background: white;">
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Logo aktif saat ini.</span>
                                </div>
                            </div>

                            
                            <div class="admin-form-group">
                                <label for="favicon_file">Favicon Tab Browser (ICO/PNG, Maks 1MB)</label>
                                <input type="file" id="favicon_file" name="favicon_file" class="admin-form-control" accept="image/*">
                                <?php 
                                    $fav_img = "../uploads/" . ($profil['favicon'] ?? '');
                                    $fav_src = (!empty($profil['favicon']) && file_exists($fav_img)) ? $fav_img : "../favicon.png";
                                ?>
                                <div style="margin-top: 10px; display: flex; align-items: center; gap: 15px;">
                                    <img src="<?= $fav_src ?>" alt="Favicon" style="width: 32px; height: 32px; object-fit: contain; border: 1px solid var(--border-color); padding: 3px; border-radius: 4px; background: white;">
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Favicon aktif pada tab browser.</span>
                                </div>
                            </div>
                        </div>

                        
                        <div class="admin-form-group" style="margin-bottom: 0;">
                            <label>Warna Tema Utama Website (Primary Theme Color)</label>
                            <span style="font-size: 0.82rem; color: var(--text-muted); display: block; margin-bottom: 10px;">
                                Pilih dari salah satu palet profesional yang tersedia, atau tentukan sendiri warna kustom Anda untuk mengubah nuansa warna seluruh website secara instan.
                            </span>

                            <div class="preset-color-container">
                                
                                <div class="preset-color-card" onclick="setThemeColors('#0d9488', '#0f766e', '#115e59')">
                                    <div class="preset-dot" style="background-color: #0d9488;"></div>
                                    <span style="font-size: 0.88rem; font-weight: 500;">Hijau Toska (Teal)</span>
                                </div>

                                
                                <div class="preset-color-card" onclick="setThemeColors('#16a34a', '#15803d', '#166534')">
                                    <div class="preset-dot" style="background-color: #16a34a;"></div>
                                    <span style="font-size: 0.88rem; font-weight: 500;">Hijau Islami (Emerald)</span>
                                </div>

                                
                                <div class="preset-color-card" onclick="setThemeColors('#2563eb', '#1d4ed8', '#1e40af')">
                                    <div class="preset-dot" style="background-color: #2563eb;"></div>
                                    <span style="font-size: 0.88rem; font-weight: 500;">Biru Samudra (Blue)</span>
                                </div>

                                
                                <div class="preset-color-card" onclick="setThemeColors('#7c3aed', '#6d28d9', '#5b21b6')">
                                    <div class="preset-dot" style="background-color: #7c3aed;"></div>
                                    <span style="font-size: 0.88rem; font-weight: 500;">Ungu Mewah (Purple)</span>
                                </div>

                                
                                <div class="preset-color-card" onclick="setThemeColors('#d97706', '#b45309', '#92400e')">
                                    <div class="preset-dot" style="background-color: #d97706;"></div>
                                    <span style="font-size: 0.88rem; font-weight: 500;">Emas Hangat (Gold)</span>
                                </div>
                            </div>

                            <div class="color-inputs">
                                <div class="color-picker-group">
                                    <label style="font-size: 0.8rem; color: var(--text-body);">Warna Utama (Primary)</label>
                                    <div class="color-picker-wrapper">
                                        <input type="color" id="primary_picker" value="<?= htmlspecialchars($profil['theme_color'] ?? '#0d9488') ?>" oninput="syncColorValue('primary_picker', 'theme_color')">
                                        <input type="text" id="theme_color" name="theme_color" value="<?= htmlspecialchars($profil['theme_color'] ?? '#0d9488') ?>" oninput="syncPickerValue('theme_color', 'primary_picker')">
                                    </div>
                                </div>

                                <div class="color-picker-group">
                                    <label style="font-size: 0.8rem; color: var(--text-body);">Warna Gelap (Dark)</label>
                                    <div class="color-picker-wrapper">
                                        <input type="color" id="dark_picker" value="<?= htmlspecialchars($profil['theme_color_dark'] ?? '#0f766e') ?>" oninput="syncColorValue('dark_picker', 'theme_color_dark')">
                                        <input type="text" id="theme_color_dark" name="theme_color_dark" value="<?= htmlspecialchars($profil['theme_color_dark'] ?? '#0f766e') ?>" oninput="syncPickerValue('theme_color_dark', 'dark_picker')">
                                    </div>
                                </div>

                                <div class="color-picker-group">
                                    <label style="font-size: 0.8rem; color: var(--text-body);">Warna Pekat (Deep)</label>
                                    <div class="color-picker-wrapper">
                                        <input type="color" id="deep_picker" value="<?= htmlspecialchars($profil['theme_color_deep'] ?? '#115e59') ?>" oninput="syncColorValue('deep_picker', 'theme_color_deep')">
                                        <input type="text" id="theme_color_deep" name="theme_color_deep" value="<?= htmlspecialchars($profil['theme_color_deep'] ?? '#115e59') ?>" oninput="syncPickerValue('theme_color_deep', 'deep_picker')">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                
                <div class="card-wrapper" style="margin-bottom: 30px;">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-power-off"></i> Status & Kontrol Website</h3>
                    </div>
                    <div style="padding: 30px;">
                        <div class="admin-form-group" style="margin-bottom: 0;">
                            <label for="maintenance_mode">Mode Pemeliharaan (Maintenance Mode)</label>
                            <select id="maintenance_mode" name="maintenance_mode" class="admin-form-control">
                                <option value="0" <?= (isset($profil['maintenance_mode']) && $profil['maintenance_mode'] == 0) ? 'selected' : '' ?>>Non-aktif (Website Publik Diakses Normal)</option>
                                <option value="1" <?= (isset($profil['maintenance_mode']) && $profil['maintenance_mode'] == 1) ? 'selected' : '' ?>>Aktif (Tampilkan Layar Maintenance Untuk Publik)</option>
                            </select>
                            <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 8px;">
                                <i class="fa-solid fa-circle-info" style="color: var(--primary-color);"></i> Jika diaktifkan, pengunjung umum akan diarahkan ke halaman pemeliharaan sementara. Namun, Anda sebagai Administrator yang sedang masuk tetap dapat menguji dan mengakses isi website secara penuh.
                            </span>
                        </div>
                    </div>
                </div>

                
                <div style="margin-bottom: 50px; display: flex; gap: 15px;">
                    <button type="submit" class="btn-admin btn-admin-primary" style="padding: 12px 30px; font-size: 0.95rem; box-shadow: 0 4px 14px rgba(13,148,136,0.3);">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Semua Pengaturan
                    </button>
                    <a href="index.php" class="btn-admin btn-admin-danger" style="padding: 12px 30px; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; justify-content: center;">Batal</a>
                </div>

            </form>

        </div>
</div>

<script>
    // Sinkronisasi input teks dengan color picker
    function syncColorValue(pickerId, textId) {
        const picker = document.getElementById(pickerId);
        const text = document.getElementById(textId);
        text.value = picker.value;
    }

    function syncPickerValue(textId, pickerId) {
        const text = document.getElementById(textId);
        const picker = document.getElementById(pickerId);
        // Validasi HEX sederhana sebelum sync
        if (text.value.match(/^#[0-9A-F]{6}$/i)) {
            picker.value = text.value;
        }
    }

    // Set warna tema berdasarkan pilihan preset
    function setThemeColors(primary, dark, deep) {
        document.getElementById('theme_color').value = primary;
        document.getElementById('primary_picker').value = primary;

        document.getElementById('theme_color_dark').value = dark;
        document.getElementById('dark_picker').value = dark;

        document.getElementById('theme_color_deep').value = deep;
        document.getElementById('deep_picker').value = deep;
        
        Swal.fire({
            title: 'Preset Terpilih!',
            text: 'Warna tema telah disesuaikan. Jangan lupa klik tombol "Simpan Semua Pengaturan" untuk menerapkan perubahan.',
            icon: 'info',
            confirmButtonColor: '#0d9488',
            timer: 3000
        });
    }
</script>

</body>
</html>
