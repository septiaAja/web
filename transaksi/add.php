<?php
include "../koneksi.php";
session_start();

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['id_user'];
    $tanggal = date("Y-m-d H:i:s");
    $id_menu = (int)$_POST['menu'];
    $qty = (int)$_POST['qty'];

    // ambil harga dari menu
    $m = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu=$id_menu"));
    $subtotal = $m['harga'] * $qty;

    // simpan ke transaksi
    mysqli_query($koneksi, "INSERT INTO transaksi (tanggal,total_harga,bayar,kembalian,id_user)
        VALUES ('$tanggal','$subtotal',0,0,$id_user)");

    $id_transaksi = mysqli_insert_id($koneksi);

    // simpan ke detail_transaksi
    mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi,id_menu,qty,subtotal)
        VALUES ($id_transaksi,$id_menu,$qty,$subtotal)");

    echo "<script>alert('Transaksi Berhasil');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Transaksi | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">Buat Transaksi</div>

<div class="container">

    <h2>Buat Transaksi</h2>

    <form method="POST" class="form-card">

        <label>Menu:</label>
        <select name="menu" required>
            <?php
            $menu = mysqli_query($koneksi, "SELECT * FROM menu");
            while($m=mysqli_fetch_array($menu)){
                echo "<option value='{$m['id_menu']}'>{$m['nama_menu']} ({$m['harga']})</option>";
            }
            ?>
        </select>

        <label>Jumlah:</label>
        <input type="number" name="qty" min="1" required>

        <div class="form-actions">
            <button name="simpan" class="btn">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>
        </div>

    </form>

</div>

</body>
</html>



