<?php
// BAI 13: SU DUNG PHAM VI PROTECTED
// protected: chi lop cha va lop con moi truy cap duoc
// (khac private: chi chinh lop do moi dung duoc)

// ===== LOP CHA =====
class DongVat {
    public    $ten;        // Ai cung truy cap duoc
    protected $canNang;    // Chi lop cha + lop con duoc dung
    private   $chipGanKet; // Chi minh lop DongVat duoc dung

    public function __construct($ten, $canNang) {
        $this->ten       = $ten;
        $this->canNang   = $canNang;
        $this->chipGanKet = "CHIP-" . rand(1000, 9999);
    }
}

// ===== LOP CON =====
class ConCho extends DongVat {
    public $giong;

    public function __construct($ten, $canNang, $giong) {
        parent::__construct($ten, $canNang);
        $this->giong = $giong;
    }

    // Lop con DUOC PHEP doc $canNang (protected)
    public function hienThiCanNang() {
        echo $this->ten . " nang: " . $this->canNang . " kg<br>";
    }

    // Lop con DUOC PHEP sua $canNang (protected)
    public function capNhatCanNang($kg) {
        $this->canNang = $kg;
        echo "Cap nhat can nang " . $this->ten . " thanh " . $kg . " kg<br>";
    }
}

// ===== SU DUNG =====
$cho = new ConCho("Milu", 5.2, "Poodle");

// Truy cap public: OK
echo "Ten: " . $cho->ten . "<br>";

// Goi phuong thuc cua lop con de xem protected
$cho->hienThiCanNang();
$cho->capNhatCanNang(6.0);
$cho->hienThiCanNang();

echo "<br>--- Thu truy cap truc tiep (se bao loi, da comment lai) ---<br>";
// echo $cho->canNang;    // LOI: Cannot access protected property
// echo $cho->chipGanKet; // LOI: Cannot access private property
echo "* Mo comment 2 dong tren de xem loi PHP bao gi<br>";
?>