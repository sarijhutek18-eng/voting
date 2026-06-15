<?php
include 'koneksi.php';

$total = mysqli_fetch_assoc(
mysqli_query($koneksi,
"SELECT SUM(vote) as total FROM kandidat"));

$totalVote = $total['total'];

$data = mysqli_query($koneksi,"SELECT * FROM kandidat");
?>

<!DOCTYPE html>
<html>
<head>

<title>Hasil Voting</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1 class="text-center mb-5">
    Hasil Voting
</h1>

<?php while($d=mysqli_fetch_array($data)) {

$persen = ($totalVote > 0)
? round(($d['vote']/$totalVote)*100)
: 0;

?>

<div class="mb-4">

<h4>
<?= $d['nama']; ?> (<?= $d['vote']; ?> vote)
</h4>

<div class="progress" style="height:30px;">

<div class="progress-bar"
style="width: <?= $persen; ?>%">

<?= $persen; ?>%

</div>

</div>

</div>

<?php } ?>

<a href="index.php" class="btn btn-primary">
Kembali
</a>

</div>

</body>
</html>