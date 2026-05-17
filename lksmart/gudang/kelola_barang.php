<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Gudang']);
$page_title = "Kelola Barang - Gudang";

$message = '';
$message_type = '';

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id_barang = $_POST['id_barang'] ?? '';
    $kode_barang = trim($_POST['kode_barang'] ?? '');
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $jumlah_barang = $_POST['jumlah_barang'] ?? 0;
    $satuan = trim($_POST['satuan'] ?? '');
    $expired_date = $_POST['expired_date'] ?? '';
    $harga_satuan = $_POST['harga_satuan'] ?? 0;

    try {
        if ($action === 'tambah') {
            if(empty($kode_barang) || empty($nama_barang) || empty($satuan) || empty($expired_date) || empty($jumlah_barang) || empty($harga_satuan)){
                $message = "Semua field harus diisi.";
                $message_type = "danger";
            } else {
                $stmt = $pdo->prepare("INSERT INTO tbl_barang (kode_barang, nama_barang, expired_date, jumlah_barang, satuan, harga_satuan) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$kode_barang, $nama_barang, $expired_date, $jumlah_barang, $satuan, $harga_satuan]);
                $message = "Barang berhasil ditambahkan.";
                $message_type = "success";
            }
        } elseif ($action === 'edit') {
            if(empty($id_barang)){
                $message = "Pilih barang yang akan diedit.";
                $message_type = "danger";
            } else {
                $stmt = $pdo->prepare("UPDATE tbl_barang SET kode_barang=?, nama_barang=?, expired_date=?, jumlah_barang=?, satuan=?, harga_satuan=? WHERE id_barang=?");
                $stmt->execute([$kode_barang, $nama_barang, $expired_date, $jumlah_barang, $satuan, $harga_satuan, $id_barang]);
                $message = "Barang berhasil diupdate.";
                $message_type = "success";
            }
        } elseif ($action === 'hapus') {
            if(empty($id_barang)){
                $message = "Pilih barang yang akan dihapus.";
                $message_type = "danger";
            } else {
                $stmt = $pdo->prepare("DELETE FROM tbl_barang WHERE id_barang=?");
                $stmt->execute([$id_barang]);
                $message = "Barang berhasil dihapus.";
                $message_type = "success";
            }
        }
    } catch (\PDOException $e) {
        $message = "Terjadi kesalahan: " . $e->getMessage();
        $message_type = "danger";
    }
}

// Fitur Pencarian
$search = $_GET['search'] ?? '';
$where_sql = "";
$params = [];
if (!empty($search)) {
    // Sesuai wireframe, mencari dari nama barang huruf awalnya
    $where_sql = "WHERE nama_barang LIKE ?";
    $params = [$search . "%"];
}

$stmt = $pdo->prepare("SELECT * FROM tbl_barang $where_sql ORDER BY id_barang DESC");
$stmt->execute($params);
$barangs = $stmt->fetchAll();

// Helper Rupiah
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
            <h2>KELOLA BARANG</h2>
        </div>
        <div class="datetime">
            <?= $current_date_str ?><br>
            <?= $current_time_str ?>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="card" style="background-color: <?= $message_type == 'success' ? '#d4edda' : '#f8d7da' ?>; color: <?= $message_type == 'success' ? '#155724' : '#721c24' ?>; border: none;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Form Kelola Barang -->
    <div class="card" style="display:flex; justify-content:space-between; align-items:flex-start;">
        <form id="formBarang" method="POST" action="" style="flex:1; max-width:600px;">
            <input type="hidden" name="id_barang" id="id_barang">
            <input type="hidden" name="action" id="action" value="tambah">

            <div style="display:flex; gap:20px;">
                <div style="flex:1;">
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Kode Barang</label>
                        <input type="text" name="kode_barang" id="kode_barang" class="form-control" style="flex:1;" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Jumlah Barang</label>
                        <input type="number" name="jumlah_barang" id="jumlah_barang" class="form-control" style="flex:1;" min="0" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" style="flex:1;" required>
                    </div>
                </div>
                <div style="flex:1;">
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Satuan</label>
                        <input type="text" name="satuan" id="satuan" class="form-control" style="flex:1;" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Expired Date</label>
                        <input type="date" name="expired_date" id="expired_date" class="form-control" style="flex:1;" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:120px; font-size:12px;">Harga Satuan</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" style="flex:1;" min="0" required>
                    </div>
                </div>
            </div>
        </form>
        
        <div style="display:flex; flex-direction:column; gap:10px; margin-left:30px;">
            <button type="button" class="btn-action" style="background:#2ecc71; width:100px;" onclick="submitForm('tambah')">Tambah</button>
            <button type="button" class="btn-action" style="background:#f39c12; width:100px;" onclick="submitForm('edit')">Edit</button>
            <button type="button" class="btn-action" style="background:#e74c3c; width:100px;" onclick="submitForm('hapus')">Hapus</button>
            <button type="button" class="btn-action" style="background:#95a5a6; width:100px;" onclick="resetForm()">Batal</button>
        </div>
    </div>

    <!-- Tabel Barang -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h3 style="color:#34495e; font-size:16px;">Tabel Stock Barang</h3>
            <form method="GET" action="" style="display:flex; align-items:center;">
                <input type="text" name="search" class="form-control" placeholder="Search" value="<?= htmlspecialchars($search) ?>" style="padding-right:30px; border-radius:20px;">
                <button type="submit" style="background:none; border:none; margin-left:-25px; cursor:pointer; color:#7f8c8d;">🔍</button>
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Expired Date</th>
                    <th>Qty</th>
                    <th>Satuan</th>
                    <th>Harga Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($barangs) > 0): ?>
                    <?php foreach ($barangs as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['kode_barang']) ?></td>
                            <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                            <td><?= date('d/m/Y', strtotime($b['expired_date'])) ?></td>
                            <td><?= number_format($b['jumlah_barang'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($b['satuan']) ?></td>
                            <td><?= format_rupiah($b['harga_satuan']) ?></td>
                            <td>
                                <button type="button" class="btn-sm" style="background:#3498db; color:white; border:none; cursor:pointer;" onclick='pilihData(<?= json_encode($b) ?>)'>Pilih</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center; padding:20px;">Tidak ada data barang.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function pilihData(barang) {
    document.getElementById('id_barang').value = barang.id_barang;
    document.getElementById('kode_barang').value = barang.kode_barang;
    document.getElementById('nama_barang').value = barang.nama_barang;
    document.getElementById('jumlah_barang').value = barang.jumlah_barang;
    document.getElementById('satuan').value = barang.satuan;
    document.getElementById('expired_date').value = barang.expired_date;
    document.getElementById('harga_satuan').value = barang.harga_satuan;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('id_barang').value = '';
    document.getElementById('formBarang').reset();
}

function submitForm(actionStr) {
    document.getElementById('action').value = actionStr;
    
    // Konfirmasi untuk Hapus dan Edit
    if (actionStr === 'hapus') {
        if(!document.getElementById('id_barang').value) {
            alert('Pilih data terlebih dahulu!'); return;
        }
        if(!confirm('Apakah anda yakin ingin menghapus barang ini?')) return;
    } else if (actionStr === 'edit') {
        if(!document.getElementById('id_barang').value) {
            alert('Pilih data terlebih dahulu!'); return;
        }
        if(!confirm('Apakah anda yakin ingin mengupdate barang ini?')) return;
    } else if (actionStr === 'tambah') {
        // Simple HTML5 Validation trigger
        if(!document.getElementById('formBarang').checkValidity()) {
            document.getElementById('formBarang').reportValidity();
            return;
        }
    }

    document.getElementById('formBarang').submit();
}
</script>

</body>
</html>
