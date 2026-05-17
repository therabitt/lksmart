# Blueprint 05: Gudang Module (Manajemen Inventaris)

Gudang bertanggung jawab atas ketersediaan barang. Tanpa data barang, Kasir tidak bisa melakukan transaksi.

## 1. Fitur Utama `gudang/kelola_barang.php`
- Menambah barang baru (stok awal).
- Mengupdate data barang (mengubah harga, nama, atau menambah stok).
- Menghapus barang yang sudah tidak dijual.

## 2. Poin Penilaian LKS: Validasi
Biasanya juri LKS akan mengetes aplikasimu dengan cara iseng memasukkan teks "ABCD" ke dalam input harga atau jumlah barang.
Jika aplikasimu *error* (muncul tulisan aneh dari database), poinmu akan dikurangi drastis.

Cara termudah menghindarinya adalah di HTML:
Gunakan `type="number"` dan `min="0"` agar pengguna hanya bisa memasukkan angka positif.

```html
<label>Jumlah Barang</label>
<input type="number" name="jumlah_barang" min="0" required>
```

## 3. Fitur Pencarian (Search)
Di Wireframe, ada form `Search` kecil di atas tabel. Cara kerjanya sama dengan pencarian di Kelola User.
Kita ambil nilai `search` dari URL menggunakan `$_GET`, kemudian gunakan sintaks `LIKE` pada SQL.

```php
// Jika user mencari "Fanta"
$search = $_GET['search'] ?? '';
$where_sql = "";
$params = [];

if (!empty($search)) {
    $where_sql = "WHERE nama_barang LIKE ?";
    $params = [$search . "%"]; 
    // Tanda % artinya: kata depannya Fanta, belakangnya bebas.
}

$stmt = $pdo->prepare("SELECT * FROM tbl_barang $where_sql ORDER BY nama_barang ASC");
```

Sama seperti Kelola User, kita menggunakan JavaScript `pilihData()` agar saat kasir mengklik baris tabel, form di atas otomatis terisi penuh. 

---
*Lanjut ke [Blueprint 06: Kasir Module](06_kasir_module.md) untuk mempelajari logika kasir yang lebih rumit.*
