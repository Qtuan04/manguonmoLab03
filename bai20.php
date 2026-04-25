<?php
// BAI 20 (NANG CAO): HE THONG QUAN LY KHO HANG & DOANH THU DA TANG
// Ket hop: Trait, Interface, Abstract, Static, Exception, Magic Method

// =============================================
// 1. TRAIT: Ghi log hoat dong
// =============================================
if (!trait_exists('ProductLogger')) {
    trait ProductLogger {
        private $logList = [];

        public function log($msg) {
            $thoiGian      = date("H:i:s");
            $this->logList[] = "[" . $thoiGian . "] " . $msg;
            echo "<span style='color:gray'>[LOG " . $thoiGian . "] " . $msg . "</span><br>";
        }

        public function hienThiLog() {
            echo "<br>=== LICH SU HOAT DONG ===<br>";
            foreach ($this->logList as $entry) {
                echo $entry . "<br>";
            }
        }
    }
}

// =============================================
// 2. INTERFACE
// =============================================
if (!interface_exists('IDiscount')) {
    interface IDiscount {
        public function applyDiscount($percent); // Ap dung chiet khau %
    }
}

if (!interface_exists('ITaxable')) {
    interface ITaxable {
        public function getPriceWithTax();       // Gia sau thue
    }
}

// =============================================
// 3. ABSTRACT CLASS: Nen tang san pham
// =============================================
if (!class_exists('BaseProduct')) {
    abstract class BaseProduct {
        protected $ten;
        protected $soLuong;
        protected $gia;

        // Static: tong gia tri TOAN BO kho hang
        public static $tongGiaTriKho = 0;

        public function __construct($ten, $soLuong, $gia) {
            // Kiem tra du lieu dau vao bang Exception
            if (empty($ten)) {
                throw new InvalidArgumentException("Loi: Ten san pham khong duoc trong!");
            }
            if ($soLuong < 0) {
                throw new InvalidArgumentException("Loi: So luong khong duoc am!");
            }
            if ($gia < 0) {
                throw new InvalidArgumentException("Loi: Gia khong duoc am!");
            }

            $this->ten      = $ten;
            $this->soLuong  = $soLuong;
            $this->gia      = $gia;

            // Cap nhat tong gia tri kho
            self::$tongGiaTriKho += ($gia * $soLuong);
        }

        abstract public function getCategory();
        abstract public function getMoTa();

        public function getTen()      { return $this->ten; }
        public function getSoLuong()  { return $this->soLuong; }
        public function getGia()      { return $this->gia; }

        public function hienThiCoBan() {
            echo "San pham : <b>" . $this->ten     . "</b><br>";
            echo "Danh muc : "   . $this->getCategory()  . "<br>";
            echo "Mo ta    : "   . $this->getMoTa()       . "<br>";
            echo "So luong : "   . $this->soLuong          . " cai<br>";
            echo "Don gia  : "   . number_format($this->gia) . " VND<br>";
        }

        public function __toString() {
            return "[" . $this->getCategory() . "] " . $this->ten
                . " - " . number_format($this->gia) . " VND x " . $this->soLuong;
        }
    }
}

// =============================================
// 4. CLASS LAPTOP
// =============================================
if (!class_exists('Laptop')) {
    class Laptop extends BaseProduct implements IDiscount, ITaxable {
        use ProductLogger;

        private $ram;
        private $cpu;
        private const TAX_RATE = 0.10;

        public function __construct($ten, $soLuong, $gia, $ram, $cpu) {
            parent::__construct($ten, $soLuong, $gia);
            $this->ram = $ram;
            $this->cpu = $cpu;
            $this->log("Tao moi san pham: " . $ten . " (SL: " . $soLuong . ")");
        }

        public function getCategory() { return "Laptop"; }
        public function getMoTa()     { return $this->cpu . " | RAM " . $this->ram . "GB"; }

        public function applyDiscount($percent) {
            if ($percent <= 0 || $percent >= 100) {
                throw new InvalidArgumentException("Loi: Phan tram chiet khau phai tu 1 den 99!");
            }
            $giaGoc    = $this->gia;
            $this->gia = $this->gia * (1 - $percent / 100);
            $tietKiem  = $giaGoc - $this->gia;

            $this->log("Ap dung chiet khau " . $percent . "%: "
                    . number_format($giaGoc) . " => " . number_format($this->gia)
                    . " VND (tiet kiem " . number_format($tietKiem) . " VND)");

            return $this->gia;
        }

        public function getPriceWithTax() {
            return $this->gia * (1 + self::TAX_RATE);
        }

        public function hienThiDayDu() {
            $this->hienThiCoBan();
            echo "Gia co thue: " . number_format($this->getPriceWithTax()) . " VND<br>";
        }
    }
}

// =============================================
// 5. CLASS DIEN THOAI
// =============================================
if (!class_exists('DienThoai')) {
    class DienThoai extends BaseProduct implements IDiscount, ITaxable {
        use ProductLogger;

        private $pin;
        private $manHinh;
        private const TAX_RATE = 0.08;

        public function __construct($ten, $soLuong, $gia, $pin, $manHinh) {
            parent::__construct($ten, $soLuong, $gia);
            $this->pin     = $pin;
            $this->manHinh = $manHinh;
            $this->log("Tao moi san pham: " . $ten . " (SL: " . $soLuong . ")");
        }

        public function getCategory() { return "Dien Thoai"; }
        public function getMoTa()     { return "Man hinh " . $this->manHinh . " | Pin " . $this->pin . " mAh"; }

        public function applyDiscount($percent) {
            if ($percent <= 0 || $percent >= 100) {
                throw new InvalidArgumentException("Loi: Phan tram chiet khau khong hop le!");
            }
            $giaGoc    = $this->gia;
            $this->gia = $this->gia * (1 - $percent / 100);
            $this->log("Chiet khau " . $percent . "%: " . number_format($giaGoc)
                    . " => " . number_format($this->gia) . " VND");
            return $this->gia;
        }

        public function getPriceWithTax() {
            return $this->gia * (1 + self::TAX_RATE);
        }

        public function hienThiDayDu() {
            $this->hienThiCoBan();
            echo "Gia co thue: " . number_format($this->getPriceWithTax()) . " VND<br>";
        }
    }
}

// =============================================
// 6. CHAY CHUONG TRINH
// =============================================
echo "<h3>===== HE THONG QUAN LY KHO HANG =====</h3>";

try {
    echo "<b>>>> Nhap kho san pham moi:</b><br>";
    $laptop1 = new Laptop("MacBook Air M3",    5, 28000000, 16, "Apple M3");
    $laptop2 = new Laptop("Dell XPS 15",       3, 35000000, 32, "Intel Core i9");
    $dt1     = new DienThoai("Samsung S24 Ultra", 10, 30000000, 5000, "6.8 inch");
    $dt2     = new DienThoai("iPhone 15 Pro",      8, 32000000, 4422, "6.1 inch");

    echo "<br>Tong gia tri kho hien tai: <b>"
       . number_format(BaseProduct::$tongGiaTriKho) . " VND</b><br>";

    echo "<br><b>>>> Thong tin Laptop 1:</b><br>";
    $laptop1->hienThiDayDu();

    echo "<br><b>>>> Thong tin Dien thoai 1:</b><br>";
    $dt1->hienThiDayDu();

    echo "<br><b>>>> Sale cuoi nam: ap dung chiet khau!</b><br>";
    $laptop1->applyDiscount(15);  // Giam 15%
    $dt1->applyDiscount(20);      // Giam 20%
    
    // Thu loi: qua 100%
    try {
        $laptop2->applyDiscount(150); 
    } catch (InvalidArgumentException $e) {
        echo "<span style='color:red'>EXCEPTION: " . $e->getMessage() . "</span><br>";
    }

    echo "<br><b>>>> Danh sach kho (dung __toString):</b><br>";
    $danhSach = [$laptop1, $laptop2, $dt1, $dt2];
    foreach ($danhSach as $sp) {
        echo "- " . $sp . "<br>"; 
    }

    echo "<br><b>>>> Log hoat dong:</b><br>";
    $laptop1->hienThiLog();
    $dt1->hienThiLog();

} catch (InvalidArgumentException $e) {
    echo "<span style='color:red'>EXCEPTION: " . $e->getMessage() . "</span><br>";
}

echo "<br><b>>>> Thu tao san pham loi (gia am):</b><br>";
try {
    $spLoi = new Laptop("San pham loi", 1, -5000000, 8, "Test");
} catch (InvalidArgumentException $e) {
    echo "<span style='color:red'>EXCEPTION bat duoc: " . $e->getMessage() . "</span><br>";
}
?>
?>