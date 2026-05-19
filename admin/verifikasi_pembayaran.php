<?php

include '../config/koneksi.php';

if(isset($_GET['lunas'])){

$id = $_GET['lunas'];

mysqli_query($conn,"
UPDATE pembayaran
SET status='Lunas'
WHERE id='$id'
");

}

$data = mysqli_query($conn,"
SELECT * FROM pembayaran
");

?>

<?php include '../templates/navbar.php'; ?>

<div class="container mt-5">

<div class="card shadow-lg p-4">

<h2>Verifikasi Pembayaran</h2>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Bukti</th>
<th>Metode</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($d = mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id']; ?></td>

<td>

<a href="../assets/uploads/<?= $d['bukti_pembayaran']; ?>">

Lihat Bukti

</a>

</td>

<td><?= $d['metode']; ?></td>

<td><?= $d['status']; ?></td>

<td>

<a href="?lunas=<?= $d['id']; ?>"
class="btn btn-success btn-sm">

Verifikasi

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

<?php include '../templates/footer.php'; ?>