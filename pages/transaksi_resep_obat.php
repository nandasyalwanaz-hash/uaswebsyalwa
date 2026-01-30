<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    $kunjungan_id = (int)$_POST['kunjungan_id'];
    $obat_id = (int)$_POST['obat_id'];
    $jumlah = (int)$_POST['jumlah'];
    $aturan_pakai = sanitize($_POST['aturan_pakai']);
    
    $query = "INSERT INTO trs_resep_obat (kunjungan_id, obat_id, jumlah, aturan_pakai) VALUES (?, ?, ?, ?)";
    if (insertData($query, "iiis", [$kunjungan_id, $obat_id, $jumlah, $aturan_pakai])) {
        $_SESSION['success'] = 'Resep obat berhasil ditambahkan!';
    }
    header('Location: ?page=transaksi_resep_obat');
    exit;
}

$resep = executeQuery("SELECT r.*, k.tanggal, p.nama as nama_pasien, p.no_rm, o.nama_obat, o.bentuk_obat
                      FROM trs_resep_obat r
                      JOIN trs_kunjungan k ON r.kunjungan_id = k.kunjungan_id
                      JOIN pasien p ON k.pasien_id = p.id
                      JOIN obat o ON r.obat_id = o.obat_id
                      ORDER BY k.tanggal DESC");

$kunjungan = executeQuery("SELECT k.kunjungan_id, k.tanggal, p.nama, p.no_rm
                          FROM trs_kunjungan k
                          JOIN pasien p ON k.pasien_id = p.id
                          ORDER BY k.tanggal DESC LIMIT 50");

$obat = executeQuery("SELECT * FROM obat ORDER BY nama_obat");
?>
<!DOCTYPE html>
<html><head><title>Transaksi Resep Obat</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content"><div class="content-header"><h1>Transaksi Resep Obat</h1></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?>
<div class="card"><div class="card-header"><h3 class="card-title">Daftar Resep Obat</h3>
<button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah Resep</button></div>
<div class="card-body"><div class="table-responsive"><table class="table">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>Nama Pasien</th><th>Nama Obat</th><th>Bentuk</th><th>Jumlah</th><th>Aturan Pakai</th></tr></thead>
<tbody><?php $no=1; while($row=$resep->fetch_assoc()):?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nama_pasien'])?></td>
<td><?=htmlspecialchars($row['nama_obat'])?></td><td><?=htmlspecialchars($row['bentuk_obat'])?></td>
<td><?=$row['jumlah']?></td><td><?=htmlspecialchars($row['aturan_pakai'])?></td></tr>
<?php endwhile;?></tbody></table></div></div></div></div></div>

<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah Resep Obat</h3>
<button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST">
<div class="modal-body">
<div class="form-group"><label>Kunjungan</label><select name="kunjungan_id" class="form-control" required>
<option value="">Pilih Kunjungan</option>
<?php $kunjungan->data_seek(0); while($k=$kunjungan->fetch_assoc()):?>
<option value="<?=$k['kunjungan_id']?>"><?=date('d/m/Y',strtotime($k['tanggal']))?> - <?=$k['nama']?> (<?=$k['no_rm']?>)</option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Obat</label><select name="obat_id" class="form-control" required>
<option value="">Pilih Obat</option>
<?php while($o=$obat->fetch_assoc()):?>
<option value="<?=$o['obat_id']?>"><?=$o['nama_obat']?> (<?=$o['bentuk_obat']?>)</option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Jumlah</label><input type="number" name="jumlah" class="form-control" required></div>
<div class="form-group"><label>Aturan Pakai</label><select name="aturan_pakai" class="form-control" required>
<option value="">Pilih Aturan</option>
<option value="1x1">1x1 (sehari sekali)</option>
<option value="2x1">2x1 (dua kali sehari)</option>
<option value="3x1">3x1 (tiga kali sehari)</option>
</select></div>
</div><div class="modal-footer">
<button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
<button type="submit" name="create" class="btn btn-primary">Simpan</button>
</div></form></div></div>
<script src="assets/js/script.js"></script></body></html>
