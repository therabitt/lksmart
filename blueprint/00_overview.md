# Blueprint Pembelajaran LKS Mart

Selamat datang di modul pembelajaran LKS Mart untuk persiapan Lomba Kompetensi Siswa (LKS) bidang **IT Software Solution for Business & Web Technology**.

Dokumen ini disusun step-by-step agar kamu (junior) bisa memahami logika pembuatan aplikasi web dari nol, bukan sekadar copy-paste kode. Proyek ini mematuhi dokumen ERD dan wireframe standar LKS Kota Tasikmalaya 2026.

## 📚 Daftar Isi Modul Pembelajaran

Silakan pelajari urutan blueprint di bawah ini secara berurutan:

1. [**01: Setup Environment & Struktur Proyek**](01_setup_environment.md)
   *Cara menyiapkan XAMPP dan merapikan folder kerja agar mudah di-debug saat lomba.*

2. [**02: Database Schema & Koneksi**](02_database_schema.md)
   *Memahami ERD soal, menjadikannya tabel MySQL, dan menghubungkannya dengan PHP menggunakan PDO yang aman.*

3. [**03: Authentication (Login System)**](03_authentication.md)
   *Membangun sistem keamanan dan memisahkan akses untuk Admin, Gudang, dan Kasir.*

4. [**04: Admin Module (Manajemen User & Laporan)**](04_admin_module.md)
   *Cara membuat form CRUD satu halaman yang efisien dengan Vanilla JS, serta menampilkan grafik Chart.js.*

5. [**05: Gudang Module (Manajemen Inventaris)**](05_gudang_module.md)
   *Membangun fitur pengelolaan stok barang dengan validasi input yang aman.*

6. [**06: Kasir Module (Point of Sale)**](06_kasir_module.md)
   *Tantangan terberat: membuat form kasir interaktif menggunakan Fetch API (AJAX) dan keranjang belanja berbasis session.*

7. [**07: Deployment & Checklist Lomba**](07_deployment_checklist.md)
   *Persiapan terakhir sebelum presentasi di hadapan Juri agar tidak terjadi error memalukan.*

---
**Tips Belajar:**
- Baca penjelasan di blueprint terlebih dahulu.
- Buka file kode (contoh: `lksmart/login.php`) dan bandingkan dengan penjelasannya.
- Jangan ragu untuk mengubah gaya CSS (Warna, Font) di `lksmart/assets/css/style.css` agar aplikasimu lebih keren dan memiliki "wow factor" di hadapan juri. Desain vanilla yang disediakan sudah tertata rapi namun masih bisa kamu poles!
