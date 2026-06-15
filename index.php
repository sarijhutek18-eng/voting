<?php
include 'koneksi.php';
$data = mysqli_query($koneksi,"SELECT * FROM kandidat");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voting Ketua</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .card:hover{
            transform:scale(1.03);
            transition:0.3s;
        }

        img{
            height:250px;
            object-fit:cover;
        }
    </style>
</head>
<body>

<div class="container mt-5">

    <h1 class="text-center mb-5">
        Voting Ketua
    </h1>

    <div class="row">

<?php while($d=mysqli_fetch_array($data)){ ?>

<div class="col-md-4">

<div class="card shadow mb-4">

<img src="gambar/<?= $d['foto']; ?>" class="card-img-top">

<div class="card-body text-center">

<h3><?= $d['nama']; ?></h3>

<form action="proses_vote.php" method="POST">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<button class="btn btn-primary w-100">
    Pilih
</button>

</form>

</div>
</div>
</div>

<?php } ?>

</div>

<div class="text-center">
    <a href="hasil.php" class="btn btn-success">
        Lihat Hasil
    </a>
</div>

</div>

</body>
</html>