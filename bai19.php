<?php
// BAI 19: NAP CHONG VOI __CALL()
// __call() tu dong chay khi goi 1 ham KHONG TON TAI trong lop
// Dung de xu ly linh hoat so luong tham so khac nhau

class Math {
    // Tu dong bat khi goi ham khong ton tai
    // $name = ten ham duoc goi
    // $args = mang chua cac tham so truyen vao
    public function __call($name, $args) {
        // Xu ly ham "tong" voi so luong tham so tuy y
        if ($name === "tong") {
            return $this->tinhTong($args);
        }

        // Xu ly ham "nhan"
        if ($name === "nhan") {
            return $this->tinhNhan($args);
        }

        // Xu ly ham "trungBinh"
        if ($name === "trungBinh") {
            $tong = array_sum($args);
            return $tong / count($args);
        }

        // Ham khong xac dinh
        echo "Loi: Ham '" . $name . "' khong ton tai!<br>";
        return null;
    }

    private function tinhTong($args) {
        $tong = 0;
        foreach ($args as $so) {
            $tong += $so;
        }
        return $tong;
    }

    private function tinhNhan($args) {
        $ketQua = 1;
        foreach ($args as $so) {
            $ketQua *= $so;
        }
        return $ketQua;
    }
}

// ===== SU DUNG =====
$m = new Math();

echo "=== Ham TONG ===<br>";
echo "tong(1, 2)          = " . $m->tong(1, 2)          . "<br>";
echo "tong(1, 2, 3)       = " . $m->tong(1, 2, 3)       . "<br>";
echo "tong(1, 2, 3, 4)    = " . $m->tong(1, 2, 3, 4)    . "<br>";
echo "tong(10, 20, 30, 40, 50) = " . $m->tong(10, 20, 30, 40, 50) . "<br>";

echo "<br>=== Ham NHAN ===<br>";
echo "nhan(2, 3)       = " . $m->nhan(2, 3)       . "<br>";
echo "nhan(2, 3, 4)    = " . $m->nhan(2, 3, 4)    . "<br>";
echo "nhan(1, 2, 3, 4) = " . $m->nhan(1, 2, 3, 4) . "<br>";

echo "<br>=== Ham TRUNG BINH ===<br>";
echo "trungBinh(10, 20)         = " . $m->trungBinh(10, 20)         . "<br>";
echo "trungBinh(10, 20, 30)     = " . $m->trungBinh(10, 20, 30)     . "<br>";
echo "trungBinh(4, 8, 6, 10, 2) = " . $m->trungBinh(4, 8, 6, 10, 2) . "<br>";

echo "<br>=== Goi ham KHONG TON TAI ===<br>";
$m->chia(10, 2); // Se bao loi tu __call
?>