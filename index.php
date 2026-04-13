<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM pegawai");
?>

<h2>DATA PEGAWAI</h2>

<a href="tambah.php">Tambah Data</a>

<table border="1">
<tr>
    <th>NIP</th>
    <th>Nama</th>
    <th>Golongan</th>
    <th>Tgl Lahir</th> 
    <th>Gaji Pokok</th>
    <th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $d['nip'] ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['golongan'] ?></td>
    <td><?= $d['tgl_lahir'] ?></td>
    <td><?= $d['gaji_pokok'] ?></td>
    <td>
        <a href="edit.php?nip=<?= $d['nip'] ?>">Edit</a>
        <a href="hapus.php?nip=<?= $d['nip'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>