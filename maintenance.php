<?php


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeliharaan Website - <?= htmlspecialchars($nama_sekolah_header ?? 'MI Sirojul Huda') ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: <?= $theme_color ?? '#0d9488' ?>;
            --primary-dark: <?= $theme_color_dark ?? '#0f766e' ?>;
            --text-dark: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: var(--text-body);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        /* Background grid decorations */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(15, 23, 42, 0.03) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(15, 23, 42, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
            z-index: 1;
        }

        .decorative-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            opacity: 0.05;
            filter: blur(80px);
            z-index: 1;
        }

        .circle-1 {
            width: 400px;
            height: 400px;
            top: -100px;
            right: -100px;
        }

        .circle-2 {
            width: 500px;
            height: 500px;
            bottom: -150px;
            left: -150px;
        }

        .maintenance-container {
            max-width: 560px;
            width: 100%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 50px 40px;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            text-align: center;
            position: relative;
            z-index: 10;
            animation: fadeIn 0.8s ease-out;
        }

        .icon-box {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.1), rgba(15, 118, 110, 0.15));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: var(--primary-color);
            font-size: 3rem;
            position: relative;
            animation: pulse 2s infinite ease-in-out;
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 2.2rem;
            color: var(--text-dark);
            margin-bottom: 15px;
            font-weight: 800;
            line-height: 1.2;
        }

        p {
            font-size: 1.05rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .contact-info {
            padding-top: 20px;
            border-top: 1px solid rgba(15, 23, 42, 0.06);
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }

        .contact-title {
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--primary-color);
        }

        .btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: #25D366;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.92rem;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.25);
            transition: all 0.3s;
        }

        .btn-wa:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.35);
            background-color: #20ba5a;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 148, 136, 0.2); }
            50% { transform: scale(1.05); box-shadow: 0 0 20px 10px rgba(13, 148, 136, 0.05); }
        }
    </style>
</head>
<body>

    <div class="decorative-circle circle-1"></div>
    <div class="decorative-circle circle-2"></div>

    <div class="maintenance-container">
        <div class="icon-box">
            <i class="fa-solid fa-screwdriver-wrench"></i>
        </div>
        <h1>Sedang Pemeliharaan</h1>
        <p>Mohon maaf atas ketidaknyamanannya. Saat ini kami sedang melakukan peningkatan sistem dan pembaruan konten pada website resmi <strong><?= htmlspecialchars($nama_sekolah_header) ?></strong> agar dapat melayani Anda lebih baik.</p>
        
        <div class="contact-info">
            <span class="contact-title">Butuh Bantuan Segera?</span>
            <?php 
            $tel_num = !empty($profil_header['whatsapp']) ? $profil_header['whatsapp'] : '628123456789';
            $tel_clean = preg_replace('/[^0-9]/', '', $tel_num);
            if (strpos($tel_clean, '0') === 0) {
                $tel_clean = '62' . substr($tel_clean, 1);
            }
            ?>
            <a href="https://wa.me/<?= $tel_clean ?>" target="_blank" class="btn-wa">
                <i class="fa-brands fa-whatsapp"></i> Hubungi Hubungan Masyarakat (Humas)
            </a>
        </div>
    </div>

</body>
</html>
