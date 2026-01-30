<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    insertData("INSERT INTO poli (nama_poli) VALUES (?)", "s", [sanitize($_POST['nama_poli'])]);
    $_SESSION['success'] = 'Data berhasil ditambahkan!';
    header('Location: ?page=master_poli'); exit;
}
if (isset($_POST['update'])) {
    updateData("UPDATE poli SET nama_poli=? WHERE poli_id=?", "si", [sanitize($_POST['nama_poli']), (int)$_POST['poli_id']]);
    $_SESSION['success'] = 'Data berhasil diupdate!';
    header('Location: ?page=master_poli'); exit;
}
if (isset($_GET['delete'])) {
    deleteData("DELETE FROM poli WHERE poli_id=?", "i", [(int)$_GET['delete']]);
    $_SESSION['success'] = 'Data berhasil dihapus!';
    header('Location: ?page=master_poli'); exit;
}
$data = executeQuery("SELECT * FROM poli ORDER BY nama_poli");
?>
<!DOCTYPE html>
<html><head><title>Data Poli</title><link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></head><body>
<div class="main-container"><?php include 'pages/sidebar.php'; ?><div class="main-content"><div class="content-header"><h1>Data Poli</h1></div><?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success']; unset($_SESSION['success']);?></div><?php endif;?><div class="card"><div class="card-header"><h3 class="card-title">Daftar Poli</h3><button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah</button></div><div class="card-body"><table class="table"><thead><tr><th>No</th><th>Nama Poli</th><th>Aksi</th></tr></thead><tbody><?php $no=1; while($row=$data->fetch_assoc()):?><tr><td><?=$no++?></td><td><?=htmlspecialchars($row['nama_poli'])?></td><td><button class="btn btn-warning btn-sm" onclick='editData(<?=json_encode($row)?>)'><i class="fas fa-edit"></i></button> <a href="?page=master_poli&delete=<?=$row['poli_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile;?></tbody></table></div></div></div></div>
<div id="addModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Tambah Poli</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div><form method="POST"><div class="modal-body"><div class="form-group"><label>Nama Poli</label><input type="text" name="nama_poli" class="form-control" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button><button type="submit" name="create" class="btn btn-primary">Simpan</button></div></form></div></div>
<div id="editModal" class="modal"><div class="modal-content"><div class="modal-header"><h3>Edit Poli</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div><form method="POST"><input type="hidden" name="poli_id" id="edit_id"><div class="modal-body"><div class="form-group"><label>Nama Poli</label><input type="text" name="nama_poli" id="edit_nama" class="form-control" required></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button><button type="submit" name="update" class="btn btn-warning">Update</button></div></form></div></div>
<script src="assets/js/script.js"></script><script>function editData(data){document.getElementById('edit_id').value=data.poli_id;document.getElementById('edit_nama').value=data.nama_poli;showModal('editModal');}</script></body></html>
