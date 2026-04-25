<?php
// BAI 12: TRIEN KHAI KE THUA (EXTENDS)
// Lop con ke thua thuoc tinh va phuong thuc cua lop cha
// => Tai su dung code, khong can viet lai

// ===== LOP CHA =====
if (!class_exists('DongVat')) {
    class DongVat {
        public $ten;
        public $tuoi;

        public function __construct($ten, $tuoi) {
            $this->ten  = $ten;
            $this->tuoi = $tuoi;
        }

        public function giaiThieu() {
            echo "Toi la " . $this->ten . ", " . $this->tuoi . " tuoi.<br>";
        }
    }
}

// ===== LOP CON: ConCho ke thua DongVat =====
// ConCho tu dong co: $ten, $tuoi, giaiThieu()
if (!class_exists('ConCho')) {
    class ConCho extends DongVat {
        // Them thuoc tinh rieng cua ConCho
        public $giong;

        public function __construct($ten, $tuoi, $giong) {
            // Goi ham tao cua lop cha
            parent::__construct($ten, $tuoi);
            $this->giong = $giong;
        }

        // Them hanh vi rieng cua ConCho
        public function keu() {
            echo $this->ten . " dang sua: Gau gau!<br>";
        }

        public function hienThiGiong() {
            echo "Giong cho: " . $this->giong . "<br>";
        }
    }
}

// ===== LOP CON: ConMeo ke thua DongVat =====
if (!class_exists('ConMeo')) {
    class ConMeo extends DongVat {
        public $mauLong;

        public function __construct($ten, $tuoi, $mauLong) {
            parent::__construct($ten, $tuoi);
            $this->mauLong = $mauLong;
        }

        public function keu() {
            echo $this->ten . " dang keu: Meo meo!<br>";
        }
    }
}

// ===== SU DUNG =====
echo "=== Con Cho ===<br>";
$cho = new ConCho("Milu", 3, "Poodle");
$cho->giaiThieu();      // Tu lop cha
$cho->keu();            // Rieng cua ConCho
$cho->hienThiGiong();   // Rieng cua ConCho

echo "<br>=== Con Meo ===<br>";
$meo = new ConMeo("Kitty", 2, "Trang");
$meo->giaiThieu();      // Tu lop cha
$meo->keu();            // Rieng cua ConMeo
echo "Mau long: " . $meo->mauLong . "<br>";
?>