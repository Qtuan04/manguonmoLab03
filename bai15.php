<?php
namespace B15;
// BAI 15: TINH DA HINH (POLYMORPHISM)
// Cung 1 ham, cung 1 ten phuong thuc
// => Tu dong goi dung version cua tung doi tuong thuc te luc chay

// ===== CAC LOP (lay lai tu bai 14) =====
class DongVatB15 {
    public $ten;

    public function __construct($ten) {
        $this->ten = $ten;
    }

    public function phatAmThanh() {
        echo $this->ten . " phat ra am thanh...<br>";
    }
}

class ConChoB15 extends DongVatB15 {
    public function phatAmThanh() {
        echo $this->ten . ": Gau! Gau!<br>";
    }
}

class ConMeoB15 extends DongVatB15 {
    public function phatAmThanh() {
        echo $this->ten . ": Meo~ Meo~<br>";
    }
}

class ConVitB15 extends DongVatB15 {
    public function phatAmThanh() {
        echo $this->ten . ": Qua qua!<br>";
    }
}

// ===== HAM DA HINH =====
// Ham nhan vao bat ky doi tuong nao co kieu DongVat
// => Tu dong biet goi ham cua dung lop con do
function animalSound(DongVatB15 $animal) {
    $animal->phatAmThanh();
}

// Ham xu ly ca 1 mang nhieu dong vat
function tatCaPhatAmThanh(array $danhSach) {
    echo "=== Tat ca cung phat am thanh ===<br>";
    foreach ($danhSach as $animal) {
        animalSound($animal);
    }
}

// ===== SU DUNG =====
$cho = new ConChoB15("Milu");
$meo = new ConMeoB15("Kitty");
$vit = new ConVitB15("Donald");
$cha = new DongVatB15("Dong vat la");

echo "=== Goi tung con mot ===<br>";
animalSound($cho);
animalSound($meo);
animalSound($vit);
animalSound($cha);

echo "<br>";

// Cho vao mang va xu ly 1 luot
$danhSachDongVat = [
    new ConChoB15("Rex"),
    new ConMeoB15("Tom"),
    new ConVitB15("Daffy"),
    new ConChoB15("Buddy"),
];

tatCaPhatAmThanh($danhSachDongVat);
?>