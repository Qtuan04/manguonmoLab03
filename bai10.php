<?php
// BAI 10: THUOC TINH TINH (STATIC PROPERTY)
// Bien dung chung cho CA LOP (khong rieng tung doi tuong)
// Muc dich: dem tong so doi tuong da tao

class SinhVien {
    public $ten;
    public $maSV;

    // Static: thuoc ve lop, khong phai tung doi tuong
    // Tat ca doi tuong deu dung chung bien nay
    public static $count = 0;

    public function __construct($ten, $maSV) {
        $this->ten  = $ten;
        $this->maSV = $maSV;

        // Tang bien dem moi khi co sinh vien moi duoc tao
        self::$count++;

        echo "Da them sinh vien: <b>" . $this->ten . "</b> (MS: " . $this->maSV . ")<br>";
    }
}

// Kiem tra ban dau
echo "So sinh vien hien tai: " . SinhVien::$count . "<br><br>";

// Tao cac sinh vien
$sv1 = new SinhVien("Nguyen Van An",  "SV001");
$sv2 = new SinhVien("Tran Thi Bich",  "SV002");
$sv3 = new SinhVien("Le Van Cuong",   "SV003");

echo "<br>Tong sinh vien da tao: <b>" . SinhVien::$count . "</b><br>";
?>