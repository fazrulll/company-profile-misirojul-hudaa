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


function generateSlug($title) {
    
    $slug = preg_replace('/[^A-Za-z0-9-]+/', '-', $title);
    return strtolower(trim($slug, '-'));
}




if ($action === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id > 0) {
        try {
            
            $stmt_img = $pdo->prepare("SELECT gambar FROM informasi WHERE id = :id");
            $stmt_img->execute(['id' => $id]);
            $gambar = $stmt_img->fetchColumn();

            
            if ($gambar && file_exists('../uploads/informasi/' . $gambar)) {
                unlink('../uploads/informasi/' . $gambar);
            }

            
            $stmt_del = $pdo->prepare("DELETE FROM informasi WHERE id = :id");
            $stmt_del->execute(['id' => $id]);

            $_SESSION['flash_success'] = 'Informasi berhasil dihapus!';
            header("Location: informasi.php");
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menghapus data: ' . $e->getMessage();
        }
    }
}


if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $konten = isset($_POST['konten']) ? trim($_POST['konten']) : '';
    $kategori = isset($_POST['kategori']) ? $_POST['kategori'] : '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($judul === '' || $konten === '' || $kategori === '') {
        $error = 'Judul, Konten, dan Kategori wajib diisi.';
    } else {
        $slug = generateSlug($judul);

        
        try {
            if ($id === 0) {
                
                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM informasi WHERE slug = :slug");
                $stmt_check->execute(['slug' => $slug]);
            } else {
                
                $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM informasi WHERE slug = :slug AND id != :id");
                $stmt_check->execute(['slug' => $slug, 'id' => $id]);
            }
            $slug_exists = $stmt_check->fetchColumn();

            
            if ($slug_exists > 0) {
                $slug .= '-' . time();
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan validasi URL.';
        }

        
        $gambar_name = '';
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/informasi/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = $_FILES['gambar']['name'];
            $file_tmp = $_FILES['gambar']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($file_ext, $allowed_exts)) {
                $gambar_name = 'info_' . time() . '.' . $file_ext;
                if (!move_uploaded_file($file_tmp, $upload_dir . $gambar_name)) {
                    $error = 'Gagal mengupload gambar.';
                }
            } else {
                $error = 'Format file gambar harus JPG, JPEG, PNG, atau WEBP.';
            }
        }

        if ($error === '') {
            try {
                if ($id === 0) {
                    
                    $stmt_ins = $pdo->prepare("
                        INSERT INTO informasi (judul, slug, konten, kategori, gambar) 
                        VALUES (:judul, :slug, :konten, :kategori, :gambar)
                    ");
                    $stmt_ins->execute([
                        'judul' => $judul,
                        'slug' => $slug,
                        'konten' => $konten,
                        'kategori' => $kategori,
                        'gambar' => $gambar_name
                    ]);
                    $_SESSION['flash_success'] = 'Berita/Kegiatan baru berhasil diterbitkan!';
                    header("Location: informasi.php");
                    exit;
                } else {
                    
                    
                    $stmt_old = $pdo->prepare("SELECT gambar FROM informasi WHERE id = :id");
                    $stmt_old->execute(['id' => $id]);
                    $old_image = $stmt_old->fetchColumn();

                    if ($gambar_name !== '') {
                        
                        if ($old_image && file_exists('../uploads/informasi/' . $old_image)) {
                            unlink('../uploads/informasi/' . $old_image);
                        }
                    } else {
                        
                        $gambar_name = $old_image;
                    }

                    $stmt_upd = $pdo->prepare("
                        UPDATE informasi SET 
                            judul = :judul, 
                            slug = :slug, 
                            konten = :konten, 
                            kategori = :kategori, 
                            gambar = :gambar 
                        WHERE id = :id
                    ");
                    $stmt_upd->execute([
                        'judul' => $judul,
                        'slug' => $slug,
                        'konten' => $konten,
                        'kategori' => $kategori,
                        'gambar' => $gambar_name,
                        'id' => $id
                    ]);

                    $_SESSION['flash_success'] = 'Berita/Kegiatan berhasil diperbarui!';
                    header("Location: informasi.php");
                    exit;
                }
            } catch (PDOException $e) {
                $error = 'Kesalahan database: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Informasi - Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>"></head>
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

            
            <?php if ($action === 'add' || $action === 'edit'): 
                $judul_form = 'Tambah Informasi Baru';
                $val_id = 0;
                $val_judul = '';
                $val_konten = '';
                $val_kategori = 'Berita';
                $val_gambar = '';

                if ($action === 'edit') {
                    $edit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                    $stmt_edit = $pdo->prepare("SELECT * FROM informasi WHERE id = :id");
                    $stmt_edit->execute(['id' => $edit_id]);
                    $data = $stmt_edit->fetch();
                    if ($data) {
                        $judul_form = 'Edit Informasi / Berita';
                        $val_id = $data['id'];
                        $val_judul = $data['judul'];
                        $val_konten = $data['konten'];
                        $val_kategori = $data['kategori'];
                        $val_gambar = $data['gambar'];
                    }
                }
            ?>
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3><?= $judul_form ?></h3>
                        <a href="informasi.php" class="btn-admin btn-admin-danger" style="padding: 6px 14px; font-size: 0.8rem;">Batal</a>
                    </div>
                    
                    <div style="padding: 30px;">
                        <form action="informasi.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $val_id ?>">

                            <div class="admin-form-group">
                                <label for="judul">Judul Informasi / Kegiatan</label>
                                <input type="text" id="judul" name="judul" value="<?= htmlspecialchars($val_judul) ?>" class="admin-form-control" placeholder="Tuliskan judul berita..." required>
                            </div>

                            <div class="admin-form-group">
                                <label for="slug_preview">Slug URL (Preview Otomatis)</label>
                                <input type="text" id="slug_preview" class="admin-form-control" value="<?= isset($data['slug']) ? htmlspecialchars($data['slug']) : '' ?>" readonly style="background-color: var(--bg-light); color: var(--text-muted); cursor: not-allowed;">
                                <span style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px; display: block;">URL akan menjadi: <code><?= htmlspecialchars((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . str_replace('/admin/informasi.php', '', $_SERVER['SCRIPT_NAME'])) ?>/informasi-detail.php?slug=<span id="slug_text"><?= isset($data['slug']) ? htmlspecialchars($data['slug']) : '...' ?></span></code></span>
                            </div>

                            <div class="form-row">
                                <div class="admin-form-group">
                                    <label for="kategori">Kategori</label>
                                    <select id="kategori" name="kategori" class="admin-form-control" required>
                                        <option value="Berita" <?= ($val_kategori == 'Berita') ? 'selected' : '' ?>>Berita</option>
                                        <option value="Pengumuman" <?= ($val_kategori == 'Pengumuman') ? 'selected' : '' ?>>Pengumuman</option>
                                        <option value="Kegiatan" <?= ($val_kategori == 'Kegiatan') ? 'selected' : '' ?>>Kegiatan</option>
                                    </select>
                                </div>
                                <div class="admin-form-group">
                                    <label for="gambar">Gambar Sampul (JPG/PNG, Maks 2MB)</label>
                                    <input type="file" id="gambar" name="gambar" class="admin-form-control" accept="image/*" <?= ($action === 'add') ? 'required' : '' ?>>
                                    <?php if ($val_gambar !== ''): ?>
                                        <img src="../uploads/informasi/<?= $val_gambar ?>" class="image-preview" alt="Preview Gambar">
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="admin-form-group">
                                <label for="konten">Konten / Isi Lengkap</label>
                                <textarea id="konten" name="konten" class="admin-form-control" placeholder="Tulis artikel atau deskripsi kegiatan di sini..." required><?= htmlspecialchars($val_konten) ?></textarea>
                            </div>

                            <div style="text-align: right;">
                                <button type="submit" class="btn-admin btn-admin-primary">
                                    <i class="fa-solid fa-paper-plane"></i> Publikasikan Informasi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            
            <?php else: 
                
                try {
                    $stmt_list = $pdo->query("SELECT * FROM informasi ORDER BY tanggal_posting DESC");
                    $list = $stmt_list->fetchAll();
                } catch (PDOException $e) {
                    $list = [];
                }
            ?>
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3>Daftar Berita & Pengumuman</h3>
                        <a href="informasi.php?action=add" class="btn-admin btn-admin-primary">
                            <i class="fa-solid fa-plus"></i> Tambah Informasi
                        </a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Posting</th>
                                    <th style="text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($list) > 0): ?>
                                    <?php foreach ($list as $row): ?>
                                        <tr>
                                            <td>
                                                <?php 
                                                    $g_path = "../uploads/informasi/" . $row['gambar'];
                                                    if (!empty($row['gambar']) && file_exists($g_path)) {
                                                        $g_src = $g_path;
                                                    } else {
                                                        $g_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 50 50' fill='%230369a1'><rect width='50' height='50' fill='%23e0f2fe'/></svg>";
                                                    }
                                                ?>
                                                <img src="<?= $g_src ?>" alt="" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color);">
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
                                                <span style="font-size: 0.8rem; color: var(--text-muted);">Slug: <?= htmlspecialchars($row['slug']) ?></span>
                                            </td>
                                            <td>
                                                <span class="badge badge-primary"><?= htmlspecialchars($row['kategori']) ?></span>
                                            </td>
                                            <td><?= date('d M Y H:i', strtotime($row['tanggal_posting'])) ?></td>
                                            <td style="text-align: center;">
                                                <a href="informasi.php?action=edit&id=<?= $row['id'] ?>" class="btn-action btn-action-edit" title="Edit"><i class="fa-solid fa-pencil"></i></a>
                                                <a href="informasi.php?action=delete&id=<?= $row['id'] ?>" class="btn-action btn-action-delete" data-confirm-message="Apakah Anda yakin ingin menghapus informasi ini?" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Belum ada data berita. Klik "Tambah Informasi" untuk memulai.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </div>
</div>

<script>
    // Automatic Slug Generator
    const judulInput = document.getElementById('judul');
    const slugPreview = document.getElementById('slug_preview');
    const slugText = document.getElementById('slug_text');

    if (judulInput && slugPreview) {
        judulInput.addEventListener('input', function() {
            let title = this.value;
            let slug = title.toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9\s-]/g, '')     // remove non-alphanumeric chars (except spaces and dashes)
                            .replace(/[\s_]+/g, '-')          // replace spaces and underscores with dashes
                            .replace(/-+/g, '-');             // collapse consecutive dashes
            slugPreview.value = slug;
            slugText.textContent = slug !== '' ? slug : '...';
        });
    }

    // Dynamic Image Upload Preview
    const gambarInput = document.getElementById('gambar');
    if (gambarInput) {
        gambarInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = gambarInput.parentNode.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'image-preview';
                        preview.alt = 'Preview Gambar';
                        gambarInput.parentNode.appendChild(preview);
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
