<?php
include 'koneksi.php';

$nip = $_GET['nip'];

mysqli_query($conn,"DELETE FROM pegawai WHERE nip='$nip'");

header("location:index.php");
?>