<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$search = $_GET['search'] ?? '';

$data = mysqli_query($conn,"
SELECT pendaftaran.*, users.nama, users.email
FROM pendaftaran
JOIN users
ON pendaftaran.user_id = users.id
WHERE users.nama LIKE '%$search%'
ORDER BY pendaftaran.id DESC
");
?>

<h1 class="fw-bold text-center mb-5">
📋 Review Pendaftaran
</h1>

<div class="glass p-4">

<form method="GET" class="mb-4">

<input type="text"
name="search"
class="form-control rounded-pill"
placeholder="Cari mahasiswa...">

</form>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>Foto</th>
<th>Nama</th>
<th>Email</th>
<th>Jurusan</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_assoc($data)){ ?>

<tr>

<td>

<img src="../uploads/<?= $d['foto']; ?>"
width="70"
height="70"
style="object-fit:cover;border-radius:15px;">

</td>

<td><?= $d['nama']; ?></td>

<td><?= $d['email']; ?></td>

<td><?= $d['jurusan']; ?></td>

<td>

<?php

if($d['status']=="Pending"){

echo "<span class='badge bg-warning'>Pending</span>";

}elseif($d['status']=="Lolos"){

echo "<span class='badge bg-success'>Lolos</span>";

}else{

echo "<span class='badge bg-danger'>Ditolak</span>";

}

?>

</td>

<td>

<a href="detail.php?id=<?= $d['id']; ?>"
class="btn btn-primary btn-sm rounded-pill">

Detail

</a>

<a href="verifikasi.php?id=<?= $d['id']; ?>&status=Lolos"
class="btn btn-success btn-sm rounded-pill">

Lolos

</a>

<a href="verifikasi.php?id=<?= $d['id']; ?>&status=Ditolak"
class="btn btn-danger btn-sm rounded-pill">

Tolak

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>