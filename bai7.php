<?php
// BAI 7: PHAM VI TRUY CAP PRIVATE
// Bao ve du lieu ben trong lop, khong cho ben ngoai truy cap tuy tien

class TaiKhoan {
    public $tenDangNhap;

    // private: chi chinh lop nay moi duoc doc/ghi $matKhau
    private $matKhau;

    public function __construct($user) {
        $this->tenDangNhap = $user;
    }

    // Phai dung phuong thuc nay de doi mat khau
    public function setMatKhau($newPass) {
        // Kiem tra do dai toi thieu 6 ky tu
        if (strlen($newPass) < 6) {
            echo "Loi: Mat khau phai co it nhat 6 ky tu!<br>";
        } else {
            $this->matKhau = $newPass;
            echo "Cap nhat mat khau thanh cong!<br>";
        }
    }

    // Hien thi trang thai tai khoan (khong lo mat khau)
    public function hienThiInfo() {
        echo "Tai khoan: " . $this->tenDangNhap . "<br>";
    }
}

$tk = new TaiKhoan("admin");
$tk->hienThiInfo();

echo "<br>--- Thu dat mat khau ngan qua ---<br>";
$tk->setMatKhau("123");       // Qua ngan -> bao loi

echo "<br>--- Dat mat khau hop le ---<br>";
$tk->setMatKhau("abc123");    // Du 6 ky tu -> thanh cong

// Thu truy cap truc tiep -> SE BAO LOI, mo comment de xem
// echo $tk->matKhau;
echo "<br>* Truy cap truc tiep vao matKhau se bao loi (da comment lai)";
?>