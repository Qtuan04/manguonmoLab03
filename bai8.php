<?php
// BAI 8: XAY DUNG GETTER VA SETTER CHUAN
// Truy xuat va cap nhat du lieu cho thuoc tinh private qua phuong thuc trung gian

class SanPham {
    private $tenSP;
    private $giaSP;

    // ========== GETTER: lay gia tri ==========
    public function getTenSP() {
        return $this->tenSP;
    }

    public function getGiaSP() {
        return $this->giaSP;
    }

    // ========== SETTER: gan gia tri ==========
    public function setTenSP($ten) {
        if (empty($ten)) {
            echo "Loi: Ten san pham khong duoc de trong!<br>";
        } else {
            $this->tenSP = $ten;
        }
    }

    public function setGiaSP($gia) {
        if ($gia < 0) {
            echo "Loi: Gia san pham khong duoc am!<br>";
        } else {
            $this->giaSP = $gia;
        }
    }
}

$sp = new SanPham();

// Gan gia tri qua setter
$sp->setTenSP("Laptop Dell");
$sp->setGiaSP(15000000);

// Lay gia tri qua getter
echo "Ten san pham: " . $sp->getTenSP() . "<br>";
echo "Gia san pham: " . number_format($sp->getGiaSP()) . " VND<br>";

echo "<br>--- Thu nhap gia am ---<br>";
$sp->setGiaSP(-500);   // Bao loi

echo "<br>--- Thu nhap ten trong ---<br>";
$sp->setTenSP("");     // Bao loi
?>