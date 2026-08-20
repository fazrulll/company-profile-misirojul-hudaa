<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';
$action = isset($_GET['action']) ? $_GET['action'] : '';




if ($action === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        try {
            
            $stmt_img = $pdo->prepare("SELECT nama_file FROM galeri WHERE id = :id");
            $stmt_img->execute(['id' => $id]);
            $nama_file = $stmt_img->fetchColumn();

            
            if ($nama_file && file_exists('../uploads/galeri/' . $nama_file)) {
                unlink('../uploads/galeri/' . $nama_file);
            }

            
            $stmt_del = $pdo->prepare("DELETE FROM galeri WHERE id = :id");
            $stmt_del->execute(['id' => $id]);

            $_SESSION['flash_success'] = 'Foto galeri berhasil dihapus!';
            header("Location: galeri.php");
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menghapus foto: ' . $e->getMessage();
        }
    }
}


if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';

    if ($judul === '') {
        $error = 'Judul foto wajib diisi.';
    } else {
        
        if (isset($_FILES['foto_file']) && $_FILES['foto_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/galeri/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = $_FILES['foto_file']['name'];
            $file_tmp = $_FILES['foto_file']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = 'galeri_' . time() . '.' . $file_ext;
                
                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO galeri (judul, nama_file) VALUES (:judul, :nama_file)");
                        $stmt->execute([
                            'judul' => $judul,
                            'nama_file' => $new_file_name
                        ]);
                        
                        $_SESSION['flash_success'] = 'Foto baru berhasil ditambahkan ke galeri!';
                        header("Location: galeri.php");
                        exit;
                    } catch (PDOException $e) {
                        $error = 'Gagal menyimpan data foto ke database: ' . $e->getMessage();
                    }
                } else {
                    $error = 'Gagal memindahkan file ke direktori tujuan.';
                }
            } else {
                $error = 'Format file gambar harus JPG, JPEG, PNG, atau WEBP.';
            }
        } else {
            $error = 'Silakan pilih file foto untuk diunggah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Dashboard Admin</title>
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

            
            <div style="display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 30px; align-items: start;">
                
                
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-upload"></i> Unggah Foto Baru</h3>
                    </div>
                    <div style="padding: 25px;">
                        <form action="galeri.php" method="POST" enctype="multipart/form-data">
                            
                            <div class="admin-form-group">
                                <label for="judul">Judul / Keterangan Foto</label>
                                <input type="text" id="judul" name="judul" class="admin-form-control" placeholder="Contoh: Upacara Bendera Senin" required>
                            </div>

                            <div class="admin-form-group">
                                <label for="foto_file">Pilih Gambar (JPG/PNG/WEBP, Maks 2MB)</label>
                                <input type="file" id="foto_file" name="foto_file" class="admin-form-control" accept="image/*" required>
                            </div>

                            <button type="submit" class="btn-admin btn-admin-primary" style="width: 100%; justify-content: center; padding: 12px;">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Foto
                            </button>
                        </form>
                    </div>
                </div>

                
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3>Daftar Album / Galeri Foto</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Thumbnail</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal Upload</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    
                                    try {
                                        $stmt_list = $pdo->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC");
                                        $list = $stmt_list->fetchAll();
                                    } catch (PDOException $e) {
                                        $list = [];
                                    }

                                    if (count($list) > 0): 
                                        foreach ($list as $row):
                                ?>
                                            <tr>
                                                <td>
                                                    <?php 
                                                        $gal_path = "../uploads/galeri/" . $row['nama_file'];
                                                        if (!empty($row['nama_file']) && file_exists($gal_path)) {
                                                            $gal_src = $gal_path;
                                                        } else {
                                                            $gal_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 50 50' fill='%230369a1'><rect width='50' height='50' fill='%23e0f2fe'/></svg>";
                                                        }
                                                    ?>
                                                    <img src="<?= $gal_src ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                                                </td>
                                                <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                                                <td style="font-size: 0.85rem;"><?= date('d M Y H:i', strtotime($row['tanggal_upload'])) ?></td>
                                                <td style="text-align: center;">
                                                    <a href="galeri.php?action=delete&id=<?= $row['id'] ?>" class="btn-action btn-action-delete" data-confirm-message="Apakah Anda yakin ingin menghapus foto ini dari galeri?" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                                                </td>
                                            </tr>
                                <?php 
                                        endforeach;
                                    else: 
                                ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Belum ada dokumentasi foto galeri. Gunakan form di sebelah kiri untuk menambah foto.</td>
                                        </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
</div>

<script>
    // Dynamic Image Upload Preview
    const fotoFileInput = document.getElementById('foto_file');
    if (fotoFileInput) {
        fotoFileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = fotoFileInput.parentNode.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        preview.alt = 'Preview Foto';
                        preview.style.marginTop = '10px';
                        preview.style.width = '100%';
                        preview.style.height = '160px';
                        preview.style.objectFit = 'cover';
                        preview.style.borderRadius = '8px';
                        preview.style.border = '1px solid var(--border-color)';
                        fotoFileInput.parentNode.appendChild(preview);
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
