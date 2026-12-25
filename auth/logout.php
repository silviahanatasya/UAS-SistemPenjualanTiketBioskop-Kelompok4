<?php
session_start();

// menghapus semua data session
$_SESSION = [];
session_destroy();

// kembali ke halaman login
header("Location: ../login.php?logout=1");
exit;
?>
