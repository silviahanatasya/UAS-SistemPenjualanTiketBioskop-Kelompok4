<?php
require_once("../auth/cek_login.php");

$nama = trim($_POST['nama_studio']);
$kap = (int)$_POST['kapasitas'];
$tipe = trim($_POST['tipe_layar']);

// memasukkan data studio ke database
$sql = "INSERT INTO studio (nama_studio, kapasitas, tipe_layar) 
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "sis", $nama, $kap, $tipe);

$data = mysqli_stmt_execute($stmt);

// mengecek apakah data berhasil ditambahkan
if ($data) {
    header("Location: data_studio.php");
    exit;
} else {
    echo "Data studio gagal ditambahkan!";
}

mysqli_stmt_close($stmt);
?>
