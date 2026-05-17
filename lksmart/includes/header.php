<?php
// Pastikan variabel title tersedia
$page_title = isset($page_title) ? $page_title : "LKS Mart";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="/lksmart/assets/css/style.css">
    <!-- Chart.js untuk Laporan (Diperlukan oleh Halaman Admin) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
