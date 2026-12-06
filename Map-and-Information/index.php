<?php
$infoFile   = __DIR__ . '/includes/information.php';
$configFile = __DIR__ . '/includes/config.php';

if (file_exists($infoFile)) {
    require_once $infoFile;
} elseif (file_exists($configFile)) {
    require_once $configFile;
}

$shop = $shop ?? [
    'name'       => 'Tidlen - ติดเล่น บอร์ดเกมคาเฟ่',
    'subtitle'   => 'บอร์ดเกมคาเฟ่ มทส. ประตู 4',
    'address'    => 'เลขที่ 665/6 อำเภอเมืองนครราชสีมา จังหวัดนครราชสีมา 30000',
    'hours'      => 'เปิดบริการทุกวัน: 13:00 - 24:00 น.',
    'phone'      => '094-957-3027',
    'phone_link' => '0949573027',
    'facebook'   => 'https://www.facebook.com/share/1CKD8CnjEz/',
    'instagram'  => 'https://www.instagram.com/tidlen_boardgame/',
    'map_link'   => 'https://maps.app.goo.gl/KG9EGtRnAQKGNBtG6',
    'map_embed'  => 'https://maps.google.com/maps?q=Tidlen+%E0%B8%95%E0%B8%B4%E0%B8%94%E0%B9%80%E0%B8%A5%E0%B9%88%E0%B8%99+%E0%B8%9A%E0%B8%AD%E0%B8%A3%E0%B9%8C%E0%B8%94%E0%B9%80%E0%B8%81%E0%B8%A1%E0%B8%84%E0%B8%B2%E0%B9%80%E0%B8%9F%E0%B9%88+%E0%B8%99%E0%B8%84%E0%B8%A3%E0%B8%A3%E0%B8%B2%E0%B8%8A%E0%B8%AA%E0%B8%B5%E0%B8%A1%E0%B8%B2&t=&z=16&ie=UTF8&iwloc=&output=embed'
];

// ใส่ลิงค์
$nav_links = $nav_links ?? [
    ['label' => 'หน้าแรก',   'href' => '#'],
    ['label' => 'บอร์ดเกม',  'href' => '#'],
    ['label' => 'จองโต๊ะ',   'href' => '#'],
    ['label' => 'ติดต่อเรา', 'href' => 'index.php'],
];

$current_page = $current_page ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');

$page_title = 'แผนที่และที่ตั้งร้าน - ' . $shop['name'];
$headerFile = __DIR__ . '/includes/header.php';
$cssFile    = __DIR__ . '/assets/css/style.css';
$hasCssFile = file_exists($cssFile);

if (file_exists($headerFile)) {
    require_once $headerFile;
} else {
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#6F4E37">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <?php if ($hasCssFile): ?>
        <link rel="stylesheet" href="assets/css/style.css">
    <?php else: ?>
        <style>
            :root {
                --primary-brown: #6F4E37;
                --primary-brown-dark: #583d2b;
                --bg-main: #F0E8DF;
                --bg-soft: #E7DDD1;
                --text-dark: #2C2C2C;
                --text-muted: #666666;
                --border-light: #DFD4C7;
                --radius-lg: 14px;
                --radius-md: 10px;
                --radius-sm: 8px;
            }
            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
            html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; scroll-padding-top: 130px; }
            body {
                font-family: 'Prompt', -apple-system, BlinkMacSystemFont, sans-serif;
                background-color: var(--bg-main);
                color: var(--text-dark);
                line-height: 1.65;
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
                overflow-x: hidden;
            }
            a, button { touch-action: manipulation; -webkit-tap-highlight-color: rgba(111, 78, 55, 0.18); }
            a:focus-visible, button:focus-visible { outline: 2px solid #FFFFFF; outline-offset: 2px; }
            main a:focus-visible, main button:focus-visible { outline: 2px solid var(--primary-brown); outline-offset: 2px; }
            header {
                position: sticky; top: 0; z-index: 100;
                background-color: var(--primary-brown); color: #FFFFFF;
                padding: calc(0.75rem + env(safe-area-inset-top)) calc(1rem + env(safe-area-inset-right)) 1.05rem calc(1rem + env(safe-area-inset-left));
                box-shadow: 0 3px 14px rgba(0, 0, 0, 0.14);
            }
            .header-inner { max-width: 1140px; margin: 0 auto; }
            .top-nav { display: flex; justify-content: flex-end; align-items: center; flex-wrap: wrap; gap: 0.35rem 0.7rem; margin-bottom: 0.55rem; }
            .top-nav a {
                color: #FFFFFF; text-decoration: none; font-size: clamp(0.82rem, 1.3vw, 0.92rem); font-weight: 400;
                padding: 0.35rem 0.7rem; min-height: 34px; display: inline-flex; align-items: center;
                border-radius: var(--radius-sm); transition: background-color 0.2s ease, opacity 0.2s ease; opacity: 0.94; white-space: nowrap;
            }
            .top-nav a:hover, .top-nav a.active { background-color: rgba(255, 255, 255, 0.18); opacity: 1; font-weight: 500; }
            .header-brand { text-align: center; padding: 0 0.25rem; }
            header h1 { font-size: clamp(1.2rem, 2.5vw, 1.7rem); font-weight: 600; margin-bottom: 0.2rem; letter-spacing: 0.2px; line-height: 1.25; }
            header p { font-size: clamp(0.8rem, 1.4vw, 0.94rem); font-weight: 300; opacity: 0.92; max-width: 680px; margin: 0 auto; line-height: 1.4; }
            main.container {
                flex: 1 0 auto; width: 100%; max-width: 1140px;
                margin: clamp(1.25rem, 3vw, 2.25rem) auto;
                padding: 0 calc(1rem + env(safe-area-inset-right)) 0 calc(1rem + env(safe-area-inset-left));
                background-color: var(--bg-main);
            }
            .map-layout {
                display: grid; grid-template-columns: minmax(300px, 1fr) minmax(340px, 1.65fr);
                gap: clamp(1.25rem, 2.5vw, 2rem); background: var(--bg-main); border: 1px solid var(--border-light);
                border-radius: var(--radius-lg); padding: clamp(1.15rem, 2.5vw, 2rem);
                box-shadow: 0 4px 20px rgba(111, 78, 55, 0.08); align-items: stretch;
            }
            .info-panel { display: flex; flex-direction: column; justify-content: space-between; min-width: 0; }
            .info-title { font-size: clamp(1.1rem, 2vw, 1.28rem); font-weight: 600; color: var(--primary-brown); margin-bottom: 1.15rem; padding-bottom: 0.7rem; border-bottom: 2px solid var(--border-light); }
            .info-item { margin-bottom: 1.05rem; }
            .info-label { display: block; font-size: 0.82rem; font-weight: 500; color: var(--primary-brown); margin-bottom: 0.2rem; letter-spacing: 0.4px; }
            .info-value { font-size: clamp(0.92rem, 1.5vw, 0.98rem); color: var(--text-dark); overflow-wrap: anywhere; }
            .info-value a { color: var(--text-dark); text-decoration: none; display: inline-flex; align-items: center; min-height: 36px; transition: color 0.2s; }
            .info-value a:hover { color: var(--primary-brown); text-decoration: underline; }
            .action-buttons { display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1.25rem; }
            .btn {
                display: inline-flex; align-items: center; justify-content: center; text-align: center;
                min-height: 46px; padding: 0.8rem 1.25rem; border-radius: var(--radius-sm);
                font-size: 0.95rem; font-weight: 500; text-decoration: none; transition: background-color 0.2s ease, transform 0.12s ease;
            }
            .btn:active { transform: scale(0.99); }
            .btn-primary { background-color: var(--primary-brown); color: #FFFFFF; }
            .btn-primary:hover { background-color: var(--primary-brown-dark); }
            .btn-outline { background-color: var(--bg-main); color: var(--primary-brown); border: 1.5px solid var(--primary-brown); }
            .btn-outline:hover { background-color: var(--bg-soft); }
            .map-wrapper { width: 100%; height: 100%; min-height: 420px; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-light); background-color: var(--bg-soft); }
            .map-wrapper iframe { width: 100%; height: 100%; min-height: 420px; border: 0; display: block; }
            footer {
                flex-shrink: 0; text-align: center; background-color: var(--bg-main);
                padding: 1.5rem calc(1rem + env(safe-area-inset-right)) calc(1.5rem + env(safe-area-inset-bottom)) calc(1rem + env(safe-area-inset-left));
                color: var(--text-muted); font-size: 0.86rem; border-top: 1px solid var(--border-light); margin-top: 2rem;
            }
            @media (max-width: 820px) {
                html { scroll-padding-top: 115px; }
                .map-layout { grid-template-columns: 1fr; }
                .map-wrapper, .map-wrapper iframe { min-height: 330px; }
            }
            @media (max-width: 600px) {
                header { padding-bottom: 0.85rem; }
                .top-nav {
                    justify-content: flex-start; flex-wrap: nowrap; overflow-x: auto;
                    -webkit-overflow-scrolling: touch; scrollbar-width: none; gap: 0.35rem; margin-bottom: 0.45rem; padding-bottom: 0.2rem;
                }
                .top-nav::-webkit-scrollbar { display: none; }
                .top-nav a { flex: 0 0 auto; padding: 0.35rem 0.6rem; font-size: 0.8rem; }
                header p { display: none; }
                .action-buttons {
                    position: sticky; bottom: calc(0.5rem + env(safe-area-inset-bottom));
                    background: rgba(240, 232, 223, 0.96); padding-top: 0.5rem; border-radius: var(--radius-sm); z-index: 5;
                }
            }
        </style>
    <?php endif; ?>
</head>
<body>
    <header>
        <div class="header-inner">
            <nav class="top-nav" aria-label="เมนูหลัก">
                <?php foreach ($nav_links as $item): ?>
                    <?php $is_active = ($item['href'] !== '#' && $item['href'] !== '####' && $current_page === basename($item['href'])); ?>
                    <a href="<?= htmlspecialchars($item['href']) ?>"<?= $is_active ? ' class="active"' : '' ?>>
                        <?= htmlspecialchars($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="header-brand">
                <h1><?= htmlspecialchars($shop['name']) ?></h1>
                <p><?= htmlspecialchars($shop['subtitle']) ?></p>
            </div>
        </div>
    </header>
<?php
}
?>

    <main class="container">
        <div class="map-layout">
            <div class="info-panel">
                <div>
                    <h2 class="info-title">ข้อมูลการเดินทางและติดต่อ</h2>

                    <div class="info-item">
                        <span class="info-label">ที่อยู่ร้าน</span>
                        <p class="info-value"><?= htmlspecialchars($shop['address']) ?></p>
                    </div>

                    <div class="info-item">
                        <span class="info-label">เวลาทำการ</span>
                        <p class="info-value"><?= htmlspecialchars($shop['hours']) ?></p>
                    </div>

                    <div class="info-item">
                        <span class="info-label">เบอร์โทรศัพท์</span>
                        <p class="info-value">
                            <a href="tel:<?= htmlspecialchars($shop['phone_link']) ?>">
                                <?= htmlspecialchars($shop['phone']) ?>
                            </a>
                        </p>
                    </div>

                    <div class="info-item">
                        <span class="info-label">เพจ Facebook</span>
                        <p class="info-value">
                            <a href="<?= htmlspecialchars($shop['facebook']) ?>" target="_blank" rel="noopener noreferrer">
                                Tidlen - ติดเล่น บอร์ดเกมคาเฟ่
                            </a>
                        </p>
                    </div>

                    <?php if (!empty($shop['instagram'])): ?>
                        <div class="info-item">
                            <span class="info-label">Instagram</span>
                            <p class="info-value">
                                <a href="<?= htmlspecialchars($shop['instagram']) ?>" target="_blank" rel="noopener noreferrer">
                                    @tidlen_boardgame
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="action-buttons">
                    <a href="<?= htmlspecialchars($shop['map_link']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        เปิดใน Google Maps
                    </a>
                    <a href="tel:<?= htmlspecialchars($shop['phone_link']) ?>" class="btn btn-outline">
                        โทรสอบถาม
                    </a>
                </div>
            </div>

            <div class="map-wrapper">
                <iframe
                    src="<?= htmlspecialchars($shop['map_embed']) ?>"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="แผนที่ร้าน <?= htmlspecialchars($shop['name']) ?>">
                </iframe>
            </div>
        </div>
    </main>

    <footer>
        &copy; <?= date('Y') ?> <?= htmlspecialchars($shop['name']) ?>. All rights reserved.
    </footer>

</body>
</html>
