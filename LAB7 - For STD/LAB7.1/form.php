<?php /* ลายเซ็นที่ 1 — form.php : ฟอร์มรับข้อมูล (1 ลายเซ็น) */ ?>
<html>
<head><meta charset="UTF-8"><title>Register</title></head>
<body>
<h1>Register</h1>
<!-- TODO: สร้างฟอร์มรับข้อมูลอย่างน้อย 2 ช่อง ส่งไปที่ result.php
     เลือก method ให้เหมาะกับวิธีรับค่าที่จะใช้ (get / post) -->
     
<form action="result.php" method="post">
<table>
  <tr>
    <td><b>Login:</b></td>
    <td><input type="text" name="login" /></td>
  </tr>
  
    
  <tr>
     <td><b>Password:</b></td>
    <td><input type="passwprd" name="password"></td>
  </tr>

  <tr>
    <td><b>Language:</b></td>
    <td>
      <select name="language">
        <option value="English">English</option>
        <option value="Thai">Thai</option>
        <option value="Chinese">Chinese</option>
        <option value="Korean">Korean</option>


        <!-- ##### เพิ่มภาษาใหม่อีก 3 ภาษา ##### -->
      </select>
    </td>
  </tr>

  <tr>
    <td><b>Gender:</b></td>
    <td>
      <!-- ##### เพิ่ม GENDER ที่นี่ ##### -->
        <input type="radio" name="sex" value="Male" /> Male<br />
        <input type="radio" name="sex" value="Frame" /> Male<br />
        <input type="radio" name="sex" value="LGPTQIA+" /> LGPTQIA+<br />
        <input type="radio" name="sex" value="Unsecifed" /> Unsecifed<br />


    </td>
  </tr>

  <tr>
    <td valign="top"><b>Interest:</b></td>
    <td>
      <input type="checkbox" name="interest[]" value="Streaming/Music" /> Streaming/Music<br />
      <input type="checkbox" name="interest[]" value="GYM/Fitness" /> GYM/Fitness<br />
      <input type="checkbox" name="interest[]" value="Travel/Hiking" /> Travel/Hiking<br />


      <!-- ##### เพิ่ม Interest ที่นี่ ##### -->
    </td>
  </tr>

  <tr>
    <td valign="top"><b>Comment:</b></td>
    <td><textarea name="comment" rows="5" cols="30" placeholder="Hello"></textarea></td>
  </tr>

  <tr>
    <td></td>
    <td><input type="Submit" value="Submit" /></td>
  </tr>

</table>
</form>

</body>
</html>
