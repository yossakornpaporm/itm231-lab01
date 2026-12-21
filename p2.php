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

echo "ยอดรวม: $subtotal\n";
echo "VAT 7%: $vat\n";
echo "ยอดสุทธิ: $total\n";

// ค่าที่เก็บไว้จริงก่อนบันทึกลงฐานข้อมูล
var_dump($vat, $total);

// ป้ายราคาเมล็ดกาแฟ 535 บาท (รวม VAT แล้ว)
$tagPrice = 535.0;
$before   = $tagPrice - ($tagPrice * 0.07);   // ราคาก่อนภาษี ?
$tagVat   = $tagPrice - $before;

echo "ราคาก่อนภาษี: $before\n";
echo "ภาษี: $tagVat\n";

// TODO: แต้มสะสม 1 แต้มต่อทุก 25 บาทเต็มของยอดก่อน VAT ด้วย intdiv()
