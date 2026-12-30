
<?php
require_once("../auth/cek_login.php");

$id = (int)$_POST['id'];

$sql = "DELETE FROM studio WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

// mengecek apakah data berhasil dihapus
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_studio.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>
