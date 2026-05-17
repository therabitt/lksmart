<?php
// Konfigurasi Database LKS Mart
$host = 'localhost';
$db   = 'lksmart';
$user = 'root'; // Sesuaikan jika password root di XAMPP diubah
$pass = '';     // Default XAMPP tidak memiliki password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode Error untuk debugging
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ambil data sebagai array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Matikan emulasi prepare statement agar lebih aman
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Koneksi ke database gagal: " . $e->getMessage());
}
?>
