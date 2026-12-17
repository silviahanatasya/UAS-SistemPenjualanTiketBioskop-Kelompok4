<?php
require_once "auth.php";
require_once "koneksi.php";

$id = isset($_GET["id"]) ? trim($_GET["id"]) : "";
if ($id === "" || !ctype_digit($id)) {
    header("Location: data_film.php?status=id_tidak_valid");
    exit;
}

$id_angka = (int) $id;
$sql = "SELECT id_film, judul_film, genre, durasi_menit, rating_usia FROM film WHERE id_film = ?";
$stmt = mysqli_prepare($koneksi, $sql);
$film = null;

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_angka);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $film = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);
}
mysqli_close($koneksi);

if (!$film) {
    header("Location: data_film.php?status=tidak_ditemukan");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film - Bioskop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 28px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 18px; }
    </style>
</head>
<body>
    <h1>Edit Data Film</h1>
    <p><a href="data_film.php">&larr; Kembali ke Data Film</a></p>

    <form action="proses_update_film.php" method="post">
        <input type="hidden" name="id_film" value="<?php echo (int) $film["id_film"]; ?>">

        <label for="judul_film">Judul Film</label>
        <input type="text" id="judul_film" name="judul_film" maxlength="150"
               value="<?php echo htmlspecialchars($film["judul_film"]); ?>" required>

        <label for="genre">Genre</label>
        <input type="text" id="genre" name="genre" maxlength="50"
               value="<?php echo htmlspecialchars($film["genre"]); ?>" required>

        <label for="durasi_menit">Durasi (Menit)</label>
        <input type="number" id="durasi_menit" name="durasi_menit" min="1"
               value="<?php echo (int) $film["durasi_menit"]; ?>" required>

        <label for="rating_usia">Rating Usia</label>
        <input type="text" id="rating_usia" name="rating_usia" maxlength="10"
               value="<?php echo htmlspecialchars($film["rating_usia"]); ?>" required>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</body>
</html>