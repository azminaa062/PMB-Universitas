<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$data = mysqli_query($conn,"
SELECT pendaftaran.*, users.nama
FROM pendaftaran
JOIN users
ON pendaftaran.user_id = users.id
");
?>

<h1 class="fw-bold text-center mb-5">
💳 Monitoring Pembayaran
</h1>

<div class="glass p-4">

<table class="table table-hover">

<tr>

<th>Nama</th>
<th>Jurusan</th>
<th>Status Pembayaran</th>

</tr>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $d['nama']; ?></td>

<td><?= $d['jurusan']; ?></td>

<td>

<?php

if($d['pembayaran']=="Sudah Bayar"){

    echo "<span class='badge bg-success'>Sudah Bayar</span>";

}else{

    echo "<span class='badge bg-danger'>Belum Bayar</span>";

}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php include '../layouts/footer.php'; ?>