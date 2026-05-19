<?php
session_start();

if($_SESSION['role'] != 'admisi'){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../layouts/header.php';

$total = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
")
);

$lolos = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE status='Lolos'
")
);

$pending = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM pendaftaran
WHERE status='Pending'
")
);
?>

<div class="text-center mb-5" data-aos="fade-up">

<h1 class="fw-bold">
Dashboard Admisi
</h1>

<p>
Selamat datang <?= $_SESSION['nama']; ?>
</p>

</div>

<div class="row mb-5 g-4">

<div class="col-md-4">

<div class="glass p-4 text-center">

<h1><?= $total; ?></h1>

<p>Total Pendaftar</p>

</div>

</div>

<div class="col-md-4">

<div class="glass p-4 text-center">

<h1><?= $lolos; ?></h1>

<p>Mahasiswa Lolos</p>

</div>

</div>

<div class="col-md-4">

<div class="glass p-4 text-center">

<h1><?= $pending; ?></h1>

<p>Pending</p>

</div>

</div>

<div class="glass p-4 mt-5">

<h4 class="fw-bold mb-4">
📊 Statistik PMB
</h4>

<canvas id="myChart"></canvas>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Total','Lolos','Pending'],

datasets: [{

label: 'Data PMB',

data: [
<?= $total; ?>,
<?= $lolos; ?>,
<?= $pending; ?>
]

}]

}

});

</script>

<?php include '../layouts/footer.php'; ?>