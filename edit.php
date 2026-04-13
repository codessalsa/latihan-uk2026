<?php
include 'koneksi.php';

$nip_lama = $_GET['nip'];
$data = mysqli_query($conn,"SELECT * FROM pegawai WHERE nip='$nip_lama'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nip_baru = $_POST['nip'];
    $nama = $_POST['nama'];
    $golongan = $_POST['golongan'];
    $tgl = $_POST['tgl_lahir'];
    $gaji = $_POST['gaji_pokok'];

    mysqli_query($conn,"UPDATE pegawai SET
        nip='$nip_baru',
        nama='$nama',
        golongan='$golongan',
        tgl_lahir='$tgl',
        gaji_pokok='$gaji'
        WHERE nip='$nip_lama'
    ");

    header("location:index.php");
}
?>

<h2>EDIT DATA</h2>
<form method="POST">
NIP <input name="nip" value="<?= $d['nip'] ?>"><br>
Nama <input name="nama" value="<?= $d['nama'] ?>"><br>
Golongan 
<select name="golongan">
    <option value="I" <?= $d['golongan']=='I'?'selected':'' ?>>I</option>
    <option value="II" <?= $d['golongan']=='II'?'selected':'' ?>>II</option>
    <option value="III" <?= $d['golongan']=='III'?'selected':'' ?>>III</option>
    <option value="IV" <?= $d['golongan']=='IV'?'selected':'' ?>>IV</option>
</select><br>
Tgl Lahir <input type="date" name="tgl_lahir" value="<?= $d['tgl_lahir'] ?>"><br>
Gaji <input type="number" name="gaji_pokok" value="<?= $d['gaji_pokok'] ?>"><br><br>
<button name="update">Update</button>
</form>