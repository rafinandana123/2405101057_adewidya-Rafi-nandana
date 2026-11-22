<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "DELETE FROM perpustakaan WHERE id='$id'");

if ($query) {
    header("Location: Formulir_Perpuskotamadiun.php?pesan=hapus");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>