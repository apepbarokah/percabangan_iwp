<?php
$harga = 1500000;

echo "<center> Harga Jaket: Rp " . number_format($harga, 0, ',', '.') . "<br><br>";

echo "Daftar Kategori Jaket Berdasarkan Harga:<br>";
echo "----------------------------------------<br>";

echo "<strong>Affordable Luxury</strong><br>";
echo "- Harga di bawah Rp 500.000<br><br>";

echo "<strong>Core Luxury</strong><br>";
echo "- Harga antara Rp 500.000 sampai Rp 1.000.000<br><br>";

echo "<strong>Super Premium Luxury</strong><br>";
echo "- Harga di atas Rp 1.000.000<br><br>";

echo "Kategori Jaket untuk harga input:<br>";

if ($harga < 250000 || $harga > 2500000) {
    echo "Harga tidak valid!";
} elseif ($harga < 500000) {
    echo "Kategori: Affordable Luxury";
} elseif ($harga <= 1000000) {
    echo "Kategori: Core Luxury";
} else {
    echo "Kategori: Super Premium Luxury";
}
?>