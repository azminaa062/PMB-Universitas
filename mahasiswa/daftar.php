<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';
include '../layouts/header.php';

if(isset($_POST['submit'])){

    $user = $_SESSION['id'];

    // VALIDASI USER

    if(empty($user)){
        die("User belum login");
    }

    // DATA FORM

    $nik = $_POST['nik'];
    $nisn = $_POST['nisn'];
    $jurusan = $_POST['jurusan'];
    $tempat = $_POST['tempat_lahir'];
    $tanggal = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $sekolah = $_POST['asal_sekolah'];
    $tahun = $_POST['tahun_lulus'];

    $ayah = $_POST['nama_ayah'];
    $ibu = $_POST['nama_ibu'];

    $kerja_ayah = $_POST['pekerjaan_ayah'];
    $kerja_ibu = $_POST['pekerjaan_ibu'];

    $alamat_ortu = $_POST['alamat_orang_tua'];

    // UPLOAD FOTO

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $folder = "../uploads/";

    // CEK FOLDER

    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    move_uploaded_file($tmp, $folder.$foto);

    // INSERT DATABASE

    mysqli_query($conn,"
    INSERT INTO pendaftaran(

    user_id,
    nik,
    nisn,
    jurusan,
    tempat_lahir,
    tanggal_lahir,
    jenis_kelamin,
    agama,
    no_hp,
    alamat,
    asal_sekolah,
    tahun_lulus,
    nama_ayah,
    nama_ibu,
    pekerjaan_ayah,
    pekerjaan_ibu,
    alamat_orang_tua,
    foto

    )

    VALUES(

    '$user',
    '$nik',
    '$nisn',
    '$jurusan',
    '$tempat',
    '$tanggal',
    '$jk',
    '$agama',
    '$hp',
    '$alamat',
    '$sekolah',
    '$tahun',
    '$ayah',
    '$ibu',
    '$kerja_ayah',
    '$kerja_ibu',
    '$alamat_ortu',
    '$foto'

    )
    ");

    echo "

    <script>

    alert('Pendaftaran berhasil');

    window.location='hasil.php';

    </script>

    ";
}
?>

<div class="row justify-content-center">

<div class="col-md-10 fade-up">

<div class="glass p-5">

<h1 class="fw-bold text-center mb-5">
📝 Form Pendaftaran Mahasiswa
</h1>

<form method="POST" enctype="multipart/form-data">

<!-- DATA PRIBADI -->

<h4 class="fw-bold mb-4">
Data Pribadi
</h4>

<div class="row">

<div class="col-md-6 mb-3">

<label>NIK</label>

<input type="text"
name="nik"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>NISN</label>

<input type="text"
name="nisn"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Tempat Lahir</label>

<input type="text"
name="tempat_lahir"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Tanggal Lahir</label>

<input type="date"
name="tanggal_lahir"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Jenis Kelamin</label>

<select name="jenis_kelamin"
class="form-control rounded-pill">

<option>Laki-laki</option>
<option>Perempuan</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Agama</label>

<select name="agama"
class="form-control rounded-pill">

<option>Islam</option>
<option>Kristen</option>
<option>Katolik</option>
<option>Hindu</option>
<option>Buddha</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>No HP</label>

<input type="text"
name="no_hp"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Pilih Jurusan</label>

<select name="jurusan"
class="form-control rounded-pill">

<option>Teknik Informatika</option>
<option>Sistem Informasi</option>
<option>Manajemen</option>
<option>Hukum</option>

</select>

</div>

<div class="col-md-12 mb-4">

<label>Alamat</label>

<textarea
name="alamat"
rows="4"
class="form-control rounded-4"
required></textarea>

</div>

</div>

<!-- DATA SEKOLAH -->

<h4 class="fw-bold mt-5 mb-4">
Data Sekolah
</h4>

<div class="row">

<div class="col-md-6 mb-3">

<label>Asal Sekolah</label>

<input type="text"
name="asal_sekolah"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Tahun Lulus</label>

<input type="text"
name="tahun_lulus"
class="form-control rounded-pill"
required>

</div>

</div>

<!-- DATA ORANG TUA -->

<h4 class="fw-bold mt-5 mb-4">
Data Orang Tua
</h4>

<div class="row">

<div class="col-md-6 mb-3">

<label>Nama Ayah</label>

<input type="text"
name="nama_ayah"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Pekerjaan Ayah</label>

<input type="text"
name="pekerjaan_ayah"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Nama Ibu</label>

<input type="text"
name="nama_ibu"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-6 mb-3">

<label>Pekerjaan Ibu</label>

<input type="text"
name="pekerjaan_ibu"
class="form-control rounded-pill"
required>

</div>

<div class="col-md-12 mb-4">

<label>Alamat Orang Tua</label>

<textarea
name="alamat_orang_tua"
rows="4"
class="form-control rounded-4"
required></textarea>

</div>

</div>

<!-- FOTO -->

<h4 class="fw-bold mt-5 mb-4">
Upload Foto
</h4>

<div class="mb-4">

<input type="file"
name="foto"
class="form-control rounded-pill"
required>

</div>

<!-- BUTTON -->

<button name="submit"
class="btn btn-brown w-100 py-3">

Submit Pendaftaran

</button>

</form>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>