<?php
declare(strict_types=1);

// ปัญหาที่ 2 ใบเสร็จยอดเพี้ยน
// ไฟล์ตั้งต้น: พนักงานเขียนไว้แบบนี้ ยอดบางบรรทัดมีทศนิยมยาว และถอด VAT ผิด

// ออเดอร์: ลาเต้เย็น 55 × 3 และครัวซองต์ 65 × 2
$latteQty     = 3;
$lattePrice   = 55.0;
$croissantQty = 2;
$croissantPrice = 65.0;

$subtotal = $lattePrice * $latteQty + $croissantPrice * $croissantQty;
$total    = $subtotal * 1.07;
$vat      = $total - $subtotal;
echo "<hr>";
//echo "ยอดรวม: $subtotal\n";
echo "ยอดรวม:" .number_format($subtotal,2);
//echo "br/>VAT 7%: $vat\n";
echo "br/>VAT 7%: " .number_format($vat,2);
//echo "ยอดสุทธิ: $total\n";
echo "<br/>ยอดสุทธิ:" .number_format($total,2) . "บาท";
echo "<hr>";
// ค่าที่เก็บไว้จริงก่อนบันทึกลงฐานข้อมูล
var_dump($vat, $total);

// ป้ายราคาเมล็ดกาแฟ 535 บาท (รวม VAT แล้ว)
$tagPrice = 535.0;
$before   = $tagPrice - ($tagPrice * 0.07);   // ราคาก่อนภาษี ?
$tagVat   = $tagPrice - $before;

echo  "<br/>ราคาก่อนภาษี: $before\n";
echo "<br/>ภาษี: $tagVat\n";

// TODO: แต้มสะสม 1 แต้มต่อทุก 25 บาทเต็มของยอดก่อน VAT ด้วย intdiv()
echo "<br/>แต้มสะสม : " . intdiv((int)$before,25) . "คะแนน" ;