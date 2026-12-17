<?php
require_once "auth.php";
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["update"])) {
    header("Location: data_film.php");
    exit;
}

$id_film      = isset($_POST["id_film"]) ? trim($_POST["id_film"]) : "";
$judul_film   = isset($_POST["judul_film"]) ? trim($_POST["judul_film"]) : "";
$genre        = isset($_POST["genre"]) ? trim($_POST["genre"]) : "";
$durasi_menit = isset($_POST["durasi_menit"]) ? trim($_POST["durasi_menit"]) : "";
$rating_usia  = isset($_POST["rating_usia"]) ? trim($_POST["rating_usia"]) : "";

if ($id_film === "" || !ctype_digit($id_film) || $judul_film === "" || $genre === "" || $rating_usia === "" || !ctype_digit($durasi_menit)) {
    header("Location: data_film.php?status=id_tidak_valid");
    exit;
}

$id_angka     = (int) $id_film;
$durasi_angka = (int) $durasi_menit;
if ($durasi_angka <= 0) {
    die("Durasi harus lebih dari 0 menit.");
}

$sql = "UPDATE film SET judul_film = ?, genre = ?, durasi_menit = ?, rating_usia = ? WHERE id_film = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssisi", $judul_film, $genre, $durasi_angka, $rating_usia, $id_angka);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data_film.php?status=update");
        exit;
    } else {
        $err = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        die("Gagal mengubah data: " . htmlspecialchars($err));
    }
} else {
    $err = mysqli_error($koneksi);
    mysqli_close($koneksi);
    die("Gagal menyiapkan query: " . htmlspecialchars($err));
}