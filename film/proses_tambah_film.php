<?php
require_once("../auth/cek_login.php");

// mengecek apakah data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: data_film.php");
    exit;
}

$judul = trim($_POST['judul'] ?? "");
$genre = trim($_POST['genre'] ?? "");
$durasi = (int)($_POST['durasi_menit'] ?? 0);
$rating = trim($_POST['rating_usia'] ?? "");
$sinopsis = trim($_POST['sinopsis'] ?? "");

// mengamankan input sebelum dimasukkan ke query
$judul = mysqli_real_escape_string($koneksi, $judul);
$genre = mysqli_real_escape_string($koneksi, $genre);
$rating = mysqli_real_escape_string($koneksi, $rating);
$sinopsis = mysqli_real_escape_string($koneksi, $sinopsis);

// memasukkan data film ke database
$sql = "INSERT INTO film (judul, genre, durasi_menit, rating_usia, sinopsis)
        VALUES ('$judul', '$genre', '$durasi', '$rating', '$sinopsis')";

$data = mysqli_query($koneksi, $sql);

// mengecek apakah data berhasil ditambahkan
if ($data) {
    header("Location: data_film.php");
    exit;
} else {
    echo "Data film gagal ditambahkan!";
}

?>
