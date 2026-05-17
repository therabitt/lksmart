# Blueprint 01: Setup Environment & Struktur Proyek

Blueprint ini adalah panduan pertama dalam membangun sistem **LKS Mart**. Sebelum mulai coding, kita harus menyiapkan "alat kerja" kita agar semuanya berjalan lancar.

## 1. Alat yang Dibutuhkan
Dalam LKS, lingkungan (environment) sering kali tidak terhubung ke internet (offline), sehingga kita butuh paket lokal:
- **XAMPP / MariaDB**: Menyediakan Apache (Web Server), PHP, dan MySQL/MariaDB (Database) secara lokal.
- **Teks Editor**: VS Code adalah pilihan terbaik.

## 2. Cara Setup Local Server
1. Jalankan kontrol panel XAMPP (atau service MySQL/Apache di sistem kamu).
2. Pastikan service **Apache** dan **MySQL** (atau MariaDB) berstatus *Running*.
3. Akses `http://localhost/phpmyadmin` di browser untuk memastikan database berjalan.

## 3. Struktur Direktori Proyek
Mengapa kita butuh struktur folder yang rapi? Karena saat lomba, penilai (juri) akan melihat kebersihan kodemu. Kode yang acak-acakan menandakan kamu tidak terencana.

Di proyek ini, kita memecah logic berdasarkan fiturnya:
```text
/lksmart/
 ├── config/            # Tempat menyimpan koneksi database
 ├── includes/          # File yang sering dipakai berulang (auth logic, header, sidebar)
 ├── admin/             # Semua halaman khusus Role Admin
 ├── gudang/            # Semua halaman khusus Role Gudang
 ├── kasir/             # Semua halaman khusus Role Kasir
 ├── api/               # Endpoint AJAX (tanpa tampilan, merespon data JSON)
 ├── assets/            # CSS, JavaScript, dan Gambar (img)
 └── database/          # Tempat menyimpan skema SQL agar mudah diimport ulang
```

## 4. Keuntungan Membagi Halaman per Role Folder
- **Keamanan Lebih Terjamin**: Kita bisa dengan mudah menambahkan baris kode di folder `admin/` yang langsung menolak siapapun yang bukan admin.
- **Pencarian Kode Lebih Cepat**: Kalau ada bug di halaman Kasir, kita tahu pasti filenya ada di folder `kasir/`.

---
*Lanjut ke [Blueprint 02: Database Schema & Koneksi](02_database_schema.md) untuk memahami cara kerja tabel LKS Mart.*
