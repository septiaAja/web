<?php
include "../koneksi.php";

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu=$id"));

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE menu SET
    nama_menu='$_POST[nama_menu]',
    kategori='$_POST[kategori]',
    harga='$_POST[harga]',
    stok='$_POST[stok]'
    WHERE id_menu=$id");
    header("Location: index.php");
}
?>
<form method="POST">
<h3>Edit Menu</h3>
<input name="nama_menu" value="<?= $d['nama_menu'] ?>"><br>
<input name="kategori" value="<?= $d['kategori'] ?>"><br>
<input name="harga" value="<?= $d['harga'] ?>"><br>
<input name="stok" value="<?= $d['stok'] ?>"><br>
<button name="update">Update</button>
</form>
