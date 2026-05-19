<?php
session_start();

if($_SESSION['role'] != 'mahasiswa'){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../layouts/header.php';

$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT pendaftaran.*, users.nama
FROM pendaftaran
JOIN users
ON pendaftaran.user_id = users.id
WHERE user_id='$id'
");

$data = mysqli_fetch_assoc($query);
?>

<div class="row justify-content-center">

<div class="col-md-8">

<div class="glass p-5 text-center"
data-aos="zoom-in">

<h1 class="fw-bold mb-5">
📢 Pengumuman Hasil Seleksi
</h1>

<?php if(!$data){ ?>

<div class="alert alert-warning rounded-4 p-4">

<h3>
Anda belum melakukan pendaftaran
</h3>

<p class="mt-3">
Silakan isi formulir pendaftaran terlebih dahulu.
</p>

<a href="daftar.php"
class="btn btn-brown rounded-pill mt-3 px-4">

Isi Formulir

</a>

</div>

<?php } else { ?>

<!-- STATUS PENDING -->

<?php if($data['status']=="Pending"){ ?>

<div class="glass p-5">

<h1 class="display-1">
⏳
</h1>

<h2 class="fw-bold text-warning mt-4">
Masih Dalam Proses Seleksi
</h2>

<p class="mt-3">

Pendaftaran Anda sedang diverifikasi
oleh pihak admisi universitas.

</p>

</div>

<?php } ?>

<!-- STATUS LOLOS -->

<?php if($data['status']=="Lolos"){ ?>

<div class="glass p-5 border border-success">

<h1 class="display-1">
🎉
</h1>

<h2 class="fw-bold text-success mt-4">
Selamat Anda Lolos Seleksi!
</h2>

<p class="mt-3">

Selamat <?= $_SESSION['nama']; ?>,
Anda dinyatakan LOLOS seleksi penerimaan
mahasiswa baru.

</p>

<div class="mt-4">

<span class="badge bg-success rounded-pill px-4 py-3">

Diterima di Jurusan
<?= $data['jurusan']; ?>

</span>

</div>

<a href="pembayaran.php"
class="btn btn-brown btn-lg rounded-pill mt-5 px-5">

Lanjut Pembayaran

</a>

</div>

<?php } ?>

<!-- STATUS DITOLAK -->

<?php if($data['status']=="Ditolak"){ ?>

<div class="glass p-5 border border-danger">

<h1 class="display-1">
😔
</h1>

<h2 class="fw-bold text-danger mt-4">
Mohon Maaf
</h2>

<p class="mt-3">

Anda belum dinyatakan lolos
pada seleksi penerimaan mahasiswa baru.

</p>

<p>

Tetap semangat dan terus berkembang ✨

</p>

</div>

<?php } ?>

<?php } ?>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>