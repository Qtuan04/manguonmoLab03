<?php
// BAI 16: LOP TRUU TUONG (ABSTRACT CLASS)
// Lop cha chi la "khung mau" (template)
// - KHONG the tao doi tuong truc tiep tu lop abstract
// - Lop con BAT BUOC phai tu viet cac ham abstract

// ===== LOP TRUU TUONG =====
abstract class HinhHoc {
    protected $mau;

    public function __construct($mau = "den") {
        $this->mau = $mau;
    }

    // Ham abstract: khai bao nhung KHONG viet noi dung
    // => Lop con bat buoc phai tu dinh nghia lai
    abstract public function tinhDienTich();
    abstract public function tinhChuVi();

    // Ham thuong: lop con dung luon, khong can viet lai
    public function hienThiMau() {
        echo "Mau sac: " . $this->mau . "<br>";
    }

    public function hienThiThongTin() {
        echo "Dien tich: " . $this->tinhDienTich() . "<br>";
        echo "Chu vi   : " . $this->tinhChuVi()    . "<br>";
        $this->hienThiMau();
    }
}

// ===== CAC LOP CON: bat buoc phai implement ham abstract =====
class HinhVuong extends HinhHoc {
    private $canh;

    public function __construct($canh, $mau = "do") {
        parent::__construct($mau);
        $this->canh = $canh;
    }

    public function tinhDienTich() {
        return $this->canh * $this->canh;
    }

    public function tinhChuVi() {
        return 4 * $this->canh;
    }
}

class HinhChuNhat extends HinhHoc {
    private $dai;
    private $rong;

    public function __construct($dai, $rong, $mau = "xanh") {
        parent::__construct($mau);
        $this->dai  = $dai;
        $this->rong = $rong;
    }

    public function tinhDienTich() {
        return $this->dai * $this->rong;
    }

    public function tinhChuVi() {
        return 2 * ($this->dai + $this->rong);
    }
}

class HinhTamGiac extends HinhHoc {
    private $dayLon;
    private $chieuCao;
    private $a, $b, $c; // 3 canh

    public function __construct($dayLon, $chieuCao, $a, $b, $c, $mau = "vang") {
        parent::__construct($mau);
        $this->dayLon   = $dayLon;
        $this->chieuCao = $chieuCao;
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function tinhDienTich() {
        return 0.5 * $this->dayLon * $this->chieuCao;
    }

    public function tinhChuVi() {
        return $this->a + $this->b + $this->c;
    }
}

// ===== SU DUNG =====
echo "=== Hinh Vuong (canh = 5) ===<br>";
$hv = new HinhVuong(5);
$hv->hienThiThongTin();

echo "<br>=== Hinh Chu Nhat (dai=8, rong=4) ===<br>";
$hcn = new HinhChuNhat(8, 4);
$hcn->hienThiThongTin();

echo "<br>=== Hinh Tam Giac (day=6, cao=4, canh: 5-5-6) ===<br>";
$htg = new HinhTamGiac(6, 4, 5, 5, 6);
$htg->hienThiThongTin();

// Thu tao doi tuong truc tiep tu abstract -> SE BAO LOI (mo comment de xem)
// $hh = new HinhHoc(); // LOI: Cannot instantiate abstract class
echo "<br>* Thu 'new HinhHoc()' se bao loi vi day la lop abstract<br>";
?>