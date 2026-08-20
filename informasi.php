<?php

require_once 'config/database.php';
include 'includes/header.php';


$limit = 6; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';


$query_str = "SELECT * FROM informasi WHERE 1=1";
$params = [];

if ($search !== '') {
    $query_str .= " AND (judul LIKE :search_judul OR konten LIKE :search_konten)";
    $params['search_judul'] = "%$search%";
    $params['search_konten'] = "%$search%";
}

if ($category !== '' && in_array($category, ['Berita', 'Pengumuman', 'Kegiatan'])) {
    $query_str .= " AND kategori = :kategori";
    $params['kategori'] = $category;
}


try {
    
    $count_query = str_replace("SELECT *", "SELECT COUNT(*)", $query_str);
    $stmt_count = $pdo->prepare($count_query);
    $stmt_count->execute($params);
    $total_rows = $stmt_count->fetchColumn();
    $total_pages = ceil($total_rows / $limit);
} catch (PDOException $e) {
    $total_rows = 0;
    $total_pages = 0;
}


$query_str .= " ORDER BY tanggal_posting DESC LIMIT :limit OFFSET :offset";

try {
    $stmt = $pdo->prepare($query_str);
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    foreach ($params as $key => $val) {
        $stmt->bindValue(":$key", $val);
    }
    $stmt->execute();
    $informasi_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $informasi_list = [];
}
?>

    
    <section class="profile-page-hero" >
        <div class="container">
            <h1>Informasi & Kegiatan</h1>
            <p>Dapatkan update info terbaru, pengumuman sekolah, serta agenda kegiatan madrasah.</p>
        </div>
    </section>

    
    <section style="background-color: var(--white); padding: 40px 0 20px;">
        <div class="container">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; border-bottom: 2px solid var(--bg-light); padding-bottom: 30px;">
                
                <div class="category-tabs">
                    <a href="informasi.php?search=<?= urlencode($search) ?>" class="category-tab <?= ($category === '') ? 'active' : '' ?>">Semua</a>
                    <a href="informasi.php?kategori=Berita&search=<?= urlencode($search) ?>" class="category-tab <?= ($category === 'Berita') ? 'active' : '' ?>">Berita</a>
                    <a href="informasi.php?kategori=Pengumuman&search=<?= urlencode($search) ?>" class="category-tab <?= ($category === 'Pengumuman') ? 'active' : '' ?>">Pengumuman</a>
                    <a href="informasi.php?kategori=Kegiatan&search=<?= urlencode($search) ?>" class="category-tab <?= ($category === 'Kegiatan') ? 'active' : '' ?>">Kegiatan</a>
                </div>

                
                <form action="informasi.php" method="GET" class="search-form-group">
                    <?php if ($category !== ''): ?>
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($category) ?>">
                    <?php endif; ?>
                    <div class="search-input-wrapper">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" name="search" placeholder="Cari berita atau pengumuman..." value="<?= htmlspecialchars($search) ?>" class="form-control-search">
                    </div>
                    <button type="submit" class="btn btn-primary search-btn">Cari</button>
                </form>
            </div>
        </div>
    </section>

    
    <section class="news-section" style="padding-top: 40px;">
        <div class="container">
            <?php if (count($informasi_list) > 0): ?>
                <div class="news-grid">
                    <?php foreach ($informasi_list as $info): ?>
                        <article class="news-card">
                            <div class="news-img-wrapper">
                                <span class="news-category"><?= htmlspecialchars($info['kategori']) ?></span>
                                <?php 
                                    $gbr_path = "uploads/informasi/" . $info['gambar'];
                                    if (!empty($info['gambar']) && file_exists($gbr_path)) {
                                        $img_src = $gbr_path;
                                    } else {
                                        $img_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 250' fill='%230369a1'><rect width='400' height='250' fill='%23e0f2fe'/><text x='50%' y='50%' font-family='Arial' font-size='20' fill='%23075985' text-anchor='middle' font-weight='bold'>" . rawurlencode($info['kategori']) . "</text></svg>";
                                    }
                                ?>
                                <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($info['judul']) ?>" class="news-img" loading="lazy" style="cursor: pointer;" onclick="openLightbox('<?= $img_src ?>')">
                            </div>
                            <div class="news-body">
                                <div class="news-meta">
                                    <span><i class="fa-regular fa-calendar" style="margin-right: 5px;"></i> <?= date('d M Y', strtotime($info['tanggal_posting'])) ?></span>
                                    <span><i class="fa-regular fa-user" style="margin-right: 5px;"></i> Admin</span>
                                </div>
                                <h3 class="news-title"><?= htmlspecialchars($info['judul']) ?></h3>
                                <p class="news-excerpt">
                                    <?= htmlspecialchars(substr(strip_tags($info['konten']), 0, 120)) ?>...
                                </p>
                                <a href="informasi-detail.php?slug=<?= htmlspecialchars($info['slug']) ?>" class="read-more">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        
                        <?php if ($page > 1): ?>
                            <a href="informasi.php?page=<?= $page - 1 ?>&kategori=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>" class="page-item"><i class="fa-solid fa-chevron-left"></i></a>
                        <?php endif; ?>

                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="informasi.php?page=<?= $i ?>&kategori=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>" class="page-item <?= ($page == $i) ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        
                        <?php if ($page < $total_pages): ?>
                            <a href="informasi.php?page=<?= $page + 1 ?>&kategori=<?= urlencode($category) ?>&search=<?= urlencode($search) ?>" class="page-item"><i class="fa-solid fa-chevron-right"></i></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div style="text-align: center; padding: 60px 0;">
                    <div style="font-size: 3rem; color: var(--text-muted); margin-bottom: 20px;"><i class="fa-solid fa-box-open"></i></div>
                    <h3>Pencarian Tidak Ditemukan</h3>
                    <p style="color: var(--text-muted); margin-top: 8px;">Maaf, tidak ada berita atau pengumuman yang cocok dengan pencarian Anda.</p>
                    <a href="informasi.php" class="btn btn-primary" style="margin-top: 20px;">Kembali</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
