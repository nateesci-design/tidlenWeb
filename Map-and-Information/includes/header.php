<?php
// ค่าเริ่มต้นเผื่อกรณีเรียกใช้ header.php โดยที่ยังไม่ได้โหลด config.php หรือกำหนดตัวแปรครบ
$shop = $shop ?? [
    'name'     => 'Tidlen - ติดเล่น บอร์ดเกมคาเฟ่',
    'subtitle' => 'บอร์ดเกมคาเฟ่ มทส. ประตู 4',
];

$nav_links = $nav_links ?? [
    ['label' => 'หน้าแรก',   'href' => '#'],
    ['label' => 'บอร์ดเกม',  'href' => '#'],
    ['label' => 'จองโต๊ะ',   'href' => '#'],
    ['label' => 'ติดต่อเรา', 'href' => 'index.php'],
];

$current_page = $current_page ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');
$page_title   = $page_title ?? ('แผนที่และที่ตั้งร้าน - ' . ($shop['name'] ?? ''));

$is_safe_url = static function (string $url): bool {
    $trimmed = trim($url);
    if ($trimmed === '' || $trimmed === '#') {
        return true;
    }
    if (preg_match('/^(https?:\/\/|tel:|\/|\.{1,2}\/|[a-zA-Z0-9_-]+\.php)/i', $trimmed)) {
        return true;
    }
    return false;
};
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#6F4E37">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>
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
                    <?php
                    $label = (string) ($item['label'] ?? '');
                    $href  = (string) ($item['href'] ?? '#');
                    if (!$is_safe_url($href)) {
                        $href = '#';
                    }
                    $is_active = ($href !== '#' && $href !== '####' && $current_page === basename($href));
                    ?>
                    <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"<?= $is_active ? ' class="active" aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="header-brand">
                <h1><?= htmlspecialchars((string) ($shop['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></h1>
                <p><?= htmlspecialchars((string) ($shop['subtitle'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </header>
