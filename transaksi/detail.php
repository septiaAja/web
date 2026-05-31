<?php
include "../koneksi.php";
$id = $_GET['id'];

$t = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_transaksi=$id"));
$d = mysqli_query($koneksi, "SELECT * FROM detail_transaksi WHERE id_transaksi=$id");

$tgl = date("Y-m-d", strtotime($t['tanggal']));
$jam = date("H:i:s", strtotime($t['tanggal']));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Detail Transaksi
</div>

<div class="container">

    <div class="card">
        <h2>Informasi Transaksi</h2>
        <p><strong>ID Transaksi:</strong> <?= $t['id_transaksi'] ?></p>
        <p><strong>Tanggal:</strong> <?= $tgl ?></p>
        <p><strong>Jam:</strong> <?= $jam ?></p>
        <p><strong>Total:</strong> <?= $t['total_harga'] ?></p>
    </div>

    <div class="card">
        <h2>Rincian Menu</h2>
        <table class="table">
            <tr>
                <th>Nama Menu</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php while ($dt = mysqli_fetch_array($d)) {
                $m = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu=$dt[id_menu]"));
            ?>
            <tr>
                <td><?= $m['nama_menu'] ?></td>
                <td><?= $dt['qty'] ?></td>
                <td><?= $dt['subtotal'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <a href="index.php" class="btn">← Kembali ke Transaksi</a>

</div>

</body>
</html>
