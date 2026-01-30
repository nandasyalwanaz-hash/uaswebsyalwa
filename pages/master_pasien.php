<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

// Handle Create
if (isset($_POST['create'])) {
    $nama = sanitize($_POST['nama']);
    $nik = sanitize($_POST['nik']);
    $no_rm = sanitize($_POST['no_rm']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $tanggal_lahir = sanitize($_POST['tanggal_lahir']);

    // Generate ID manual
    $result = executeQuery("SELECT id FROM pasien ORDER BY id DESC LIMIT 1");
    $row = $result->fetch_assoc();
    $new_id = $row ? ((int)$row['id'] + 1) : 1;

    $query = "INSERT INTO pasien 
        (id, nama, nik, no_rm, jenis_kelamin, tanggal_lahir, created_at, updated_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";

    if (insertData($query, "isssss", [
        $new_id, 
        $nama, 
        $nik, 
        $no_rm, 
        $jenis_kelamin, 
        $tanggal_lahir
    ])) {
        $_SESSION['success'] = 'Data pasien berhasil ditambahkan!';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan data pasien!';
    }

    header('Location: ?page=master_pasien');
    exit;
}



// Handle Update
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $nama = sanitize($_POST['nama']);
    $nik = sanitize($_POST['nik']);
    $no_rm = sanitize($_POST['no_rm']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $tanggal_lahir = sanitize($_POST['tanggal_lahir']);
    
    $query = "UPDATE pasien SET nama=?, nik=?, no_rm=?, jenis_kelamin=?, tanggal_lahir=? WHERE id=?";
    if (updateData($query, "sssssi", [$nama, $nik, $no_rm, $jenis_kelamin, $tanggal_lahir, $id])) {
        $_SESSION['success'] = 'Data pasien berhasil diupdate!';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate data pasien!';
    }
    header('Location: ?page=master_pasien');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $query = "DELETE FROM pasien WHERE id=?";
    if (deleteData($query, "i", [$id])) {
        $_SESSION['success'] = 'Data pasien berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus data pasien! Data mungkin sedang digunakan.';
    }
    header('Location: ?page=master_pasien');
    exit;
}

// Get all patients
$patients = executeQuery("SELECT * FROM pasien ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Sistem Informasi Puskesmas</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'pages/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1>Data Pasien</h1>
                <div class="breadcrumb">
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <span>/</span>
                    <span>Master Data</span>
                    <span>/</span>
                    <span>Data Pasien</span>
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
                    <h3 class="card-title">Daftar Pasien</h3>
                    <button class="btn btn-primary" onclick="showModal('addModal')">
                        <i class="fas fa-plus"></i> Tambah Pasien
                    </button>
                </div>
                <div class="card-body">
                    <div class="search-box">
                        <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari pasien..." onkeyup="searchTable('searchInput', 'patientTable')">
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table" id="patientTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. RM</th>
                                    <th>NIK</th>
                                    <th>Nama</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Umur</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while ($row = $patients->fetch_assoc()): 
                                    $birthDate = new DateTime($row['tanggal_lahir']);
                                    $today = new DateTime('today');
                                    $age = $birthDate->diff($today)->y;
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($row['no_rm']) ?></td>
                                        <td><?= htmlspecialchars($row['nik']) ?></td>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?></td>
                                        <td><?= $age ?> tahun</td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-warning btn-sm" onclick='editPatient(<?= json_encode($row) ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?page=master_pasien&delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                <h3 class="modal-title">Tambah Pasien</h3>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST" action="?page=master_pasien">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Rekam Medis</label>
                        <input type="text" name="no_rm" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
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
                <h3 class="modal-title">Edit Pasien</h3>
                <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form method="POST" action="?page=master_pasien">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik" id="edit_nik" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Rekam Medis</label>
                        <input type="text" name="no_rm" id="edit_no_rm" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="edit_jenis_kelamin" class="form-control" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control" required>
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
        function editPatient(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('edit_nik').value = data.nik;
            document.getElementById('edit_no_rm').value = data.no_rm;
            document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin;
            document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir;
            showModal('editModal');
        }
    </script>
</body>
</html>
