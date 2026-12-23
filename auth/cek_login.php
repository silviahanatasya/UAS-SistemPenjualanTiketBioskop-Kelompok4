<?php
// menghubungkan ke database
require_once($_SERVER["DOCUMENT_ROOT"] . "/UAS-TiketBioskopLatihan/config/koneksi.php");

// mengecek session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// mengecek apakah pengguna sudah login
if (!isset($_SESSION["user_id"])) {
    header("Location: /UAS-TiketBioskopLatihan/login.php");
    exit;
}
?>