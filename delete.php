<?php
$link = mysqli_connect("localhost", "root", "", "ujian_denia");

$no = $_GET['no'];

$query = "DELETE FROM nama_kelas WHERE no= '$no'";
mysqli_query($link, $query);
header ("location: select.php");
exit;
?>