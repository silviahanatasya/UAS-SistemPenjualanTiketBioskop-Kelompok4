<?php
require_once("../auth/cek_login.php");

$id = (int)($_GET['id'] ?? 0);

$sql = "SELECT * FROM film WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$ar = mysqli_fetch_assoc($data);

mysqli_stmt_close($stmt);

if (!$ar) {
    header("Location: data_film.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content" style="max-width:600px;margin:auto;">

    <h1>Edit Film</h1>

    <form action="proses_edit_film.php" method="POST" class="card">

        <input type="hidden" name="id" value="<?= $ar['id']; ?>">

        <label>Judul Film</label>
        <input type="text" name="judul" value="<?= htmlspecialchars($ar['judul']); ?>" required>

        <label>Genre</label>
        <input type="text" name="genre" value="<?= htmlspecialchars($ar['genre']); ?>" required>

        <label>Durasi (menit)</label>
        <input type="number" name="durasi_menit" value="<?= $ar['durasi_menit']; ?>" required>

        <label>Rating Usia</label>
        <input type="text" name="rating_usia" value="<?= htmlspecialchars($ar['rating_usia']); ?>" required>

        <label>Sinopsis</label>
        <textarea name="sinopsis" rows="4"><?= htmlspecialchars($ar['sinopsis']); ?></textarea>

        <button type="submit" class="btn btn-primary full-width">Update Film</button>

        <a href="data_film.php" class="btn btn-secondary full-width" style="text-align:center;">Kembali</a>

    </form>

</main>

</body>
</html>
