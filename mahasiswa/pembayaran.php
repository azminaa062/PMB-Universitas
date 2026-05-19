<?php
session_start();

include '../config/koneksi.php';
include '../layouts/header.php';

$id = $_SESSION['id'];

if(isset($_POST['bayar'])){

    mysqli_query($conn,"
    UPDATE pendaftaran
    SET pembayaran='Sudah Bayar'
    WHERE user_id='$id'
    ");

    echo "
    <div class='alert alert-success'>
    Pembayaran berhasil
    </div>
    ";
}
?>

<div class="row justify-content-center">

<div class="col-md-7 fade-up">

<div class="glass p-5 text-center">

<h1 class="fw-bold mb-4">
Pembayaran Daftar Ulang
</h1>

<h1 class="display-3 fw-bold text-dark">
Rp 2.500.000
</h1>

<p class="text-muted mt-3">
Lakukan pembayaran untuk menyelesaikan proses registrasi mahasiswa baru.
</p>

<form method="POST">

<button name="bayar"
class="btn btn-brown btn-lg mt-4">

Bayar Sekarang

</button>

</form>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>