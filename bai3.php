<?php
// BAI 3: VIET PHUONG THUC HIEN THI THONG TIN
// Bo sung hanh vi cho lop Sach: tu gioi thieu thong tin cua chinh no

if (!class_exists('Sach')) {
    class Sach {
        public $tenSach;
        public $tacGia;
        public $namXuatBan;

        // Phuong thuc hien thi thong tin
        public function hienThiThongTin() {
            return "Ten sach: " . $this->tenSach
                . " | Tac gia: " . $this->tacGia
                . " | Nam XB: " . $this->namXuatBan;
        }
    }
}

// Tao doi tuong va goi phuong thuc
$sach1 = new Sach();
$sach1->tenSach    = "Lap trinh PHP";
$sach1->tacGia     = "Nguyen Van A";
$sach1->namXuatBan = 2021;

$sach2 = new Sach();
$sach2->tenSach    = "Co so du lieu";
$sach2->tacGia     = "Tran Thi B";
$sach2->namXuatBan = 2020;

echo $sach1->hienThiThongTin() . "<br>";
echo $sach2->hienThiThongTin() . "<br>";
?>