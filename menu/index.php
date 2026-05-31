<?php
include "../koneksi.php";
$q = mysqli_query($koneksi, "SELECT * FROM menu");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Menu | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Manajemen Menu
</div>

<div class="container">

    <div class="header-flex">
        <h2>Data Menu</h2>
        <a href="add.php" class="btn">+ Tambah Menu</a>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while ($d = mysqli_fetch_array($q)) { ?>
        <tr>
            <td><?= $d['id_menu'] ?></td>
            <td><?= $d['nama_menu'] ?></td>
            <td>
                <span class="badge">
                    <?= ucfirst($d['kategori']) ?>
                </span>
            </td>
            <!-- BAGIAN DIPERBAIKI: harga tampil angka murni -->
            <td><?= $d['harga'] ?></td>
            <td><?= $d['stok'] ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_menu'] ?>" class="btn btn-small">Edit</a>
                <a href="delete.php?id=<?= $d['id_menu'] ?>"
                   class="btn btn-danger btn-small"
                   onclick="return confirm('Yakin hapus menu ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="../index.php" class="btn btn-secondary">← Kembali ke Dashboard</a>

</div>

</body>
</html>
