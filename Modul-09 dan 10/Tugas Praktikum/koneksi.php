<?php
$conn = mysqli_connect(
    "127.0.0.1",
    "praktikum",
    "",
    "tugas_praktikum",
    3306
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>