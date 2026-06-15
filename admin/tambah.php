<?php
session_start();
include '../koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp,"../gambar/".$foto);

    mysqli_query($koneksi,"
        INSERT INTO kandidat(nama,foto,vote)
        VALUES('$nama','$foto',0)
    ");

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Kandidat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Tambah Kandidat</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Nama Kandidat</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control" required>
</div>

<button name="simpan" class="btn btn-success">
Simpan
</button>

</form>

</div>

</body>
</html>