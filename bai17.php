<?php
// BAI 17: SU DUNG INTERFACE
// Interface = "hop dong": lop nao ky vao thi BAT BUOC phai co du cac ham da cam ket
// Khac Abstract: interface khong co thuoc tinh, khong co ham co san

// ===== KHAI BAO INTERFACE =====
interface ThanhToan {
    // Chi khai bao ten ham, khong viet noi dung
    public function pay($amount);
    public function getMethodName();
}

// ===== CAC LOP THUC THI INTERFACE =====
// Dung tu khoa "implements"

class ChuyenKhoan implements ThanhToan {
    private $soTaiKhoan;
    private $nganHang;

    public function __construct($soTK, $nganHang) {
        $this->soTaiKhoan = $soTK;
        $this->nganHang   = $nganHang;
    }

    // BAT BUOC phai co ham nay (da ky trong interface)
    public function pay($amount) {
        echo "Da thanh toan <b>" . number_format($amount) . " VND</b>"
           . " qua Chuyen khoan ngan hang <b>" . $this->nganHang . "</b>"
           . " (TK: " . $this->soTaiKhoan . ")<br>";
    }

    public function getMethodName() {
        return "Chuyen khoan ngan hang";
    }
}

class TheTinDung implements ThanhToan {
    private $soThe;

    public function __construct($soThe) {
        // Chi hien thi 4 so cuoi
        $this->soThe = "****-****-****-" . substr($soThe, -4);
    }

    public function pay($amount) {
        echo "Da thanh toan <b>" . number_format($amount) . " VND</b>"
           . " qua The tin dung <b>" . $this->soThe . "</b><br>";
    }

    public function getMethodName() {
        return "The tin dung";
    }
}

class ViDienTu implements ThanhToan {
    private $soDienThoai;
    private $tenVi;

    public function __construct($sdt, $tenVi = "MoMo") {
        $this->soDienThoai = $sdt;
        $this->tenVi       = $tenVi;
    }

    public function pay($amount) {
        echo "Da thanh toan <b>" . number_format($amount) . " VND</b>"
           . " qua Vi dien tu <b>" . $this->tenVi . "</b>"
           . " (SDT: " . $this->soDienThoai . ")<br>";
    }

    public function getMethodName() {
        return $this->tenVi;
    }
}

// Ham chung: nhan bat ky phuong thuc nao implements ThanhToan
function thanhToanDonHang(ThanhToan $phuongThuc, $tongTien) {
    echo "Phuong thuc: " . $phuongThuc->getMethodName() . "<br>";
    $phuongThuc->pay($tongTien);
    echo "---<br>";
}

// ===== SU DUNG =====
$ck  = new ChuyenKhoan("0123456789", "Vietcombank");
$the = new TheTinDung("4111111111112345");
$vi  = new ViDienTu("0909123456", "MoMo");

$tongTienDonHang = 1250000;

echo "=== Thanh toan don hang: " . number_format($tongTienDonHang) . " VND ===<br><br>";
thanhToanDonHang($ck,  $tongTienDonHang);
thanhToanDonHang($the, $tongTienDonHang);
thanhToanDonHang($vi,  $tongTienDonHang);
?>