<?php
require_once("../auth/cek_login.php");

$sql = "SELECT t.id, t.kode_transaksi, t.nama_pembeli, t.total_bayar, t.status_bayar, t.tanggal_transaksi,
               f.judul, s.nama_studio
        FROM transaksi t
        JOIN jadwal_tayang j ON t.jadwal_id = j.id
        JOIN film f ON j.film_id = f.id
        JOIN studio s ON j.studio_id = s.id
        ORDER BY t.id DESC";

$data = mysqli_query($koneksi, $sql);

$array = mysqli_fetch_all($data, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Tiket</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>Bioskop Kelompok4</h2>

        <a href="../dashboard.php">Dashboard</a>
        <a href="../film/data_film.php">Data Film</a>
        <a href="../studio/data_studio.php">Data Studio</a>
        <a href="data_transaksi.php" class="active">Transaksi Tiket</a>
        <a href="../riwayat/data_riwayat.php">Riwayat Penjualan</a>
        <a href="../auth/logout.php">Logout</a>
    </aside>

    <main class="content">

        <div class="topbar">
            <h1>Transaksi Tiket</h1>
            <a href="tambah_transaksi.php" class="btn btn-primary">+ Transaksi Baru</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pembeli</th>
                    <th>Film</th>
                    <th>Studio</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($array as $ar) {
                ?>

                <tr>
                    <td><?php echo htmlspecialchars($ar['kode_transaksi']); ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_pembeli']); ?></td>
                    <td><?php echo htmlspecialchars($ar['judul']); ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_studio']); ?></td>
                    <td>
                        Rp <?php echo number_format((float)$ar['total_bayar'], 0, ",", "."); ?>
                    </td>
                    <td><?php echo htmlspecialchars($ar['status_bayar']); ?></td>
                    <td>
                        <a href="detail_transaksi.php?id=<?php echo $ar['id']; ?>" class="btn btn-secondary">Lihat</a>
                    </td>
                </tr>

                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>
