<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    $kunjungan_id = (int)$_POST['kunjungan_id'];
    $tekanan_darah = sanitize($_POST['tekanan_darah']);
    $nadi = (int)$_POST['nadi'];
    $suhu = (float)$_POST['suhu'];
    $berat_badan = (float)$_POST['berat_badan'];
    $tinggi_badan = (float)$_POST['tinggi_badan'];
    $imt = (float)$_POST['imt'];
    
    $query = "INSERT INTO trs_pemeriksaan (kunjungan_id, tekanan_darah, nadi, suhu, berat_badan, tinggi_badan, imt) VALUES (?, ?, ?, ?, ?, ?, ?)";
    if (insertData($query, "isiiddd", [$kunjungan_id, $tekanan_darah, $nadi, $suhu, $berat_badan, $tinggi_badan, $imt])) {
        $_SESSION['success'] = 'Data pemeriksaan berhasil ditambahkan!';
    }
    header('Location: ?page=transaksi_pemeriksaan');
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['pem_id'];
    $kunjungan_id = (int)$_POST['kunjungan_id'];
    $tekanan_darah = sanitize($_POST['tekanan_darah']);
    $nadi = (int)$_POST['nadi'];
    $suhu = (float)$_POST['suhu'];
    $berat_badan = (float)$_POST['berat_badan'];
    $tinggi_badan = (float)$_POST['tinggi_badan'];
    $imt = (float)$_POST['imt'];
    
    $query = "UPDATE trs_pemeriksaan SET kunjungan_id=?, tekanan_darah=?, nadi=?, suhu=?, berat_badan=?, tinggi_badan=?, imt=? WHERE pem_id=?";
    updateData($query, "isiidddi", [$kunjungan_id, $tekanan_darah, $nadi, $suhu, $berat_badan, $tinggi_badan, $imt, $id]);
    $_SESSION['success'] = 'Data pemeriksaan berhasil diupdate!';
    header('Location: ?page=transaksi_pemeriksaan');
    exit;
}

if (isset($_GET['delete'])) {
    deleteData("DELETE FROM trs_pemeriksaan WHERE pem_id=?", "i", [(int)$_GET['delete']]);
    $_SESSION['success'] = 'Data pemeriksaan berhasil dihapus!';
    header('Location: ?page=transaksi_pemeriksaan');
    exit;
}

$pemeriksaan = executeQuery("SELECT p.*, k.tanggal, ps.nama as nama_pasien, ps.no_rm
                             FROM trs_pemeriksaan p
                             JOIN trs_kunjungan k ON p.kunjungan_id = k.kunjungan_id
                             JOIN pasien ps ON k.pasien_id = ps.id
                             ORDER BY k.tanggal DESC");

$kunjungan = executeQuery("SELECT k.kunjungan_id, k.tanggal, p.nama, p.no_rm
                          FROM trs_kunjungan k
                          JOIN pasien p ON k.pasien_id = p.id
                          WHERE k.kunjungan_id NOT IN (SELECT kunjungan_id FROM trs_pemeriksaan)
                          ORDER BY k.tanggal DESC");
?>
<!DOCTYPE html>
<html><head><title>Transaksi Pemeriksaan</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?>
<div class="main-content"><div class="content-header"><h1>Transaksi Pemeriksaan</h1></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?>
<div class="card"><div class="card-header"><h3 class="card-title">Daftar Pemeriksaan</h3>
<button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah Pemeriksaan</button></div>
<div class="card-body"><div class="table-responsive"><table class="table">
<thead><tr><th>No</th><th>Tanggal</th><th>No. RM</th><th>Nama Pasien</th><th>TD</th><th>Nadi</th><th>Suhu</th><th>BB</th><th>TB</th><th>IMT</th><th>Aksi</th></tr></thead>
<tbody><?php $no=1; while($row=$pemeriksaan->fetch_assoc()):?>
<tr><td><?=$no++?></td><td><?=date('d/m/Y',strtotime($row['tanggal']))?></td>
<td><?=htmlspecialchars($row['no_rm'])?></td><td><?=htmlspecialchars($row['nama_pasien'])?></td>
<td><?=htmlspecialchars($row['tekanan_darah'])?></td><td><?=$row['nadi']?></td><td><?=$row['suhu']?>°C</td>
<td><?=$row['berat_badan']?> kg</td><td><?=$row['tinggi_badan']?> cm</td><td><?=$row['imt']?></td>
<td><div class="btn-group">
<button class="btn btn-warning btn-sm" onclick='editData(<?=json_encode($row)?>)'><i class="fas fa-edit"></i></button>
<a href="?page=transaksi_pemeriksaan&delete=<?=$row['pem_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
</div></td></tr>
<?php endwhile;?></tbody></table></div></div></div></div></div>

<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah Pemeriksaan</h3>
<button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST">
<div class="modal-body">
<div class="form-group"><label>Kunjungan</label><select name="kunjungan_id" class="form-control" required>
<option value="">Pilih Kunjungan</option>
<?php while($k=$kunjungan->fetch_assoc()):?>
<option value="<?=$k['kunjungan_id']?>"><?=date('d/m/Y',strtotime($k['tanggal']))?> - <?=$k['nama']?> (<?=$k['no_rm']?>)</option>
<?php endwhile;?></select></div>
<div class="form-group"><label>Tekanan Darah</label><input type="text" name="tekanan_darah" class="form-control" placeholder="120/80" required></div>
<div class="form-group"><label>Nadi (per menit)</label><input type="number" name="nadi" class="form-control" required></div>
<div class="form-group"><label>Suhu (°C)</label><input type="number" step="0.1" name="suhu" class="form-control" required></div>
<div class="form-group"><label>Berat Badan (kg)</label><input type="number" step="0.1" name="berat_badan" id="berat_badan" class="form-control" required></div>
<div class="form-group"><label>Tinggi Badan (cm)</label><input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan" class="form-control" required></div>
<div class="form-group"><label>IMT</label><input type="number" step="0.01" name="imt" id="imt" class="form-control" readonly></div>
</div><div class="modal-footer">
<button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
<button type="submit" name="create" class="btn btn-primary">Simpan</button>
</div></form></div></div>

<script src="assets/js/script.js"></script>
<script>
function editData(data) {
    alert('Edit feature: Open modal with data');
}
</script></body></html>
