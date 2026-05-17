<?php
session_start();
if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['tipe_user'];
    if ($role === 'Admin') header("Location: /lksmart/admin/log_activity.php");
    elseif ($role === 'Gudang') header("Location: /lksmart/gudang/kelola_barang.php");
    elseif ($role === 'Kasir') header("Location: /lksmart/kasir/transaksi.php");
    exit;
}
header("Location: /lksmart/login.php");
exit;
?>
