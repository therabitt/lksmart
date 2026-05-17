<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

check_role(['Kasir']);

$no_transaksi = $_GET['no'] ?? '';
$cash = (int)($_GET['cash'] ?? 0);

if (empty($no_transaksi)) {
    die("Nomor Transaksi tidak valid.");
}

// Ambil detail transaksi
$sql = "SELECT t.*, b.nama_barang, b.harga_satuan, b.satuan, p.nama as nama_pelanggan, p.telepon 
        FROM tbl_transaksi t
        JOIN tbl_barang b ON t.id_barang = b.id_barang
        JOIN tbl_pelanggan p ON t.id_pelanggan = p.id_pelanggan
        WHERE t.no_transaksi = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$no_transaksi]);
$items = $stmt->fetchAll();

if (count($items) === 0) {
    die("Transaksi tidak ditemukan.");
}

$tgl = date('d/m/Y H:i:s', strtotime($items[0]['tgl_transaksi']));
$kasir = $items[0]['nama_kasir'];
$pelanggan = $items[0]['nama_pelanggan'];
$telepon = $items[0]['telepon'];

function format_rupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

$grand_total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($no_transaksi) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 14px; background: #eee; }
        .invoice-box {
            max-width: 400px; margin: 20px auto; padding: 20px; background: white; border: 1px solid #ccc;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .header { margin-bottom: 20px; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .info { margin-bottom: 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 12px; }
        th, td { padding: 5px 0; }
        .item-row { border-bottom: 1px dashed #ccc; }
        .total-box { border-top: 1px dashed #000; padding-top: 10px; margin-top: 10px; }
        
        @media print {
            body { background: white; }
            .invoice-box { border: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="invoice-box">
    <div class="header text-center">
        <h2>LKS MART</h2>
        <p>Jl. Bojong Tengah No. 2 D<br>Kota Tasikmalaya</p>
    </div>
    
    <div class="info">
        <table style="margin-bottom:0;">
            <tr><td>No Nota</td><td>: <?= htmlspecialchars($no_transaksi) ?></td></tr>
            <tr><td>Tanggal</td><td>: <?= $tgl ?></td></tr>
            <tr><td>Kasir</td><td>: <?= htmlspecialchars($kasir) ?></td></tr>
            <tr><td>Pelanggan</td><td>: <?= htmlspecialchars($pelanggan) ?> (<?= htmlspecialchars($telepon) ?>)</td></tr>
        </table>
    </div>
    
    <table>
        <thead>
            <tr style="border-bottom: 1px dashed #000;">
                <th style="text-align:left;">Item</th>
                <th style="text-align:right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $i): 
                $qty = $i['total_bayar'] / $i['harga_satuan'];
                $grand_total += $i['total_bayar'];
            ?>
            <tr class="item-row">
                <td>
                    <?= htmlspecialchars($i['nama_barang']) ?><br>
                    <small><?= $qty ?> <?= htmlspecialchars($i['satuan']) ?> x <?= format_rupiah($i['harga_satuan']) ?></small>
                </td>
                <td class="text-right" style="vertical-align:bottom;"><?= format_rupiah($i['total_bayar']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="total-box">
        <table>
            <tr><td style="font-weight:bold;">Total Belanja</td><td class="text-right font-weight-bold"><?= format_rupiah($grand_total) ?></td></tr>
            <tr><td>Cash</td><td class="text-right"><?= format_rupiah($cash) ?></td></tr>
            <tr><td>Kembali</td><td class="text-right"><?= format_rupiah($cash - $grand_total) ?></td></tr>
        </table>
    </div>
    
    <div class="header text-center" style="margin-top:20px;">
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p><small>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</small></p>
    </div>
    
    <div class="text-center" style="margin-top:10px;">
        <button onclick="window.history.back()" style="padding:5px 10px;">Kembali</button>
    </div>
</div>

</body>
</html>
