<?php
include '../config/koneksi.php';

if(isset($_POST['register'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = MD5($_POST['password']);

    mysqli_query($conn,"
    INSERT INTO users(nama,email,password,role)
    VALUES('$nama','$email','$password','mahasiswa')
    ");

    echo "
    <script>
    alert('Register berhasil');
    window.location='login.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container hero">

<div class="row justify-content-center w-100">

<div class="col-md-5 fade-up">

<div class="glass p-5">

<h1 class="fw-bold text-center mb-4">
Register
</h1>

<form method="POST">

<input type="text"
name="nama"
class="form-control mb-3 rounded-pill"
placeholder="Nama">

<input type="email"
name="email"
class="form-control mb-3 rounded-pill"
placeholder="Email">

<input type="password"
name="password"
class="form-control mb-3 rounded-pill"
placeholder="Password">

<button name="register"
class="btn btn-brown w-100">
Register
</button>

</form>

<div class="text-center mt-3">

<a href="login.php"
class="text-dark">
Sudah punya akun?
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>