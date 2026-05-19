<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE user_id='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="row justify-content-center">

<div class="col-md-7 fade-up">

<div class="glass p-5 text-center">

<h1 class="fw-bold mb-4">
Status Ospek
</h1>

<?php

if($data['ospek']=="Sudah"){

    echo "
    <div class='alert alert-success rounded-4 p-4'>
    <h2>🎓 Sudah Mengikuti Ospek</h2>
    </div>
    ";

}else{

    echo "
    <div class='alert alert-warning rounded-4 p-4'>
    <h2>⏳ Belum Mengikuti Ospek</h2>
    </div>
    ";

}

?>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>