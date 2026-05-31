<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Kasir Kafe</title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    Selamat Datang, <?php echo $_SESSION['nama']; ?>
</div>

<!-- KONTEN -->
<div class="container">

    <h2>Dashboard Kasir</h2>

    <div class="cards">
        <div class="card">
            <h3>Data Menu</h3>
            <a href="menu/index.php" class="btn">Kelola</a>
        </div>

        <div class="card">
            <h3>Data Users</h3>
            <a href="users/index.php" class="btn">Kelola</a>
        </div>

        <div class="card">
            <h3>Transaksi</h3>
            <a href="transaksi/index.php" class="btn">Lihat</a>
        </div>
    </div>

    <br>
    <a href="logout.php" class="btn btn-danger" onclick="return confirmLogout()">Logout</a>

<script>
function confirmLogout() {
    return confirm("Yakin mau keluar dari sistem?");
}
</script>

</div>

</body>
</html>

