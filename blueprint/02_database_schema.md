# Blueprint 02: Database Schema & Koneksi PDO

Di bagian ini, kita akan membahas otak dari penyimpanan data kita. Jika rancangan database sudah benar, mengolah data (CRUD) di PHP akan jauh lebih mudah.

## 1. Skema ERD (Sesuai Soal LKS)
Sistem LKS Mart memiliki 5 tabel utama:

1. **`tbl_user`**: Menyimpan semua data pengguna. Yang membedakan hak akses adalah kolom `tipe_user` yang berisi: `'Admin'`, `'Gudang'`, atau `'Kasir'`.
2. **`tbl_barang`**: Ini adalah "katalog" toko kita. Perhatikan kolom `jumlah_barang` (stok) dan `harga_satuan`.
3. **`tbl_pelanggan`**: Daftar pelanggan yang pernah mendaftar. (Untuk lookup saat kasir bertransaksi).
4. **`tbl_transaksi`**: Sesuai ERD soal, tabel ini mencatat nota transaksi. **Catatan Penting**: ERD soal hanya memungkinkan 1 barang per transaksi. Dalam dunia nyata, kasir butuh keranjang, tapi kita akan mengikuti panduan soal agar tidak didiskualifikasi.
5. **`tbl_log`**: Catatan aktivitas (audit trail). Setiap User Login atau Logout, datanya terekam di sini.

> [!TIP]
> Script SQL lengkapnya ada di `database/lksmart.sql`. Gunakan script ini untuk Import ke PhpMyAdmin.

## 2. Koneksi Database PDO (PHP Data Objects)
Kenapa kita pakai **PDO** dan bukan `mysqli_` yang jadul?
- **Keamanan**: PDO mencegah *SQL Injection* secara otomatis jika kita menggunakan fitur *Prepare Statement*.
- **Modern**: PDO adalah standar industri modern untuk PHP Native.

**Kode Koneksi (File: `config/database.php`):**
```php
<?php
// Konfigurasi Server
$host = 'localhost';
$db   = 'lksmart';
$user = 'root'; 
$pass = '';     

// DSN (Data Source Name) format untuk PDO
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

// Setting opsi tambahan
$options = [
    // Tampilkan error jika ada yang salah di query SQL
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    // Format data output berupa Array Asosiatif (lebih mudah dibaca)
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Koneksi gagal: " . $e->getMessage()); // Berhenti jika gagal koneksi
}
?>
```

Setiap kali kita butuh database di file PHP, kita cukup memanggil:
`require_once '../config/database.php';` dan variabel `$pdo` siap digunakan!

---
*Lanjut ke [Blueprint 03: Authentication & Login](03_authentication.md) untuk membangun pintu masuk sistem.*
