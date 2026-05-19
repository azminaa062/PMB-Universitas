<div class="sidebar glass">

<h3 class="fw-bold text-center mb-5">
🎓 PMB
</h3>

<?php if($_SESSION['role']=="mahasiswa"){ ?>

<a href="../mahasiswa/dashboard.php">
🏠 Dashboard
</a>

<a href="../mahasiswa/daftar.php">
📝 Pendaftaran
</a>

<a href="../mahasiswa/hasil.php">
📢 Pengumuman
</a>

<a href="../mahasiswa/pembayaran.php">
💳 Pembayaran
</a>

<a href="../mahasiswa/ospek.php">
🎓 Ospek
</a>

<?php } else { ?>

<a href="../admisi/dashboard.php">
🏠 Dashboard
</a>

<a href="../admisi/review.php">
📋 Review Pendaftaran
</a>

<a href="../admisi/pembayaran.php">
💳 Monitoring Pembayaran
</a>

<a href="../admisi/ospek.php">
🎓 Verifikasi Ospek
</a>

<?php } ?>

<a href="../auth/logout.php"
class="logout-btn">
🚪 Logout
</a>

</div>