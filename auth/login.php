<?php
session_start();

include '../config/koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = MD5($_POST['password']);
    $captcha = $_POST['captcha'];

    if($captcha != $_SESSION['captcha']){

        echo "
        <script>
        alert('Captcha salah');
        </script>
        ";

    }else{

        $query = mysqli_query($conn,"
        SELECT * FROM users
        WHERE email='$email'
        AND password='$password'
        ");

        $data = mysqli_fetch_assoc($query);

        if($data){

            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];

            if($data['role']=="admisi"){
                header("Location: ../admisi/dashboard.php");
            }else{
                header("Location: ../mahasiswa/dashboard.php");
            }

        }else{

            echo "
            <script>
            alert('Login gagal');
            </script>
            ";

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login Premium</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container hero">

<div class="row justify-content-center w-100">

<div class="col-md-5 fade-up">

<div class="glass p-5">

<h1 class="fw-bold text-center mb-4">
Login System
</h1>

<form method="POST">

<input type="email"
name="email"
class="form-control mb-3 rounded-pill"
placeholder="Email">

<input type="password"
name="password"
class="form-control mb-3 rounded-pill"
placeholder="Password">

<div class="mb-4">

<label class="fw-bold mb-2">
Captcha Verification
</label>

<div class="d-flex gap-2 align-items-center">

<div class="captcha-box">

<?php include 'captcha.php'; ?>

</div>

<button type="button"
onclick="window.location.reload();"
class="btn btn-light rounded-pill">

↻

</button>

</div>

<input type="text"
name="captcha"
class="form-control rounded-pill mt-3"
placeholder="Masukkan captcha">

</div>

<button name="login"
class="btn btn-brown w-100">
Login
</button>

</form>

<div class="text-center mt-3">

<a href="register.php"
class="text-dark">
Belum punya akun?
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>