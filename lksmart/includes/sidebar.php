<?php
$role = $_SESSION['user']['tipe_user'];
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="avatar">👨‍💼</div>
    <h2><?= htmlspecialchars($role) ?></h2>

    <div class="menu">
        <?php if ($role === 'Admin'): ?>
            <a href="/lksmart/admin/kelola_user.php" class="menu-item <?= $current_page == 'kelola_user.php' ? 'active' : '' ?>">Kelola User</a>
            <a href="/lksmart/admin/laporan.php" class="menu-item <?= $current_page == 'laporan.php' ? 'active' : '' ?>">Kelola Laporan</a>
            <a href="/lksmart/admin/log_activity.php" class="menu-item <?= $current_page == 'log_activity.php' ? 'active' : '' ?>">Log Activity</a>
        
        <?php elseif ($role === 'Gudang'): ?>
            <a href="/lksmart/gudang/kelola_barang.php" class="menu-item <?= $current_page == 'kelola_barang.php' ? 'active' : '' ?>">Kelola Barang</a>
            
        <?php elseif ($role === 'Kasir'): ?>
            <a href="/lksmart/kasir/transaksi.php" class="menu-item <?= $current_page == 'transaksi.php' ? 'active' : '' ?>">Kelola Transaksi</a>
        <?php endif; ?>
    </div>

    <a href="/lksmart/logout.php" class="btn-logout">Logout</a>
</div>
