<?php

require_once("../auth/cek_login.php");

$sql = "SELECT * FROM film ORDER BY id DESC";
$data = mysqli_query($koneksi, $sql);

// mengubah hasil query jadi array asosiatif biar gampang di looping
$array = mysqli_fetch_all($data, MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Film</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <h2>Bioskop K4</h2>
        <a href="../dashboard.php">Dashboard</a>
        <a href="data_film.php" class="active">Data Film</a>
        <a href="../studio/data_studio.php">Data Studio</a>
        <a href="../transaksi/data_transaksi.php">Transaksi Tiket</a>
        <a href="../riwayat/data_riwayat.php">Riwayat Penjualan</a>
        <a href="../auth/logout.php">Logout</a>
    </aside>

    <main class="content">

        <div class="topbar">
            <h1>Data Film</h1>
            <a href="tambah_film.php" class="btn btn-primary">+ Tambah Film</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Genre</th>
                    <th>Durasi</th>
                    <th>Rating</th>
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
                    <td><?php echo htmlspecialchars($ar['judul']); ?></td>
                    <td><?php echo htmlspecialchars($ar['genre']); ?></td>
                    <td><?php echo (int)$ar['durasi_menit']; ?> menit</td>
                    <td><?php echo htmlspecialchars($ar['rating_usia']); ?></td>

                    <td>
                        <a href="edit_film.php?id=<?php echo $ar['id']; ?>" class="btn btn-secondary">Edit</a>

                        <form action="hapus_film.php" method="POST" style="display:inline;"
                            onsubmit="return confirm('Yakin ingin menghapus film ini?');">

                            <input type="hidden" name="id" value="<?php echo $ar['id']; ?>">

                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>

                <?php
                }
                ?>
            </tbody>
        </table>

    </main>
</div>

<script src="../assets/js/script.js"></script>

</body>
</html>
