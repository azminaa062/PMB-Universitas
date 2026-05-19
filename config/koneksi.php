<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "admission_system"
);

if(!$conn){
    die("Koneksi gagal");
}

?>