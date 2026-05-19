<?php

include '../config/koneksi.php';

if(isset($_POST['upload'])){

$user_id = 1;

$foto = $_FILES['foto']['name'];
$ijazah = $_FILES['ijazah']['name'];
$rapot = $_FILES['rapot']['name'];

move_uploaded_file(
$_FILES['foto']['tmp_name'],
"../assets/uploads/".$foto
);

move_uploaded_file(
$_FILES['ijazah']['tmp_name'],
"../assets/uploads/".$ijazah
);

move_uploaded_file(
$_FILES['rapot']['tmp_name'],
"../assets/uploads/".$rapot
);

mysqli_query($conn,"
INSERT INTO berkas
(user_id,foto,ijazah,rapot)

VALUES
('$user_id','$foto','$ijazah','$rapot')
");

}

?>

<?php include '../templates/navbar.php'; ?>

<div class="container mt-5">

<div class="card shadow-lg p-5">

<h2>Upload Berkas</h2>

<form method="POST"
enctype="multipart/form-data">

<label>Pas Foto</label>
<input type="file"
name="foto"
class="form-control mb-3">

<label>Ijazah</label>
<input type="file"
name="ijazah"
class="form-control mb-3">

<label>Rapot</label>
<input type="file"
name="rapot"
class="form-control mb-3">

<button name="upload"
class="btn btn-success w-100">

Upload

</button>

</form>

</div>

</div>

<?php include '../templates/footer.php'; ?>