<?php
require_once("../auth/cek_login.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah_transaksi.php");
    exit;
}

$nama_pembeli = trim($_POST["nama_pembeli"]);
$jadwal_id = (int)$_POST["jadwal_id"];
$kursi_raw = trim($_POST["kursi"]);
$user_id = (int)$_SESSION["user_id"];

$kursi_list = array_values(array_filter(array_map("trim", explode(",", $kursi_raw))));

if ($nama_pembeli == "" || $jadwal_id <= 0 || empty($kursi_list)) {
    die("Data transaksi belum lengkap.");
}

$sql = "SELECT harga_tiket FROM jadwal_tayang WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $jadwal_id);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$jadwal = mysqli_fetch_assoc($data);

mysqli_stmt_close($stmt);

if (!$jadwal) {
    die("Jadwal tayang tidak ditemukan.");
}

$harga_satuan = (float)$jadwal["harga_tiket"];
$total_bayar = $harga_satuan * count($kursi_list);

$kode_trx = "TRX-" . date("YmdHis") . "-" . rand(10, 99);

mysqli_begin_transaction($koneksi);

try {

    $sql = "INSERT INTO transaksi (kode_transaksi, user_id, jadwal_id, nama_pembeli, total_bayar, status_bayar)
            VALUES (?, ?, ?, ?, ?, 'Lunas')";

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "siisd", $kode_trx, $user_id, $jadwal_id, $nama_pembeli, $total_bayar);
    mysqli_stmt_execute($stmt);

    $trx_id = mysqli_insert_id($koneksi);

    mysqli_stmt_close($stmt);

    $sql = "INSERT INTO detail_transaksi (transaksi_id, nomor_kursi, harga_satuan)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($koneksi, $sql);

    foreach ($kursi_list as $kursi) {

        mysqli_stmt_bind_param($stmt, "isd", $trx_id, $kursi, $harga_satuan);
        mysqli_stmt_execute($stmt);

    }

    mysqli_stmt_close($stmt);

    mysqli_commit($koneksi);

    header("Location: detail_transaksi.php?id=" . $trx_id);
    exit;

} catch (Throwable $e) {

    mysqli_rollback($koneksi);

    die("Transaksi gagal: " . htmlspecialchars($e->getMessage()));

}
?>
