<?php
require_once '../config/database.php';
require_once 'auth_check.php';


try {
    $count_berita = $pdo->query("SELECT COUNT(*) FROM informasi")->fetchColumn();
    $count_galeri = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
    $count_pesan  = $pdo->query("SELECT COUNT(*) FROM kontak WHERE status = 'Belum Dibaca'")->fetchColumn();
    $count_unique = $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs")->fetchColumn();
} catch (PDOException $e) {
    $count_berita = $count_galeri = $count_pesan = $count_unique = 0;
}


try {
    $stmt_pesan = $pdo->query("SELECT * FROM kontak ORDER BY tanggal_kirim DESC LIMIT 3");
    $pesan_list = $stmt_pesan->fetchAll();
} catch (PDOException $e) {
    $pesan_list = [];
}


try {
    $stmt_berita = $pdo->query("SELECT * FROM informasi ORDER BY tanggal_posting DESC LIMIT 3");
    $berita_list = $stmt_berita->fetchAll();
} catch (PDOException $e) {
    $berita_list = [];
}


$chart_labels = [];
$chart_uniques = [];

for ($i = 13; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[$date] = date('d M', strtotime($date));
    $chart_uniques[$date] = 0;
}

try {
    $stmt_chart = $pdo->query("
        SELECT DATE(created_at) as date_val, COUNT(DISTINCT ip_address) as visitor_count 
        FROM visitor_logs 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY)
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ");
    while ($row = $stmt_chart->fetch()) {
        $date = $row['date_val'];
        if (isset($chart_uniques[$date])) {
            $chart_uniques[$date] = (int)$row['visitor_count'];
        }
    }
} catch (PDOException $e) {
    
}

$labels_json = json_encode(array_values($chart_labels));
$uniques_json = json_encode(array_values($chart_uniques));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Mi Sirojul Huda</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include 'navbar.php'; ?>

    
    <div class="admin-body">

        
        <div class="stats-grid">
            <div class="stat-card" style="border-left-color: var(--primary-color);">
                <div class="stat-info">
                    <h4>Total Berita</h4>
                    <h3><?= (int)$count_berita ?></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-newspaper" style="color: var(--primary-color);"></i>
                </div>
            </div>

            <div class="stat-card" style="border-left-color: var(--accent-color);">
                <div class="stat-info">
                    <h4>Foto Galeri</h4>
                    <h3><?= (int)$count_galeri ?></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-images" style="color: var(--accent-color);"></i>
                </div>
            </div>

            <div class="stat-card" style="border-left-color: var(--danger);">
                <div class="stat-info">
                    <h4>Pesan Baru</h4>
                    <h3><?= (int)$count_pesan ?></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-envelope-open" style="color: var(--danger);"></i>
                </div>
            </div>

            <div class="stat-card" style="border-left-color: var(--success); cursor: pointer;" onclick="window.location.href='visitor_stats.php'">
                <div class="stat-info">
                    <h4>Jumlah Pengunjung</h4>
                    <h3><?= (int)$count_unique ?></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-users" style="color: var(--success);"></i>
                </div>
            </div>
        </div>

        
        <div class="card-wrapper" style="padding: 24px; margin-top: 24px; margin-bottom: 24px;">
            <h3 style="margin-bottom: 10px; color: var(--primary-color); font-weight: 700; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-chart-line"></i> Statistik Kunjungan Website (14 Hari Terakhir)
            </h3>
            <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 15px;">
                Grafik jumlah pengunjung unik yang mengakses website MI Sirojul Huda.
            </p>
            <div style="position: relative; height: 260px; width: 100%;">
                <canvas id="visitorChart"></canvas>
            </div>
        </div>

        
        <div class="dashboard-grid">

            
            <div class="card-wrapper">
                <div class="card-header-flex">
                    <h3><i class="fa-solid fa-envelope"></i> Pesan Masuk Terbaru</h3>
                    <a href="kontak.php" class="btn-admin btn-admin-primary" style="padding: 6px 14px; font-size: 0.8rem;">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Perihal</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pesan_list) > 0): ?>
                                <?php foreach ($pesan_list as $pesan): ?>
                                     <tr>
                                         <td>
                                             <strong><?= htmlspecialchars($pesan['nama']) ?></strong><br>
                                             <span style="font-size: 0.8rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 5px;">
                                                 <?php if (!empty($pesan['email'])): ?>
                                                     <i class="fa-regular fa-envelope" title="Email"></i> <?= htmlspecialchars($pesan['email']) ?>
                                                 <?php endif; ?>
                                                 <?php if (!empty($pesan['email']) && !empty($pesan['telepon'])): ?>
                                                     &bull;
                                                 <?php endif; ?>
                                                 <?php if (!empty($pesan['telepon'])): ?>
                                                     <i class="fa-brands fa-whatsapp" style="color: #25D366;" title="WhatsApp"></i> <?= htmlspecialchars($pesan['telepon']) ?>
                                                 <?php endif; ?>
                                             </span>
                                         </td>
                                         <td><?= htmlspecialchars($pesan['subjek']) ?></td>
                                         <td style="font-size: 0.85rem;"><?= date('d/m/Y H:i', strtotime($pesan['tanggal_kirim'])) ?></td>
                                         <td>
                                             <?php if (!empty($pesan['balasan'])): ?>
                                                 <span class="badge badge-primary" style="background-color: var(--primary-color);">Dibalas</span>
                                             <?php elseif ($pesan['status'] == 'Belum Dibaca'): ?>
                                                 <span class="badge badge-danger">Baru</span>
                                             <?php else: ?>
                                                 <span class="badge badge-success">Dibaca</span>
                                             <?php endif; ?>
                                         </td>
                                     </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; color:var(--text-muted); padding: 30px;">Belum ada pesan masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="card-wrapper">
                <div class="card-header-flex">
                    <h3><i class="fa-solid fa-newspaper"></i> Berita Terbaru</h3>
                    <a href="informasi.php" class="btn-admin btn-admin-primary" style="padding: 6px 14px; font-size: 0.8rem;">Kelola</a>
                </div>
                <div style="padding: 16px 20px;">
                    <?php if (count($berita_list) > 0): ?>
                        <ul style="list-style: none;">
                            <?php foreach ($berita_list as $berita): ?>
                                <?php
                                    $thumb_path = "../uploads/informasi/" . $berita['gambar'];
                                    $thumb_src  = (!empty($berita['gambar']) && file_exists($thumb_path))
                                        ? $thumb_path
                                        : "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 50 50'><rect width='50' height='50' fill='%23e8f5e9'/></svg>";
                                ?>
                                <li style="padding: 12px 0; border-bottom: 1px solid var(--border-color); display: flex; gap: 12px; align-items: center;">
                                    <img src="<?= $thumb_src ?>" alt="" style="width: 48px; height: 48px; border-radius: 6px; object-fit: cover; flex-shrink: 0;">
                                    <div style="flex-grow: 1; min-width: 0;">
                                        <a href="../informasi-detail.php?slug=<?= htmlspecialchars($berita['slug']) ?>" target="_blank"
                                           style="font-size: 0.88rem; font-weight: 600; color: var(--primary-color); display: block; line-height: 1.4; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <?= htmlspecialchars(strlen($berita['judul']) > 45 ? substr($berita['judul'], 0, 45) . '...' : $berita['judul']) ?>
                                        </a>
                                        <span style="font-size: 0.75rem; color: var(--text-muted);">
                                            <i class="fa-regular fa-calendar"></i>
                                            <?= date('d M Y', strtotime($berita['tanggal_posting'])) ?>
                                            &nbsp;|&nbsp;
                                            <span class="badge badge-primary" style="padding: 2px 7px; font-size: 0.7rem;"><?= htmlspecialchars($berita['kategori']) ?></span>
                                        </span>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="text-align:center; color:var(--text-muted); font-size:0.9rem; padding: 20px 0;">Belum ada berita yang diterbitkan.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        
        <div class="card-wrapper" style="margin-top: 24px;">
            <div class="card-header-flex" style="background-color: #f0fdfa;">
                <h3 style="color: var(--primary-dark);"><i class="fa-solid fa-download"></i> Cadangan Data Website (Backup)</h3>
            </div>
            <div style="padding: 24px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div style="max-width: 600px;">
                    <p style="font-size: 0.88rem; color: var(--text-muted); line-height: 1.5; margin: 0;">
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
    // Konfigurasi Grafik Chart.js
    const labels = <?= $labels_json ?>;
    const uniquesData = <?= $uniques_json ?>;

    const ctx = document.getElementById('visitorChart').getContext('2d');
    
    // Gradien warna agar grafik terlihat premium (Teal)
    const uniqueGrad = ctx.createLinearGradient(0, 0, 0, 250);
    uniqueGrad.addColorStop(0, 'rgba(13, 148, 136, 0.4)');
    uniqueGrad.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Jumlah Pengunjung (Orang)',
                    data: uniquesData,
                    borderColor: '#0d9488',
                    backgroundColor: uniqueGrad,
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3,
                    pointBackgroundColor: '#0d9488',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        font: {
                            family: 'Inter',
                            size: 11
                        }
                    }
                },
                tooltip: {
                    padding: 10,
                    bodyFont: { family: 'Inter' },
                    titleFont: { family: 'Inter', weight: 'bold' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.04)'
                    },
                    ticks: {
                        precision: 0,
                        font: { family: 'Inter' }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { family: 'Inter' }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
