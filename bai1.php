<?php
// BAI 1: KHAI BAO LOP DON GIAN
// Xay dung lop "Sach" dai dien cho thuc the sach trong thu vien
 
if (!class_exists('Sach')) {
    class Sach {
        public $tenSach;      // Ten cuon sach
        public $tacGia;       // Tac gia cuon sach
        public $namXuatBan;   // Nam phat hanh
    }
}
 
// Kiem tra: tao thu 1 doi tuong de xem lop hoat dong khong
$sach = new Sach();
$sach->tenSach    = "Lap trinh PHP co ban";
$sach->tacGia     = "Nguyen Quoc Tuan";
$sach->namXuatBan = 2024;
 
echo "Ten sach    : " . $sach->tenSach    . "<br>";
echo "Tac gia     : " . $sach->tacGia     . "<br>";
echo "Nam xuat ban: " . $sach->namXuatBan . "<br>";
?>
 