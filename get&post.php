<?php

// get biasanya untuk mengambil data dalam crud, data nya terlihat di url, jadi tidak cocok untuk login
// if (isset($_GET["nama"])) {
//     $namaSaya = $_GET["nama"];
//     echo "Nama saya adalah ". $namaSaya;
// }

// post biasanya untuk menyimpan data dlm crud, data nya tdk terlihat di url, jadi lebih aman
if (isset($_POST["nama"])) {
    $namaSaya = $_POST["nama"];
    echo "Nama saya adalah ". $namaSaya;
}

?>

<form action="get&post.php" method="POST">
    Nama : <input type="text" name="nama">
    <input type="submit">
</form>