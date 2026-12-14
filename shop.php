<?php
date_default_timezone_set('Asia/Bangkok'); // แก้จุดที่ 3: ตั้งเขตเวลาไทย
$shopName = 'ร้านกาแฟ ITM Coffee'; // แก้จุดที่ 1: เติม ; ท้ายบรรทัด
$now = date('d/m/Y H:i');
$featured = 'ลาเต้เย็น'; // ข้อ 5.2: เพิ่มสินค้าแนะนำ
$price = 65; // ข้อ 5.2: เพิ่มราคา
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8"> <!-- แก้จุดที่ 2: เพิ่ม meta charset แก้ภาษาไทยเพี้ยน -->
<title>ร้านค้า</title>
</head>
<body>
<h1><?= $shopName ?></h1>
<p>เวลา: <?= $now ?></p>
<p>สินค้าแนะนำ: <?= $featured ?> <?= $price ?> บาท</p>
</body>
</html>
