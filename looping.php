<?php

echo "For Loop :<br>";
// jumlah sudah jelas dari awal, kamu tahu jumlahnya dari awal
// jalankan dulu kondisinya, baru ditambah
for ($i=0; $i <= 5; $i++) { 
    echo "Perulangan ke $i <br>";
}

echo "<br> While Loop :<br>";
// kamu makan selama masih lapar, jika kenyang baru berhenti, tidak tahu berapa kali makan
$a = 0;
while ($a <= 5) {
    echo "Perulangan ke $a <br>";
    $a++;
}

echo "<br> Do While Loop :<br>";
// satu suapan dulu, baru cek, meski ga enak, kamu udh coba satu suapan
$b = 0;
do {
    echo "Perulangan ke $b <br>";
    $b++;
} while ($b <= 5);

echo "<br> Foreach Loop :<br>";
// kamu punya daftar menu, kamu lihat satu persatu (untuk array)
$nama = ["Salsa", "Nana", "Alya", "Amel", "AUra", "Niah"];
foreach ($nama as $n) {
    echo $n."<br>";
}
