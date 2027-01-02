<?php
require_once("../auth/cek_login.php");

$sql = "SELECT t.id, t.kode_transaksi, t.nama_pembeli, t.total_bayar, t.tanggal_transaksi,
               f.judul, COUNT(d.id) AS jumlah_tiket
        FROM transaksi t
        JOIN jadwal_tayang j ON t.jadwal_id = j.id
        JOIN film f ON j.film_id = f.id
        LEFT JOIN detail_transaksi d ON d.transaksi_id = t.id
        GROUP BY t.id
        ORDER BY t.tanggal_transaksi DESC";

$data = mysqli_query($koneksi, $sql);


$array = mysqli_fetch_all($data, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penjualan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>Bioskop Kelompok4</h2>

        <a href="../dashboard.php">Dashboard</a>
        <a href="../film/data_film.php">Data Film</a>
        <a href="../studio/data_studio.php">Data Studio</a>
        <a href="../transaksi/data_transaksi.php">Transaksi Tiket</a>
        <a href="data_riwayat.php" class="active">Riwayat Penjualan</a>
        <a href="../auth/logout.php">Logout</a>
    </aside>

    <main class="content">

        <h1>Riwayat Penjualan</h1>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Film</th>
                    <th>Jumlah Tiket</th>
                    <th>Total</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>
                <?php

                foreach ($array as $ar) {
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($ar['kode_transaksi']); ?></td>
                    <td><?php echo htmlspecialchars($ar['tanggal_transaksi']); ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_pembeli']); ?></td>
                    <td><?php echo htmlspecialchars($ar['judul']); ?></td>
                    <td><?php echo (int)$ar['jumlah_tiket']; ?></td>

                    <td>
                        Rp <?php echo number_format((float)$ar['total_bayar'], 0, ",", "."); ?>
                    </td>

                    <td>
                        <a href="detail_riwayat.php?id=<?php echo $ar['id']; ?>" class="btn btn-secondary">
                            Detail
                        </a>
                    </td>
                </tr>

                <?php
                }
                ?>
            </tbody>
        </table>

    </main>

</div>

</body>
</html>
