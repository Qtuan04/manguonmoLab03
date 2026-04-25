<?php
// BAI 9: KHAI BAO VA SU DUNG HANG SO (CONST)
// Gia tri bat bien, khai bao 1 lan dung mai mai, khong ai thay doi duoc

class HinhTron {
    // Hang so: khong co $, khong thay doi duoc
    const PI = 3.14;

    // Tinh dien tich: dung "self::" de truy cap hang so trong noi bo lop
    public function tinhDienTich($banKinh) {
        return self::PI * $banKinh * $banKinh;
    }

    // Tinh chu vi
    public function tinhChuVi($banKinh) {
        return 2 * self::PI * $banKinh;
    }
}

// Truy cap hang so tu ben ngoai (khong can new)
echo "Gia tri PI: " . HinhTron::PI . "<br><br>";

// Tao doi tuong va tinh toan
$ht = new HinhTron();

$banKinh = 5;
echo "Ban kinh   : " . $banKinh . "<br>";
echo "Dien tich  : " . $ht->tinhDienTich($banKinh) . "<br>";
echo "Chu vi     : " . $ht->tinhChuVi($banKinh)    . "<br>";

echo "<br>";

$banKinh2 = 10;
echo "Ban kinh   : " . $banKinh2 . "<br>";
echo "Dien tich  : " . $ht->tinhDienTich($banKinh2) . "<br>";
echo "Chu vi     : " . $ht->tinhChuVi($banKinh2)    . "<br>";
?>