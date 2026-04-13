<?php

echo "<h2>1. ARRAY 1 DIMENSI (INDEXED)</h2>";

// Array 1D (pakai index angka)
$nama = ["Zahra", "Ayu", "Budi"];

// Ambil satu data
echo "Index ke-0: " . $nama[0];
echo "<br><br>";

// Loop semua data
echo "Semua data:<br>";
foreach ($nama as $n) {
    echo $n . "<br>";
}

echo "<hr>";



echo "<h2>2. ARRAY ASOSIATIF</h2>";

// Array associative (pakai key) dan value
$siswa = [
    "nama" => "Zahra",
    "umur" => 18,
    "kelas" => "XII RPL"
];

// Ambil data berdasarkan key
echo "Nama: " . $siswa["nama"];
echo "<br>";
echo "Umur: " . $siswa["umur"];
echo "<br>";
echo "Kelas: " . $siswa["kelas"];

echo "<hr>";



echo "<h2>3. ARRAY 2 DIMENSI</h2>";

// Array 2D (array di dalam array)
$dataSiswa = [
    ["Zahra", 18],
    ["Ayu", 17],
    ["Budi", 19]
];

// Ambil data tertentu
echo "Nama pertama: " . $dataSiswa[1][0]; // pengambilan indeks [baris][kolom]
echo "<br>";
echo "Umur kedua: " . $dataSiswa[1][1];

echo "<br><br>";

// Loop semua data
echo "Semua data:<br>";
foreach ($dataSiswa as $ds) {
    echo "Nama: " . $ds[0] . ", Umur: " . $ds[1] . "<br>";
}

echo "<hr>";



echo "<h2>4. MULTIDIMENSIONAL ARRAY</h2>";

// Array multidimensional (lebih kompleks)
$mahasiswa = [
    [
        "nama" => "Zahra",
        "umur" => 18
    ],
    [
        "nama" => "Ayu",
        "umur" => 17
    ]
];

// Ambil data
echo "Nama pertama: " . $mahasiswa[0]["nama"];
echo "<br>";
echo "Umur kedua: " . $mahasiswa[1]["umur"];

echo "<br><br>";

// Loop semua data (real case)
echo "Semua data:<br>";
foreach ($mahasiswa as $m) {
    echo "Nama: " . $m["nama"] . "<br>";
    echo "Umur: " . $m["umur"] . "<br><br>";
}


?>