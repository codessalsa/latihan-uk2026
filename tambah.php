<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $golongan = $_POST['golongan'];
    $tgl = $_POST['tgl_lahir'];
    $gaji = $_POST['gaji_pokok'];

    mysqli_query($conn,"INSERT INTO pegawai VALUES('$nip','$nama','$golongan','$tgl','$gaji')");
    header("location:index.php");
}
?>

<h2>TAMBAH DATA</h2>

<form method="POST">
NIP <input name="nip"><br>
Nama <input name="nama"><br>
Golongan 
<select name="golongan">
    <option value="I">I</option>
    <option value="II">II</option>
    <option value="III">III</option>
    <option value="IV">IV</option>
</select><br>
Tgl Lahir <input type="date" name="tgl_lahir"><br>
Gaji <input type="number" name="gaji_pokok"><br><br>

<button name="simpan">Simpan</button>
</form>