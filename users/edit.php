<?php
include "../koneksi.php";

$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM users WHERE id_user=$id"));

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE users SET
        nama='$_POST[nama]',
        username='$_POST[username]',
        password='$_POST[password]',
        role='$_POST[role]'
        WHERE id_user=$id
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Edit User
</div>

<div class="container">

    <div class="card">
        <h2>Form Edit User</h2>

        <form method="POST">

            <label>Nama Lengkap</label>
            <input name="nama" value="<?= $d['nama'] ?>" required>

            <label>Username</label>
            <input name="username" value="<?= $d['username'] ?>" required>

            <label>Password</label>
            <input name="password" type="password" value="<?= $d['password'] ?>" required>

            <label>Role</label>
            <select name="role" required>
                <option value="admin" <?= $d['role']=='admin'?'selected':'' ?>>Admin</option>
                <option value="kasir" <?= $d['role']=='kasir'?'selected':'' ?>>Kasir</option>
            </select>

            <button name="update" class="btn">Update</button>
            <a href="index.php" class="btn btn-danger">Batal</a>

        </form>
    </div>

</div>

</body>
</html>
