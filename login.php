<?php
session_start();
require_once "config/koneksi.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = $_GET["error"] ?? "";
$logout = isset($_GET["logout"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penjualan Tiket Bioskop</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-card">
        <h1>Sistem Penjualan Tiket Bioskop</h1>
        <p class="subtitle">
            Masuk untuk mengelola film, studio, jadwal, dan transaksi tiket.
        </p>

        <?php if ($error === "empty"): ?>
            <div class="alert alert-error">
                Username dan password wajib diisi.
            </div>
        <?php elseif ($error === "invalid"): ?>
            <div class="alert alert-error">
                Username atau password tidak sesuai.
            </div>
        <?php elseif ($logout): ?>
            <div class="alert alert-success">
                Anda telah berhasil logout.
            </div>
        <?php endif; ?>

        <form action="auth/proses_login.php" method="POST">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn btn-primary full-width">
                Login
            </button>

        </form>
    </div>

</body>
</html>
