<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$nik = $_POST['nik'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$query = mysqli_query($conn, "UPDATE perpustakaan SET
nama='$nama',
nik='$nik',
alamat='$alamat',
no_hp='$no_hp',
tanggal_lahir='$tanggal_lahir',
jenis_kelamin='$jenis_kelamin'
WHERE id='$id'");

if ($query) {
    header("Location: Formulir_Perpuskotamadiun.php?pesan=update");
    exit;
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>