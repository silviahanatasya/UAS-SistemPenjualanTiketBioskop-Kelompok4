<?php
require_once("../auth/cek_login.php");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <main class="content" style="max-width:600px;margin:auto;">

        <h1>Tambah Film</h1>

        <form action="proses_tambah_film.php" method="POST" class="card">

            <label>Judul Film</label>
            <input type="text" name="judul" required>

            <label>Genre</label>
            <input type="text" name="genre" required>

            <label>Durasi (menit)</label>
            <input type="number" name="durasi_menit" min="1" required>

            <label>Rating Usia</label>
            <input type="text" name="rating_usia" placeholder="SU / R13+ / D17+" required>

            <label>Sinopsis</label>
            <textarea name="sinopsis" rows="4"></textarea>

            <button type="submit" class="btn btn-primary full-width">
                Simpan Film
            </button>

            <a href="data_film.php" class="btn btn-secondary full-width" style="text-align:center;">
                Kembali
            </a>

        </form>

    </main>

</body>
</html>
