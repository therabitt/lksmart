<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

// Pastikan hanya Admin yang bisa akses
check_role(['Admin']);

$page_title = "Log Activity - Admin";

// Logika Filter Tanggal
$where_sql = "";
$params = [];
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

if (!empty($start_date) && !empty($end_date)) {
    // Tambahkan 23:59:59 pada end_date agar mencakup satu hari penuh
    $where_sql = "WHERE l.waktu BETWEEN ? AND ?";
    $params = [$start_date . " 00:00:00", $end_date . " 23:59:59"];
}

// Ambil data log beserta username
$sql = "SELECT l.id_log, l.waktu, l.aktivitas, u.username 
        FROM tbl_log l 
        JOIN tbl_user u ON l.id_user = u.id_user 
        $where_sql 
        ORDER BY l.waktu DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Array Nama Hari dan Bulan untuk Datetime Format Indonesia
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$now = time();
$current_date_str = $hari[date('w', $now)] . ', ' . date('d', $now) . ' ' . $bulan[date('n', $now)] . ' ' . date('Y');
$current_time_str = date('H:i:s', $now);

include '../includes/header.php';
?>

<?php include '../includes/sidebar.php'; ?>

<div class="main-content">
    <div class="top-header">
        <div class="page-title">
            <span>Pages / Dashboard</span>
            <h2>LOG ACTIVITY</h2>
        </div>
        <div class="datetime">
            <?= $current_date_str ?><br>
            <?= $current_time_str ?>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="">
        <div class="filter-group">
            <div>
                <label style="display:block; font-size:12px; margin-bottom:5px;">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>">
            </div>
            <div>
                <label style="display:block; font-size:12px; margin-bottom:5px;">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>">
            </div>
            <div>
                <button type="submit" class="btn-action">Filter</button>
            </div>
            <?php if(!empty($start_date)): ?>
                <div>
                    <a href="log_activity.php" class="btn-action" style="background:#e74c3c; text-decoration:none;">Reset</a>
                </div>
            <?php endif; ?>
        </div>
    </form>

    <div class="card">
        <h3 style="color:#34495e; margin-bottom:15px; font-size:16px;">LOG</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Waktu</th>
                    <th>Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($logs) > 0): ?>
                    <?php $no = 1; foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($log['username']) ?></td>
                            <td><?= date('d/m/Y H:i:s', strtotime($log['waktu'])) ?></td>
                            <td>
                                <?php if ($log['aktivitas'] === 'Login'): ?>
                                    <span class="text-success" style="font-weight:bold;">Login</span>
                                <?php else: ?>
                                    <span class="text-danger" style="font-weight:bold;">Logout</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; padding:20px;">Tidak ada log aktivitas ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
