<?php 
/* ลายเซ็นที่ 3 — welcome.php : แสดงชื่อจาก $_COOKIE + ปุ่ม Logout
   เงื่อนไข: ปิด Browser เปิดใหม่ค่ายังอยู่ และมีปุ่ม Logout ให้ล้างค่า */
?>
<html>
<body>
<?php
// เช็คว่ามี Cookie ชื่อ 'users' อยู่จริง และไม่เป็นค่าว่าง
if (isset($_COOKIE['users']) && $_COOKIE['users'] !== "") {
    echo "<h3>Welcome " . htmlspecialchars($_COOKIE['users']) . " </h3>";
    echo "<p>ปิดเบราว์เซอร์แล้วเปิดใหม่ ค่านี้จะยังอยู่</p>";
    
    echo "<form action='logout.php' method='post'>";
    echo "<button type='submit'>Logout</button>";
    echo "</form>";
} else {
    echo "ยังไม่มีคุกกี้ <a href='login.php'>กรุณา เข้าสู่ระบบ</a>";
}
?>
</body>
</html>
