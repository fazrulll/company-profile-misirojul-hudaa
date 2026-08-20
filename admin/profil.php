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
    $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';
    $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $whatsapp = isset($_POST['whatsapp']) ? trim($_POST['whatsapp']) : '';
    $sejarah = isset($_POST['sejarah']) ? trim($_POST['sejarah']) : '';
    $visi = isset($_POST['visi']) ? trim($_POST['visi']) : '';
    $misi = isset($_POST['misi']) ? trim($_POST['misi']) : '';
    $sambutan_kepala = isset($_POST['sambutan_kepala']) ? trim($_POST['sambutan_kepala']) : '';
    $facebook = isset($_POST['facebook']) ? trim($_POST['facebook']) : '#';
    $instagram = isset($_POST['instagram']) ? trim($_POST['instagram']) : '#';
    $youtube = isset($_POST['youtube']) ? trim($_POST['youtube']) : '#';

    if ($nama_sekolah === '' || $alamat === '' || $telepon === '' || $whatsapp === '' || $email === '' || $sejarah === '' || $visi === '' || $misi === '' || $sambutan_kepala === '') {
        $error = 'Semua field teks wajib diisi.';
    } else {
        try {
            $foto_kepala = $profil['foto_kepala']; 

            
            if (isset($_FILES['foto_kepala_file']) && $_FILES['foto_kepala_file']['error'] === UPLOAD_ERR_OK) {
                
                $upload_dir = '../uploads/profil/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_name = $_FILES['foto_kepala_file']['name'];
                $file_tmp = $_FILES['foto_kepala_file']['tmp_name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_exts = ['jpg', 'jpeg', 'png'];

                if (in_array($file_ext, $allowed_exts)) {
                    
                    $new_file_name = 'kepsek_' . time() . '.' . $file_ext;
                    $target_file = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $target_file)) {
                        
                        if (!empty($profil['foto_kepala']) && file_exists($upload_dir . $profil['foto_kepala'])) {
                            unlink($upload_dir . $profil['foto_kepala']);
                        }
                        $foto_kepala = $new_file_name;
                    } else {
                        $error = 'Gagal memindahkan file ke direktori tujuan.';
                    }
                } else {
                    $error = 'Format foto kepala sekolah harus JPG, JPEG, atau PNG.';
                }
            }

            
            if ($error === '') {
                $stmt_update = $pdo->prepare("
                    UPDATE profil SET 
                        nama_sekolah = :nama_sekolah,
                        alamat = :alamat,
                        telepon = :telepon,
                        whatsapp = :whatsapp,
                        email = :email,
                        sejarah = :sejarah,
                        visi = :visi,
                        misi = :misi,
                        sambutan_kepala = :sambutan_kepala,
                        foto_kepala = :foto_kepala,
                        facebook = :facebook,
                        instagram = :instagram,
                        youtube = :youtube
                    WHERE id = 1
                ");
                
                $stmt_update->execute([
                    'nama_sekolah' => $nama_sekolah,
                    'alamat' => $alamat,
                    'telepon' => $telepon,
                    'whatsapp' => $whatsapp,
                    'email' => $email,
                    'sejarah' => $sejarah,
                    'visi' => $visi,
                    'misi' => $misi,
                    'sambutan_kepala' => $sambutan_kepala,
                    'foto_kepala' => $foto_kepala,
                    'facebook' => $facebook,
                    'instagram' => $instagram,
                    'youtube' => $youtube
                ]);

                $success = 'Profil madrasah berhasil diperbarui!';
                
                
                $stmt_refresh = $pdo->query("SELECT * FROM profil WHERE id = 1");
                $profil = $stmt_refresh->fetch();
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem saat memperbarui profil: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil - Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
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

            <div class="card-wrapper">
                <div class="card-header-flex">
                    <h3>Form Pengaturan Profil</h3>
                </div>
                
                <div style="padding: 30px;">
                    <form action="profil.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="nama_sekolah">Nama Sekolah / Madrasah</label>
                                <input type="text" id="nama_sekolah" name="nama_sekolah" value="<?= htmlspecialchars($profil['nama_sekolah']) ?>" class="admin-form-control" required>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="email">Alamat Email Resmi</label>
                                <input type="email" id="email" name="email" value="<?= htmlspecialchars($profil['email']) ?>" class="admin-form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="telepon">Nomor Telepon Sekolah</label>
                                <input type="text" id="telepon" name="telepon" value="<?= htmlspecialchars($profil['telepon']) ?>" class="admin-form-control" required>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="whatsapp"><i class="fa-brands fa-whatsapp" style="color: #25D366;"></i> Nomor WhatsApp Sekolah</label>
                                <input type="text" id="whatsapp" name="whatsapp" value="<?= htmlspecialchars($profil['whatsapp'] ?? '') ?>" class="admin-form-control" placeholder="Contoh: 628123456789" required>
                            </div>
                        </div>

                        <div class="form-row">
                            
                            <div class="admin-form-group" style="margin-bottom: 0;">
                                <label for="foto_kepala_file">Foto Kepala Sekolah (PNG/JPG, Maks 2MB)</label>
                                <input type="file" id="foto_kepala_file" name="foto_kepala_file" class="admin-form-control" accept="image/*">
                                
                                <?php 
                                    $foto_k = "../uploads/profil/" . $profil['foto_kepala'];
                                    if (!empty($profil['foto_kepala']) && file_exists($foto_k)):
                                ?>
                                        <img src="<?= $foto_k ?>" class="image-preview" alt="Preview Kepala Sekolah">
                                <?php endif; ?>
                            </div>
                            
                            
                            <div class="admin-form-group" style="margin-bottom: 0;">
                            </div>
                        </div>

                        
                        <div class="admin-form-group">
                            <label for="sambutan_kepala">Sambutan Kepala Sekolah</label>
                            <textarea id="sambutan_kepala" name="sambutan_kepala" class="admin-form-control" required><?= htmlspecialchars($profil['sambutan_kepala']) ?></textarea>
                        </div>

                        
                        <div class="admin-form-group">
                            <label for="alamat">Alamat Lengkap Madrasah</label>
                            <textarea id="alamat" name="alamat" class="admin-form-control" style="min-height: 80px;" required><?= htmlspecialchars($profil['alamat']) ?></textarea>
                        </div>

                        
                        <div class="admin-form-group">
                            <label for="sejarah">Sejarah Singkat Sekolah</label>
                            <textarea id="sejarah" name="sejarah" class="admin-form-control" required><?= htmlspecialchars($profil['sejarah']) ?></textarea>
                        </div>

                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="visi">Visi Madrasah</label>
                                <textarea id="visi" name="visi" class="admin-form-control" style="min-height: 120px;" required><?= htmlspecialchars($profil['visi']) ?></textarea>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="misi">Misi Madrasah (Tulis tiap poin di baris baru)</label>
                                <textarea id="misi" name="misi" class="admin-form-control" style="min-height: 120px;" required><?= htmlspecialchars($profil['misi']) ?></textarea>
                            </div>
                        </div>

                        
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 24px;">
                            
                            <div class="admin-form-group" style="margin-bottom: 0;">
                                <label for="facebook"><i class="fa-brands fa-facebook" style="color: #1877F2;"></i> Tautan Facebook</label>
                                <input type="text" id="facebook" name="facebook" value="<?= htmlspecialchars($profil['facebook'] ?? '#') ?>" class="admin-form-control" placeholder="https://facebook.com/username">
                            </div>
                            
                            
                            <div class="admin-form-group" style="margin-bottom: 0;">
                                <label for="instagram"><i class="fa-brands fa-instagram" style="color: #E1306C;"></i> Tautan Instagram</label>
                                <input type="text" id="instagram" name="instagram" value="<?= htmlspecialchars($profil['instagram'] ?? '#') ?>" class="admin-form-control" placeholder="https://instagram.com/username">
                            </div>

                            
                            <div class="admin-form-group" style="margin-bottom: 0;">
                                <label for="youtube"><i class="fa-brands fa-youtube" style="color: #FF0000;"></i> Tautan YouTube</label>
                                <input type="text" id="youtube" name="youtube" value="<?= htmlspecialchars($profil['youtube'] ?? '#') ?>" class="admin-form-control" placeholder="https://youtube.com/channel/...">
                            </div>
                        </div>

                        
                        <div style="text-align: right; margin-top: 10px;">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
</div>

<script>
    // Dynamic Image Upload Preview
    const fotoKepalaInput = document.getElementById('foto_kepala_file');
    if (fotoKepalaInput) {
        fotoKepalaInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = fotoKepalaInput.parentNode.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        preview.alt = 'Preview Kepala Sekolah';
                        fotoKepalaInput.parentNode.appendChild(preview);
                    }
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
</script>

</body>
</html>
