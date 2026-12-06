<?php
$link = mysqli_connect("localhost", "root", "", "ujian_denia");

if (!$link) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>