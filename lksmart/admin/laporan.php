<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Admin']);
$page_title = "Laporan Penjualan - Admin";

// Logika Filter Tanggal
$where_sql = "";
$params = [];
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

if (!empty($start_date) && !empty($end_date)) {
    $where_sql = "WHERE t.tgl_transaksi BETWEEN ? AND ?";
    $params = [$start_date, $end_date];
}

// Ambil data untuk Tabel Transaksi
// Karena no_transaksi mungkin digunakan untuk banyak baris (jika multiple item), kita group by no_transaksi untuk menampilkan total per nota
$sql_table = "
    SELECT t.no_transaksi, t.tgl_transaksi, SUM(t.total_bayar) as total_penjualan, t.nama_kasir, p.nama as nama_pelanggan
    FROM tbl_transaksi t
    LEFT JOIN tbl_pelanggan p ON t.id_pelanggan = p.id_pelanggan
    $where_sql
    GROUP BY t.no_transaksi, t.tgl_transaksi, t.nama_kasir, p.nama
    ORDER BY t.tgl_transaksi DESC, t.no_transaksi DESC
";
$stmt_table = $pdo->prepare($sql_table);
$stmt_table->execute($params);
$transaksi_list = $stmt_table->fetchAll();

// Ambil data untuk Chart (Total penjualan per hari)
$sql_chart = "
    SELECT t.tgl_transaksi as tanggal, SUM(t.total_bayar) as total
    FROM tbl_transaksi t
    $where_sql
    GROUP BY t.tgl_transaksi
    ORDER BY t.tgl_transaksi ASC
";
$stmt_chart = $pdo->prepare($sql_chart);
$stmt_chart->execute($params);
$chart_data_raw = $stmt_chart->fetchAll();

// Persiapkan data untuk Chart.js
$labels = [];
$data_penjualan = [];
foreach ($chart_data_raw as $row) {
    $labels[] = date('d/m/Y', strtotime($row['tanggal']));
    $data_penjualan[] = (int) $row['total'];
}
$labels_json = json_encode($labels);
$data_json = json_encode($data_penjualan);

// Format Rupiah helper
function format_rupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

// Setup Datetime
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
            <h2>LAPORAN PENJUALAN</h2>
        </div>
        <div class="datetime">
            <?= $current_date_str ?><br>
            <?= $current_time_str ?>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="">
        <div class="filter-group">
            <h3 style="color:#34495e; font-size:16px; margin-right:auto;">Tabel Transaksi</h3>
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
                    <a href="laporan.php" class="btn-action" style="background:#e74c3c; text-decoration:none;">Reset</a>
                </div>
            <?php endif; ?>
        </div>
    </form>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Tanggal Transaksi</th>
                    <th>Total Penjualan</th>
                    <th>Nama Kasir</th>
                    <th>Nama Pelanggan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($transaksi_list) > 0): ?>
                    <?php foreach ($transaksi_list as $t): ?>
                        <tr>
                            <td><?= htmlspecialchars($t['no_transaksi']) ?></td>
                            <td><?= date('l, d M Y', strtotime($t['tgl_transaksi'])) ?></td>
                            <td><?= format_rupiah($t['total_penjualan']) ?></td>
                            <td><?= htmlspecialchars($t['nama_kasir']) ?></td>
                            <td><?= htmlspecialchars($t['nama_pelanggan'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding:20px;">Tidak ada transaksi ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="text-align:center; margin-bottom:20px;">
        <button id="btnGenerate" class="btn-action" style="background:#4A6583; font-size:16px; padding:10px 40px; border-radius:20px;">Generate</button>
    </div>

    <div class="card" id="chartContainer" style="display:none;">
        <canvas id="salesChart" style="width:100%; height:300px;"></canvas>
    </div>
</div>

<script>
document.getElementById('btnGenerate').addEventListener('click', function() {
    // Tampilkan container chart
    document.getElementById('chartContainer').style.display = 'block';

    // Inisialisasi Chart.js
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Hapus instance chart sebelumnya jika ada (biar nggak numpuk kalau diklik 2x)
    if (window.myChart) {
        window.myChart.destroy();
    }

    const labels = <?= $labels_json ?>;
    const data = <?= $data_json ?>;

    window.myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Omset Penjualan (Rp)',
                data: data,
                backgroundColor: '#3498db',
                borderWidth: 0,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8
                    }
                }
            }
        }
    });

    // Scroll otomatis ke chart
    document.getElementById('chartContainer').scrollIntoView({behavior: 'smooth'});
});
</script>

</body>
</html>
