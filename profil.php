<?php

require_once 'config/database.php';
include 'includes/header.php';


try {
    $stmt = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil = $stmt->fetch();
} catch (PDOException $e) {
    $profil = [
        'nama_sekolah' => 'MI Sirojul Huda',
        'sejarah' => 'MI Sirojul Huda didirikan pada tahun 1985 oleh para tokoh agama dan masyarakat setempat yang peduli akan pentingnya pendidikan agama bagi anak-anak tingkat dasar. Berawal dari bangunan sederhana dengan 3 ruang kelas, kini madrasah kami telah berkembang menjadi lembaga pendidikan terakreditasi A.',
        'visi' => 'Terwujudnya generasi Islam yang berakhlak mulia, cerdas, berprestasi, dan berwawasan lingkungan.',
        'misi' => "1. Menyelenggarakan pendidikan dasar Islam yang seimbang antara IPTEK dan IMTAQ.\r\n2. Membina akhlak karimah melalui pembiasaan ibadah harian.\r\n3. Mengembangkan minat, bakat, dan potensi akademis maupun non-akademis peserta didik.\r\n4. Mewujudkan lingkungan sekolah yang bersih, sehat, rindang, dan bernuansa islami."
    ];
}
?>

    
    <section class="profile-page-hero">
        <div class="container">
            <h1>Profil Madrasah</h1>
            <p>Mengenal lebih dekat <?= htmlspecialchars($profil ? $profil['nama_sekolah'] : 'MI Sirojul Huda') ?>, visi misi, serta sarana penunjang pendidikan.</p>
        </div>
    </section>

    
    <section style="background-color: var(--bg-light); padding: var(--section-padding, 60px 0);">
        <div class="container">
            <div class="section-header">
                <h2>Sejarah Singkat</h2>
                <p>Bagaimana MI Sirojul Huda didirikan, bertumbuh, dan mengabdi untuk masyarakat.</p>
            </div>
            
            <div class="history-card">
                <div style="display: flex; justify-content: center; margin-bottom: 30px;">
                    <div style="width: 80px; height: 80px; border-radius: 50%; background-color: var(--bg-tint); color: var(--primary-color); display: flex; justify-content: center; align-items: center; font-size: 2rem;">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                </div>
                
                <?php 
                    $paragraf = explode("\r\n", $profil['sejarah']);
                    foreach ($paragraf as $p):
                        if (trim($p) != ''):
                ?>
                            <p><?= htmlspecialchars($p) ?></p>
                <?php 
                        endif;
                    endforeach; 
                ?>
            </div>
        </div>
    </section>

    
    <section style="background-color: var(--white); padding: var(--section-padding, 80px 0);">
        <div class="container">
            <div class="visimisi-grid">
                
                <div class="visi-card">
                    <h3><i class="fa-solid fa-eye"></i> Visi Madrasah</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.95rem;">Tujuan besar jangka panjang madrasah kami:</p>
                    <div class="visi-text">
                        "<?= htmlspecialchars($profil['visi']) ?>"
                    </div>
                </div>

                
                <div class="misi-card">
                    <h3><i class="fa-solid fa-bullseye"></i> Misi Madrasah</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.95rem;">Langkah-langkah strategis untuk mencapai visi:</p>
                    <ul class="misi-list">
                        <?php 
                            
                            $misi_items = explode("\n", $profil['misi']);
                            foreach ($misi_items as $item):
                                $cleaned_item = trim($item);
                                
                                $cleaned_item = preg_replace('/^\d+\.\s*/', '', $cleaned_item);
                                if ($cleaned_item != ''):
                        ?>
                                    <li><?= htmlspecialchars($cleaned_item) ?></li>
                        <?php 
                                endif;
                            endforeach; 
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    
    <section style="background-color: var(--bg-light); padding: var(--section-padding, 80px 0);">
        <div class="container">
            <div class="section-header">
                <h2>Fasilitas Madrasah</h2>
                <p>Sarana prasarana lengkap pendukung proses belajar mengajar yang kondusif.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
                
                <div class="facility-card">
                    <div class="facility-icon-area">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div class="facility-body">
                        <h4>Ruang Kelas Representatif</h4>
                        <p>Ruang belajar yang bersih, terang, dan nyaman untuk mendukung fokus serta kreativitas siswa dalam menyerap ilmu setiap hari.</p>
                    </div>
                </div>

                
                <div class="facility-card">
                    <div class="facility-icon-area">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div class="facility-body">
                        <h4>Perpustakaan</h4>
                        <p>Ruang Baca sederhana yang nyaman untuk mengenalkan indahnya dunia literasi dan menumbuhkan kegemaran membaca sejak dini kepada para siswa.</p>
                    </div>
                </div>

                
                <div class="facility-card">
                    <div class="facility-icon-area">
                        <i class="fa-solid fa-laptop"></i>
                    </div>
                    <div class="facility-body">
                        <h4>Literasi Digital</h4>
                        <p>Mengenalkan dunia Teknologi dan Komputer kepada Siswa secara menyenangkan, aman, dan Islami demi mempersiapkan generasi yang cerdas di era digital.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
