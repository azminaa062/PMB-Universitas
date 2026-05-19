<?php

include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE pendaftaran
SET ospek='Sudah'
WHERE id='$id'
");

header("Location: ospek.php");

?>