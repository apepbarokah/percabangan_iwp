<?php
$harga = $_POST['harga'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Kategori Jaket</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">

    <?php
    echo "<h2>Hasil Cek Harga Jaket</h2>";

    if ($harga < 250000 || $harga > 2500000) {
        echo "<div class='card error'>
                <p>❌ Harga tidak valid!</p>
                <p>Masukkan harga antara Rp 250.000 - Rp 2.500.000</p>
              </div>";
    } else {
  
        if ($harga < 500000) {
            $kategori = "🟢 Affordable Luxury";
            $warna = "green";
        } elseif ($harga <= 1000000) {
            $kategori = "🔵 Core Luxury";
            $warna = "blue";
        } else {
            $kategori = "🔴 Super Premium Luxury";
            $warna = "red";
        }

        echo "<div class='card $warna'>
                <h3>Kategori Jaket</h3>
                <p>Harga: <strong>Rp " . number_format($harga, 0, ',', '.') . "</strong></p>
                <p><strong>$kategori</strong></p>
              </div>";
    }
    ?>

    <a href="index.html" class="btn-back">⬅ Kembali</a>

</div>

</body>
</html>
