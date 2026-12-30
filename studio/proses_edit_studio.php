<?php
require_once("../auth/cek_login.php");

$id = (int)$_POST['id'];
$nama = trim($_POST['nama_studio']);
$kap = (int)$_POST['kapasitas'];
$tipe = trim($_POST['tipe_layar']);

// mengubah data studio berdasarkan id
$sql = "UPDATE studio SET 
        nama_studio = ?,
        kapasitas = ?,
        tipe_layar = ?
        WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sisi", $nama, $kap, $tipe, $id);

$data = mysqli_stmt_execute($stmt);

// mengecek apakah data berhasil diubah
if ($data) {
    header("Location: data_studio.php");
    exit;
} else {
    echo "Data studio gagal diubah!";
}

mysqli_stmt_close($stmt);
?>
