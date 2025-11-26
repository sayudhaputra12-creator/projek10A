<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silakan identifikasikan diri Anda! <br>

    <?php 
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";

    echo "<b>Ini adalah kapal Federasi Planet USS Enterprise.</b><br>";

    echo "<b>Saya $namad, $namat, $namab, kapten kapal.</b><br>";

    echo "Saya $namad $namat $namab <br>";
    ?>

    <h3>Cleta Sayudha Riqueza Putra / A12.2024.07190</h3>
</body>
</html>

<!-- 

1. Ada dua pembukaan tag PHP (<?php) tetapi tidak ditutup dengan benar sehingga menyebabkan error.
2. Pada print("Saya $namad,$namat,$namab,kapten kapal.</b>"); 
   - Terdapat tag <b> dibuka di luar string, dan </b> di dalam string → menyebabkan syntax error.
3. Baris 'print $namad, $namat, $namab;' berada di luar tag PHP → menyebabkan error.
4. echo "saya", $namad,$namat,$namab; kurang tepat karena echo menerima parameter terpisah. 
   Sebaiknya gabungkan dalam satu string.
5. Tidak konsisten dalam menutup tag PHP.
-->
