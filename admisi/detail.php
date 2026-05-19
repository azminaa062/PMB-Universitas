<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT pendaftaran.*, users.nama, users.email
FROM pendaftaran
JOIN users
ON pendaftaran.user_id = users.id
WHERE pendaftaran.id='$id'
");

$d = mysqli_fetch_assoc($data);
?>

<div class="row justify-content-center">

<div class="col-md-10">

<div class="glass p-5">

<div class="text-center mb-5">

<img src="../uploads/<?= $d['foto']; ?>"
width="150"
height="150"
style="object-fit:cover;border-radius:50%;">

<h2 class="fw-bold mt-4">
<?= $d['nama']; ?>
</h2>

<p>
<?= $d['email']; ?>
</p>

</div>

<div class="row">

<div class="col-md-6 mb-3">
<b>NIK</b>
<p><?= $d['nik']; ?></p>
</div>

<div class="col-md-6 mb-3">
<b>NISN</b>
<p><?= $d['nisn']; ?></p>
</div>

<div class="col-md-6 mb-3">
<b>Jurusan</b>
<p><?= $d['jurusan']; ?></p>
</div>

<div class="col-md-6 mb-3">
<b>No HP</b>
<p><?= $d['no_hp']; ?></p>
</div>

<div class="col-md-6 mb-3">
<b>Asal Sekolah</b>
<p><?= $d['asal_sekolah']; ?></p>
</div>

<div class="col-md-6 mb-3">
<b>Tahun Lulus</b>
<p><?= $d['tahun_lulus']; ?></p>
</div>

<div class="col-md-12 mb-3">
<b>Alamat</b>
<p><?= $d['alamat']; ?></p>
</div>

</div>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>