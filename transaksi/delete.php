<?php
include "../koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi,"DELETE FROM detail_transaksi WHERE id_transaksi=$id");
mysqli_query($koneksi,"DELETE FROM transaksi WHERE id_transaksi=$id");

header("Location: index.php");
?>
