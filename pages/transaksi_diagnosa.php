<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    $kunjungan_id = (int)$_POST['kunjungan_id'];
    $icd_id = (int)$_POST['icd_id'];
    $jenis_kasus = sanitize($_POST['jenis_kasus']);
    
    $query = "INSERT INTO trs_diagnosa (kunjungan_id, icd_id, jenis_kasus) VALUES (?, ?, ?)";
    if (insertData($query, "iis", [$kunjungan_id, $icd_id, $jenis_kasus])) {
        $_SESSION['success'] = 'Data diagnosa berhasil ditambahkan!';
    }
    header('Location: ?page=transaksi_diagnosa');
    exit;
}

$diagnosa = executeQuery("SELECT d.*, k.tanggal, p.nama as nama_pasien, p.no_rm, i.kode_icd, i.nama_icd
                          FROM trs_diagnosa d
                          JOIN trs_kunjungan k ON d.kunjungan_id = k.kunjungan_id
                          JOIN pasien p ON k.pasien_id = p.id
                          JOIN icdx i ON d.icd_id = i.icd_id
                          ORDER BY k.tanggal DESC");

$kunjungan = executeQuery("SELECT k.kunjungan_id, k.tanggal, p.nama, p.no_rm
                          FROM trs_kunjungan k
                          JOIN pasien p ON k.pasien_id = p.id
                          ORDER BY k.tanggal DESC LIMIT 50");

$icd = executeQuery("SELECT * FROM icdx ORDER BY kode_icd");
?>
<!DOCTYPE html>
<html><head><title>Transaksi Diagnosa</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content"><div class="content-header"><h1>Transaksi Diagnosa</h1></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?>
<div class="card"><div class="card-header"><h3 class="card-title">Daftar Diagnosa</h3>
<button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah Diagnosa</button></div>
<div class="card-body"><div class="table-responsive"><table class="table">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>Nama Pasien</th><th>Kode ICD</th><th>Diagnosa</th><th>Jenis Kasus</th></tr></thead>
<tbody><?php $no=1; while($row=$diagnosa->fetch_assoc()):?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nama_pasien'])?></td>
<td><?=htmlspecialchars($row['kode_icd'])?></td><td><?=htmlspecialchars($row['nama_icd'])?></td>
<td><span class="badge badge-<?=$row['jenis_kasus']=='Baru'?'success':'info'?>"><?=$row['jenis_kasus']?></span></td></tr>
<?php endwhile;?></tbody></table></div></div></div></div></div>

<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah Diagnosa</h3>
<button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST">
<div class="modal-body">
<div class="form-group"><label>Kunjungan</label><select name="kunjungan_id" class="form-control" required>
<option value="">Pilih Kunjungan</option>
<?php $kunjungan->data_seek(0); while($k=$kunjungan->fetch_assoc()):?>
<option value="<?=$k['kunjungan_id']?>"><?=date('d/m/Y',strtotime($k['tanggal']))?> - <?=$k['nama']?> (<?=$k['no_rm']?>)</option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Diagnosa (ICD-X)</label><select name="icd_id" class="form-control" required>
<option value="">Pilih ICD-X</option>
<?php while($i=$icd->fetch_assoc()):?>
<option value="<?=$i['icd_id']?>"><?=$i['kode_icd']?> - <?=$i['nama_icd']?></option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Jenis Kasus</label><select name="jenis_kasus" class="form-control" required>
<option value="">Pilih Jenis Kasus</option>
<option value="Baru">Baru</option>
<option value="Lama">Lama</option>
</select></div>
</div><div class="modal-footer">
<button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
<button type="submit" name="create" class="btn btn-primary">Simpan</button>
</div></form></div></div>
<script src="assets/js/script.js"></script></body></html>
