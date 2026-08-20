<?php

require_once 'config/database.php';
include 'includes/header.php';


$limit = 12; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;


try {
    $total_rows = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
    $total_pages = ceil($total_rows / $limit);
} catch (PDOException $e) {
    $total_rows = 0;
    $total_pages = 0;
}


try {
    $stmt = $pdo->prepare("SELECT * FROM galeri ORDER BY tanggal_upload DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $galeri_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $galeri_list = [];
}
?>

    
    <section class="profile-page-hero" >
        <div class="container">
            <h1>Galeri Dokumentasi</h1>
            <p>Koleksi foto kegiatan, sarana prasarana, dan momen-momen berharga di <?= htmlspecialchars($nama_sekolah_header) ?>.</p>
        </div>
    </section>

    
    <section class="gallery-section">
        <div class="container">
            <?php if (count($galeri_list) > 0): ?>
                <div class="gallery-grid">
                    <?php foreach ($galeri_list as $foto): ?>
                        <div class="gallery-item" onclick="openLightbox('<?= !empty($foto['nama_file']) && file_exists('uploads/galeri/' . $foto['nama_file']) ? 'uploads/galeri/' . $foto['nama_file'] : 'data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 400\' fill=\'%230369a1\'><rect width=\'400\' height=\'400\' fill=\'%23e0f2fe\'/><text x=\'50%\' y=\'50%\' font-family=\'Arial\' font-size=\'20\' fill=\'%23075985\' text-anchor=\'middle\' font-weight=\'bold\'>Foto Galeri</text></svg>' ?>')">
                            <?php 
                                $foto_path = "uploads/galeri/" . $foto['nama_file'];
                                if (!empty($foto['nama_file']) && file_exists($foto_path)) {
                                    $f_src = $foto_path;
                                } else {
                                    $f_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400' fill='%230369a1'><rect width='400' height='400' fill='%23e0f2fe'/><text x='50%' y='50%' font-family='Arial' font-size='20' fill='%23075985' text-anchor='middle' font-weight='bold'>Dokumentasi</text></svg>";
                                }
                            ?>
                            <img src="<?= $f_src ?>" alt="<?= htmlspecialchars($foto['judul']) ?>" class="gallery-photo" loading="lazy">
                            <div class="gallery-overlay">
                                <h4><?= htmlspecialchars($foto['judul']) ?></h4>
                                <span style="color: var(--accent-color); font-size: 0.85rem;"><i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="galeri.php?page=<?= $page - 1 ?>" class="page-item"><i class="fa-solid fa-chevron-left"></i></a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="galeri.php?page=<?= $i ?>" class="page-item <?= ($page == $i) ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="galeri.php?page=<?= $page + 1 ?>" class="page-item"><i class="fa-solid fa-chevron-right"></i></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div style="text-align: center; padding: 80px 0;">
                    <div style="font-size: 3.5rem; color: var(--text-muted); margin-bottom: 20px;"><i class="fa-solid fa-images"></i></div>
                    <h3>Galeri Foto Kosong</h3>
                    <p style="color: var(--text-muted); margin-top: 8px;">Belum ada dokumentasi foto kegiatan yang diunggah.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>



<?php include 'includes/footer.php'; ?>
