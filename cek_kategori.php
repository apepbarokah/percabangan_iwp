<?php
$harga = 750000;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Output Kategori Jaket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e6e6e6;
            display: flex;
            justify-content: center; /* posisi horizontal tengah */
            align-items: center;    /* posisi vertikal tengah */
            height: 100vh;          /* tinggi penuh layar */
            margin: 0;
        }
        .container {
            width: 450px;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;  /* semua teks ke tengah */
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        hr {
            margin: 12px 0;
        }
    </style>
</head>
<body>

<div class="container">

<?php
echo "<h2>Daftar Kategori Jaket</h2>";
echo "<hr>";

echo "<strong>Affordable Luxury</strong><br>";
echo "<small>Harga di bawah Rp 500.000</small><br><br>";

echo "<strong>Core Luxury</strong><br>";
echo "<small>Rp 500.000 - Rp 1.000.000</small><br><br>";

echo "<strong>Super Premium Luxury</strong><br>";
echo "<small>Harga di atas Rp 1.000.000</small><br><br>";

echo "<h3>Harga Input:</h3>";
echo "Rp " . number_format($harga, 0, ',', '.') . "<br><br>";

echo "<strong>Hasil Kategori:</strong><br>";

if ($harga < 250000 || $harga > 2500000) {
    echo "❌ Harga tidak valid!";
} elseif ($harga < 500000) {
    echo "🟢 Affordable Luxury";
} elseif ($harga <= 1000000) {
    echo "🔵 Core Luxury";
} else {
    echo "🔴 Super Premium Luxury";
}
?>

</div>

</body>
</html>
