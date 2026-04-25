<?php
// BAI 4: SU DUNG TU KHOA $THIS TRONG CAP NHAT DU LIEU
// Thay doi du lieu noi bo cua doi tuong thong qua phuong thuc

if (!class_exists('Sach')) {
    class Sach {
        public $tenSach;
        public $tacGia;
        public $namXuatBan;

        public function hienThiThongTin() {
            return "Ten sach: " . $this->tenSach
                . " | Tac gia: " . $this->tacGia
                . " | Nam XB: " . $this->namXuatBan;
        }

        // Phuong thuc cap nhat nam xuat ban
        // $this->namXuatBan tro dung vao doi tuong dang goi ham nay
        public function capNhatNamXB($nam) {
            $this->namXuatBan = $nam;
        }
    }
}

$sach = new Sach();
$sach->tenSach    = "Lap trinh PHP";
$sach->tacGia     = "Nguyen Van A";
$sach->namXuatBan = 2020;

echo "Truoc khi cap nhat: " . $sach->hienThiThongTin() . "<br>";

// Cap nhat nam xuat ban moi
$sach->capNhatNamXB(2024);

echo "Sau khi cap nhat : " . $sach->hienThiThongTin() . "<br>";
?>