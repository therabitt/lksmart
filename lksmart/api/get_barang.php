<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Kasir']);

header('Content-Type: application/json');

$id_barang = $_GET['id_barang'] ?? '';

if (empty($id_barang)) {
    echo json_encode(['error' => 'ID Barang tidak boleh kosong']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM tbl_barang WHERE id_barang = ?");
    $stmt->execute([$id_barang]);
    $data = $stmt->fetch();
    
    if ($data) {
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Barang tidak ditemukan']);
    }
} catch (\PDOException $e) {
    echo json_encode(['error' => 'Terjadi kesalahan sistem']);
}
?>
