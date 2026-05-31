<?php
include "koneksi.php";
session_start();

if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    $d = mysqli_fetch_array($q);

    if ($d) {
        $_SESSION['id_user'] = $d['id_user'];
        $_SESSION['nama'] = $d['nama'];
        header("Location: index.php");
    } else {
        echo "<script>alert('Username atau Password salah');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Informasi Kasir Kafe</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div style="min-height:100vh; display:flex; align-items:center; justify-content:center;">

    <div class="card" style="width:380px; text-align:center;">

        <h2 style="color:#3a6ea5;">Kasir Kafe</h2>
        <p style="margin-bottom:25px; color:#6b7c93;">
            Sistem Informasi Manajemen
        </p>

        <form method="POST">

            <label>Username</label>
            <input name="username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>

            <button name="login" class="btn" style="width:100%; margin-top:25px;">
                Login
            </button>

        </form>

        <p style="margin-top:30px; font-size:13px; color:#8a9bb3;">
            © 2025 Sistem Informasi Kasir Kafe
        </p>

    </div>

</div>

</body>
</html>
