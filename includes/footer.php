<?php

require_once __DIR__ . '/../config/database.php';


try {
    $stmt_footer = $pdo->query("SELECT alamat, telepon, email, nama_sekolah, facebook, instagram, youtube FROM profil WHERE id = 1");
    $profil_footer = $stmt_footer->fetch();
} catch (PDOException $e) {
    $profil_footer = [
        'nama_sekolah' => 'MI Sirojul Huda',
        'alamat' => 'Kp. Pasir Ipis Rt/Rw 017/004 Des. SituDaun Kec. Tenjolaya Kab. Bogor',
        'telepon' => '0251-8245678',
        'email' => 'info@misirojulhuda.sch.id',
        'facebook' => '#',
        'instagram' => '#',
        'youtube' => '#'
    ];
}
?>

    
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="img/logo.png" alt="Logo" class="footer-logo-img" style="height: 38px; width: auto; object-fit: contain; background: white; padding: 3px; border-radius: 6px;">
                        <span><?= htmlspecialchars($profil_footer['nama_sekolah']) ?></span>
                    </div>
                    <p class="footer-desc">
                        Lembaga pendidikan dasar Islam yang bertekad membangun potensi akademis dan akhlak karimah peserta didik secara terpadu.
                    </p>
                    <div class="social-links" style="display: flex; gap: 15px; font-size: 1.2rem;">
                        <?php if (!empty($profil_footer['facebook']) && $profil_footer['facebook'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($profil_footer['facebook']) ?>" target="_blank" style="color: var(--accent-color);" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($profil_footer['instagram']) && $profil_footer['instagram'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($profil_footer['instagram']) ?>" target="_blank" style="color: var(--accent-color);" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($profil_footer['youtube']) && $profil_footer['youtube'] !== '#'): ?>
                            <a href="<?= htmlspecialchars($profil_footer['youtube']) ?>" target="_blank" style="color: var(--accent-color);" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="footer-links">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="index.php"><i class="fa-solid fa-chevron-right" style="font-size: 0.8rem; margin-right: 5px;"></i> Home</a></li>
                        <li><a href="profil.php"><i class="fa-solid fa-chevron-right" style="font-size: 0.8rem; margin-right: 5px;"></i> Profil Madrasah</a></li>
                        <li><a href="informasi.php"><i class="fa-solid fa-chevron-right" style="font-size: 0.8rem; margin-right: 5px;"></i> Berita & Kegiatan</a></li>
                        <li><a href="galeri.php"><i class="fa-solid fa-chevron-right" style="font-size: 0.8rem; margin-right: 5px;"></i> Galeri Dokumentasi</a></li>
                        <li><a href="kontak.php"><i class="fa-solid fa-chevron-right" style="font-size: 0.8rem; margin-right: 5px;"></i> Hubungi Kami</a></li>
                    </ul>
                </div>

                
                <div class="footer-info">
                    <h4>Hubungi Kami</h4>
                    <p><i class="fa-solid fa-location-dot" style="margin-right: 10px; color: var(--accent-color);"></i> <?= htmlspecialchars($profil_footer['alamat']) ?></p>
                    <p><i class="fa-solid fa-phone" style="margin-right: 10px; color: var(--accent-color);"></i> <?= htmlspecialchars($profil_footer['telepon']) ?></p>
                    <p><i class="fa-solid fa-envelope" style="margin-right: 10px; color: var(--accent-color);"></i> <?= htmlspecialchars($profil_footer['email']) ?></p>
                </div>
            </div>

            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($profil_footer['nama_sekolah']) ?></p>
            </div>
        </div>
    </footer>

    
    <div class="scroll-top" id="scrollTop">
        <i class="fa-solid fa-arrow-up"></i>
    </div>

    <script>
        // Scroll to Top functionality
        const scrollTop = document.getElementById('scrollTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollTop.classList.add('visible');
            } else {
                scrollTop.classList.remove('visible');
            }
        });

        scrollTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

    
    <div class="lightbox" id="lightbox">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <img class="lightbox-content" id="lightboxImage">
    </div>
    <script src="assets/js/lightbox.js"></script>

    <script>
        // Scroll Reveal Animation
        const revealElements = document.querySelectorAll(
            '.section-header, .keunggulan-card, .news-card, .gallery-item, ' +
            '.counter-item, .welcome-grid, .kontak-grid, .visi-card, .misi-card, ' +
            '.history-card, .facility-card, .detail-layout, .sidebar-box'
        );

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal', 'visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        revealElements.forEach(el => {
            el.classList.add('reveal');
            revealObserver.observe(el);
        });
    </script>

</body>
</html>
