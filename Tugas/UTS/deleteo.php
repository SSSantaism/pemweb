<?php
include 'koneksio.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

header("Location: indexo.php");
?>