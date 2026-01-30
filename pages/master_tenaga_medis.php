<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

if (isset($_POST['create'])) {
    $nama = sanitize($_POST['nama_tenaga']);
    $profesi = sanitize($_POST['profesi']);
    insertData("INSERT INTO tenaga_medis (nama_tenaga, profesi) VALUES (?, ?)", "ss", [$nama, $profesi]);
    $_SESSION['success'] = 'Data berhasil ditambahkan!';
    header('Location: ?page=master_tenaga_medis');
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['tenaga_id'];
    $nama = sanitize($_POST['nama_tenaga']);
    $profesi = sanitize($_POST['profesi']);
    updateData("UPDATE tenaga_medis SET nama_tenaga=?, profesi=? WHERE tenaga_id=?", "ssi", [$nama, $profesi, $id]);
    $_SESSION['success'] = 'Data berhasil diupdate!';
    header('Location: ?page=master_tenaga_medis');
    exit;
}

if (isset($_GET['delete'])) {
    deleteData("DELETE FROM tenaga_medis WHERE tenaga_id=?", "i", [(int)$_GET['delete']]);
    $_SESSION['success'] = 'Data berhasil dihapus!';
    header('Location: ?page=master_tenaga_medis');
    exit;
}

$data = executeQuery("SELECT * FROM tenaga_medis ORDER BY nama_tenaga");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Tenaga Medis</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'pages/sidebar.php'; ?>
        <div class="main-content">
            <div class="content-header">
                <h1>Data Tenaga Medis</h1>
            </div>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Tenaga Medis</h3>
                    <button class="btn btn-primary" onclick="showModal('addModal')"><i class="fas fa-plus"></i> Tambah</button>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead><tr><th>No</th><th>Nama</th><th>Profesi</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php $no=1; while($row=$data->fetch_assoc()): ?>
                            <tr>
                                <td><?=$no++?></td>
                                <td><?=htmlspecialchars($row['nama_tenaga'])?></td>
                                <td><?=htmlspecialchars($row['profesi'])?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick='editData(<?=json_encode($row)?>)'><i class="fas fa-edit"></i></button>
                                    <a href="?page=master_tenaga_medis&delete=<?=$row['tenaga_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h3>Tambah Tenaga Medis</h3><button class="modal-close" onclick="closeModal('addModal')">&times;</button></div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group"><label>Nama</label><input type="text" name="nama_tenaga" class="form-control" required></div>
                    <div class="form-group"><label>Profesi</label><input type="text" name="profesi" class="form-control" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
                    <button type="submit" name="create" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h3>Edit Tenaga Medis</h3><button class="modal-close" onclick="closeModal('editModal')">&times;</button></div>
            <form method="POST">
                <input type="hidden" name="tenaga_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group"><label>Nama</label><input type="text" name="nama_tenaga" id="edit_nama" class="form-control" required></div>
                    <div class="form-group"><label>Profesi</label><input type="text" name="profesi" id="edit_profesi" class="form-control" required></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Batal</button>
                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
    <script>
        function editData(data) {
            document.getElementById('edit_id').value = data.tenaga_id;
            document.getElementById('edit_nama').value = data.nama_tenaga;
            document.getElementById('edit_profesi').value = data.profesi;
            showModal('editModal');
        }
    </script>
</body>
</html>
