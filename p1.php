<?php
declare(strict_type=1);
// ปัญหาที่ 1 แต้มสะสมเทียบไม่ตรง
// ไฟล์ตั้งต้น: โค้ดนี้มีปัญหา ให้หาสาเหตุและแก้ตามโจทย์ในสไลด์

// ---------- ส่วนที่ 1 ทำนายก่อนรัน ----------
// เขียนคำทำนายของตนลงในหมายเหตุ "ทำนาย:" ก่อน แล้วจึงรันดูผลจริง
var_dump(65 / 2);            // ทำนาย:   32.5         ผลจริง:
var_dump("10" == 10);        // ทำนาย:    true        ผลจริง:
var_dump("10" === 10);       // ทำนาย:    false        ผลจริง:
var_dump(strlen('ลาเต้'));    // ทำนาย:            ผลจริง:
echo "<hr/>";
// ---------- ส่วนที่ 2 ระบบสะสมแต้ม ----------
$points = "120";             // ค่าที่รับมาจากฟอร์มเป็นข้อความเสมอ
//var_dump($points);
$points = (int)$points;
//var_dump((int)$points);

if ($points === 120) {
    echo "ได้รับรางวัล: เครื่องดื่มฟรี 1 แก้ว\n";
} else {
    echo "แต้มยังไม่พอ\n";
}
echo "<hr/>";
// ---------- ส่วนที่ 3 ใบเสร็จของร้าน ITM Coffee ----------
$latte    = 55.0;
$espresso = 45.0;
$mocha    = 60.0;

const vat_rate = 0.07;
define("shop_name","ร้านITM Coffee\n");

echo "ร้าน ITM Coffee\n";
echo "ลาเต้ รวม VAT: "     . ($latte + $latte * vat_rate) . "\n";
echo "เอสเพรสโซ รวม VAT: " . ($espresso + $espresso * vat_rate) . "\n";
echo "มอคค่า รวม VAT: "    . ($mocha + $mocha * vat_rate) . "\n";
echo "VAT ของลาเต้: "      . ($latte * vat_rate) . "\n";
echo "อัตรา VAT: "          . (vat_rate * 0.07 * 100) . "%\n";

// อธิบาย: ทำไม "120" === 120 จึงเป็น false
//
