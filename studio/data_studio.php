<?php
require_once("../auth/cek_login.php");

$sql = "SELECT * FROM studio ORDER BY id ASC";
$data = mysqli_query($koneksi, $sql);

// mengubah hasil query jadi array asosiatif
$array = mysqli_fetch_all($data, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Studio</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <h2>Bioskop Kelompok4</h2>

        <a href="../dashboard.php">Dashboard</a>
        <a href="../film/data_film.php">Data Film</a>
        <a href="data_studio.php" class="active">Data Studio</a>
        <a href="../transaksi/data_transaksi.php">Transaksi Tiket</a>
        <a href="../riwayat/data_riwayat.php">Riwayat Penjualan</a>
        <a href="../auth/logout.php">Logout</a>
    </aside>

    <main class="content">
        <div class="topbar">
            <h1>Data Studio</h1>
            <a href="tambah_studio.php" class="btn btn-primary">+ Tambah Studio</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Studio</th>
                    <th>Kapasitas</th>
                    <th>Tipe Layar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                foreach ($array as $ar) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($ar['nama_studio']); ?></td>
                    <td><?php echo (int)$ar['kapasitas']; ?> kursi</td>
                    <td><?php echo htmlspecialchars($ar['tipe_layar']); ?></td>

                    <td>
                        <a href="edit_studio.php?id=<?php echo $ar['id']; ?>" class="btn btn-secondary">Edit</a>

                        <form action="hapus_studio.php" method="POST" style="display:inline;"
                            onsubmit="return konfirmasiHapus('Hapus studio ini?');">

                            <input type="hidden" name="id" value="<?php echo $ar['id']; ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
