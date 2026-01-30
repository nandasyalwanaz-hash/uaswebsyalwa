<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

$filter_tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : date('Y-m-01');
$filter_tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : date('Y-m-d');

$query = "SELECT k.kunjungan_id, k.tanggal, p.nama, p.no_rm, p.nik, pol.nama_poli, 
          t.nama_tenaga, t.profesi, a.nama_asuransi
          FROM trs_kunjungan k
          JOIN pasien p ON k.pasien_id = p.id
          JOIN poli pol ON k.poli_id = pol.poli_id
          JOIN tenaga_medis t ON k.tenaga_id = t.tenaga_id
          JOIN asuransi a ON k.asuransi_id = a.asuransi_id
          WHERE k.tanggal >= ? AND k.tanggal <= ?
          ORDER BY k.tanggal DESC, k.created_at DESC";

$data = executeQuery($query, "ss", [$filter_tanggal_dari, $filter_tanggal_sampai]);
?>
<!DOCTYPE html>
<html><head><title>Laporan Kunjungan</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>@media print{.sidebar,.btn,.search-box,.content-header .breadcrumb{display:none!important}.main-content{margin-left:0}}</style>
</head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content">
<div class="content-header"><h1>Laporan Kunjungan</h1>
<div class="breadcrumb"><a href="index.php">Home</a> / <span>Laporan</span> / <span>Kunjungan</span></div></div>
<div class="card"><div class="card-header"><h3 class="card-title">Filter Laporan</h3></div>
<div class="card-body">
<form method="GET" class="search-box">
<input type="hidden" name="page" value="laporan_kunjungan">
<div class="form-group" style="margin-right:1rem"><label>Tanggal Dari</label>
<input type="date" name="tanggal_dari" class="form-control" value="<?=$filter_tanggal_dari?>"></div>
<div class="form-group" style="margin-right:1rem"><label>Tanggal Sampai</label>
<input type="date" name="tanggal_sampai" class="form-control" value="<?=$filter_tanggal_sampai?>"></div>
<div class="form-group" style="align-self:flex-end">
<button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
<button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
</div></form></div></div>
<div class="card"><div class="card-header">
<h3 class="card-title">Data Kunjungan Periode <?=date('d/m/Y',strtotime($filter_tanggal_dari))?> - <?=date('d/m/Y',strtotime($filter_tanggal_sampai))?></h3>
</div><div class="card-body"><div class="table-responsive">
<table class="table" id="laporanTable">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>NIK</th><th>Nama Pasien</th><th>Poli</th><th>Tenaga Medis</th><th>Asuransi</th></tr></thead>
<tbody><?php $no=1; $total=0; while($row=$data->fetch_assoc()): $total++;?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nik'])?></td>
<td><?=htmlspecialchars($row['nama'])?></td><td><?=htmlspecialchars($row['nama_poli'])?></td>
<td><?=htmlspecialchars($row['nama_tenaga'])?> (<?=htmlspecialchars($row['profesi'])?>)</td>
<td><span class="badge badge-info"><?=htmlspecialchars($row['nama_asuransi'])?></span></td></tr>
<?php endwhile;?>
<tr style="font-weight:bold;background:#f7fafc"><td colspan="7">Total Kunjungan</td><td><?=$total?> kunjungan</td></tr>
</tbody></table></div></div></div></div></div>
<script src="assets/js/script.js"></script></body></html>
