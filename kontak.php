<?php
require_once 'config/database.php';

$success_msg = '';
$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $telepon = isset($_POST['telepon']) ? trim($_POST['telepon']) : '';
    $subjek = isset($_POST['subjek']) ? trim($_POST['subjek']) : '';
    $pesan = isset($_POST['pesan']) ? trim($_POST['pesan']) : '';

    if ($nama === '' || $subjek === '' || $pesan === '') {
        $error_msg = 'Nama, Subjek, dan Pesan wajib diisi.';
    } elseif ($email === '' && $telepon === '') {
        $error_msg = 'Silakan isi Alamat Email atau Nomor WhatsApp/HP agar kami dapat menghubungi Anda.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Format email tidak valid.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO kontak (nama, email, telepon, subjek, pesan) VALUES (:nama, :email, :telepon, :subjek, :pesan)");
            $stmt->execute([
                'nama' => $nama,
                'email' => $email,
                'telepon' => $telepon,
                'subjek' => $subjek,
                'pesan' => $pesan
            ]);
            $success_msg = 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.';
            $nama = $email = $telepon = $subjek = $pesan = '';
        } catch (PDOException $e) {
            $error_msg = 'Terjadi kesalahan sistem saat mengirim pesan. Coba beberapa saat lagi.';
        }
    }
}

try {
    $stmt_profil = $pdo->query("SELECT * FROM profil WHERE id = 1");
    $profil = $stmt_profil->fetch();
} catch (PDOException $e) {
    $profil = [
        'alamat' => 'Kp. Pasir Ipis Rt/Rw 017/004 Des. SituDaun Kec. Tenjolaya Kab. Bogor',
        'email' => 'info@misirojulhuda.sch.id',
        'telepon' => '01234567898',
        'whatsapp' => '01234567898'
    ];
}

$wa_number_clean = '01234567898'; 
if (!empty($profil['whatsapp'])) {
    $wa_clean = preg_replace('/[^0-9]/', '', $profil['whatsapp']);
    if (strpos($wa_clean, '0') === 0) {
        $wa_clean = '62' . substr($wa_clean, 1);
    }
    if (!empty($wa_clean)) {
        $wa_number_clean = $wa_clean;
    }
}
$wa_link = 'https://wa.me/' . $wa_number_clean;

include 'includes/header.php';
?>
    <section class="profile-page-hero" >
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p>Silakan tinggalkan pesan atau kunjungi alamat madrasah kami jika ada hal yang ingin ditanyakan.</p>
        </div>
    </section>
    <section class="kontak-section">
        <div class="container">
            <div class="kontak-grid">
                
                <div class="kontak-info-card">
                    <h3>Informasi Kontak</h3>
                    
                    <div class="kontak-info-item">
                        <i class="fa-solid fa-location-dot"></i>
                        <div class="info-text">
                            <h4>Alamat</h4>
                            <p><?= htmlspecialchars($profil['alamat']) ?></p>
                        </div>
                    </div>

                    <div class="kontak-info-item">
                        <i class="fa-solid fa-phone"></i>
                        <div class="info-text">
                            <h4>Telepon / Fax</h4>
                            <p><?= htmlspecialchars($profil['telepon']) ?></p>
                        </div>
                    </div>

                    <?php if (!empty($profil['whatsapp'])): ?>
                        <div class="kontak-info-item">
                            <i class="fa-brands fa-whatsapp" style="color: #25D366;"></i>
                            <div class="info-text">
                                <h4>WhatsApp Chat</h4>
                                <p>
                                    <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" style="color: var(--primary-color); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                                        Hubungi via WhatsApp <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem;"></i>
                                    </a>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="kontak-info-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div class="info-text">
                            <h4>Email Resmi</h4>
                            <p><?= htmlspecialchars($profil['email']) ?></p>
                        </div>
                    </div>

                    <div class="map-container">
                        <iframe 
                            src="https://maps.google.com/maps?q=MI%20SIROJUL%20HUDA%20SITUDAUN%20Tenjolaya%20Bogor&t=&z=17&ie=UTF8&iwloc=&output=embed" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <div class="contact-form">
                    <h3>Kirim Pesan</h3>
                    
                    <?php if ($success_msg !== ''): ?>
                        <div class="alert alert-success">
                            <i class="fa-solid fa-circle-check" style="margin-right: 10px;"></i> <?= $success_msg ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_msg !== ''): ?>
                        <div class="alert alert-danger">
                            <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i> <?= $error_msg ?>
                        </div>
                    <?php endif; ?>

                    <form action="kontak.php" method="POST" id="contactForm">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" value="<?= isset($nama) ? htmlspecialchars($nama) : '' ?>" class="form-control" placeholder="Masukkan nama Anda..." required>
                        </div>

                        <div class="form-group">
                            <label for="telepon">Nomor WhatsApp / HP</label>
                            <input type="text" id="telepon" name="telepon" value="<?= isset($telepon) ? htmlspecialchars($telepon) : '' ?>" class="form-control" placeholder="isi nomor hendphone">
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" class="form-control" placeholder="Contoh: nama@domain.com">
                        </div>

                        <div class="form-group">
                            <label for="subjek">Subjek / Perihal</label>
                            <input type="text" id="subjek" name="subjek" value="<?= isset($subjek) ? htmlspecialchars($subjek) : '' ?>" class="form-control" placeholder="Tuliskan subjek pesan..." required>
                        </div>

                        <div class="form-group">
                            <label for="pesan">Pesan Anda</label>
                            <textarea id="pesan" name="pesan" class="form-control" placeholder="Ketikkan pesan lengkap Anda di sini..." required><?= isset($pesan) ? htmlspecialchars($pesan) : '' ?></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                            <button type="submit" class="btn btn-primary" id="submitBtn" style="padding: 14px; font-size: 0.95rem; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                <i class="fa-solid fa-paper-plane"></i> <span id="btnText">Kirim Pesan</span>
                            </button>
                             <button type="button" class="btn" id="btnWa" onclick="sendToWhatsApp()" 
                                     onmouseover="this.style.backgroundColor='#20ba5a'; this.style.transform='translateY(-2px)';" 
                                     onmouseout="this.style.backgroundColor='#25D366'; this.style.transform='translateY(0)';" 
                                     style="background-color: #25D366; color: white; border: none; padding: 14px; font-size: 0.95rem; display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer; transition: all 0.3s; border-radius: 6px; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);">
                                 <i class="fa-brands fa-whatsapp" style="font-size: 1.15rem;"></i> Kirim via WhatsApp
                             </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const contactForm = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');

        contactForm.addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const telepon = document.getElementById('telepon').value.trim();

            if (email === '' && telepon === '') {
                e.preventDefault(); 
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan isi Alamat Email atau Nomor WhatsApp/HP agar kami dapat menghubungi Anda.',
                    icon: 'warning',
                    confirmButtonColor: '#d97706'
                });
                return false;
            }

            submitBtn.disabled = true;
            btnText.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mengirim...';
        });

        function sendToWhatsApp() {
            const nama = document.getElementById('nama').value.trim();
            const email = document.getElementById('email').value.trim();
            const telepon = document.getElementById('telepon').value.trim();
            const subjek = document.getElementById('subjek').value.trim();
            const pesan = document.getElementById('pesan').value.trim();
            const waNumber = "<?= htmlspecialchars($wa_number_clean) ?>";

            if (nama === '' || subjek === '' || pesan === '') {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Nama Lengkap, Subjek, dan Pesan wajib diisi.',
                    icon: 'warning',
                    confirmButtonColor: '#d97706'
                });
                return;
            }

            if (email === '' && telepon === '') {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan isi Alamat Email atau Nomor WhatsApp/HP.',
                    icon: 'warning',
                    confirmButtonColor: '#d97706'
                });
                return;
            }

            if (email !== '' && !email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Format email tidak valid.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
                return;
            }

            let contactInfo = '';
            if (email !== '' && telepon !== '') {
                contactInfo = `Email: ${email}, WA: ${telepon}`;
            } else if (email !== '') {
                contactInfo = `Email: ${email}`;
            } else {
                contactInfo = `WA: ${telepon}`;
            }

            const text = `Halo MI Sirojul Huda, saya *${nama}* (${contactInfo}) ingin bertanya mengenai *${subjek}*:\n\n${pesan}`;
            const encodedText = encodeURIComponent(text);
            const waUrl = `https://wa.me/${waNumber}?text=${encodedText}`;

            window.open(waUrl, '_blank');
        }
    </script>

<?php include 'includes/footer.php'; ?>
