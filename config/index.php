<?php
session_start();

require_once 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan Tiket Bioskop</title>
</head>
<body>
    <h2>Dashboard Penjualan Tiket Bioskop</h2>
    <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?></p>

    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>