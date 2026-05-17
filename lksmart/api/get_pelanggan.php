<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Kasir']);

header('Content-Type: application/json');

$telepon = $_GET['telepon'] ?? '';

if (empty($telepon)) {
    echo json_encode(['error' => 'No Telepon tidak boleh kosong']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM tbl_pelanggan WHERE telepon = ?");
    $stmt->execute([$telepon]);
    $data = $stmt->fetch();
    
    if ($data) {
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Pelanggan belum terdaftar']);
    }
} catch (\PDOException $e) {
    echo json_encode(['error' => 'Terjadi kesalahan sistem']);
}
?>
