<?php

require_once 'config/database.php';
include 'includes/header.php';


$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
    header("Location: informasi.php");
    exit;
}


try {
    $stmt = $pdo->prepare("SELECT * FROM informasi WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);
    $berita = $stmt->fetch();
} catch (PDOException $e) {
    $berita = null;
}


if (!$berita) {
    echo "
    <section style='padding: 100px 0; text-align: center;'>
        <div class='container'>
            <div style='font-size: 4rem; color: var(--danger); margin-bottom: 20px;'><i class='fa-solid fa-triangle-exclamation'></i></div>
            <h2>Informasi Tidak Ditemukan</h2>
            <p style='color: var(--text-muted); margin-top: 10px;'>Maaf, halaman informasi yang Anda cari tidak tersedia atau telah dihapus.</p>
            <a href='informasi.php' class='btn btn-primary' style='margin-top: 25px;'>Kembali ke Berita</a>
        </div>
    </section>";
    include 'includes/footer.php';
    exit;
}


try {
    $stmt_recent = $pdo->prepare("SELECT * FROM informasi WHERE id != :id ORDER BY tanggal_posting DESC LIMIT 4");
    $stmt_recent->execute(['id' => $berita['id']]);
    $recent_posts = $stmt_recent->fetchAll();
} catch (PDOException $e) {
    $recent_posts = [];
}
?>

    
    <section style="background-color: var(--bg-light); padding: 60px 0;">
        <div class="container">
            <div class="detail-layout">
                
                
                <main class="detail-main">
                    <div style="margin-bottom: 10px;">
                        <span class="badge badge-primary"><?= htmlspecialchars($berita['kategori']) ?></span>
                    </div>
                    
                    <h1 class="detail-title"><?= htmlspecialchars($berita['judul']) ?></h1>
                    
                    <div class="detail-meta">
                        <span><i class="fa-regular fa-calendar" style="margin-right: 5px;"></i> <?= date('d F Y H:i', strtotime($berita['tanggal_posting'])) ?> WIB</span>
                        <span style="margin-left: 20px;"><i class="fa-regular fa-user" style="margin-right: 5px;"></i> Diunggah oleh: Admin</span>
                    </div>

                    <div class="detail-img-wrapper">
                        <?php 
                            $gbr_path = "uploads/informasi/" . $berita['gambar'];
                            if (!empty($berita['gambar']) && file_exists($gbr_path)) {
                                $img_src = $gbr_path;
                            } else {
                                $img_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 450' fill='%230369a1'><rect width='800' height='450' fill='%23e0f2fe'/><text x='50%' y='50%' font-family='Arial' font-size='30' fill='%23075985' text-anchor='middle' font-weight='bold'>Madrasah Ibtidaiyah</text></svg>";
                            }
                        ?>
                        <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($berita['judul']) ?>" class="detail-img" loading="lazy" style="cursor: pointer;" onclick="openLightbox('<?= $img_src ?>')">
                    </div>

                    <div class="detail-content">
                        <?php 
                            
                            $paragraphs = explode("\n", $berita['konten']);
                            foreach ($paragraphs as $p) {
                                if (trim($p) !== '') {
                                    echo "<p>" . htmlspecialchars(trim($p)) . "</p>";
                                }
                            }
                        ?>
                    </div>

                    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                        <a href="informasi.php" class="btn btn-outline" style="padding: 8px 20px; font-size: 0.9rem;"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <span style="font-size: 0.9rem; color: var(--text-muted);">Bagikan:</span>
                            <a href="https://api.whatsapp.com/send?text=<?= urlencode($berita['judul'] . ' - ' . (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>" target="_blank" style="color: #25D366; font-size: 1.2rem;"><i class="fa-brands fa-whatsapp"></i></a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>" target="_blank" style="color: #1877F2; font-size: 1.2rem;"><i class="fa-brands fa-facebook"></i></a>
                        </div>
                    </div>
                </main>

                
                <aside class="detail-sidebar">
                    
                    <?php if (count($recent_posts) > 0): ?>
                    <div class="sidebar-box">
                        <h4>Informasi Lainnya</h4>
                        <ul class="recent-list">
                            <?php foreach ($recent_posts as $recent): ?>
                                <li class="recent-item">
                                    <?php 
                                        $r_gbr_path = "uploads/informasi/" . $recent['gambar'];
                                        if (!empty($recent['gambar']) && file_exists($r_gbr_path)) {
                                            $r_img_src = $r_gbr_path;
                                        } else {
                                            $r_img_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' fill='%230369a1'><rect width='100' height='100' fill='%23e0f2fe'/></svg>";
                                        }
                                    ?>
                                    <img src="<?= $r_img_src ?>" alt="" class="recent-item-img" loading="lazy">
                                    <div>
                                        <a href="informasi-detail.php?slug=<?= htmlspecialchars($recent['slug']) ?>" class="recent-item-title"><?= htmlspecialchars(substr($recent['judul'], 0, 45)) ?>...</a>
                                        <div class="recent-item-date"><?= date('d M Y', strtotime($recent['tanggal_posting'])) ?></div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    
                    <div class="sidebar-box" style="background-color: var(--primary-color); color: var(--white); text-align: center;">
                        <h4 style="color: var(--accent-color); border-bottom: 2px solid rgba(255,255,255,0.1); margin-bottom: 15px;">Butuh Bantuan?</h4>
                        <p style="font-size: 0.95rem; opacity: 0.9; margin-bottom: 20px;">Punya pertanyaan seputar PPDB atau program madrasah? Segera hubungi kami.</p>
                        <a href="kontak.php" class="btn btn-outline" style="border-color: var(--white); color: var(--white); width: 100%; display: block;">Hubungi Kami</a>
                    </div>
                </aside>

            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
