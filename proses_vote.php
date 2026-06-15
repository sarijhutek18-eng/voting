<?php
include 'koneksi.php';

$id = $_POST['id'];

mysqli_query($koneksi,
"UPDATE kandidat SET vote = vote + 1 WHERE id='$id'");

header("Location: hasil.php");
?>