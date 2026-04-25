<?php
// BAI 18: DA KE THUA VOI INTERFACE
// PHP chi cho ke thua 1 lop cha (extends)
// Nhung co the IMPLEMENTS nhieu interface cung luc
// => 1 lop dong nhieu vai tro

// ===== KHAI BAO CAC INTERFACE =====
interface ChupAnh {
    public function takePhoto($moTa);
    public function xemAnh();
}

interface Internet {
    public function browseWeb($url);
    public function getNetworkSpeed();
}

interface NgheNhac {
    public function play($baiHat);
    public function stop();
}

// ===== LOP GOI CHUNG =====
class ThietBi {
    protected $tenThietBi;
    protected $thuongHieu;

    public function __construct($ten, $thuongHieu) {
        $this->tenThietBi = $ten;
        $this->thuongHieu = $thuongHieu;
    }

    public function hienThiThongTin() {
        echo "Thiet bi: <b>" . $this->thuongHieu . " " . $this->tenThietBi . "</b><br>";
    }
}

// ===== SMARTPHONE: ke thua ThietBi + implements 3 interface =====
class SmartPhone extends ThietBi implements ChupAnh, Internet, NgheNhac {
    private $danhSachAnh = [];
    private $dangPhat    = "";

    public function __construct($ten, $thuongHieu) {
        parent::__construct($ten, $thuongHieu);
        echo "SmartPhone <b>" . $thuongHieu . " " . $ten . "</b> da khoi dong!<br><br>";
    }

    // ===== Thuc thi ChupAnh =====
    public function takePhoto($moTa) {
        $tenAnh = "IMG_" . (count($this->danhSachAnh) + 1) . ".jpg";
        $this->danhSachAnh[] = ["ten" => $tenAnh, "moTa" => $moTa];
        echo "[Camera] Chup anh: <i>" . $moTa . "</i> => Luu thanh " . $tenAnh . "<br>";
    }

    public function xemAnh() {
        echo "[Gallery] Thu vien anh (" . count($this->danhSachAnh) . " anh):<br>";
        foreach ($this->danhSachAnh as $anh) {
            echo " - " . $anh['ten'] . ": " . $anh['moTa'] . "<br>";
        }
    }

    // ===== Thuc thi Internet =====
    public function browseWeb($url) {
        echo "[Browser] Dang mo: <b>" . $url . "</b>...<br>";
    }

    public function getNetworkSpeed() {
        return "5G - 120 Mbps";
    }

    // ===== Thuc thi NgheNhac =====
    public function play($baiHat) {
        $this->dangPhat = $baiHat;
        echo "[Music] Dang phat: <b>" . $baiHat . "</b><br>";
    }

    public function stop() {
        echo "[Music] Dung phat: " . $this->dangPhat . "<br>";
        $this->dangPhat = "";
    }
}

// ===== MAYTÍNH BANG: chi co Internet va ChupAnh =====
class MayTinhBang extends ThietBi implements ChupAnh, Internet {
    public function __construct($ten, $thuongHieu) {
        parent::__construct($ten, $thuongHieu);
    }

    public function takePhoto($moTa) {
        echo "[Camera May Bang] Chup: " . $moTa . "<br>";
    }

    public function xemAnh() {
        echo "[Gallery May Bang] Hien thi anh...<br>";
    }

    public function browseWeb($url) {
        echo "[Trinh duyet May Bang] Mo: " . $url . "<br>";
    }

    public function getNetworkSpeed() {
        return "WiFi - 50 Mbps";
    }
}

// ===== SU DUNG =====
$phone = new SmartPhone("iPhone 16 Pro", "Apple");
$phone->hienThiThongTin();
echo "Toc do mang: " . $phone->getNetworkSpeed() . "<br><br>";

echo "--- Chup anh ---<br>";
$phone->takePhoto("Bua com gia dinh");
$phone->takePhoto("Hoang hon bien");
$phone->takePhoto("Selfie cung ban be");
$phone->xemAnh();

echo "<br>--- Luot web ---<br>";
$phone->browseWeb("https://google.com");
$phone->browseWeb("https://youtube.com");

echo "<br>--- Nghe nhac ---<br>";
$phone->play("Shape of You - Ed Sheeran");
$phone->stop();

echo "<br>=============================<br>";
$tablet = new MayTinhBang("iPad Air", "Apple");
$tablet->hienThiThongTin();
echo "Toc do mang: " . $tablet->getNetworkSpeed() . "<br>";
$tablet->takePhoto("Phong hop online");
$tablet->browseWeb("https://claude.ai");
?>