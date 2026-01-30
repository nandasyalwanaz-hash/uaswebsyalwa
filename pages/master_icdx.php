<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    insertData("INSERT INTO icdx (kode_icd, nama_icd) VALUES (?, ?)", "ss", [sanitize($_POST['kode_icd']), sanitize($_POST['nama_icd'])]);
    $_SESSION['success'] = 'Data berhasil ditambahkan!';
    header('Location: ?page=master_icdx'); exit;
}
if (isset($_POST['update'])) {
    updateData("UPDATE icdx SET kode_icd=?, nama_icd=? WHERE icd_id=?", "ssi", [sanitize($_POST['kode_icd']), sanitize($_POST['nama_icd']), (int)$_POST['icd_id']]);
    $_SESSION['success'] = 'Data berhasil diupdate!';
    header('Location: ?page=master_icdx'); exit;
}
if (isset($_GET['delete'])) {
    deleteData("DELETE FROM icdx WHERE icd_id=?", "i", [(int)$_GET['delete']]);
    $_SESSION['success'] = 'Data berhasil dihapus!';
    header('Location: ?page=master_icdx'); exit;
}
$data = executeQuery("SELECT * FROM icdx ORDER BY kode_icd");
?>
<!DOCTYPE html>
<html><head><title>Data ICD-X</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?><div class="main-content"><div class="content-header"><h1>Data ICD-X</h1></div><?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?><div class="card"><div class="card-header"><h3 class="card-title">Daftar ICD-X</h3><button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah</button></div><div class="card-body"><table class="table"><thead><tr><th>No</th><th>Kode ICD</th><th>Nama ICD</th><th>Aksi</th></tr></thead><tbody><?php $no=1; while($row=$data->fetch_assoc()):?><tr><td><?=$no++?></td><td><?=htmlspecialchars($row['kode_icd'])?></td><td><?=htmlspecialchars($row['nama_icd'])?></td><td><button class="btn btn-warning btn-sm" onclick='editData(<?=json_encode($row)?>)'><i class="fas fa-edit"></i></button> <a href="?page=master_icdx&delete=<?=$row['icd_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile;?></tbody></table></div></div></div></div>
<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah ICD-X</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST"><div class="modal-body"><div class="form-group"><label>Kode ICD</label><input type="text" name="kode_icd" class="form-control" required></div><div class="form-group"><label>Nama ICD</label><input type="text" name="nama_icd" class="form-control" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button><button type="submit" name="create" class="btn btn-primary">Simpan</button></div></form></div></div>
<div id="editModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Edit ICD-X</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div><form method="POST"><input type="hidden" name="icd_id" id="edit_id"><div class="modal-body"><div class="form-group"><label>Kode ICD</label><input type="text" name="kode_icd" id="edit_kode" class="form-control" required></div><div class="form-group"><label>Nama ICD</label><input type="text" name="nama_icd" id="edit_nama" class="form-control" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button><button type="submit" name="update" class="btn btn-warning">Update</button></div></form></div></div>
<script src="assets/js/script.js"></script><script>function editData(data){document.getElementById('edit_id').value=data.icd_id;document.getElementById('edit_kode').value=data.kode_icd;document.getElementById('edit_nama').value=data.nama_icd;showModal('editModal');}</script></body></html>
