<?php
require_once("../auth/cek_login.php");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Studio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<main class="content" style="max-width:500px;margin:auto;">

    <h1>Tambah Studio</h1>

    <form action="proses_tambah_studio.php" method="POST" class="card">

        <label>Nama Studio</label>
        <input type="text" name="nama_studio" required>

        <label>Kapasitas Kursi</label>
        <input type="number" name="kapasitas" min="1" required>

        <label>Tipe Layar</label>
        <input type="text" name="tipe_layar" value="Regular 2D" required>

        <button type="submit" class="btn btn-primary full-width">
            Simpan
        </button>

        <a href="data_studio.php" class="btn btn-secondary full-width" style="text-align:center;">Kembali</a>

    </form>
</main>

</body>
</html>
