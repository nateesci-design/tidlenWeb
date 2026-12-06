<?php
// ข้อมูลร้านค้า
$shop = [
    'name'        => 'Tidlen - ติดเล่น บอร์ดเกมคาเฟ่',
    'subtitle'    => 'แหล่งรวมบอร์ดเกมและเครื่องดื่มบรรยากาศเป็นกันเอง ในเมืองโคราช',
    'address'     => 'เลขที่ 665/6 อำเภอเมืองนครราชสีมา จังหวัดนครราชสีมา 30000',
    'hours'       => 'เปิดบริการทุกวัน: 13:00 - 00:00 น.',
    'phone'       => '094 957 3027',
    'phone_link'  => '0949573027',
    'facebook'    => 'https://www.facebook.com/share/1CKD8CnjEz/',
    'map_link'    => 'https://maps.app.goo.gl/KG9EGtRnAQKGNBtG6',
    'map_embed'   => 'https://maps.google.com/maps?q=Tidlen+%E0%B8%95%E0%B8%B4%E0%B8%94%E0%B9%80%E0%B8%A5%E0%B9%88%E0%B8%99+%E0%B8%9A%E0%B8%AD%E0%B8%A3%E0%B9%8C%E0%B8%94%E0%B9%80%E0%B8%81%E0%B8%A1%E0%B8%84%E0%B8%B2%E0%B9%80%E0%B8%9F%E0%B9%88+%E0%B8%99%E0%B8%84%E0%B8%A3%E0%B8%A3%E0%B8%B2%E0%B8%8A%E0%B8%AA%E0%B8%B5%E0%B8%A1%E0%B8%B2&t=&z=16&ie=UTF8&iwloc=&output=embed'
];

// ลิงก์เชื่อมไปหน้าอื่น 4 รายการ (มุมขวาบนของ Header) เว้น href เป็น ####
$nav_links = [
    ['label' => 'หน้าแรก',        'href' => '####'],
    ['label' => 'บอร์ดเกม',       'href' => '####'],
    ['label' => 'เมนูเครื่องดื่ม', 'href' => '####'],
    ['label' => 'ติดต่อเรา',       'href' => 'index.php'],
];

$current_page = basename($_SERVER['PHP_SELF']);