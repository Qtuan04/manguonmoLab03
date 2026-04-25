<?php
namespace B14;
// BAI 14: GHI DE PHUONG THUC (OVERRIDE / METHOD OVERRIDING)
// Lop con dinh nghia lai ham cung ten voi lop cha
// => Hanh vi thay doi tuy theo tung lop con

// ===== LOP CHA =====
class DongVatB14 {
    public $ten;

    public function __construct($ten) {
        $this->ten = $ten;
    }

    // Ham mac dinh o lop cha
    public function phatAmThanh() {
        echo $this->ten . " phat ra am thanh chung chung...<br>";
    }

    public function giaiThieu() {
        echo "Toi la dong vat ten " . $this->ten . "<br>";
    }
}

// ===== LOP CON: GHI DE phatAmThanh =====
class ConChoB14 extends DongVatB14 {
    // GHI DE: thay the hoan toan ham cua lop cha
    public function phatAmThanh() {
        echo $this->ten . ": Gau! Gau! Gau!<br>";
    }
}

class ConMeoB14 extends DongVatB14 {
    public function phatAmThanh() {
        echo $this->ten . ": Meo~ Meo~<br>";
    }
}

class ConVitB14 extends DongVatB14 {
    public function phatAmThanh() {
        echo $this->ten . ": Qua qua qua!<br>";
    }
}

class ConBoB14 extends DongVatB14 {
    // Ghi de va goi them ham cua lop cha bang parent::
    public function phatAmThanh() {
        parent::phatAmThanh(); // Goi ham goc cua lop cha truoc
        echo $this->ten . ": Moo~ Moo~<br>";
    }
}

// ===== SU DUNG =====
$cho = new ConChoB14("Milu");
$meo = new ConMeoB14("Kitty");
$vit = new ConVitB14("Donald");
$bo  = new ConBoB14("Bo sua");

echo "=== Tung con vat phat am thanh rieng ===<br>";
$cho->phatAmThanh();
$meo->phatAmThanh();
$vit->phatAmThanh();

echo "<br>=== ConBo: goi ca ham cha lan ham con ===<br>";
$bo->phatAmThanh();

echo "<br>=== Ham giaiThieu KHONG bi ghi de: tat ca dung chung ===<br>";
$cho->giaiThieu();
$meo->giaiThieu();
?>