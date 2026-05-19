<?php

include '../config/koneksi.php';

if(isset($_GET['terima'])){

$id = $_GET['terima'];

mysqli_query($conn,"
UPDATE berkas
SET status='Diterima'
WHERE id='$id'
");

}

$data = mysqli_query($conn,"
SELECT * FROM berkas
");

?>

<?php include '../templates/navbar.php'; ?>

<div class="container mt-5">

<div class="card shadow-lg p-4">

<h2>Verifikasi Berkas</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Foto</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id']; ?></td>

<td>
<a href="../assets/uploads/<?= $d['foto']; ?>">
Lihat
</a>
</td>

<td><?= $d['status']; ?></td>

<td>

<a href="?terima=<?= $d['id']; ?>"
class="btn btn-success btn-sm">

Terima

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include '../templates/footer.php'; ?>