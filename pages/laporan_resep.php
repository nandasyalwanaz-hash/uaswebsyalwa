<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

$filter_tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : date('Y-m-01');
$filter_tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : date('Y-m-d');

$query = "SELECT k.tanggal, p.nama as nama_pasien, p.no_rm, o.nama_obat, o.bentuk_obat, 
          r.jumlah, r.aturan_pakai
          FROM trs_resep_obat r
          JOIN trs_kunjungan k ON r.kunjungan_id = k.kunjungan_id
          JOIN pasien p ON k.pasien_id = p.id
          JOIN obat o ON r.obat_id = o.obat_id
          WHERE k.tanggal BETWEEN ? AND ?
          ORDER BY k.tanggal DESC, o.nama_obat";

$data = executeQuery($query, "ss", [$filter_tanggal_dari, $filter_tanggal_sampai]);
?>
<!DOCTYPE html>
<html><head><title>Laporan Resep Obat</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>@media print{.sidebar,.btn,.search-box,.content-header .breadcrumb{display:none!important}.main-content{margin-left:0}}</style>
</head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content">
<div class="content-header"><h1>Laporan Resep Obat</h1>
<div class="breadcrumb"><a href="index.php">Home</a> / <span>Laporan</span> / <span>Resep Obat</span></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">Filter Laporan</h3></div>
<div class="card-body">
<form method="GET" class="search-box">
<input type="hidden" name="page" value="laporan_resep">
<div class="form-group" style="margin-right:1rem"><label>Tanggal Dari</label>
<input type="date" name="tanggal_dari" class="form-control" value="<?=$filter_tanggal_dari?>"></div>
<div class="form-group" style="margin-right:1rem"><label>Tanggal Sampai</label>
<input type="date" name="tanggal_sampai" class="form-control" value="<?=$filter_tanggal_sampai?>"></div>
<div class="form-group" style="align-self:flex-end">
<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
<button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
</div></form></div></div>
<div class="card"><div class="card-header">
<h3 class="card-title">Data Resep Obat Periode <?=date('d/m/Y',strtotime($filter_tanggal_dari))?> - <?=date('d/m/Y',strtotime($filter_tanggal_sampai))?></h3>
</div><div class="card-body"><div class="table-responsive">
<table class="table" id="laporanTable">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>Nama Pasien</th><th>Nama Obat</th><th>Bentuk</th><th>Jumlah</th><th>Aturan Pakai</th></tr></thead>
<tbody><?php $no=1; $total_item=0; $total_jumlah=0; while($row=$data->fetch_assoc()): $total_item++; $total_jumlah+=$row['jumlah'];?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nama_pasien'])?></td>
<td><?=htmlspecialchars($row['nama_obat'])?></td><td><?=htmlspecialchars($row['bentuk_obat'])?></td>
<td><?=$row['jumlah']?></td><td><?=htmlspecialchars($row['aturan_pakai'])?></td></tr>
<?php endwhile;?>
<tr style="font-weight:bold;background:#f7fafc"><td colspan="6">Total</td><td><?=$total_jumlah?></td><td><?=$total_item?> item</td></tr>
</tbody></table></div></div></div></div></div>
<script src="assets/js/script.js"></script></body></html>
