<?php
// คาดหวังตัวแปร $shop, $nav_links และ $current_page จาก includes/config.php
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#6F4E37">
    <title><?= htmlspecialchars($page_title ?? ('แผนที่และที่ตั้งร้าน - ' . $shop['name'])) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div class="header-inner">
            <nav class="top-nav" aria-label="เมนูหลัก">
                <?php foreach ($nav_links as $item): ?>
                    <?php $is_active = ($item['href'] !== '####' && $current_page === basename($item['href'])); ?>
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