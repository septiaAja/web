<?php
include "../koneksi.php";
$q = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Manajemen Transaksi
</div>

<div class="container">

    <div class="header-flex">
        <h2>Data Transaksi</h2>
        <a href="add.php" class="btn">+ Buat Transaksi Baru</a>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Total</th>
            <th>Aksi</th>
        </tr>

        <?php while ($d = mysqli_fetch_array($q)) { 
            $tgl = date("Y-m-d", strtotime($d['tanggal']));
            $jam = date("H:i:s", strtotime($d['tanggal']));
        ?>
        <tr>
            <td><?= $d['id_transaksi'] ?></td>
            <td><?= $tgl ?></td>
            <td><?= $jam ?></td>
            <td><strong><?= $d['total_harga'] ?></strong></td>
            <td>
                <a href="detail.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-small">Detail</a>
                <a href="delete.php?id=<?= $d['id_transaksi'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Yakin hapus transaksi ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="../index.php" class="btn btn-secondary">← Kembali ke Dashboard</a>

</div>

</body>
</html>
