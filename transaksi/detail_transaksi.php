<?php
require_once("../auth/cek_login.php");

$id = (int)($_GET["id"] ?? 0);

$sql = "SELECT t.*, u.nama_lengkap AS kasir, f.judul, s.nama_studio, j.tanggal_tayang, j.jam_tayang
        FROM transaksi t
        JOIN users u ON t.user_id = u.id
        JOIN jadwal_tayang j ON t.jadwal_id = j.id
        JOIN film f ON j.film_id = f.id
        JOIN studio s ON j.studio_id = s.id
        WHERE t.id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$trx = mysqli_fetch_assoc($data);

mysqli_stmt_close($stmt);

if (!$trx) {
    die("Transaksi tidak ditemukan.");
}

$sql = "SELECT * FROM detail_transaksi WHERE transaksi_id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$array = mysqli_fetch_all($data, MYSQLI_ASSOC);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<main class="content" style="max-width:700px;margin:auto;">

    <div class="card">

        <h1>Struk / Detail Transaksi</h1>

        <p><strong>Kode:</strong> <?= htmlspecialchars($trx["kode_transaksi"]); ?></p>

        <p><strong>Pembeli:</strong> <?= htmlspecialchars($trx["nama_pembeli"]); ?></p>

        <p><strong>Film & Studio:</strong>
            <?= htmlspecialchars($trx["judul"]); ?> —
            <?= htmlspecialchars($trx["nama_studio"]); ?>
        </p>

        <p><strong>Jadwal:</strong>
            <?= htmlspecialchars($trx["tanggal_tayang"]); ?>
            <?= htmlspecialchars(substr($trx["jam_tayang"], 0, 5)); ?>
        </p>

        <p><strong>Kasir:</strong> <?= htmlspecialchars($trx["kasir"]); ?></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kursi</th>
                    <th>Harga</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                foreach ($array as $ar) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($ar["nomor_kursi"]); ?></td>
                    <td>
                        Rp <?php echo number_format((float)$ar["harga_satuan"], 0, ",", "."); ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <h3>
            Total Bayar: Rp
            <?= number_format((float)$trx["total_bayar"], 0, ",", "."); ?>
        </h3>

        <a href="data_transaksi.php" class="btn btn-secondary">Kembali ke Transaksi</a>

        <a href="../riwayat/data_riwayat.php" class="btn btn-primary">Lihat Riwayat</a>

    </div>

</main>

</body>
</html>
