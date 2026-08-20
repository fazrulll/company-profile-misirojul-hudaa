<?php

require_once '../config/database.php';
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';
$action = isset($_GET['action']) ? $_GET['action'] : '';
$msg_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;




if ($action === 'delete' && $msg_id > 0) {
    try {
        $stmt_del = $pdo->prepare("DELETE FROM kontak WHERE id = :id");
        $stmt_del->execute(['id' => $msg_id]);
        $_SESSION['flash_success'] = 'Pesan berhasil dihapus!';
        header("Location: kontak.php");
        exit;
    } catch (PDOException $e) {
        $error = 'Gagal menghapus pesan: ' . $e->getMessage();
    }
}




$view_message = null;
if ($msg_id > 0 && $action === 'view') {
    try {
        
        $stmt_read = $pdo->prepare("UPDATE kontak SET status = 'Dibaca' WHERE id = :id");
        $stmt_read->execute(['id' => $msg_id]);

        
        $stmt_get = $pdo->prepare("SELECT * FROM kontak WHERE id = :id");
        $stmt_get->execute(['id' => $msg_id]);
        $view_message = $stmt_get->fetch();
    } catch (PDOException $e) {
        $error = 'Gagal memuat detail pesan.';
    }
}




if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $balasan = isset($_POST['balasan']) ? trim($_POST['balasan']) : '';

    if ($id > 0 && $balasan !== '') {
        try {
            $stmt_reply = $pdo->prepare("
                UPDATE kontak SET 
                    status = 'Dibaca',
                    balasan = :balasan,
                    tanggal_balas = NOW()
                WHERE id = :id
            ");
            $stmt_reply->execute([
                'balasan' => $balasan,
                'id' => $id
            ]);
            $_SESSION['flash_success'] = 'Balasan berhasil disimpan!';
            header("Location: kontak.php?action=view&id=" . $id);
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan balasan: ' . $e->getMessage();
        }
    } else {
        $error = 'Isi balasan tidak boleh kosong.';
    }
}


if (isset($_SESSION['flash_success'])) {
    $success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Dashboard Admin</title>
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

            
            <div class="card-wrapper">
                <div class="card-header-flex">
                    <h3>Pesan Masuk Hubungi Kami</h3>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Subjek</th>
                                <th>Tanggal Kirim</th>
                                <th>Status</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                try {
                                    $stmt_list = $pdo->query("SELECT * FROM kontak ORDER BY tanggal_kirim DESC");
                                    $pesan_list = $stmt_list->fetchAll();
                                } catch (PDOException $e) {
                                    $pesan_list = [];
                                }

                                if (count($pesan_list) > 0): 
                                    foreach ($pesan_list as $row):
                            ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($row['nama']) ?></strong><br>
                                                <span style="font-size: 0.8rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 5px;">
                                                    <?php if (!empty($row['email'])): ?>
                                                        <i class="fa-regular fa-envelope" title="Email"></i> <?= htmlspecialchars($row['email']) ?>
                                                    <?php endif; ?>
                                                    <?php if (!empty($row['email']) && !empty($row['telepon'])): ?>
                                                        &bull;
                                                    <?php endif; ?>
                                                    <?php if (!empty($row['telepon'])): ?>
                                                        <i class="fa-brands fa-whatsapp" style="color: #25D366;" title="WhatsApp"></i> <?= htmlspecialchars($row['telepon']) ?>
                                                    <?php endif; ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($row['subjek']) ?></td>
                                            <td style="font-size: 0.85rem;"><?= date('d M Y H:i', strtotime($row['tanggal_kirim'])) ?> WIB</td>
                                            <td>
                                                <?php if (!empty($row['balasan'])): ?>
                                                    <span class="badge badge-primary" style="background-color: var(--primary-color);">Dibalas</span>
                                                <?php elseif ($row['status'] === 'Belum Dibaca'): ?>
                                                    <span class="badge badge-danger">Belum Dibaca</span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">Dibaca</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <a href="kontak.php?action=view&id=<?= $row['id'] ?>" class="btn-action btn-action-edit" title="Buka Pesan"><i class="fa-solid fa-envelope-open"></i></a>
                                                <a href="kontak.php?action=delete&id=<?= $row['id'] ?>" class="btn-action btn-action-delete" data-confirm-message="Apakah Anda yakin ingin menghapus pesan ini?" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                            <?php 
                                    endforeach;
                                else: 
                            ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada pesan masuk dari form kontak.</td>
                                    </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <?php if ($view_message): ?>
                <div class="admin-modal active" id="messageModal">
                    <div class="admin-modal-card">
                        <div class="admin-modal-header">
                            <h3><i class="fa-solid fa-envelope-open"></i> Detail Pesan Masuk</h3>
                            <span class="admin-modal-close" onclick="closeModal()">&times;</span>
                        </div>
                        <div class="admin-modal-body">
                            <div class="message-detail-item">
                                <label>Nama Pengirim</label>
                                <p><strong><?= htmlspecialchars($view_message['nama']) ?></strong></p>
                            </div>
                             <?php if (!empty($view_message['email'])): ?>
                                 <div class="message-detail-item">
                                     <label>Alamat Email</label>
                                     <p><a href="mailto:<?= htmlspecialchars($view_message['email']) ?>" style="color: var(--primary-light); font-weight: 500;"><?= htmlspecialchars($view_message['email']) ?></a></p>
                                 </div>
                             <?php endif; ?>
                             <?php if (!empty($view_message['telepon'])): ?>
                                 <div class="message-detail-item">
                                     <label>Nomor WhatsApp / HP</label>
                                     <p>
                                         <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $view_message['telepon']) ?>" target="_blank" style="color: #25D366; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                                             <?= htmlspecialchars($view_message['telepon']) ?> <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem;"></i>
                                         </a>
                                     </p>
                                 </div>
                             <?php endif; ?>
                             <div class="message-detail-item">
                                 <label>Subjek / Perihal</label>
                                <p><?= htmlspecialchars($view_message['subjek']) ?></p>
                            </div>
                            <div class="message-detail-item">
                                <label>Waktu Kirim</label>
                                <p><?= date('d F Y - H:i:s', strtotime($view_message['tanggal_kirim'])) ?> WIB</p>
                            </div>
                            <div class="message-detail-item">
                                <label>Isi Pesan</label>
                                <div class="message-detail-text">
                                    <?= htmlspecialchars($view_message['pesan']) ?>
                                </div>
                            </div>

                             
                             <div style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed var(--border-color);">
                                 <?php if (!empty($view_message['balasan'])): ?>
                                     <div class="message-detail-item">
                                         <label style="color: var(--primary-color); display: flex; align-items: center; gap: 6px; font-weight: 600;">
                                             <i class="fa-solid fa-reply"></i> Balasan Admin (Dikirim <?= date('d/m/Y H:i', strtotime($view_message['tanggal_balas'])) ?>)
                                         </label>
                                         <div class="message-detail-text" style="background-color: #f0fdf4; border-color: #bbf7d0;">
                                             <?= htmlspecialchars($view_message['balasan']) ?>
                                         </div>
                                     </div>
                                     <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                                         <?php if (!empty($view_message['telepon'])): ?>
                                             <?php
                                                 $f_phone = preg_replace('/[^0-9]/', '', $view_message['telepon']);
                                                 if (strpos($f_phone, '0') === 0) {
                                                     $f_phone = '62' . substr($f_phone, 1);
                                                 }
                                             ?>
                                             <a href="https://wa.me/<?= $f_phone ?>?text=<?= rawurlencode("Halo " . $view_message['nama'] . ",\n\nBerikut balasan kami terkait pertanyaan Anda:\n\n" . $view_message['balasan']) ?>" target="_blank" class="btn-admin" style="background-color: #25D366; color: white; border: none; font-size: 0.8rem; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; padding: 8px 14px; border-radius: 4px;">
                                                 <i class="fa-brands fa-whatsapp"></i> Kirim Ulang via WhatsApp
                                             </a>
                                         <?php endif; ?>
                                         <?php if (!empty($view_message['email'])): ?>
                                             <a href="mailto:<?= htmlspecialchars($view_message['email']) ?>?subject=Re: <?= htmlspecialchars($view_message['subjek']) ?>&body=<?= rawurlencode("Halo " . $view_message['nama'] . ",\n\nBerikut balasan kami terkait pertanyaan Anda:\n\n" . $view_message['balasan'] . "\n\nSalam,\nAdmin MI Sirojul Huda") ?>" class="btn-admin btn-admin-primary" style="font-size: 0.8rem; display: inline-flex; align-items: center; gap: 5px; text-decoration: none; padding: 8px 14px;">
                                                 <i class="fa-solid fa-envelope"></i> Kirim Ulang via Email
                                             </a>
                                         <?php endif; ?>
                                     </div>
                                 <?php else: ?>
                                     <form action="kontak.php" method="POST">
                                         <input type="hidden" name="send_reply" value="1">
                                         <input type="hidden" name="id" value="<?= $view_message['id'] ?>">
                                         
                                         <div class="admin-form-group" style="margin-bottom: 15px;">
                                             <label for="balasan" style="color: var(--primary-color); display: flex; align-items: center; gap: 6px; font-weight: 600;">
                                                 <i class="fa-solid fa-reply"></i> Tulis Balasan Baru
                                             </label>
                                             <textarea id="balasan" name="balasan" class="admin-form-control" style="min-height: 100px; font-size: 0.9rem;" placeholder="Tuliskan pesan balasan Anda di sini..." required></textarea>
                                         </div>
                                         
                                         <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                             <button type="submit" class="btn-admin btn-admin-primary" style="font-size: 0.85rem; padding: 10px 18px;">
                                                 <i class="fa-solid fa-floppy-disk"></i> Simpan Balasan
                                             </button>
                                              <?php if (!empty($view_message['telepon'])): ?>
                                                  <button type="button" class="btn-admin" onclick="sendReplyViaWhatsApp('<?= htmlspecialchars($view_message['telepon']) ?>', '<?= htmlspecialchars(addslashes($view_message['nama'])) ?>')" 
                                                          onmouseover="this.style.backgroundColor='#20ba5a'; this.style.transform='translateY(-2px)';" 
                                                          onmouseout="this.style.backgroundColor='#25D366'; this.style.transform='translateY(0)';" 
                                                          style="background-color: #25D366; color: white; border: none; font-size: 0.85rem; padding: 10px 18px; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 4px 10px rgba(37,211,102,0.2);">
                                                      <i class="fa-brands fa-whatsapp"></i> Balas via WhatsApp & Simpan
                                                  </button>
                                              <?php endif; ?>
                                              <?php if (!empty($view_message['email'])): ?>
                                                  <button type="button" class="btn-admin" onclick="sendReplyViaEmail('<?= htmlspecialchars($view_message['email']) ?>', '<?= htmlspecialchars(addslashes($view_message['subjek'])) ?>', '<?= htmlspecialchars(addslashes($view_message['nama'])) ?>')" 
                                                          onmouseover="this.style.backgroundColor='#0274b3'; this.style.transform='translateY(-2px)';" 
                                                          onmouseout="this.style.backgroundColor='#0284c7'; this.style.transform='translateY(0)';" 
                                                          style="background-color: #0284c7; color: white; border: none; font-size: 0.85rem; padding: 10px 18px; cursor: pointer; display: flex; align-items: center; gap: 5px; transition: all 0.3s; box-shadow: 0 4px 10px rgba(2,132,199,0.2);">
                                                      <i class="fa-solid fa-envelope"></i> Balas via Email & Simpan
                                                  </button>
                                              <?php endif; ?>
                                         </div>
                                     </form>
                                 <?php endif; ?>
                             </div>

                             <div style="text-align: right; margin-top: 25px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                                 <button class="btn-admin btn-admin-danger" onclick="closeModal()">Tutup</button>
                             </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
</div>

    <script>
        function closeModal() {
            // Kembali ke halaman kontak utama untuk menyembunyikan modal detail
            window.location.href = 'kontak.php';
        }

        // Menutup modal dengan ESC key jika aktif
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Kirim balasan via Email client + otomatis simpan ke database
        function sendReplyViaEmail(email, subject, name) {
            const balasanInput = document.getElementById('balasan');
            const balasan = balasanInput.value.trim();
            if (balasan === '') {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan tulis balasan Anda terlebih dahulu sebelum membalas via Email.',
                    icon: 'warning',
                    confirmButtonColor: '#d97706'
                });
                return;
            }
            
            // Format body email dengan pesan balasan
            const bodyText = `Halo ${name},\n\nBerikut balasan kami terkait pertanyaan Anda:\n\n${balasan}\n\nSalam,\nAdmin MI Sirojul Huda`;
            const mailtoUrl = `mailto:${email}?subject=Re: ${encodeURIComponent(subject)}&body=${encodeURIComponent(bodyText)}`;
            
            // Buka email client tanpa membuka tab baru (agar tidak diblokir browser karena protokol mailto)
            window.location.href = mailtoUrl;
            
            // Submit form untuk menyimpan balasan ke database
            setTimeout(() => {
                balasanInput.form.submit();
            }, 500);
        }

        // Kirim balasan via WhatsApp + otomatis simpan ke database
        function sendReplyViaWhatsApp(telepon, name) {
            const balasanInput = document.getElementById('balasan');
            const balasan = balasanInput.value.trim();
            if (balasan === '') {
                Swal.fire({
                    title: 'Peringatan!',
                    text: 'Silakan tulis balasan Anda terlebih dahulu sebelum membalas via WhatsApp.',
                    icon: 'warning',
                    confirmButtonColor: '#d97706'
                });
                return;
            }

            // Normalisasi nomor telepon ke kode negara (Indonesia: 62)
            let formattedPhone = telepon.replace(/[^0-9]/g, '');
            if (formattedPhone.startsWith('0')) {
                formattedPhone = '62' + formattedPhone.slice(1);
            }

            // Format body pesan WhatsApp
            const bodyText = `Halo ${name},\n\nBerikut balasan kami terkait pertanyaan Anda:\n\n${balasan}`;
            const waUrl = `https://wa.me/${formattedPhone}?text=${encodeURIComponent(bodyText)}`;

            // Buka link chat WhatsApp di tab baru
            window.open(waUrl, '_blank');

            // Submit form untuk menyimpan balasan ke database
            setTimeout(() => {
                balasanInput.form.submit();
            }, 500);
        }
    </script>

</body>
</html>
