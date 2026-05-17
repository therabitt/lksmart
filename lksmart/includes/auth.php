<?php
// Mulai session jika belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi untuk memastikan user sudah login.
 * Jika belum, redirect ke halaman login.
 */
function check_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: /lksmart/login.php");
        exit;
    }
}

/**
 * Fungsi untuk membatasi akses berdasarkan role (tipe_user).
 * Menerima array role yang diizinkan (contoh: ['Admin', 'Gudang']).
 * Jika role tidak sesuai, redirect ke dashboard masing-masing.
 */
function check_role($allowed_roles = []) {
    check_login(); // Pastikan login dulu
    
    $user_role = $_SESSION['user']['tipe_user'];
    
    // Jika role user tidak ada di dalam daftar yang diizinkan
    if (!in_array($user_role, $allowed_roles)) {
        // Redirect paksa sesuai role aslinya
        if ($user_role === 'Admin') {
            header("Location: /lksmart/admin/log_activity.php");
        } elseif ($user_role === 'Gudang') {
            header("Location: /lksmart/gudang/kelola_barang.php");
        } elseif ($user_role === 'Kasir') {
            header("Location: /lksmart/kasir/transaksi.php");
        } else {
            header("Location: /lksmart/logout.php");
        }
        exit;
    }
}
?>
