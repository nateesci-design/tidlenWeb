<?php
/* ลายเซ็นที่ 3 — logout.php : ลบ Cookie */
setcookie("users", $_REQUEST['users'], time() - 3600);   // ตั้งเวลาหมดอายุเป็นอดีต = ลบทิ้ง
header("Location: login.php");
exit;
?>
