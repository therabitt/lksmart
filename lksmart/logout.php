<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user'])) {
    $id_user = $_SESSION['user']['id_user'];
    
    // Catat log logout
    try {
        $stmt = $pdo->prepare("INSERT INTO tbl_log (aktivitas, id_user) VALUES ('Logout', ?)");
        $stmt->execute([$id_user]);
    } catch (\PDOException $e) {
        // Abaikan error jika terjadi masalah pada log
    }
}

// Hapus semua data sesi
session_unset();
session_destroy();

// Kembalikan ke halaman login
header("Location: /lksmart/login.php");
exit;
?>
