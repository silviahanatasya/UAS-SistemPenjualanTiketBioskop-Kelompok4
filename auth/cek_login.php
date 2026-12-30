<?php
// menghubungkan ke database
require_once($_SERVER["DOCUMENT_ROOT"] . "/UAS-Kelompok4-SistemPenjualanTiketBioskop/config/koneksi.php");

// mengecek session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// mengecek apakah pengguna sudah login
if (!isset($_SESSION["user_id"])) {
<<<<<<< HEAD
    header("Location: /UAS-Kelompok4-SistemPenjualanTiketBioskop/login.php");
=======
    header("Location: /UAS-TiketBioskopLatihan/login.php");
>>>>>>> main
    exit;
}
?>