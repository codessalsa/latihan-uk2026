<?php

$nama = "Salsabila Az Zahra";
$umur = 15;
$punyaKTP = true;
$punyaSuratIzinOrtu = false;

// satu kondisi
// if ($umur >= 17) {
//     echo $nama." boleh membuat KTP";
// }

// dua kondisi
// if ($umur >= 17) {
//     echo $nama." sudah dewasa";
// } else {
//     echo $nama." masih belum dewasa";
// }

// banyak kondisi
// if ($umur >= 46) {
//     echo $nama." masuk kelompok lansia";
// } elseif ($umur >= 26) {
//     echo $nama." masuk kelompok dewasa";
// } elseif ($umur >= 12) {
//     echo $nama." masuk kelompok remaja";
// } elseif ($umur >= 5) {
//     echo $nama." masuk kelompok anak-anak";
// } else {
//     echo $nama." masih bayi";
// }

// nested if (if didalam if)
// if ($umur >= 17) {
//     if ($umur >=21) {
//         echo $nama." sudah dewasa dan boleh menikah";
//     } else {
//         echo $nama." sudah dewasa, tapi belum cukup umur untuk menikah";
//     }
// } else {
//     echo $nama." masih dibawah umur";
// }

// ternary menggunakan && (semua syarat terpenuhi)
// if ($umur >= 17 && $punyaKTP == true) {
//     echo $nama." boleh membuat SIM";
// } else {
//     echo $nama." belum boleh membuat SIM";
// }

// ternary menggunakan || (cukup salah satu syarat terpenuhi)
// if ($umur >= 17 || $punyaSuratIzinOrtu == true) {
//     echo $nama." boleh menginap di hotel";
// } else {
//     echo $nama." tidak boleh menginap di hotel";
// }

// variabel = (kondisi) ? true : false;
$ketSIM = $umur >= 17 ? $nama." boleh memiliki SIM" : $nama." belum boleh memiliki SIM";
echo $ketSIM;