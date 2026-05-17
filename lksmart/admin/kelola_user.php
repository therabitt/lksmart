<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Admin']);
$page_title = "Kelola User - Admin";

$message = '';
$message_type = '';

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id_user = $_POST['id_user'] ?? '';
    $tipe_user = $_POST['tipe_user'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        if ($action === 'tambah') {
            if(empty($tipe_user) || empty($nama) || empty($alamat) || empty($username) || empty($telepon) || empty($password)){
                $message = "Semua field harus diisi untuk menambah user.";
                $message_type = "danger";
            } else {
                $stmt = $pdo->prepare("INSERT INTO tbl_user (tipe_user, nama, alamat, username, telepon, password) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$tipe_user, $nama, $alamat, $username, $telepon, md5($password)]);
                $message = "User berhasil ditambahkan.";
                $message_type = "success";
            }
        } elseif ($action === 'edit') {
            if(empty($id_user)){
                $message = "Pilih user yang akan diedit.";
                $message_type = "danger";
            } else {
                // Jika password kosong, jangan ubah password
                if (empty($password)) {
                    $stmt = $pdo->prepare("UPDATE tbl_user SET tipe_user=?, nama=?, alamat=?, username=?, telepon=? WHERE id_user=?");
                    $stmt->execute([$tipe_user, $nama, $alamat, $username, $telepon, $id_user]);
                } else {
                    $stmt = $pdo->prepare("UPDATE tbl_user SET tipe_user=?, nama=?, alamat=?, username=?, telepon=?, password=? WHERE id_user=?");
                    $stmt->execute([$tipe_user, $nama, $alamat, $username, $telepon, md5($password), $id_user]);
                }
                $message = "User berhasil diupdate.";
                $message_type = "success";
            }
        } elseif ($action === 'hapus') {
            if(empty($id_user)){
                $message = "Pilih user yang akan dihapus.";
                $message_type = "danger";
            } else {
                // Cek apakah user mencoba menghapus dirinya sendiri
                if ($id_user == $_SESSION['user']['id_user']) {
                    $message = "Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.";
                    $message_type = "danger";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM tbl_user WHERE id_user=?");
                    $stmt->execute([$id_user]);
                    $message = "User berhasil dihapus.";
                    $message_type = "success";
                }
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
    // Sesuai soal: pencarian huruf awal nama user
    $where_sql = "WHERE nama LIKE ?";
    $params = [$search . "%"];
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM tbl_user $where_sql ORDER BY id_user DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();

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
            <h2>KELOLA USER</h2>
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

    <!-- Form Kelola User -->
    <div class="card">
        <form id="formUser" method="POST" action="">
            <input type="hidden" name="id_user" id="id_user">
            <input type="hidden" name="action" id="action" value="tambah">

            <div style="display:flex; gap:20px;">
                <div style="flex:1;">
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:100px; font-size:12px;">Tipe User</label>
                        <select name="tipe_user" id="tipe_user" class="form-control" style="flex:1;" required>
                            <option value="">Pilih Tipe</option>
                            <option value="Gudang">Gudang</option>
                            <option value="Kasir">Kasir</option>
                        </select>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:100px; font-size:12px;">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" style="flex:1;" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:100px; font-size:12px;">Telepon</label>
                        <input type="text" name="telepon" id="telepon" class="form-control" style="flex:1;" required>
                    </div>
                </div>
                <div style="flex:1;">
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:100px; font-size:12px;">Username</label>
                        <input type="text" name="username" id="username" class="form-control" style="flex:1;" required>
                    </div>
                    <div class="filter-group" style="margin-bottom:10px;">
                        <label style="width:100px; font-size:12px;">Password</label>
                        <input type="password" name="password" id="password" class="form-control" style="flex:1;" placeholder="Kosongkan jika tidak diubah (untuk Edit)">
                    </div>
                    <!-- Alamat dibikin panjang ke bawah -->
                    <div class="filter-group" style="align-items:flex-start;">
                        <label style="width:100px; font-size:12px; margin-top:10px;">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control" style="flex:1; height:60px;" required></textarea>
                    </div>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" class="btn-action" style="background:#2ecc71;" onclick="submitForm('tambah')">Tambah</button>
                <button type="button" class="btn-edit" style="padding:8px 20px;" onclick="submitForm('edit')">Edit</button>
                <button type="button" class="btn-delete" style="padding:8px 20px;" onclick="submitForm('hapus')">Hapus</button>
                <button type="button" class="btn-action" style="background:#95a5a6;" onclick="resetForm()">Batal</button>
            </div>
        </form>
    </div>

    <!-- Tabel User -->
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h3 style="color:#34495e; font-size:16px;">TABEL USER</h3>
            <form method="GET" action="" style="display:flex; align-items:center;">
                <input type="text" name="search" class="form-control" placeholder="Search (Nama)" value="<?= htmlspecialchars($search) ?>" style="padding-right:30px; border-radius:20px;">
                <button type="submit" style="background:none; border:none; margin-left:-25px; cursor:pointer; color:#7f8c8d;">🔍</button>
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tipe User</th>
                    <th>Nama User</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0): ?>
                    <?php $no = 1; foreach ($users as $u): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($u['tipe_user']) ?></td>
                            <td><?= htmlspecialchars($u['nama']) ?></td>
                            <td><?= htmlspecialchars($u['alamat']) ?></td>
                            <td><?= htmlspecialchars($u['telepon']) ?></td>
                            <td>
                                <!-- Tombol Pilih memindahkan data ke atas -->
                                <button type="button" class="btn-sm" style="background:#3498db; color:white; border:none; cursor:pointer;" onclick='pilihData(<?= json_encode($u) ?>)'>Pilih</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;">Tidak ada data user.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function pilihData(user) {
    document.getElementById('id_user').value = user.id_user;
    document.getElementById('tipe_user').value = user.tipe_user;
    document.getElementById('nama').value = user.nama;
    document.getElementById('telepon').value = user.telepon;
    document.getElementById('username').value = user.username;
    document.getElementById('alamat').value = user.alamat;
    // Password sengaja dikosongkan untuk alasan keamanan
    document.getElementById('password').value = '';
    
    // Hilangkan required di password jika edit
    document.getElementById('password').removeAttribute('required');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('id_user').value = '';
    document.getElementById('formUser').reset();
    document.getElementById('password').setAttribute('required', 'required');
}

function submitForm(actionStr) {
    document.getElementById('action').value = actionStr;
    
    if (actionStr === 'tambah') {
        document.getElementById('password').setAttribute('required', 'required');
    } else {
        document.getElementById('password').removeAttribute('required');
    }
    
    // Validasi dasar
    if (actionStr === 'tambah' || actionStr === 'edit') {
        if (!document.getElementById('tipe_user').value || 
            !document.getElementById('nama').value || 
            !document.getElementById('username').value) {
            alert('Harap isi field yang wajib!');
            return;
        }
    }
    
    // Konfirmasi untuk Hapus dan Edit
    if (actionStr === 'hapus') {
        if(!confirm('Apakah anda yakin ingin menghapus user ini?')) return;
    } else if (actionStr === 'edit') {
        if(!confirm('Apakah anda yakin ingin mengupdate user ini?')) return;
    }

    document.getElementById('formUser').submit();
}
</script>

</body>
</html>
