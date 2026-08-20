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
    $stmt = $pdo->query("SELECT * FROM statistik WHERE id = 1");
    $statistik = $stmt->fetch();
} catch (PDOException $e) {
    $statistik = null;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_aktif = isset($_POST['siswa_aktif']) ? intval($_POST['siswa_aktif']) : 0;
    $tenaga_pengajar = isset($_POST['tenaga_pengajar']) ? intval($_POST['tenaga_pengajar']) : 0;
    $prestasi_diraih = isset($_POST['prestasi_diraih']) ? intval($_POST['prestasi_diraih']) : 0;
    $tahun_berdiri = isset($_POST['tahun_berdiri']) ? intval($_POST['tahun_berdiri']) : 0;

    if ($siswa_aktif < 0 || $tenaga_pengajar < 0 || $prestasi_diraih < 0 || $tahun_berdiri < 0) {
        $error = 'Semua angka harus bernilai positif.';
    } else {
        try {
            $stmt_update = $pdo->prepare("
                UPDATE statistik SET 
                    siswa_aktif = :siswa_aktif,
                    tenaga_pengajar = :tenaga_pengajar,
                    prestasi_diraih = :prestasi_diraih,
                    tahun_berdiri = :tahun_berdiri
                WHERE id = 1
            ");
            
            $stmt_update->execute([
                'siswa_aktif' => $siswa_aktif,
                'tenaga_pengajar' => $tenaga_pengajar,
                'prestasi_diraih' => $prestasi_diraih,
                'tahun_berdiri' => $tahun_berdiri
            ]);

            $success = 'Data statistik berhasil diperbarui!';
            
            
            $stmt_refresh = $pdo->query("SELECT * FROM statistik WHERE id = 1");
            $statistik = $stmt_refresh->fetch();
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem saat memperbarui statistik: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Statistik - Dashboard Admin</title>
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

            
            <div class="alert" style="background-color: #f0fdfa; border-left: 4px solid #0d9488; color: #0f766e; margin-bottom: 25px;">
                <i class="fa-solid fa-circle-info"></i> 
                <strong>Informasi:</strong> Angka-angka di bawah ini akan ditampilkan di bagian Counter Statistik pada halaman utama website. Pastikan data yang dimasukkan akurat dan terkini.
            </div>

            <div class="card-wrapper">
                <div class="card-header-flex">
                    <h3><i class="fa-solid fa-chart-line"></i> Form Pengaturan Statistik Counter</h3>
                </div>
                
                <div style="padding: 30px;">
                    <form action="statistik.php" method="POST">
                        
                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="siswa_aktif">
                                    <i class="fa-solid fa-user-graduate" style="color: var(--primary-color);"></i> 
                                    Jumlah Siswa Aktif
                                </label>
                                <input 
                                    type="number" 
                                    id="siswa_aktif" 
                                    name="siswa_aktif" 
                                    value="<?= $statistik ? htmlspecialchars($statistik['siswa_aktif']) : '0' ?>" 
                                    class="admin-form-control" 
                                    min="0"
                                    required
                                >
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                                    Total siswa yang terdaftar dan aktif saat ini
                                </small>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="tenaga_pengajar">
                                    <i class="fa-solid fa-chalkboard-user" style="color: var(--primary-color);"></i> 
                                    Jumlah Tenaga Pengajar
                                </label>
                                <input 
                                    type="number" 
                                    id="tenaga_pengajar" 
                                    name="tenaga_pengajar" 
                                    value="<?= $statistik ? htmlspecialchars($statistik['tenaga_pengajar']) : '0' ?>" 
                                    class="admin-form-control" 
                                    min="0"
                                    required
                                >
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                                    Total guru dan tenaga pendidik di madrasah
                                </small>
                            </div>
                        </div>

                        <div class="form-row">
                            
                            <div class="admin-form-group">
                                <label for="prestasi_diraih">
                                    <i class="fa-solid fa-trophy" style="color: var(--primary-color);"></i> 
                                    Jumlah Prestasi Diraih
                                </label>
                                <input 
                                    type="number" 
                                    id="prestasi_diraih" 
                                    name="prestasi_diraih" 
                                    value="<?= $statistik ? htmlspecialchars($statistik['prestasi_diraih']) : '0' ?>" 
                                    class="admin-form-control" 
                                    min="0"
                                    required
                                >
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                                    Total prestasi akademik dan non-akademik yang pernah diraih
                                </small>
                            </div>
                            
                            
                            <div class="admin-form-group">
                                <label for="tahun_berdiri">
                                    <i class="fa-solid fa-calendar-check" style="color: var(--primary-color);"></i> 
                                    Usia Madrasah (Tahun)
                                </label>
                                <input 
                                    type="number" 
                                    id="tahun_berdiri" 
                                    name="tahun_berdiri" 
                                    value="<?= $statistik ? htmlspecialchars($statistik['tahun_berdiri']) : '0' ?>" 
                                    class="admin-form-control" 
                                    min="0"
                                    required
                                >
                                <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                                    Berapa tahun madrasah telah berdiri (contoh: 38 tahun)
                                </small>
                            </div>
                        </div>

                        
                        <div style="background-color: var(--bg-light); padding: 20px; border-radius: var(--border-radius); margin-top: 20px; border: 1px solid rgba(0,0,0,0.05);">
                            <h4 style="margin-bottom: 15px; color: var(--primary-color);">
                                <i class="fa-solid fa-eye"></i> Preview Tampilan di Website
                            </h4>
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                                <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: var(--shadow-sm);">
                                    <div style="font-size: 2rem; color: var(--primary-color); margin-bottom: 8px;">
                                        <i class="fa-solid fa-user-graduate"></i>
                                    </div>
                                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);" id="preview-siswa">
                                        <?= $statistik ? $statistik['siswa_aktif'] : '0' ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;">Siswa Aktif</div>
                                </div>
                                <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: var(--shadow-sm);">
                                    <div style="font-size: 2rem; color: var(--primary-color); margin-bottom: 8px;">
                                        <i class="fa-solid fa-chalkboard-user"></i>
                                    </div>
                                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);" id="preview-pengajar">
                                        <?= $statistik ? $statistik['tenaga_pengajar'] : '0' ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;">Tenaga Pengajar</div>
                                </div>
                                <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: var(--shadow-sm);">
                                    <div style="font-size: 2rem; color: var(--primary-color); margin-bottom: 8px;">
                                        <i class="fa-solid fa-trophy"></i>
                                    </div>
                                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);" id="preview-prestasi">
                                        <?= $statistik ? $statistik['prestasi_diraih'] : '0' ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;">Prestasi Diraih</div>
                                </div>
                                <div style="text-align: center; padding: 15px; background: white; border-radius: 8px; box-shadow: var(--shadow-sm);">
                                    <div style="font-size: 2rem; color: var(--primary-color); margin-bottom: 8px;">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                    <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);" id="preview-tahun">
                                        <?= $statistik ? $statistik['tahun_berdiri'] : '0' ?>
                                    </div>
                                    <div style="color: var(--text-muted); font-size: 0.9rem;">Tahun Berdiri</div>
                                </div>
                            </div>
                        </div>

                        
                        <div style="text-align: right; margin-top: 25px;">
                            <button type="submit" class="btn-admin btn-admin-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Statistik
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
</div>

<script>
// Live Preview Update
document.getElementById('siswa_aktif').addEventListener('input', function() {
    document.getElementById('preview-siswa').textContent = this.value || '0';
});
document.getElementById('tenaga_pengajar').addEventListener('input', function() {
    document.getElementById('preview-pengajar').textContent = this.value || '0';
});
document.getElementById('prestasi_diraih').addEventListener('input', function() {
    document.getElementById('preview-prestasi').textContent = this.value || '0';
});
document.getElementById('tahun_berdiri').addEventListener('input', function() {
    document.getElementById('preview-tahun').textContent = this.value || '0';
});
</script>

</body>
</html>
