# Blueprint 06: Kasir Module (Point of Sale)

Modul Kasir adalah inti dari sistem LKS Mart. Di sini terdapat fitur **Point of Sale (POS)** yang harus berjalan dinamis tanpa reload halaman setiap kali kasir memilih barang.

## 1. Tantangan pada Soal LKS
Berdasarkan Wireframe soal:
1. Saat kasir memilih `Pilih Menu` (Kode Barang), Harga Satuan harus muncul otomatis.
2. Saat kasir mengetikkan `Telepon Pelanggan`, Nama Pelanggan harus otomatis terisi jika pelanggan sudah pernah terdaftar (Event `OnChange` / `OnInput`).
3. Barang yang ditambahkan masuk ke tabel Keranjang.
4. Tombol Print mencetak Invoice.

Semua ini membutuhkan **AJAX** (Asynchronous JavaScript and XML) atau **Fetch API**. Kita akan menggunakan *Vanilla JS Fetch API* karena lebih modern dan tidak butuh jQuery.

## 2. Struktur API (Backend untuk JavaScript)
Kita memisahkan logika pengambilan data ke folder `api/`.
- `api/get_barang.php`: Menerima ID/Kode Barang, merespon dengan data JSON (harga, nama, stok).
- `api/get_pelanggan.php`: Menerima Nomor HP, merespon dengan Nama Pelanggan.

Contoh sederhana `get_barang.php`:
```php
// Menerima input GET id_barang
$id = $_GET['id_barang'];
$stmt = $pdo->prepare("SELECT * FROM tbl_barang WHERE id_barang = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Merubah data PHP menjadi JSON agar bisa dibaca JavaScript
echo json_encode($data);
```

## 3. Logika Keranjang (Cart) Menggunakan Session
Agar data keranjang tidak hilang saat kasir tidak sengaja me-refresh halaman, kita akan menyimpan isi keranjang ke dalam PHP `$_SESSION['cart']`.

- **Tambah**: Push data barang ke array `$_SESSION['cart']`.
- **Reset**: `unset($_SESSION['cart'])`.

## 4. Menyimpan Transaksi (Sesuai ERD)
Di ERD LKS Mart, tabel `tbl_transaksi` hanya punya 1 FK ke `id_barang`. Padahal di dunia nyata satu transaksi bisa berisi banyak barang.
**Trik Menyiasati ERD Soal**:
Kita akan menyimpan setiap barang di keranjang sebagai baris baru di `tbl_transaksi` dengan `no_transaksi` yang sama.
Misal: `no_transaksi = TRX-20260516-001`. Jika keranjang punya 3 barang, maka akan ada 3 baris di database dengan nomor TRX yang sama.

---
*Lanjut ke [Blueprint 07: Deployment & Penilaian](07_deployment_checklist.md) untuk persiapan akhir lomba.*
