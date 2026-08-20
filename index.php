<?php

require_once 'config/database.php';
include 'includes/header.php';


try {
    $stmt_profil = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil = $stmt_profil->fetch();
} catch (PDOException $e) {
    $profil = null;
}


try {
    $stmt_berita = $pdo->query("SELECT * FROM informasi ORDER BY tanggal_posting DESC LIMIT 3");
    $berita_list = $stmt_berita->fetchAll();
} catch (PDOException $e) {
    $berita_list = [];
}


try {
    $stmt_galeri = $pdo->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC LIMIT 4");
    $galeri_list = $stmt_galeri->fetchAll();
} catch (PDOException $e) {
    $galeri_list = [];
}


try {
    $stmt_statistik = $pdo->query("SELECT * FROM statistik WHERE id = 1");
    $statistik = $stmt_statistik->fetch();
} catch (PDOException $e) {
    
    $statistik = [
        'siswa_aktif' => 350,
        'tenaga_pengajar' => 24,
        'prestasi_diraih' => 40,
        'tahun_berdiri' => 38
    ];
}
?>


<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Membentuk Generasi <span>Islami &amp; Berprestasi</span></h1>
            <p>Selamat datang di <?= htmlspecialchars($profil ? $profil['nama_sekolah'] : 'MI Sirojul Huda') ?>. Kami memadukan nilai keagamaan yang kuat, keunggulan akademis, serta bimbingan karakter guna mempersiapkan putra‑putri Anda menghadapi tantangan masa depan.</p>
            <div class="hero-actions">
                <a href="profil.php" class="btn btn-primary"><i class="fa-solid fa-graduation-cap"></i> Lihat Profil</a>
                <a href="kontak.php" class="btn btn-outline"><i class="fa-solid fa-envelope"></i> Hubungi Kami</a>
            </div>
    </div>
</section>


<?php if ($profil): ?>
<section class="welcome-section">
    <div class="container">
        <div class="welcome-grid">
            <div class="welcome-img-wrapper">
                <?php
                $foto_kepala_path = "uploads/profil/" . $profil['foto_kepala'];
                if (!empty($profil['foto_kepala']) && file_exists($foto_kepala_path)) {
                    $src = $foto_kepala_path;
                } else {
                    $src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 300 400' fill='%230369a1'><rect width='300' height='400' fill='%23e0f2fe'/><circle cx='150' cy='150' r='60' fill='%230369a1'/><path d='M50 320 C 50 220, 250 220, 250 320 Z' fill='%230369a1'/><text x='150' y='370' font-family='Arial' font-size='18' fill='%23075985' text-anchor='middle' font-weight='bold'>Kepala Madrasah</text></svg>";
                }
                ?>
                <img src="<?= $src ?>" alt="Kepala Sekolah" class="welcome-img" style="object-position: top center; cursor: pointer;" loading="lazy" onclick="openLightbox('<?= $src ?>')">
            </div>
            <div class="welcome-content">
                <h3>Sambutan Kepala Madrasah</h3>
                <div class="welcome-title"><?= htmlspecialchars($profil['nama_sekolah']) ?></div>
                <div class="welcome-text">
                    <p>"<?= htmlspecialchars($profil['sambutan_kepala']) ?>"</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="counter-section">
    <div class="container">
        <div class="counter-grid">
            <div class="counter-item">
                <div class="counter-icon"><i class="fa-solid fa-user-graduate"></i></div>
                <div class="counter-number" data-target="<?= $statistik['siswa_aktif'] ?>">0</div>
                <div class="counter-label">Siswa Aktif</div>
            </div>
            <div class="counter-item">
                <div class="counter-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div class="counter-number" data-target="<?= $statistik['tenaga_pengajar'] ?>">0</div>
                <div class="counter-label">Tenaga Pengajar</div>
            </div>
            <div class="counter-item">
                <div class="counter-icon"><i class="fa-solid fa-trophy"></i></div>
                <div class="counter-number" data-target="<?= $statistik['prestasi_diraih'] ?>">0</div>
                <div class="counter-label">Prestasi Diraih</div>
            </div>
            <div class="counter-item">
                <div class="counter-icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="counter-number" data-target="<?= $statistik['tahun_berdiri'] ?>">0</div>
                <div class="counter-label">Tahun Berdiri</div>
            </div>
        </div>
    </div>
</section>


<section class="keunggulan-section">
    <div class="container">
        <div class="section-header">
            <h2>Keunggulan Madrasah</h2>
            <p>Mengapa MI Sirojul Huda menjadi pilihan terbaik bagi masa depan putra‑putri Anda?</p>
        </div>
        <div class="keunggulan-grid">
            
            <div class="keunggulan-card">
                <div class="keunggulan-icon"><i class="fa-solid fa-book-open-reader"></i></div>
                <h4>Kurikulum Terintegrasi</h4>
                <p>Perpaduan kurikulum nasional Kemenag &amp; Kemendikbud dengan muatan lokal keagamaan yang kuat.</p>
            </div>
            
            <div class="keunggulan-card">
                <div class="keunggulan-icon"><i class="fa-solid fa-user-graduate"></i></div>
                <h4>Pengembangan Bakat</h4>
                <p>Membina minat, bakat, dan potensi siswa melalui berbagai kegiatan positif untuk melatih kedisiplinan, ketangkasan fisik, serta rasa percaya diri anak sejak dini.</p>
            </div>
            
            <div class="keunggulan-card">
                <div class="keunggulan-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h4>Lingkungan Nyaman</h4>
                <p>Menyediakan ruang belajar yang bersih, tertib, dan aman guna mendukung kenyamanan serta keceriaan anak-anak dalam menuntut ilmu setiap hari.</p>
            </div>
        </div>
    </div>
</section>


<section class="news-section">
    <div class="container">
        <div class="section-header">
            <h2>Berita &amp; Kegiatan Terbaru</h2>
            <p>Ikuti perkembangan informasi, pengumuman penting, dan agenda kegiatan di Madrasah kami.</p>
        </div>
        <div class="news-grid">
            <?php if (count($berita_list) > 0): ?>
                <?php foreach ($berita_list as $berita): ?>
                    <article class="news-card">
                        <div class="news-img-wrapper">
                            <span class="news-category"><?= htmlspecialchars($berita['kategori']) ?></span>
                            <?php
                            $gbr_path = "uploads/informasi/" . $berita['gambar'];
                            if (!empty($berita['gambar']) && file_exists($gbr_path)) {
                                $img_src = $gbr_path;
                            } else {
                                $img_src = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 250' fill='%230369a1'><rect width='400' height='250' fill='%23e0f2fe'/><text x='50%' y='50%' font-family='Arial' font-size='20' fill='%23075985' text-anchor='middle' font-weight='bold'>" . rawurlencode($berita['kategori']) . "</text></svg>";
                            }
                            ?>
                            <img src="<?= $img_src ?>" alt="<?= htmlspecialchars($berita['judul']) ?>" class="news-img" loading="lazy" style="cursor: pointer;" onclick="openLightbox('<?= $img_src ?>')">
                        </div>
                        <div class="news-body">
                            <div class="news-meta">
                                <span><i class="fa-regular fa-calendar" style="margin-right: 5px;"></i> <?= date('d M Y', strtotime($berita['tanggal_posting'])) ?></span>
                                <span><i class="fa-regular fa-user" style="margin-right: 5px;"></i> Admin</span>
                            </div>
                            <h3 class="news-title"><?= htmlspecialchars($berita['judul']) ?></h3>
                            <p class="news-excerpt"><?= htmlspecialchars(strlen(strip_tags($berita['konten'])) > 120 ? substr(strip_tags($berita['konten']), 0, 120) . '...' : strip_tags($berita['konten'])) ?></p>
                            <a href="informasi-detail.php?slug=<?= htmlspecialchars($berita['slug']) ?>" class="read-more">Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1; color: var(--text-muted);">Belum ada informasi terbaru.</p>
            <?php endif; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="informasi.php" class="btn btn-primary">Lihat Semua Berita</a>
        </div>
    </div>
</section>


<section class="gallery-section">
    <div class="container">
        <div class="section-header">
            <h2>Galeri Madrasah</h2>
            <p>Dokumentasi foto aktivitas, suasana belajar mengajar, serta prestasi siswa.</p>
        </div>
        <div class="gallery-grid">
            <?php if (count($galeri_list) > 0): ?>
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
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1; color: var(--text-muted);">Belum ada dokumentasi galeri.</p>
            <?php endif; ?>
        </div>
        <div style="text-align: center;">
            <a href="galeri.php" class="btn btn-outline">Kunjungi Galeri Lengkap</a>
        </div>
    </div>
</section>



<script>
// Counter Animasi — jalan saat elemen masuk viewport
const counters = document.querySelectorAll('.counter-number');

const animateCounter = (el) => {
    const target = +el.getAttribute('data-target');
    const duration = 1800;
    const step = target / (duration / 16);
    let current = 0;

    const update = () => {
        current += step;
        if (current < target) {
            el.textContent = Math.floor(current);
            requestAnimationFrame(update);
        } else {
            el.textContent = target;
        }
    };
    update();
};

// Pakai IntersectionObserver biar animasi jalan pas di-scroll ke sana
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
            entry.target.classList.add('counted');
            animateCounter(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(counter => observer.observe(counter));
</script>

<?php include 'includes/footer.php'; ?>
