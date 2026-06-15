<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

include '../koneksi.php';

$data = mysqli_query($koneksi,"SELECT * FROM kandidat");

$total = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT SUM(vote) as total FROM kandidat"));

$totalVote = $total['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between mb-4">

<h1>Dashboard Voting</h1>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

<div class="card shadow">

<div class="card-body">

<h4 class="mb-4">
    <a href="tambah.php" class="btn btn-success mb-3">
    + Tambah Kandidat
</a>
Total Vote : <?= $totalVote; ?>
</h4>

<table class="table table-bordered">

<tr>
    <th>Foto</th>
    <th>Nama Kandidat</th>
    <th>Vote</th>
    <th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td width="120">
    <img src="../gambar/<?= $d['foto']; ?>" width="100">
</td>

<td>
    <?= $d['nama']; ?>
</td>

<td>
    <?= $d['vote']; ?>
</td>

<td>
    <a href="edit.php?id=<?= $d['id']; ?>"
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="hapus.php?id=<?= $d['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Yakin ingin menghapus kandidat ini?')">
       Hapus
    </a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>