<?php
session_start();

session_unset();

session_destroy();
?>

<!DOCTYPE html>
<html>

<head>

<title>Logout</title>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body>

<script>

Swal.fire({
    icon:'success',
    title:'Logout Berhasil',
    text:'Sampai jumpa kembali 👋',
    timer:2000,
    showConfirmButton:false
}).then(()=>{

    window.location='../index.php';

})

</script>

</body>
</html>