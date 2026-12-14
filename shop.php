<?php
// ตั้งค่าเขตเวลาเป็นประเทศไทย (แก้ปัญหาเวลาไม่ตรงกับเวลาไทย)
date_default_timezone_set('Asia/Bangkok');

// ตัวแปรสินค้าแนะนำตามโจทย์ข้อ 5.2
$featured = "อเมริกาโน่เย็น";
$price = 65;
$current_time = date("d/m/Y H:i:s");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <!-- กำหนดชุดรหัสอักขระ UTF-8 (แก้ปัญหาภาษาไทยเพี้ยน) -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ร้านกาแฟ ITM231</title>
</head>
<body>
    <h1>ยินดีต้อนรับสู่ร้านกาแฟ ITM231</h1>
    <p>เวลาปัจจุบัน: <?php echo $current_time; ?></p>
    <hr>
    <h2>สินค้าแนะนำประจำวันนี้</h2>
    <p>เมนู: <strong><?php echo $featured; ?></strong> ราคา <strong><?php echo $price; ?></strong> บาท</p>
</body>
</html>