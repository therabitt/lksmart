# Blueprint 03: Authentication (Sistem Login & Keamanan)

Sistem login adalah gerbang utama aplikasi kita. Karena aplikasi LKS Mart punya 3 peran (Role) yaitu **Admin, Gudang, dan Kasir**, kita harus memastikan setiap orang hanya masuk ke halamannya masing-masing.

## 1. Alur Kerja (Logic Flow) Login
1. User mengetik Username dan Password.
2. PHP menerima data, mengubah password jadi bentuk hash MD5.
3. PHP mencocokkan ke database (`tbl_user`).
4. Jika cocok:
   - Buat Session (simpan id, tipe_user, nama).
   - Catat di `tbl_log` bahwa user ini baru saja "Login".
   - Alihkan (Redirect) ke halaman index router.
5. Jika salah: Munculkan pesan error.

## 2. File `login.php`
Di dalam file ini, kita menggabungkan HTML (tampilan) dan PHP (logika).
*Penting untuk Lomba*: Selalu tangkap data post dengan hati-hati. Gunakan `trim()` untuk menghilangkan spasi tidak sengaja. 
Lihat `lksmart/login.php` untuk kode lengkapnya.

```php
// Contoh Query Menggunakan PDO
$stmt = $pdo->prepare("SELECT * FROM tbl_user WHERE username = ? AND password = ?");
$stmt->execute([$username, md5($password)]);
$user = $stmt->fetch();
```

## 3. Menjaga Keamanan dengan `auth.php`
Kita tidak ingin user usil yang belum login bisa langsung mengakses `http://localhost/lksmart/admin/kelola_user.php`. 
Oleh karena itu kita membuat file **Guard** bernama `includes/auth.php`.

Fungsi utamanya:
1. `check_login()`: Jika tidak ada session, paksa kembali ke `login.php`.
2. `check_role(['Admin'])`: Jika yang akses bukan Admin (misal Kasir nyasar ke halaman Admin), kembalikan ke halaman Kasirnya.

Di **setiap** halaman dashboard, baris kode pertama kita adalah:
```php
require_once '../config/database.php';
require_once '../includes/auth.php';
check_role(['Admin']); // Sesuaikan dengan folder role-nya
```

## 4. File `logout.php`
Logout bukan sekadar pindah halaman. Kita harus mencatat log aktivitas "Logout", baru kemudian membuang kunci aksesnya (`session_destroy()`).

---
*Lanjut ke [Blueprint 04: Admin Module](04_admin_module.md) untuk mulai membuat Dashboard Admin.*
