<?php
/* ลายเซ็นที่ 3 — save.php : ตั้งค่า Cookie
   เงื่อนไข: ต้องตั้ง setcookie() ก่อนมี output ใด ๆ */

if (isset($_REQUEST['users']) && $_REQUEST['users'] !== "") {
     $expire = time() + (60 * 60 * 24 * 400);
    setcookie("users", $_REQUEST['users'], $expire);
}
header("Location: welcome.php");
exit;
?>
