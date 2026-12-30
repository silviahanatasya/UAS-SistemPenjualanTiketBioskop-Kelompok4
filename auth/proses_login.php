<?php
session_start();

// menghubungkan ke database

require_once($_SERVER["DOCUMENT_ROOT"] . "/UAS-Kelompok4-SistemPenjualanTiketBioskop/config/koneksi.php");

// mengambil username dan password dari form
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

// mengecek apakah username dan password kosong
if ($username == "" || $password == "") {
<<<<<<< HEAD
    header("Location: /UAS-Kelompok4-SistemPenjualanTiketBioskop/login.php?error=empty");
=======
    header("Location: /UAS-TiketBioskopLatihan/login.php?error=empty");
>>>>>>> main
    exit;
}

// mencari username di database
$sql = "SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ?";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query login gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($data);

mysqli_stmt_close($stmt);

// mengecek password
if ($user && password_verify($password, $user["password"])) {

    // membuat session login
    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nama_lengkap"] = $user["nama_lengkap"];
    $_SESSION["role"] = $user["role"];

    header("Location: /UAS-TiketBioskopLatihan/dashboard.php");
    exit;

} else {

    // jika username atau password salah
<<<<<<< HEAD
    header("Location: /UAS-Kelompok4-SistemPenjualanTiketBioskop/login.php?error=invalid");
=======
    header("Location: /UAS-TiketBioskopLatihan/login.php?error=invalid");
>>>>>>> main
    exit;
}
?>