<?php
include 'koneksio.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

mysqli_query($conn, "INSERT INTO mahasiswa (id, nim, nama, jurusan, alamat) VALUES ('$id', '$nim', '$nama', '$jurusan', '$alamat')");

header("Location: indexo.php");
?>