<?php
require_once("../auth/cek_login.php");

// mengambil id film yang akan dihapus
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: data_film.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// menghapus data film berdasarkan id
$sql = "DELETE FROM film WHERE id = '$id'";
$data = mysqli_query($koneksi, $sql);

// mengecek apakah data berhasil dihapus
if ($data) {
    header("Location: data_film.php");
    exit;
} else {
    echo "Gagal menghapus data film!";
}
?>
