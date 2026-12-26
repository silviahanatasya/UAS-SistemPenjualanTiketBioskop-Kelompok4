<?php
require_once("../auth/cek_login.php");

$sql = "SELECT j.id, f.judul, s.nama_studio, j.tanggal_tayang, j.jam_tayang, j.harga_tiket
        FROM jadwal_tayang j
        JOIN film f ON j.film_id = f.id
        JOIN studio s ON j.studio_id = s.id
        ORDER BY j.tanggal_tayang ASC, j.jam_tayang ASC";

$data = mysqli_query($koneksi, $sql);

$array = mysqli_fetch_all($data, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<main class="content" style="max-width:600px;margin:auto;">

    <h1>Transaksi Penjualan Tiket</h1>

    <form action="proses_transaksi.php" method="POST" class="card">

        <label>Nama Pembeli</label>
        <input type="text" name="nama_pembeli" required>

        <label>Jadwal Tayang</label>

        <select name="jadwal_id" required>

            <?php
            foreach ($array as $ar) {
            ?>

            <option value="<?php echo $ar['id']; ?>">

                <?php echo htmlspecialchars($ar['judul']); ?>
                - <?php echo htmlspecialchars($ar['nama_studio']); ?>
                (<?php echo $ar['tanggal_tayang']; ?>
                <?php echo substr($ar['jam_tayang'], 0, 5); ?>)
                - Rp <?php echo number_format((float)$ar['harga_tiket'], 0, ",", "."); ?>

            </option>

            <?php } ?>

        </select>

        <label>Nomor Kursi (pisahkan koma, contoh: A1,A2)</label>

        <input type="text" name="kursi" placeholder="A1, A2" required>

        <button type="submit" class="btn btn-primary full-width">
            Simpan Transaksi
        </button>

        <a href="data_transaksi.php" class="btn btn-secondary full-width" style="text-align:center;">Kembali</a>

    </form>

</main>

</body>
</html>
