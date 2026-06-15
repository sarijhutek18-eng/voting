<?php
$koneksi = mysqli_connect("localhost","root","","voting_db");

if(!$koneksi){
    die("Koneksi gagal");
}
?>