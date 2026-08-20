<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'clean_old') {
        try {
            $stmt = $pdo->prepare("DELETE FROM visitor_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
            $stmt->execute();
            $deleted_rows = $stmt->rowCount();
            $_SESSION['flash_success'] = "Berhasil! Sebanyak {$deleted_rows} catatan kunjungan lama (> 30 hari lalu) telah dibersihkan.";
            header("Location: visitor_stats.php");
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal membersihkan data lama: ' . $e->getMessage();
        }
    } elseif ($_POST['action'] === 'reset_all') {
        try {
            $pdo->exec("TRUNCATE TABLE visitor_logs");
            $_SESSION['flash_success'] = 'Semua catatan kunjungan berhasil dihapus. Statistik dimulai kembali dari nol.';
            header("Location: visitor_stats.php");
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menghapus data kunjungan: ' . $e->getMessage();
        }
    }
}


if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}




try {
    $total_uniques = (int)$pdo->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs")->fetchColumn();
    $today_uniques = (int)$pdo->query("SELECT COUNT(DISTINCT ip_address) FROM visitor_logs WHERE DATE(created_at) = CURDATE()")->fetchColumn();
} catch (PDOException $e) {
    $total_uniques = $today_uniques = 0;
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




try {
    $stmt_recent = $pdo->query("
        SELECT DISTINCT ip_address, user_agent, created_at
        FROM visitor_logs 
        ORDER BY created_at DESC 
        LIMIT 15
    ");
    $recent_visits = $stmt_recent->fetchAll();
} catch (PDOException $e) {
    $recent_visits = [];
}




function get_friendly_user_agent($user_agent) {
    if (empty($user_agent) || $user_agent === 'Unknown') return 'Perangkat Lain';
    
    $browser = 'Browser';
    if (preg_match('/chrome|crios/i', $user_agent)) {
        $browser = 'Chrome';
    } elseif (preg_match('/safari/i', $user_agent) && !preg_match('/chrome|crios/i', $user_agent)) {
        $browser = 'Safari';
    } elseif (preg_match('/firefox|iceweasel/i', $user_agent)) {
        $browser = 'Firefox';
    } elseif (preg_match('/edge|edg/i', $user_agent)) {
        $browser = 'Edge';
    } elseif (preg_match('/opera|opr/i', $user_agent)) {
        $browser = 'Opera';
    }
    
    $os = '';
    if (preg_match('/android/i', $user_agent)) {
        $os = 'HP Android';
    } elseif (preg_match('/iphone|ipad|ipod/i', $user_agent)) {
        $os = 'HP iPhone / iPad';
    } elseif (preg_match('/windows|win32/i', $user_agent)) {
        $os = 'Laptop / Komputer Windows';
    } elseif (preg_match('/macintosh|mac os x/i', $user_agent)) {
        $os = 'Laptop Mac / iMac';
    } elseif (preg_match('/linux/i', $user_agent)) {
        $os = 'Komputer Linux';
    }
    
    if (empty($os)) {
        return $browser;
    }
    
    return "$os ($browser)";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik Kunjungan - Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../favicon.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="../css/admin.css?v=<?= time() ?>">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            margin: auto;
            height: 320px;
            width: 100%;
        }
        .visitor-grid {
            display: grid;
            grid-template-columns: 1.3fr 0.7fr;
            gap: 24px;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        @media (max-width: 992px) {
            .visitor-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr !important;
            }
        }
        .btn-action-clean {
            background-color: var(--primary-light);
            color: white;
            border: 1px solid var(--primary-color);
        }
        .btn-action-clean:hover {
            background-color: var(--primary-color);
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

            
            <div class="stats-grid">
                <div class="stat-card" style="border-left-color: var(--success); padding: 28px;">
                    <div class="stat-info">
                        <h4>Total Pengunjung (Orang)</h4>
                        <h3><?= number_format($total_uniques) ?> <span style="font-size: 1.1rem; font-weight: normal; color: var(--text-muted);">orang</span></h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 5px;">Total keseluruhan orang berbeda yang pernah membuka website</p>
                    </div>
                    <div class="stat-icon" style="width: 64px; height: 64px; font-size: 2rem;">
                        <i class="fa-solid fa-users" style="color: var(--success);"></i>
                    </div>
                </div>

                <div class="stat-card" style="border-left-color: #6366f1; padding: 28px;">
                    <div class="stat-info">
                        <h4>Pengunjung Hari Ini</h4>
                        <h3><?= number_format($today_uniques) ?> <span style="font-size: 1.1rem; font-weight: normal; color: var(--text-muted);">orang</span></h3>
                        <p style="font-size: 0.82rem; color: var(--text-muted); margin-top: 5px;">Jumlah orang berbeda yang berkunjung khusus hari ini</p>
                    </div>
                    <div class="stat-icon" style="width: 64px; height: 64px; font-size: 2rem;">
                        <i class="fa-solid fa-user-check" style="color: #6366f1;"></i>
                    </div>
                </div>
            </div>

            
            <div class="card-wrapper" style="padding: 24px; margin-bottom: 24px;">
                <h3 style="margin-bottom: 10px; color: var(--primary-color); font-weight: 700; font-size: 1.15rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-chart-area"></i> Grafik Pengunjung (14 Hari Terakhir)
                </h3>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;">
                    Grafik di bawah ini menunjukkan jumlah orang yang berkunjung ke website Anda setiap harinya.
                </p>
                <div class="chart-container">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

            
            <div class="visitor-grid">
                
                
                <div class="card-wrapper">
                    <div class="card-header-flex">
                        <h3><i class="fa-solid fa-clock-rotate-left"></i> 15 Pengunjung Terakhir</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Waktu Kunjungan</th>
                                    <th>Identitas (Alamat IP)</th>
                                    <th>Menggunakan Perangkat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($recent_visits) > 0): ?>
                                    <?php foreach ($recent_visits as $visit): ?>
                                        <tr>
                                            <td style="font-size: 0.85rem; white-space: nowrap;">
                                                <?= date('d/m/Y H:i', strtotime($visit['created_at'])) ?> WIB
                                            </td>
                                            <td style="font-family: monospace; font-size: 0.88rem;">
                                                <?= htmlspecialchars($visit['ip_address']) ?>
                                            </td>
                                            <td style="font-size: 0.88rem;" title="<?= htmlspecialchars($visit['user_agent']) ?>">
                                                <?= htmlspecialchars(get_friendly_user_agent($visit['user_agent'])) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada catatan kunjungan yang masuk.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <div>
                    <div class="card-wrapper">
                        <div class="card-header-flex" style="background-color: #fdf2f8;">
                            <h3 style="color: #be185d;"><i class="fa-solid fa-screwdriver-wrench"></i> Kelola Catatan Kunjungan</h3>
                        </div>
                        <div style="padding: 20px 24px;">
                            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 20px; line-height: 1.5;">
                                Sistem ini mencatat setiap orang yang membuka website Anda. Agar penyimpanan website tidak penuh dan website tetap berjalan cepat, Anda disarankan menghapus catatan lama secara berkala.
                            </p>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                
                                <form action="visitor_stats.php" method="POST" id="formCleanOld">
                                    <input type="hidden" name="action" value="clean_old">
                                    <button type="button" class="btn-admin btn-action-clean" style="width: 100%; justify-content: center;" onclick="confirmCleanOld()">
                                        <i class="fa-solid fa-broom"></i> Hapus Catatan > 30 Hari Lalu
                                    </button>
                                </form>

                                
                                <form action="visitor_stats.php" method="POST" id="formResetAll">
                                    <input type="hidden" name="action" value="reset_all">
                                    <button type="button" class="btn-admin btn-admin-danger" style="width: 100%; justify-content: center;" onclick="confirmResetAll()">
                                        <i class="fa-solid fa-trash-can"></i> Hapus Semua Catatan Kunjungan
                                    </button>
                                </form>
                            </div>
                        </div>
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
    
    // Gradien warna agar grafik terlihat premium (Hijau/Emerald)
    const uniqueGrad = ctx.createLinearGradient(0, 0, 0, 300);
    uniqueGrad.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
    uniqueGrad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Jumlah Pengunjung (Orang)',
                    data: uniquesData,
                    borderColor: '#10b981',
                    backgroundColor: uniqueGrad,
                    fill: true,
                    tension: 0.3,
                    borderWidth: 3,
                    pointBackgroundColor: '#10b981',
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
                            size: 12
                        }
                    }
                },
                tooltip: {
                    padding: 12,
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

    // Peringatan konfirmasi hapus catatan lama
    function confirmCleanOld() {
        Swal.fire({
            title: 'Hapus Catatan Lama?',
            text: 'Apakah Anda yakin ingin menghapus catatan kunjungan yang sudah lebih dari 30 hari? Catatan pengunjung baru tidak akan ikut terhapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0d9488',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formCleanOld').submit();
            }
        });
    }

    // Peringatan konfirmasi hapus semua catatan
    function confirmResetAll() {
        Swal.fire({
            title: 'Hapus Seluruh Catatan?',
            text: 'Tindakan ini akan mengosongkan semua catatan kunjungan dari awal. Angka statistik di atas akan dimulai kembali dari nol (0). Anda yakin?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formResetAll').submit();
            }
        });
    }
</script>

</body>
</html>
