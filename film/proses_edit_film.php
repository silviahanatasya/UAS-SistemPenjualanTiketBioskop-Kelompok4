<?php
require_once("../auth/cek_login.php");

// mengecek apakah data dikirim menggunakan POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: data_film.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);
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

// mengubah data film berdasarkan id
$sql = "UPDATE film SET
        judul = '$judul',
        genre = '$genre',
        durasi_menit = '$durasi',
        rating_usia = '$rating',
        sinopsis = '$sinopsis'
        WHERE id = '$id'";

$data = mysqli_query($koneksi, $sql);

// mengecek apakah data berhasil diubah
if ($data) {
    header("Location: data_film.php");
    exit;
} else {
    echo "Data film gagal diubah!";
}

?>
