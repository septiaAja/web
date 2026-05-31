<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO users (nama,username,password,role)
    VALUES ('$_POST[nama]','$_POST[username]','$_POST[password]','$_POST[role]')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User | Kasir Kafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="navbar">
    Tambah User
</div>

<div class="container">

    <div class="card">
        <h2>Form Tambah User</h2>

        <form method="POST">

            <label>Nama Lengkap</label>
            <input name="nama" placeholder="" required>

            <label>Username</label>
            <input name="username" placeholder="" required>

            <label>Password</label>
            <input name="password" type="password" placeholder="" required>

            <label>Role</label>
            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="Bos">Bos</option>
            </select>

            <button name="simpan" class="btn">Simpan</button>
            <a href="index.php" class="btn btn-danger">Batal</a>

        </form>
    </div>

</div>

</body>
</html>
