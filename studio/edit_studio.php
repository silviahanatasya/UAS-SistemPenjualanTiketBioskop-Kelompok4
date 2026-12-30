<?php
require_once("../auth/cek_login.php");

$id = (int)$_GET['id'];

$sql = "SELECT * FROM studio WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$ar = mysqli_fetch_assoc($data);

mysqli_stmt_close($stmt);

if (!$ar) {
    header("Location: data_studio.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Studio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content" style="max-width:500px;margin:auto;">

    <h1>Edit Studio</h1>

    <form action="proses_edit_studio.php" method="POST" class="card">

        <input type="hidden" name="id" value="<?= $ar['id']; ?>">

        <label>Nama Studio</label>
        <input type="text" name="nama_studio" value="<?= htmlspecialchars($ar['nama_studio']); ?>" required>

        <label>Kapasitas Kursi</label>
        <input type="number" name="kapasitas" value="<?= $ar['kapasitas']; ?>" required>

        <label>Tipe Layar</label>
        <input type="text" name="tipe_layar" value="<?= htmlspecialchars($ar['tipe_layar']); ?>" required>

        <button type="submit" class="btn btn-primary full-width">Update</button>

        <a href="data_studio.php" class="btn btn-secondary full-width" style="text-align:center;">Kembali</a>

    </form>

</main>

</body>
</html>
