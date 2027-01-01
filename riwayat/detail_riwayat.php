<?php
require_once("../auth/cek_login.php");


$id = (int)($_GET['id'] ?? 0);

header("Location: ../transaksi/detail_transaksi.php?id=" . $id);
exit;

?>
