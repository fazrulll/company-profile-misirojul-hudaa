<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_password'])) {
        
        $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
        $new_password     = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

        if ($current_password === '' || $new_password === '' || $confirm_password === '') {
            $error = 'Semua kolom wajib diisi.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Password baru dan konfirmasi password tidak cocok.';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password baru harus minimal 6 karakter.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT password FROM users WHERE id = :id");
                $stmt->execute(['id' => $_SESSION['admin_id']]);
                $stored_hash = $stmt->fetchColumn();

                if ($stored_hash && password_verify($current_password, $stored_hash)) {
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt_update = $pdo->prepare("UPDATE users SET password = :hash WHERE id = :id");
                    $stmt_update->execute(['hash' => $new_hash, 'id' => $_SESSION['admin_id']]);
                    
                    $success = 'Password admin berhasil diperbarui!';
                } else {
                    $error = 'Password lama yang Anda masukkan salah.';
                }
            } catch (PDOException $e) {
                $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            }
        }
    } elseif (isset($_POST['update_pin'])) {
        
        $new_pin     = isset($_POST['new_pin']) ? trim($_POST['new_pin']) : '';
        $confirm_pin = isset($_POST['confirm_pin']) ? trim($_POST['confirm_pin']) : '';

        if ($new_pin === '' || $confirm_pin === '') {
            $error = 'Semua kolom PIN wajib diisi.';
        } elseif ($new_pin !== $confirm_pin) {
            $error = 'PIN baru dan konfirmasi PIN tidak cocok.';
        } elseif (!preg_match('/^\d{6}$/', $new_pin)) {
            $error = 'PIN Keamanan harus berupa 6 digit angka.';
        } else {
            try {
                $stmt_upd = $pdo->prepare("UPDATE users SET recovery_pin = :pin WHERE id = :id");
                $stmt_upd->execute(['pin' => $new_pin, 'id' => $_SESSION['admin_id']]);
                
                $success = 'PIN Keamanan (Recovery PIN) berhasil diperbarui!';
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan PIN Keamanan: ' . $e->getMessage();
            }
        }
    }
}


try {
    $stmt_pin = $pdo->prepare("SELECT recovery_pin FROM users WHERE id = :id");
    $stmt_pin->execute(['id' => $_SESSION['admin_id']]);
    $current_recovery_pin = $stmt_pin->fetchColumn();
    if (!$current_recovery_pin) {
        $current_recovery_pin = '123456';
    }
} catch (PDOException $e) {
    $current_recovery_pin = '123456';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password & PIN - Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }
        @media (max-width: 992px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }
        .input-wrapper input {
            padding-right: 40px !important;
            position: relative;
            z-index: 1;
        }
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 0.95rem;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: auto !important;
        }
        .toggle-pw i {
            pointer-events: auto !important;
            cursor: pointer;
        }
        .toggle-pw:hover {
            color: var(--primary-color);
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

            <div class="settings-grid">
                
                
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-key"></i> Ganti Password Administrator</h3>
                    </div>
                    
                    <div style="padding: 24px 30px;">
                        <form action="ganti_password.php" method="POST">
                            <input type="hidden" name="update_password" value="1">
                            
                            
                            <div class="admin-form-group">
                                <label for="current_password">Password Lama</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="current_password" 
                                        name="current_password" 
                                        class="admin-form-control" 
                                        placeholder="Masukkan password saat ini..."
                                        required
                                    >
                                    <span class="toggle-pw" onclick="togglePasswordVisibility('current_password', this)" title="Tampilkan/Sembunyikan password">
                                        <i class="fa-solid fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="new_password">Password Baru (Minimal 6 karakter)</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="new_password" 
                                        name="new_password" 
                                        class="admin-form-control" 
                                        placeholder="Tulis password baru Anda..."
                                        minlength="6"
                                        required
                                    >
                                    <span class="toggle-pw" onclick="togglePasswordVisibility('new_password', this)" title="Tampilkan/Sembunyikan password">
                                        <i class="fa-solid fa-eye"></i>
                                    </span>
                                </div>
                            </div>

                            
                            <div class="admin-form-group">
                                <label for="confirm_password">Konfirmasi Password Baru</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="confirm_password" 
                                        name="confirm_password" 
                                        class="admin-form-control" 
                                        placeholder="Ulangi password baru..."
                                        minlength="6"
                                        required
                                    >
                                    <span class="toggle-pw" onclick="togglePasswordVisibility('confirm_password', this)" title="Tampilkan/Sembunyikan password">
                                        <i class="fa-solid fa-eye"></i>
                                    </span>
                                </div>
                            </div>

                            
                            <div style="text-align: right; margin-top: 25px;">
                                <button type="submit" class="btn-admin btn-admin-primary">
                                    <i class="fa-solid fa-floppy-disk"></i> Simpan Password Baru
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                
                <div class="card-wrapper">
                    <div class="card-header-flex" style="background-color: var(--bg-tint);">
                        <h3 style="color: var(--primary-dark);"><i class="fa-solid fa-shield-halved"></i> PIN Keamanan (Reset Recovery)</h3>
                    </div>
                    
                    <div style="padding: 24px 30px;">
                        <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin-bottom: 20px;">
                            PIN Keamanan digunakan jika Anda lupa password admin. Anda dapat merestart/mengubah password langsung dari halaman login dengan memasukkan PIN 6 digit ini.
                        </p>
                        
                        <div style="background-color: var(--bg-light); padding: 12px 16px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 20px; font-size: 0.9rem;">
                            PIN Keamanan saat ini: <strong style="color: var(--primary-color); font-family: monospace; font-size: 1rem;"><?= htmlspecialchars($current_recovery_pin) ?></strong>
                        </div>

                        <form action="ganti_password.php" method="POST">
                            <input type="hidden" name="update_pin" value="1">
                            
                            
                            <div class="admin-form-group">
                                <label for="new_pin">PIN Keamanan Baru (6 Digit Angka)</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="new_pin" 
                                        name="new_pin" 
                                        class="admin-form-control" 
                                        placeholder="Contoh: 889900"
                                        maxlength="6"
                                        pattern="\d{6}"
                                        required
                                    >
                                    <span class="toggle-pw" onclick="togglePasswordVisibility('new_pin', this)" title="Tampilkan/Sembunyikan PIN">
                                        <i class="fa-solid fa-eye"></i>
                                    </span>
                                </div>
                                <small style="color: var(--text-muted); display: block; margin-top: 4px;">
                                    Harus berupa 6 digit angka (0-9)
                                </small>
                            </div>

                            
                            <div class="admin-form-group">
                                <label for="confirm_pin">Ulangi PIN Baru</label>
                                <div class="input-wrapper">
                                    <input 
                                        type="password" 
                                        id="confirm_pin" 
                                        name="confirm_pin" 
                                        class="admin-form-control" 
                                        placeholder="Masukkan kembali PIN baru..."
                                        maxlength="6"
                                        pattern="\d{6}"
                                        required
                                    >
                                    <span class="toggle-pw" onclick="togglePasswordVisibility('confirm_pin', this)" title="Tampilkan/Sembunyikan PIN">
                                        <i class="fa-solid fa-eye"></i>
                                    </span>
                                </div>
                            </div>

                            
                            <div style="text-align: right; margin-top: 25px;">
                                <button type="submit" class="btn-admin btn-admin-primary" style="background-color: var(--accent-color); border-color: var(--accent-color);">
                                    <i class="fa-solid fa-shield-halved"></i> Simpan PIN Keamanan Baru
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            
            <div class="card-wrapper" style="margin-top: 24px;">
                <div class="card-header-flex" style="background-color: #f0fdfa;">
                    <h3 style="color: var(--primary-dark);"><i class="fa-solid fa-download"></i> Cadangan Data Website (Backup)</h3>
                </div>
                <div style="padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                    <div style="max-width: 600px;">
                        <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5;">
                            Untuk mengamankan data sekolah, Anda disarankan untuk mengunduh dan menyimpan cadangan seluruh data website ini (termasuk berita, foto galeri, pesan masuk, dan pengaturan profil) secara berkala agar data penting tidak hilang.
                        </p>
                    </div>
                    <div>
                        <a href="backup_db.php" class="btn-admin btn-admin-primary" style="background-color: #0f766e; border-color: #0f766e; padding: 12px 24px;">
                            <i class="fa-solid fa-file-export"></i> Unduh File Cadangan
                        </a>
                    </div>
                </div>
            </div>

        </div>
</div>

<script>
    function togglePasswordVisibility(inputId, element) {
        const input = document.getElementById(inputId);
        const icon = element.querySelector('i');
        if (input && icon) {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        }
    }
</script>
</body>
</html>
