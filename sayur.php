<?php
// Data 1 (Nama sayur)
$sayur = ["Tomat", "Wortel", "Kacang Panjang", "Kentang", "Selada"];

// Data 2 (Harga)
$harga = [5000, 1000, 2000, 3500, 7000];

// Perulangan
// for ($i = 0; $i < count($sayur); $i++) {
//     echo $sayur[$i] . " : " . $harga[$i] . PHP_EOL;
// }

foreach ($sayur as $index => $s) {
    echo $s . " : " . $harga[$index] . PHP_EOL;
}



// <?php
// $sayur = [
//     "Tomat" => 5000,
//     "Wortel" => 1000,
//     "Kacang Panjang" => 2000,
//     "Kentang" => 3500,
//     "Selada" => 7000
// ];

// foreach ($sayur as $nama => $harga) {
//     echo "$nama : $harga<br>";
// }
// ?>

?>