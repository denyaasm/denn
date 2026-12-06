<?php
include "koneksi.php";

function cek_input($kode, $nis, $nama, $tahun) {
    if ($kode == "" || $nis == "" || $nama == "" || $tahun == "") {
        echo "Data harus diisi semua! <a href='tambah_database.php'>Kembali</a>";
        exit;
    }
}

$kode = $_POST['kode'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$tahun_angkatan = $_POST['tahun_angkatan'];

cek_input($kode, $nis, $nama, $tahun_angkatan);

$query = mysqli_query($link, "SELECT kompetensi FROM kategori_kelompok WHERE kode = '$kode'");
$row = mysqli_fetch_array($query);
$kompeten = $row['kompetensi'];

$nama_file = $_FILES['fileToUpload']['name'];
$tmp_file = $_FILES['fileToUpload']['tmp_name'];

if ($nama_file == "") {
    echo "Foto belum dipilih! <a href='tambah_database.php'>Kembali</a>";
    exit;
}

move_uploaded_file($tmp_file, "uploads/" . $nama_file);

$sql = "INSERT INTO nama_kelas (kode, kompeten, nis, nama, tahun_angkatan, file_foto)
        VALUES ('$kode', '$kompeten', '$nis', '$nama', '$tahun_angkatan', '$nama_file')";

if (mysqli_query($link, $sql)) {
    echo "Data berhasil disimpan! <a href='main.php'>Lihat di Main</a>";
} else {
    echo "Gagal simpan: " . mysqli_error($link);
}
?>