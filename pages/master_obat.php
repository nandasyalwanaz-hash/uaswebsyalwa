<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

// Handle CRUD operations
if (isset($_POST['create'])) {
    $nama_obat = sanitize($_POST['nama_obat']);
    $bentuk_obat = sanitize($_POST['bentuk_obat']);
    $query = "INSERT INTO obat (nama_obat, bentuk_obat) VALUES (?, ?)";
    insertData($query, "ss", [$nama_obat, $bentuk_obat]);
    $_SESSION['success'] = 'Data obat berhasil ditambahkan!';
    header('Location: ?page=master_obat');
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['obat_id'];
    $nama_obat = sanitize($_POST['nama_obat']);
    $bentuk_obat = sanitize($_POST['bentuk_obat']);
    $query = "UPDATE obat SET nama_obat=?, bentuk_obat=? WHERE obat_id=?";
    updateData($query, "ssi", [$nama_obat, $bentuk_obat, $id]);
    $_SESSION['success'] = 'Data obat berhasil diupdate!';
    header('Location: ?page=master_obat');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $query = "DELETE FROM obat WHERE obat_id=?";
    if (deleteData($query, "i", [$id])) {
        $_SESSION['success'] = 'Data obat berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus! Data sedang digunakan.';
    }
    header('Location: ?page=master_obat');
    exit;
}

$obat = executeQuery("SELECT * FROM obat ORDER BY nama_obat");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Obat</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'pages/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1>Data Obat</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> / <span>Master Data</span> / <span>Data Obat</span>
                </div>
            </div>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Obat</h3>
                    <button class="btn btn-primary" onclick="showModal('addModal')">
                        <i class="fas fa-plus"></i> Tambah Obat
                    </button>
                </div>
                <div class="card-body">
                    <div class="search-box">
                        <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari obat..." onkeyup="searchTable('searchInput', 'dataTable')">
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Obat</th>
                                    <th>Bentuk Obat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while ($row = $obat->fetch_assoc()): 
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['nama_obat']) ?></td>
                                        <td><?= htmlspecialchars($row['bentuk_obat']) ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-warning btn-sm" onclick='editData(<?= json_encode($row) ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?page=master_obat&delete=<?= $row['obat_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Obat</h3>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Obat</label>
                        <input type="text" name="nama_obat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bentuk Obat</label>
                        <select name="bentuk_obat" class="form-control" required>
                            <option value="">Pilih Bentuk</option>
                            <option value="Tablet">Tablet</option>
                            <option value="Kapsul">Kapsul</option>
                            <option value="Sirup">Sirup</option>
                            <option value="Salep">Salep</option>
                            <option value="Injeksi">Injeksi</option>
                            <option value="Supositoria">Supositoria</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Batal</button>
                    <button type="submit" name="create" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Obat</h3>
                <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="obat_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Obat</label>
                        <input type="text" name="nama_obat" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bentuk Obat</label>
                        <select name="bentuk_obat" id="edit_bentuk" class="form-control" required>
                            <option value="Tablet">Tablet</option>
                            <option value="Kapsul">Kapsul</option>
                            <option value="Sirup">Sirup</option>
                            <option value="Salep">Salep</option>
                            <option value="Injeksi">Injeksi</option>
                            <option value="Supositoria">Supositoria</option>
                        </select>
                    </div>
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
            document.getElementById('edit_id').value = data.obat_id;
            document.getElementById('edit_nama').value = data.nama_obat;
            document.getElementById('edit_bentuk').value = data.bentuk_obat;
            showModal('editModal');
        }
    </script>
</body>
</html>
