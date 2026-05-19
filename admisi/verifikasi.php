<?php

include '../config/koneksi.php';

$id = $_GET['id'];
$status = $_GET['status'];

mysqli_query($conn,"
UPDATE pendaftaran
SET status='$status'
WHERE id='$id'
");

header("Location: review.php");

?>