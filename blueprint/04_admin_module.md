# Blueprint 04: Admin Module (Manajemen Sistem)

Admin adalah pemegang kontrol tertinggi di sistem LKS Mart. Di sini kita membuat tiga halaman utama: **Log Activity**, **Kelola User**, dan **Laporan**.

## 1. Halaman Log Activity (`admin/log_activity.php`)
Setiap kegiatan Login dan Logout terekam di sini.

**Fitur Utama:** Filter berdasarkan rentang tanggal.
**Logika:** 
Di dalam query SQL, jika filter tanggal diset, kita tambahkan klausa `WHERE l.waktu BETWEEN start_date AND end_date`.
Perhatikan: `end_date` selalu kita tambahkan jam `23:59:59` agar log pada hari tersebut terekam sepenuhnya.

```php
// Jika ada filter tanggal
if (!empty($start_date) && !empty($end_date)) {
    $where_sql = "WHERE l.waktu BETWEEN ? AND ?";
    $params = [$start_date . " 00:00:00", $end_date . " 23:59:59"];
}
```

## 2. Halaman Kelola User (`admin/kelola_user.php`)
Di LKS, untuk menghemat waktu lomba, sering kali halaman Tambah, Edit, Hapus (CRUD) dijadikan satu halaman (Single Page form).

**Trik Jitu untuk Lomba:**
Gunakan JavaScript murni (Vanilla JS) untuk fitur "Pilih" pada tabel. Ketika tombol dipilih, data dilempar ke form di atas tanpa perlu _refresh_ (memuat ulang) halaman atau membuat panggilan AJAX yang rumit.
Ini menghemat banyak waktu pengerjaan.

```javascript
// Contoh script pengisian form dari tabel
function pilihData(user) {
    document.getElementById('id_user').value = user.id_user;
    document.getElementById('nama').value = user.nama;
    // ...
}
```

**Aturan Hapus User:**
Admin tidak boleh menghapus dirinya sendiri ketika sedang *Login*! Pastikan ada pengecekan id session yang aktif sebelum menjalankan sintaks `DELETE`.

## 3. Halaman Laporan (`admin/laporan.php`)
Halaman Laporan adalah tempat kita merangkum transaksi yang terjadi di sistem. 
Syarat pada soal:
1. Menampilkan Tabel Transaksi.
2. Memfilter berdasarkan tanggal.
3. Generate Grafik (Chart).

Di LKS Mart ini, kita akan menggunakan **Chart.js** yang sudah dimuat secara global melalui CDN di `header.php`.

---
*Lanjut ke [Blueprint 05: Gudang Module](05_gudang_module.md) untuk mempelajari Manajemen Inventaris Barang.*
