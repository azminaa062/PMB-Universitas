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
SELECT * FROM pendaftaran
WHERE user_id='$id'
");

$data = mysqli_fetch_assoc($query);

$progress = 10;

if($data){

    $progress = 40;

    if($data['status']=="Lolos"){
        $progress = 75;
    }

    if($data['pembayaran']=="Sudah Bayar"){
        $progress = 100;
    }

}
?>

<div class="container-fluid">

<!-- WELCOME -->

<div class="glass p-5 mb-5"
data-aos="fade-down">

<div class="row align-items-center">

<div class="col-md-8">

<h1 class="fw-bold display-5">
Halo, <?= $_SESSION['nama']; ?> 👋
</h1>

<p class="lead mt-3">

Selamat datang di sistem PMB Universitas.
Lengkapi seluruh proses pendaftaran
untuk menjadi mahasiswa resmi.

</p>

</div>

<div class="col-md-4 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
width="140">

</div>

</div>

</div>

<!-- PROGRESS -->

<div class="glass p-4 mb-5"
data-aos="fade-up">

<div class="d-flex justify-content-between mb-3">

<h4 class="fw-bold">
📈 Progress Pendaftaran
</h4>

<h5>
<?= $progress; ?>%
</h5>

</div>

<div class="progress"
style="height:30px;border-radius:50px;">

<div class="progress-bar bg-success"
style="width:<?= $progress; ?>%;">

<?= $progress; ?>%

</div>

</div>

<div class="row text-center mt-4">

<div class="col">
✅ Register
</div>

<div class="col">
<?= $data ? "✅ Formulir" : "⏳ Formulir"; ?>
</div>

<div class="col">
<?= ($data && $data['status']=="Lolos")
? "✅ Seleksi"
: "⏳ Seleksi"; ?>
</div>

<div class="col">
<?= ($data && $data['pembayaran']=="Sudah Bayar")
? "✅ Pembayaran"
: "⏳ Pembayaran"; ?>
</div>

<div class="col">
🎓 Ospek
</div>

</div>

</div>

<!-- STATUS -->

<div class="row mb-5 g-4">

<div class="col-md-4">

<div class="glass p-4 text-center h-100"
data-aos="zoom-in">

<h1>📄</h1>

<h4 class="fw-bold">
Status Formulir
</h4>

<?php if($data){ ?>

<span class="badge bg-success rounded-pill px-4 py-2">

Sudah Diisi

</span>

<?php } else { ?>

<span class="badge bg-danger rounded-pill px-4 py-2">

Belum Diisi

</span>

<?php } ?>

</div>

</div>

<div class="col-md-4">

<div class="glass p-4 text-center h-100"
data-aos="zoom-in">

<h1>📢</h1>

<h4 class="fw-bold">
Status Seleksi
</h4>

<?php

if(!$data){

echo "<span class='badge bg-secondary rounded-pill px-4 py-2'>Belum Daftar</span>";

}elseif($data['status']=="Pending"){

echo "<span class='badge bg-warning rounded-pill px-4 py-2'>Pending</span>";

}elseif($data['status']=="Lolos"){

echo "<span class='badge bg-success rounded-pill px-4 py-2'>Lolos</span>";

}else{

echo "<span class='badge bg-danger rounded-pill px-4 py-2'>Ditolak</span>";

}

?>

</div>

</div>

<div class="col-md-4">

<div class="glass p-4 text-center h-100"
data-aos="zoom-in">

<h1>💳</h1>

<h4 class="fw-bold">
Pembayaran
</h4>

<?php

if($data && $data['pembayaran']=="Sudah Bayar"){

echo "<span class='badge bg-success rounded-pill px-4 py-2'>Sudah Bayar</span>";

}else{

echo "<span class='badge bg-danger rounded-pill px-4 py-2'>Belum Bayar</span>";

}

?>

</div>

</div>

</div>

<!-- QUICK MENU -->

<h2 class="fw-bold mb-4">
Menu Utama
</h2>

<div class="row g-4 mb-5">

<div class="col-md-3">

<a href="daftar.php"
class="text-decoration-none text-dark">

<div class="glass feature-card p-5 text-center h-100">

<h1>📝</h1>

<h3 class="fw-bold mt-3">
Pendaftaran
</h3>

<p>
Isi formulir pendaftaran
</p>

</div>

</a>

</div>

<div class="col-md-3">

<a href="hasil.php"
class="text-decoration-none text-dark">

<div class="glass feature-card p-5 text-center h-100">

<h1>📢</h1>

<h3 class="fw-bold mt-3">
Pengumuman
</h3>

<p>
Lihat hasil seleksi
</p>

</div>

</a>

</div>

<div class="col-md-3">

<a href="pembayaran.php"
class="text-decoration-none text-dark">

<div class="glass feature-card p-5 text-center h-100">

<h1>💳</h1>

<h3 class="fw-bold mt-3">
Pembayaran
</h3>

<p>
Daftar ulang online
</p>

</div>

</a>

</div>

<div class="col-md-3">

<a href="ospek.php"
class="text-decoration-none text-dark">

<div class="glass feature-card p-5 text-center h-100">

<h1>🎓</h1>

<h3 class="fw-bold mt-3">
Ospek
</h3>

<p>
Informasi kegiatan ospek
</p>

</div>

</a>

</div>

</div>

<!-- INFO -->

<div class="row g-4">

<div class="col-md-8">

<div class="glass p-5"
data-aos="fade-right">

<h3 class="fw-bold mb-4">
📌 Informasi PMB
</h3>

<ul class="list-group">

<li class="list-group-item">
Jadwal daftar ulang dibuka setiap hari kerja
</li>

<li class="list-group-item">
Pastikan upload bukti pembayaran dengan jelas
</li>

<li class="list-group-item">
Peserta yang lolos wajib mengikuti ospek
</li>

<li class="list-group-item">
Pengumuman resmi hanya melalui website PMB
</li>

</ul>

</div>

</div>

<div class="col-md-4">

<div class="glass p-5 text-center"
data-aos="fade-left">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
width="100">

<h4 class="fw-bold mt-4">
<?= $_SESSION['nama']; ?>
</h4>

<p>
Mahasiswa PMB
</p>

<?php

if($data){

echo "<span class='badge bg-success rounded-pill px-4 py-2'>Akun Aktif</span>";

}else{

echo "<span class='badge bg-warning rounded-pill px-4 py-2'>Belum Lengkap</span>";

}

?>

</div>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>