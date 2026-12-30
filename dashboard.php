<?php
require_once "auth/cek_login.php";

$jml_film    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM film"))["total"] ?? 0;
$jml_studio  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM studio"))["total"] ?? 0;
$jml_trx     = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi"))["total"] ?? 0;
$omzet       = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(total_bayar),0) AS total FROM transaksi"))["total"] ?? 0;

$jadwal = mysqli_fetch_all(mysqli_query($koneksi, "
    SELECT j.id, f.judul, s.nama_studio, j.tanggal_tayang, j.jam_tayang, j.harga_tiket
    FROM jadwal_tayang j
    JOIN film f ON j.film_id = f.id
    JOIN studio s ON j.studio_id = s.id
    ORDER BY j.tanggal_tayang DESC, j.jam_tayang ASC
    LIMIT 10
"), MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Penjualan Tiket Bioskop Kelompok 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="layout">

    <aside class="sidebar">
        <h2>Bioskop Kelompok 4</h2>

        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="film/data_film.php">Data Film</a>
        <a href="studio/data_studio.php">Data Studio</a>
        <a href="transaksi/data_transaksi.php">Transaksi Tiket</a>
        <a href="riwayat/data_riwayat.php">Riwayat Penjualan</a>
        <a href="auth/logout.php">Logout</a>
    </aside>

    <main class="content">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <span>
                    Halo, <?= htmlspecialchars($_SESSION["nama_lengkap"]); ?>
                    (<?= htmlspecialchars($_SESSION["role"]); ?>)
                </span>
            </div>

            <a href="transaksi/tambah_transaksi.php" class="btn btn-primary">+ Jual Tiket</a>
        </div>

        <div class="grid-4">

            <div class="card">
                <div>Total Film</div><div class="num"><?= (int)$jml_film; ?></div>
            </div>

            <div class="card">
                <div>Total Studio</div><div class="num"><?= (int)$jml_studio; ?></div>
            </div>

            <div class="card">
                <div>Total Transaksi</div><div class="num"><?= (int)$jml_trx; ?></div>
            </div>

            <div class="card">
                <div>Total Omzet</div><div class="num">
                    Rp <?= number_format((float)$omzet, 0, ",", "."); ?></div>
            </div></div>

        <div class="card">

            <h3>Jadwal Tayang Terbaru</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Film</th>
                        <th>Studio</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (empty($jadwal)): ?>

                    <tr><td colspan="6">Belum ada jadwal tayang.</td></tr>

                <?php else: ?>

                    <?php foreach ($jadwal as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1; ?></td>
                            <td><?= htmlspecialchars($row["judul"]); ?></td>
                            <td><?= htmlspecialchars($row["nama_studio"]); ?></td>
                            <td><?= htmlspecialchars($row["tanggal_tayang"]); ?></td>
                            <td><?= htmlspecialchars(substr($row["jam_tayang"], 0, 5)); ?></td>
                            <td>
                                Rp <?= number_format((float)$row["harga_tiket"], 0, ",", "."); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
            <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html>
