<?php
// BAI 11: PHUONG THUC TINH (STATIC METHOD)
// Goi ham truc tiep tu ten lop, khong can tao doi tuong bang "new"

class TienTe {
    // Static method: goi bang TienTe::formatVND(...)
    public static function formatVND($soTien) {
        return number_format($soTien, 0, ',', '.') . " VND";
    }

    public static function formatUSD($soTien) {
        return "$" . number_format($soTien, 2, '.', ',');
    }
}

// Goi truc tiep - KHONG can "new TienTe()"
echo "Gia san pham 1: " . TienTe::formatVND(1000000)  . "<br>";
echo "Gia san pham 2: " . TienTe::formatVND(25500000)  . "<br>";
echo "Gia san pham 3: " . TienTe::formatVND(350000)    . "<br>";

echo "<br>";

echo "Gia USD 1: " . TienTe::formatUSD(49.99)  . "<br>";
echo "Gia USD 2: " . TienTe::formatUSD(1299.00) . "<br>";
?>