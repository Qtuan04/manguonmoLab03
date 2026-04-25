<?php
// BAI 6: HAM HUY __DESTRUCT()
// Tu dong chay khi doi tuong bi xoa khoi bo nho (cuoi script hoac gan = null)

if (!class_exists('NguoiDung')) {
    class NguoiDung {
        public $tenDangNhap;
        public $email;

        public function __construct($user, $mail) {
            $this->tenDangNhap = $user;
            $this->email       = $mail;
            echo "Doi tuong <b>" . $this->tenDangNhap . "</b> da duoc tao<br>";
        }

        // Ham huy: tu dong chay khi doi tuong bi giai phong
        public function __destruct() {
            echo "Doi tuong <b>" . $this->tenDangNhap . "</b> da bi huy<br>";
        }
    }
}

echo "--- Bat dau tao doi tuong ---<br>";
$user1 = new NguoiDung("admin", "admin@gmail.com");
$user2 = new NguoiDung("hocsinh01", "hocsinh01@gmail.com");

echo "<br>--- Huy thu cong user1 ---<br>";
$user1 = null; // Gan null => kich hoat __destruct cua user1

echo "<br>--- Ket thuc script, user2 tu dong bi huy ---<br>";
// Luc nay __destruct cua user2 se tu chay
?>