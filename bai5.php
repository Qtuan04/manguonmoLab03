<?php
// BAI 5: HAM TAO __CONSTRUCT()
// Tu dong gan du lieu ban dau cho doi tuong ngay khi dung tu khoa "new"

if (!class_exists('NguoiDung')) {
    class NguoiDung {
        public $tenDangNhap;
        public $email;

        // Ham tao: chay ngay lap tuc khi viet "new NguoiDung(...)"
        public function __construct($user, $mail) {
            $this->tenDangNhap = $user;
            $this->email       = $mail;

            // In thong bao khi tao thanh cong
            echo "Da tao nguoi dung: <b>" . $this->tenDangNhap . "</b><br>";
        }
    }
}

// Tao doi tuong - ham __construct tu dong chay
$user1 = new NguoiDung("admin", "admin@gmail.com");
echo "Ten dang nhap: " . $user1->tenDangNhap . "<br>";
echo "Email        : " . $user1->email        . "<br>";

echo "<br>";

$user2 = new NguoiDung("hocsinh01", "hocsinh01@gmail.com");
echo "Ten dang nhap: " . $user2->tenDangNhap . "<br>";
echo "Email        : " . $user2->email        . "<br>";
?>