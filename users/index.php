<?php
include "../koneksi.php";
$q = mysqli_query($koneksi, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Manajemen Users
</div>

<div class="container">

    <div class="header-flex">
        <h2>Data Users</h2>
        <a href="add.php" class="btn">+ Tambah User</a>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>

        <?php while ($d = mysqli_fetch_array($q)) { ?>
        <tr>
            <td><?= $d['id_user'] ?></td>
            <td><?= $d['nama'] ?></td>
            <td><?= $d['username'] ?></td>
            <td>
                <span class="badge">
                    <?= ucfirst($d['role']) ?>
                </span>
            </td>
            <td>
                <a href="edit.php?id=<?= $d['id_user'] ?>" class="btn btn-small">Edit</a>
                <a href="delete.php?id=<?= $d['id_user'] ?>" 
                   class="btn btn-danger btn-small"
                   onclick="return confirm('Yakin hapus user ini?')">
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
