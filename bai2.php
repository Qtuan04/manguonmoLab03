<?php
// BAI 2: KHOI TAO DOI TUONG (NEW KEYWORD)
// Tao ra cac thuc the sach cu the bang tu khoa "new"

if (!class_exists('Sach')) {
    class Sach {
        public $tenSach;
        public $tacGia;
        public $namXuatBan;
    }
}

// Tao doi tuong thu 1
$sach1 = new Sach();
$sach1->tenSach    = "Lap trinh PHP";
$sach1->tacGia     = "Nguyen Van A";
$sach1->namXuatBan = 2021;

// Tao doi tuong thu 2
$sach2 = new Sach();
$sach2->tenSach    = "Co so du lieu";
$sach2->tacGia     = "Tran Thi B";
$sach2->namXuatBan = 2020;

// Hien thi thong tin sach 1
echo "<b>Sach 1:</b><br>";
echo "Ten sach    : " . $sach1->tenSach    . "<br>";
echo "Tac gia     : " . $sach1->tacGia     . "<br>";
echo "Nam xuat ban: " . $sach1->namXuatBan . "<br>";

echo "<br>";

// Hien thi thong tin sach 2
echo "<b>Sach 2:</b><br>";
echo "Ten sach    : " . $sach2->tenSach    . "<br>";
echo "Tac gia     : " . $sach2->tacGia     . "<br>";
echo "Nam xuat ban: " . $sach2->namXuatBan . "<br>";
?>