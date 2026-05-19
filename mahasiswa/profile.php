<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
");

$d = mysqli_fetch_assoc($query);
?>

<div class="row justify-content-center">

<div class="col-md-6">

<div class="glass p-5 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
width="120">

<h2 class="fw-bold mt-4">
<?= $d['nama']; ?>
</h2>

<p>
<?= $d['email']; ?>
</p>

<span class="badge bg-success rounded-pill px-4 py-2">
<?= $d['role']; ?>
</span>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>