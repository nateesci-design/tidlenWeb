<?php
/* ลายเซ็นที่ 2 — welcome.php : แสดงชื่อจาก $_SESSION
   เงื่อนไข: เก็บชื่อผู้ใช้ไว้ใน Session และแสดงในหน้านี้
            เมื่อปิด Browser แล้วเปิดใหม่ ค่าต้องหายไป */

// TODO 1: เรียก session_start(); เป็นบรรทัดแรกสุด


session_start();

// บันทึกค่าเฉพาะตอนที่ส่งมาจากฟอร์มจริงๆ เท่านั้น
if (isset($_REQUEST['userss']) && trim($_REQUEST['userss']) !== "") {
    $_SESSION['userss'] = trim($_REQUEST['userss']);
}

// ต้องเช็กทั้ง isset และต้องไม่เป็นค่าว่าง (!== "")
if (isset($_SESSION['userss']) && $_SESSION['userss'] !== "") {
    echo "Welcome " . htmlspecialchars($_SESSION['userss']) . "<br/>";
    echo "ปิดเบราว์เซอร์แล้วเปิดใหม่ ค่านี้จะหายไป";
} else {
    echo "ยังไม่ได้เข้าสู่ระบบ <a href='login.php'>กลับไปเข้าสู่ระบบ</a>";
}
?>

