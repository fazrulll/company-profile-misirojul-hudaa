<?php

require_once 'config/database.php';
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);


try {
    $stmt_col = $pdo->query("SHOW COLUMNS FROM users LIKE 'recovery_pin'");
    if (!$stmt_col->fetch()) {
        $pdo->exec("ALTER TABLE users ADD COLUMN recovery_pin VARCHAR(6) DEFAULT '123456'");
    }
} catch (PDOException $e) {
    
}


if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/index.php");
    exit;
}

$error   = '';
$success = '';


try {
    $check_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($check_users == 0) {
        $default_password_hash = password_hash('password123', PASSWORD_DEFAULT);
        $stmt_seed = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, recovery_pin) VALUES ('admin', :pass, 'Administrator', '123456')");
        $stmt_seed->execute(['pass' => $default_password_hash]);
    }
} catch (PDOException $e) {
    
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_password'])) {
        
        $username         = isset($_POST['username']) ? trim($_POST['username']) : '';
        $recovery_pin     = isset($_POST['recovery_pin']) ? trim($_POST['recovery_pin']) : '';
        $new_password     = isset($_POST['new_password']) ? $_POST['new_password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

        if ($username === '' || $recovery_pin === '' || $new_password === '' || $confirm_password === '') {
            $error = 'Semua kolom wajib diisi.';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Password baru dan konfirmasi tidak cocok.';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password baru harus minimal 6 karakter.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
                $stmt->execute(['username' => $username]);
                $user = $stmt->fetch();

                if ($user && $user['recovery_pin'] === $recovery_pin) {
                    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt_update = $pdo->prepare("UPDATE users SET password = :hash WHERE id = :id");
                    $stmt_update->execute(['hash' => $new_hash, 'id' => $user['id']]);
                    $success = 'Password berhasil di-reset! Silakan login dengan password baru Anda.';
                } else {
                    $error = 'Username atau PIN Keamanan salah.';
                }
            } catch (PDOException $e) {
                $error = 'Terjadi gangguan sistem: ' . $e->getMessage();
            }
        }
    } else {
        
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        if ($username === '' || $password === '') {
            $error = 'Username dan Password wajib diisi.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
                $stmt->execute(['username' => $username]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    
                    session_regenerate_id(true);

                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id']        = $user['id'];
                    $_SESSION['admin_username']  = $user['username'];
                    $_SESSION['admin_nama']      = $user['nama_lengkap'];
                    $_SESSION['user_agent']      = $_SERVER['HTTP_USER_AGENT'];

                    header("Location: admin/index.php");
                    exit;
                } else {
                    $error = 'Username atau Password salah. Periksa kembali kredensial Anda.';
                }
            } catch (PDOException $e) {
                $error = 'Terjadi gangguan sistem. Silakan periksa koneksi database.';
            }
        }
    }
}


try {
    $stmt_login = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil_login = $stmt_login->fetch();
    $nama_sekolah_login = $profil_login ? $profil_login['nama_sekolah'] : 'MI Sirojul Huda';
} catch (PDOException $e) {
    $profil_login = null;
    $nama_sekolah_login = 'MI Sirojul Huda';
}

$logo_path_login = "img/logo.png";
if ($profil_login && !empty($profil_login['logo']) && file_exists("uploads/" . $profil_login['logo'])) {
    $logo_path_login = "uploads/" . $profil_login['logo'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Administrator <?= htmlspecialchars($nama_sekolah_login) ?> — akses panel kontrol dashboard madrasah.">
    <title>Login Administrator — <?= htmlspecialchars($nama_sekolah_login) ?></title>

    
    <link rel="icon" type="image/png" href="favicon.png">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* ── Reset ─────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:       #0f766e;
            --primary-dark:  #115e59;
            --accent:        #d97706;
            --white:         #ffffff;
            --text-dark:     #1a2e23;
            --text-muted:    #6b7280;
            --danger-bg:     #fee2e2;
            --danger-text:   #991b1b;
            --danger-border: #fca5a5;
            --radius:        16px;
            --shadow:        0 24px 60px rgba(0,0,0,0.18);
            --transition:    all 0.3s cubic-bezier(0.4,0,0.2,1);
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Animated Full-Page Background ─────────────────── */
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #115e59 0%, #0f766e 40%, #0d9488 70%, #042f2e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        /* Floating orbs */
        body::before {
            content: '';
            position: fixed;
            top: -120px;
            left: -120px;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(52,211,153,0.25) 0%, transparent 65%);
            animation: drift 8s ease-in-out infinite alternate;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            right: -100px;
            width: 560px;
            height: 560px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 65%);
            animation: drift 10s ease-in-out infinite alternate-reverse;
            pointer-events: none;
        }

        @keyframes drift {
            0%   { transform: translate(0,   0);   }
            100% { transform: translate(40px, 40px); }
        }

        /* Extra floating shapes */
        .bg-shape {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            opacity: 0.12;
            animation: floatSlow 12s ease-in-out infinite;
        }
        .bg-shape-1 { width: 200px; height: 200px; top: 15%;  left: 8%;  background: var(--accent); animation-delay: 0s; }
        .bg-shape-2 { width: 140px; height: 140px; top: 65%;  left: 15%; background: #86efac;       animation-delay: 3s; }
        .bg-shape-3 { width: 100px; height: 100px; top: 20%;  right: 12%; background: var(--accent); animation-delay: 6s; }
        .bg-shape-4 { width: 180px; height: 180px; bottom: 18%; right: 8%; background: #a7f3d0;      animation-delay: 2s; }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0) scale(1); }
            50%       { transform: translateY(-24px) scale(1.05); }
        }

        /* ── Login Card ─────────────────────────────────────── */
        .login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: var(--radius);
            padding: 52px 46px 44px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255,255,255,0.6);
            animation: slideUp 0.5s cubic-bezier(0.34,1.56,0.64,1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to   { opacity: 1; transform: translateY(0)    scale(1);    }
        }

        /* ── Logo Area ──────────────────────────────────────── */
        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-logo .icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--white);
            margin-bottom: 18px;
            box-shadow: 0 10px 30px rgba(26,122,74,0.35);
            animation: iconPulse 3s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { box-shadow: 0 10px 30px rgba(26,122,74,0.35); }
            50%       { box-shadow: 0 14px 40px rgba(26,122,74,0.55); }
        }

        .login-logo h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .login-logo p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* ── Alert ──────────────────────────────────────────── */
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid var(--danger-border);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 24px;
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-6px); }
            40%       { transform: translateX(6px); }
            60%       { transform: translateX(-4px); }
            80%       { transform: translateX(4px); }
        }

        /* ── Form ───────────────────────────────────────────── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.07em;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.95rem;
            pointer-events: none;
            transition: var(--transition);
        }

        .input-wrapper input {
            width: 100%;
            padding: 13px 40px 13px 44px;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            background: #f9fafb;
            outline: none;
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .input-wrapper input:focus {
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,122,74,0.12);
        }

        .input-wrapper input:focus + i,
        .input-wrapper:focus-within i {
            color: var(--primary);
        }

        /* Toggle password visibility */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 0.9rem;
            transition: var(--transition);
            pointer-events: auto !important;
            z-index: 999;
        }

        .toggle-pw i {
            pointer-events: auto !important;
            cursor: pointer;
        }

        .toggle-pw:hover { color: var(--primary); }

        /* ── Submit Button ──────────────────────────────────── */
        .btn-login-submit {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 6px 20px rgba(26,122,74,0.35);
            transition: var(--transition);
            letter-spacing: 0.02em;
        }

        .btn-login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(26,122,74,0.5);
        }

        .btn-login-submit:active { transform: translateY(0); }

        /* ── Divider ────────────────────────────────────────── */
        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 24px 0;
            color: #d1d5db;
            font-size: 0.8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        /* ── Back Link ──────────────────────────────────────── */
        .back-link-wrap {
            text-align: center;
        }

        .back-link-wrap a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
            padding: 10px 20px;
            border-radius: 8px;
            border: 1.5px solid rgba(26,122,74,0.25);
            width: 100%;
            justify-content: center;
        }

        .back-link-wrap a:hover {
            background: rgba(26,122,74,0.07);
            border-color: var(--primary);
            gap: 11px;
        }

        /* ── Footer Note ────────────────────────────────────── */
        .login-footer-note {
            text-align: center;
            margin-top: 28px;
            font-size: 0.78rem;
            color: #9ca3af;
        }

        /* ── Responsive ─────────────────────────────────────── */
        @media (max-width: 480px) {
            .login-card { padding: 36px 26px 32px; }
            .login-logo h1 { font-size: 1.4rem; }
        }
    </style>
</head>
<body>

    
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>
    <div class="bg-shape bg-shape-3"></div>
    <div class="bg-shape bg-shape-4"></div>

    
    <div class="login-card">

        <?php
        $action = isset($_GET['action']) ? $_GET['action'] : 'login';
        ?>

        
        <div class="login-logo">
            <div class="icon-wrap" style="background: white; border: 1px solid rgba(0,0,0,0.08); padding: 8px;">
                <img src="<?= $logo_path_login ?>" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <?php if ($action === 'forgot'): ?>
                <h1>Reset Password</h1>
                <p>Gunakan PIN Keamanan untuk mereset password</p>
            <?php else: ?>
                <h1>Login Administrator</h1>
                <p>Akses panel kontrol dashboard madrasah</p>
            <?php endif; ?>
        </div>

        
        <?php if ($success !== ''): ?>
            <div style="display: flex; align-items: center; gap: 10px; background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; border-radius: 10px; padding: 12px 16px; font-size: 0.88rem; margin-bottom: 24px; font-weight: 550;">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        
        <?php if ($error !== ''): ?>
            <div class="alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($action === 'forgot'): ?>
            
            <form action="login.php?action=forgot" method="POST" id="resetForm" novalidate>
                <input type="hidden" name="reset_password" value="1">
                
                <div class="form-group">
                    <label for="username">Username Admin</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username admin..."
                            value="<?= htmlspecialchars($_POST['username'] ?? 'admin') ?>"
                            required
                        >
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="recovery_pin">PIN Keamanan (6 Digit PIN)</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="recovery_pin"
                            name="recovery_pin"
                            placeholder="Masukkan 6 digit PIN Keamanan..."
                            maxlength="6"
                            pattern="\d{6}"
                            required
                        >
                        <i class="fa-solid fa-shield-halved"></i>
                        <span class="toggle-pw" onclick="toggleFieldVisibility('recovery_pin', this)" title="Tampilkan/Sembunyikan PIN">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                    <small style="color: var(--text-muted); display: block; margin-top: 5px; font-size: 0.75rem;">
                        Default PIN bawaan: <strong>123456</strong>
                    </small>
                </div>

                <div class="form-group">
                    <label for="new_password">Password Baru</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="new_password"
                            name="new_password"
                            placeholder="Masukkan password baru..."
                            minlength="6"
                            required
                        >
                        <i class="fa-solid fa-lock"></i>
                        <span class="toggle-pw" onclick="toggleFieldVisibility('new_password', this)" title="Tampilkan/Sembunyikan password">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Ulangi password baru..."
                            minlength="6"
                            required
                        >
                        <i class="fa-solid fa-lock"></i>
                        <span class="toggle-pw" onclick="toggleFieldVisibility('confirm_password', this)" title="Tampilkan/Sembunyikan password">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn-login-submit" id="submitResetBtn" style="background: linear-gradient(135deg, var(--accent), #b45309); box-shadow: 0 6px 20px rgba(217,119,6,0.35);">
                    <i class="fa-solid fa-key"></i>
                    Reset Password Saya
                </button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="login.php" style="font-size: 0.9rem; color: var(--primary); font-weight: 600; text-decoration: none;"><i class="fa-solid fa-arrow-left"></i> Kembali ke Login</a>
                </div>
            </form>
        <?php else: ?>
            
            <form action="login.php" method="POST" id="loginForm" novalidate>

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan username..."
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                            required
                            autocomplete="username"
                            autofocus
                        >
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="login_password">Password</label>
                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="login_password"
                            name="password"
                            placeholder="Masukkan password..."
                            required
                            autocomplete="current-password"
                        >
                        <i class="fa-solid fa-lock"></i>
                        <span class="toggle-pw" onclick="toggleFieldVisibility('login_password', this)" title="Tampilkan/Sembunyikan password">
                            <i class="fa-solid fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div style="text-align: right; margin-top: -10px; margin-bottom: 20px;">
                    <a href="login.php?action=forgot" style="font-size: 0.85rem; color: var(--primary); font-weight: 600; text-decoration: none;">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-login-submit" id="submitBtn">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Masuk Dashboard
                </button>
            </form>
        <?php endif; ?>

        <div class="divider">atau</div>

        <div class="back-link-wrap">
            <a href="index.php">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Website
            </a>
        </div>

        <p class="login-footer-note">
            <i class="fa-solid fa-shield-halved" style="color:var(--accent); margin-right:4px;"></i>
            Halaman ini khusus untuk Administrator. Akses tidak sah dilarang.
        </p>
    </div>

    <script>
        // Toggle field visibility (password / PIN)
        function toggleFieldVisibility(inputId, element) {
            const input = document.getElementById(inputId);
            const icon = element.querySelector('i');
            if (input && icon) {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            }
        }

        // Loading state on submit
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function () {
                const btn = document.getElementById('submitBtn');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memverifikasi...';
                btn.disabled  = true;
            });
        }

        const resetForm = document.getElementById('resetForm');
        if (resetForm) {
            resetForm.addEventListener('submit', function () {
                const btn = document.getElementById('submitResetBtn');
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Memproses...';
                btn.disabled  = true;
            });
        }
    </script>
</body>
</html>
