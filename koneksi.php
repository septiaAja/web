<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_kasir_cafe");
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
