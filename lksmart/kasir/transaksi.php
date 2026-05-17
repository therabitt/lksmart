<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Kasir']);
$page_title = "Form Transaksi - Kasir";

// Inisialisasi Keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';
$message_type = '';

// Nomor Transaksi Otomatis (TRX-YYYYMMDD-His)
$no_transaksi = "TRX-" . date("Ymd-His");

// Proses Aksi POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_cart') {
        $id_barang = $_POST['id_barang'];
        $qty = (int)$_POST['qty'];
        
        // Ambil data barang
        $stmt = $pdo->prepare("SELECT * FROM tbl_barang WHERE id_barang = ?");
        $stmt->execute([$id_barang]);
        $barang = $stmt->fetch();
        
        if ($barang && $qty > 0) {
            if ($qty > $barang['jumlah_barang']) {
                $message = "Stok tidak cukup! Sisa stok: " . $barang['jumlah_barang'];
                $message_type = "danger";
            } else {
                $_SESSION['cart'][] = [
                    'id_barang' => $barang['id_barang'],
                    'kode_barang' => $barang['kode_barang'],
                    'nama_barang' => $barang['nama_barang'],
                    'harga_satuan' => $barang['harga_satuan'],
                    'satuan' => $barang['satuan'],
                    'qty' => $qty,
                    'subtotal' => $qty * $barang['harga_satuan']
                ];
                $message = "Barang ditambahkan ke keranjang.";
                $message_type = "success";
            }
        }
    } elseif ($action === 'reset_cart') {
        $_SESSION['cart'] = [];
        $message = "Keranjang berhasil dikosongkan.";
        $message_type = "success";
    } elseif ($action === 'checkout') {
        if (empty($_SESSION['cart'])) {
            $message = "Keranjang kosong!";
            $message_type = "danger";
        } else {
            $telepon = trim($_POST['telepon']);
            $nama_pelanggan = trim($_POST['nama_pelanggan']);
            $cash = (int)$_POST['cash'];
            
            // Hitung Grand Total
            $grand_total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $grand_total += $item['subtotal'];
            }
            
            if ($cash < $grand_total) {
                $message = "Uang cash kurang!";
                $message_type = "danger";
            } else {
                try {
                    $pdo->beginTransaction();
                    
                    // 1. Cek atau Insert Pelanggan
                    $stmt_pelanggan = $pdo->prepare("SELECT id_pelanggan FROM tbl_pelanggan WHERE telepon = ?");
                    $stmt_pelanggan->execute([$telepon]);
                    $pelanggan = $stmt_pelanggan->fetch();
                    
                    if ($pelanggan) {
                        $id_pelanggan = $pelanggan['id_pelanggan'];
                    } else {
                        // Jika pelanggan belum ada, otomatis daftarkan (syarat soal LKS)
                        $stmt_insert_p = $pdo->prepare("INSERT INTO tbl_pelanggan (nama, telepon) VALUES (?, ?)");
                        $stmt_insert_p->execute([$nama_pelanggan, $telepon]);
                        $id_pelanggan = $pdo->lastInsertId();
                    }
                    
                    // 2. Insert ke tbl_transaksi (Multiple baris karena ERD cacat tanpa tabel detail)
                    $tgl_transaksi = date('Y-m-d');
                    $nama_kasir = $_SESSION['user']['nama'];
                    $id_user = $_SESSION['user']['id_user'];
                    
                    foreach ($_SESSION['cart'] as $item) {
                        $stmt_trx = $pdo->prepare("INSERT INTO tbl_transaksi (no_transaksi, tgl_transaksi, nama_kasir, total_bayar, id_user, id_pelanggan, id_barang) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        // Disini total_bayar diisi dengan subtotal dari barang tersebut, karena ERD tidak punya qty
                        $stmt_trx->execute([
                            $no_transaksi, $tgl_transaksi, $nama_kasir, $item['subtotal'], $id_user, $id_pelanggan, $item['id_barang']
                        ]);
                        
                        // 3. Kurangi Stok Barang
                        $stmt_stok = $pdo->prepare("UPDATE tbl_barang SET jumlah_barang = jumlah_barang - ? WHERE id_barang = ?");
                        $stmt_stok->execute([$item['qty'], $item['id_barang']]);
                    }
                    
                    $pdo->commit();
                    $_SESSION['cart'] = []; // Kosongkan keranjang
                    $message = "Transaksi Berhasil Disimpan!";
                    $message_type = "success";
                    
                    // Trigger Print (bisa dilempar ke window.open di JS, tapi untuk simpel kita redirect ke invoice page)
                    header("Location: invoice.php?no=" . $no_transaksi . "&cash=" . $cash);
                    exit;
                    
                } catch (\PDOException $e) {
                    $pdo->rollBack();
                    $message = "Gagal menyimpan transaksi: " . $e->getMessage();
                    $message_type = "danger";
                }
            }
        }
    }
}

// Ambil daftar barang untuk dropdown
$stmt_barang = $pdo->query("SELECT id_barang, kode_barang, nama_barang FROM tbl_barang WHERE jumlah_barang > 0");
$list_barang = $stmt_barang->fetchAll();

function format_rupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += $item['subtotal'];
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
            <h2>FORM TRANSAKSI</h2>
        </div>
        <div class="datetime">
            Kasir: <?= htmlspecialchars($_SESSION['user']['nama']) ?><br>
            <?= $current_date_str ?> <?= $current_time_str ?>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="card" style="background-color: <?= $message_type == 'success' ? '#d4edda' : '#f8d7da' ?>; color: <?= $message_type == 'success' ? '#155724' : '#721c24' ?>; border: none;">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Bagian Form Transaksi (Atas) -->
    <div class="card" style="display:flex; justify-content:space-between; align-items:flex-start;">
        <form id="formCart" method="POST" action="" style="flex:1; max-width:800px; display:flex; gap:20px;">
            <input type="hidden" name="action" id="action_cart" value="add_cart">
            
            <div style="flex:1;">
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Pilih Menu</label>
                    <select name="id_barang" id="id_barang" class="form-control" style="flex:1;" required onchange="fetchBarang()">
                        <option value="">Kode - Nama Menu</option>
                        <?php foreach ($list_barang as $b): ?>
                            <option value="<?= $b['id_barang'] ?>"><?= $b['kode_barang'] ?> - <?= htmlspecialchars($b['nama_barang']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Telepon</label>
                    <!-- Telepon & Nama Pelanggan bukan milik cart session, melainkan form checkout. Tapi letaknya digabung di wireframe -->
                    <input type="text" id="telepon_input" class="form-control" style="flex:1;" oninput="fetchPelanggan()" placeholder="Ketik nomor HP">
                </div>
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan_input" class="form-control" style="flex:1;">
                </div>
            </div>
            <div style="flex:1;">
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Harga Satuan</label>
                    <input type="text" id="harga_satuan_view" class="form-control" style="flex:1; background:#ecf0f1;" readonly>
                    <input type="hidden" id="harga_satuan" value="0">
                </div>
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Quantitas</label>
                    <input type="number" name="qty" id="qty" class="form-control" style="flex:1;" min="1" value="1" oninput="calcTotalHarga()">
                </div>
                <div class="filter-group" style="margin-bottom:10px;">
                    <label style="width:120px; font-size:12px;">Total Harga</label>
                    <input type="text" id="total_harga_view" class="form-control" style="flex:1; background:#ecf0f1;" readonly>
                </div>
            </div>
        </form>
        
        <div style="display:flex; flex-direction:column; gap:10px; margin-left:30px;">
            <button type="button" class="btn-action" style="background:#2ecc71; width:100px;" onclick="submitCart('add_cart')">Tambah</button>
            <button type="button" class="btn-action" style="background:#e74c3c; width:100px;" onclick="submitCart('reset_cart')">Reset</button>
        </div>
    </div>

    <!-- Bagian Tabel Keranjang -->
    <div class="card">
        <h3 style="color:#34495e; font-size:16px; margin-bottom:15px;">Keranjang</h3>
        <table>
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th>Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($_SESSION['cart']) > 0): ?>
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <tr>
                            <td><?= $no_transaksi ?></td>
                            <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                            <td><?= format_rupiah($item['harga_satuan']) ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= htmlspecialchars($item['satuan']) ?></td>
                            <td><?= format_rupiah($item['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;">Keranjang masih kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div style="display:flex; justify-content:flex-end; padding-top:20px; border-top:1px solid #ecf0f1; margin-top:20px;">
            <div style="width:300px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span style="font-weight:bold;">Total Harga</span>
                    <span style="font-weight:bold; color:#2ecc71;"><?= format_rupiah($grand_total) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Pembayaran -->
    <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
        <form id="formCheckout" method="POST" action="" style="display:flex; gap:20px; align-items:center;">
            <input type="hidden" name="action" value="checkout">
            <!-- Pindahkan data pelanggan ke form ini agar ikut tersubmit -->
            <input type="hidden" name="telepon" id="telepon_checkout">
            <input type="hidden" name="nama_pelanggan" id="nama_pelanggan_checkout">
            
            <div style="display:flex; flex-direction:column;">
                <label style="font-size:12px; margin-bottom:5px;">Cash</label>
                <div style="display:flex;">
                    <span style="padding:10px; background:#ecf0f1; border:1px solid #bdc3c7; border-right:none; border-radius:4px 0 0 4px;">Rp</span>
                    <input type="number" name="cash" id="cash" class="form-control" style="border-radius:0 4px 4px 0;" required oninput="calcKembalian()">
                </div>
            </div>
            
            <div style="display:flex; flex-direction:column;">
                <label style="font-size:12px; margin-bottom:5px;">Jumlah Kembalian</label>
                <span id="kembalian_view" style="font-weight:bold; font-size:16px; color:#e74c3c;">Rp. 0</span>
            </div>
        </form>
        
        <div style="display:flex; gap:10px;">
            <button type="button" class="btn-action" style="background:#2ecc71; padding:10px 30px; font-size:16px;" onclick="submitCheckout()">Simpan & Print</button>
        </div>
    </div>
</div>

<script>
const grandTotal = <?= $grand_total ?>;

// Fungsi Fetch API untuk Barang
async function fetchBarang() {
    const idBarang = document.getElementById('id_barang').value;
    if (!idBarang) {
        document.getElementById('harga_satuan').value = 0;
        document.getElementById('harga_satuan_view').value = '';
        calcTotalHarga();
        return;
    }
    
    try {
        const response = await fetch('/lksmart/api/get_barang.php?id_barang=' + idBarang);
        const data = await response.json();
        
        if (!data.error) {
            document.getElementById('harga_satuan').value = data.harga_satuan;
            document.getElementById('harga_satuan_view').value = 'Rp. ' + parseInt(data.harga_satuan).toLocaleString('id-ID');
            calcTotalHarga();
        }
    } catch (e) {
        console.error(e);
    }
}

function calcTotalHarga() {
    const harga = parseInt(document.getElementById('harga_satuan').value) || 0;
    const qty = parseInt(document.getElementById('qty').value) || 0;
    const total = harga * qty;
    document.getElementById('total_harga_view').value = 'Rp. ' + total.toLocaleString('id-ID');
}

// Fungsi Fetch API untuk Pelanggan (OnChange)
let timeout = null;
async function fetchPelanggan() {
    clearTimeout(timeout);
    // Debounce untuk mengurangi request
    timeout = setTimeout(async function() {
        const telp = document.getElementById('telepon_input').value;
        if (!telp || telp.length < 4) return;
        
        try {
            const response = await fetch('/lksmart/api/get_pelanggan.php?telepon=' + telp);
            const data = await response.json();
            
            if (!data.error) {
                document.getElementById('nama_pelanggan_input').value = data.nama;
            }
        } catch (e) {
            console.error(e);
        }
    }, 500);
}

function calcKembalian() {
    const cash = parseInt(document.getElementById('cash').value) || 0;
    const kembalian = cash - grandTotal;
    
    if (kembalian >= 0) {
        document.getElementById('kembalian_view').innerText = 'Rp. ' + kembalian.toLocaleString('id-ID');
        document.getElementById('kembalian_view').style.color = '#2ecc71'; // Hijau
    } else {
        document.getElementById('kembalian_view').innerText = '- Rp. ' + Math.abs(kembalian).toLocaleString('id-ID');
        document.getElementById('kembalian_view').style.color = '#e74c3c'; // Merah
    }
}

function submitCart(actionStr) {
    document.getElementById('action_cart').value = actionStr;
    if (actionStr === 'add_cart') {
        if (!document.getElementById('id_barang').value) {
            alert('Pilih menu terlebih dahulu!');
            return;
        }
    }
    document.getElementById('formCart').submit();
}

function submitCheckout() {
    if (grandTotal <= 0) {
        alert('Keranjang kosong!');
        return;
    }
    const cash = parseInt(document.getElementById('cash').value) || 0;
    if (cash < grandTotal) {
        alert('Uang pembayaran kurang!');
        return;
    }
    const telp = document.getElementById('telepon_input').value;
    const nama = document.getElementById('nama_pelanggan_input').value;
    
    if (!telp || !nama) {
        alert('Data pelanggan wajib diisi!');
        return;
    }
    
    // Pindahkan data ke form checkout
    document.getElementById('telepon_checkout').value = telp;
    document.getElementById('nama_pelanggan_checkout').value = nama;
    
    if(confirm('Proses pembayaran dan simpan transaksi?')) {
        document.getElementById('formCheckout').submit();
    }
}
</script>

</body>
</html>
