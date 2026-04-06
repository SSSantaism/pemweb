<?php
include 'koneksio.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<h2>Edit Data</h2>
<form method="POST" action="updateo.php">
    <input type="hidden" name="id" value="<?= $d['id']; ?>">

    Nim: <input type="text" name="nim" value="<?= $d['nim']; ?>"><br>
    Nama: <input type="text" name="nama" value="<?= $d['nama']; ?>"><br>
    Jurusan: <input type="text" name="jurusan" value="<?= $d['jurusan']; ?>"><br>
    Alamat: <input type="text" name="alamat" value="<?= $d['alamat']; ?>"><br>

    <button type="submit">Update</button>
</form>