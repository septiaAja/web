<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {

    // AMANKAN HARGA (hapus titik & koma kalau ada)
    $harga = str_replace(['.', ','], '', $_POST['harga']);

    mysqli_query($koneksi, "INSERT INTO menu (nama_menu,kategori,harga,stok)
    VALUES (
        '$_POST[nama_menu]',
        '$_POST[kategori]',
        '$harga',
        '$_POST[stok]'
    )");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Tambah Data Menu
</div>

<div class="container">

    <h2>Tambah Menu</h2>

    <form method="POST" class="form-card">
        
        <label>Nama Menu:</label>
        <input name="nama_menu" type="text" placeholder="" required>

        <label>Kategori:</label>
        <input name="kategori" type="text" placeholder="" required>

        <label>Harga:</label>
        <input name="harga" type="" min="" placeholder="" required>

        <label>Stok:</label>
        <input name="stok" type="number" min="0" placeholder="" required>

        <button name="simpan" class="btn">Simpan</button>
        <a href="index.php" class="btn btn-danger">Batal</a>
    </form>

</div>

</body>
</html>
