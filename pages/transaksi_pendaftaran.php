<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    $kunjungan_id = (int)$_POST['kunjungan_id'];
    $lama_antrian = sanitize($_POST['lama_antrian']);
    $lama_pemeriksaan = sanitize($_POST['lama_pemeriksaan']);
    $cara_daftar = sanitize($_POST['cara_daftar']);
    
    $query = "INSERT INTO trs_pendaftaran (kunjungan_id, lama_antrian, lama_pemeriksaan, cara_daftar) VALUES (?, ?, ?, ?)";
    if (insertData($query, "isss", [$kunjungan_id, $lama_antrian, $lama_pemeriksaan, $cara_daftar])) {
        $_SESSION['success'] = 'Data pendaftaran berhasil ditambahkan!';
    }
    header('Location: ?page=transaksi_pendaftaran');
    exit;
}

$pendaftaran = executeQuery("SELECT pd.*, k.tanggal, p.nama as nama_pasien, p.no_rm
                             FROM trs_pendaftaran pd
                             JOIN trs_kunjungan k ON pd.kunjungan_id = k.kunjungan_id
                             JOIN pasien p ON k.pasien_id = p.id
                             ORDER BY k.tanggal DESC");

$kunjungan = executeQuery("SELECT k.kunjungan_id, k.tanggal, p.nama, p.no_rm
                          FROM trs_kunjungan k
                          JOIN pasien p ON k.pasien_id = p.id
                          WHERE k.kunjungan_id NOT IN (SELECT kunjungan_id FROM trs_pendaftaran)
                          ORDER BY k.tanggal DESC");
?>
<!DOCTYPE html>
<html><head><title>Transaksi Pendaftaran</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content"><div class="content-header"><h1>Transaksi Pendaftaran</h1></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?>
<div class="card"><div class="card-header"><h3 class="card-title">Daftar Pendaftaran</h3>
<button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah Pendaftaran</button></div>
<div class="card-body"><div class="table-responsive"><table class="table">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>Nama Pasien</th><th>Lama Antrian</th><th>Lama Pemeriksaan</th><th>Cara Daftar</th></tr></thead>
<tbody><?php $no=1; while($row=$pendaftaran->fetch_assoc()):?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nama_pasien'])?></td>
<td><?=htmlspecialchars($row['lama_antrian'])?></td><td><?=htmlspecialchars($row['lama_pemeriksaan'])?></td>
<td><span class="badge badge-info"><?=htmlspecialchars($row['cara_daftar'])?></span></td></tr>
<?php endwhile;?></tbody></table></div></div></div></div></div>

<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah Pendaftaran</h3>
<button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST">
<div class="modal-body">
<div class="form-group"><label>Kunjungan</label><select name="kunjungan_id" class="form-control" required>
<option value="">Pilih Kunjungan</option>
<?php while($k=$kunjungan->fetch_assoc()):?>
<option value="<?=$k['kunjungan_id']?>"><?=date('d/m/Y',strtotime($k['tanggal']))?> - <?=$k['nama']?> (<?=$k['no_rm']?>)</option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Lama Antrian</label><input type="text" name="lama_antrian" class="form-control" placeholder="10 menit" required></div>
<div class="form-group"><label>Lama Pemeriksaan</label><input type="text" name="lama_pemeriksaan" class="form-control" placeholder="20 menit" required></div>
<div class="form-group"><label>Cara Daftar</label><select name="cara_daftar" class="form-control" required>
<option value="">Pilih Cara Daftar</option>
<option value="Pendaftaran">Pendaftaran</option>
<option value="Mobile JKN">Mobile JKN</option>
<option value="Rujukan Internal">Rujukan Internal</option>
</select></div>
</div><div class="modal-footer">
<button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
<button type="submit" name="create" class="btn btn-primary">Simpan</button>
</div></form></div></div>
<script src="assets/js/script.js"></script></body></html>
