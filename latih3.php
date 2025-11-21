<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silahkan Identifikasi Diri Anda!</br>   
    <?php
        //Berikut ini adalah inisiasi beberapa variabel
        $namad = "Bejo";
        $namat = "Noto";
        $namab = "Nogoro";
    ?>
    <b>Ini adalah kapal federasi planet USS Enterprise<br>
    <?php
        print("Saya $namad,$namat,$namab, kapten kapal</b>");
        echo "<br>";
        echo "saya", $namad,$namat,$namab;
    ?>
</body>
<h3>Harsa Adiyatma Wiratara - A12.2024.07212</h3>
</html>

1. dibuka di luar PHP, tetapi ditutup di dalam PHP membuat HTML jadi tidak rapi
2. output nama tidak ada spasi
3. PHPnya tidak bisa diproses karena dibuka tanpa server