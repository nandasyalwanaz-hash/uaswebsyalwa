<?php
require_once 'config/database.php';
require_once 'pages/auth_check.php';

// Handle CRUD
if (isset($_POST['create'])) {
    $tanggal = sanitize($_POST['tanggal']);
    $pasien_id = (int)$_POST['pasien_id'];
    $poli_id = (int)$_POST['poli_id'];
    $tenaga_id = (int)$_POST['tenaga_id'];
    $asuransi_id = (int)$_POST['asuransi_id'];
    
    $query = "INSERT INTO trs_kunjungan (tanggal, pasien_id, poli_id, tenaga_id, asuransi_id) VALUES (?, ?, ?, ?, ?)";
    if (insertData($query, "siiii", [$tanggal, $pasien_id, $poli_id, $tenaga_id, $asuransi_id])) {
        $_SESSION['success'] = 'Data kunjungan berhasil ditambahkan!';
    }
    header('Location: ?page=transaksi_kunjungan');
    exit;
}

if (isset($_POST['update'])) {
    $id = (int)$_POST['kunjungan_id'];
    $tanggal = sanitize($_POST['tanggal']);
    $pasien_id = (int)$_POST['pasien_id'];
    $poli_id = (int)$_POST['poli_id'];
    $tenaga_id = (int)$_POST['tenaga_id'];
    $asuransi_id = (int)$_POST['asuransi_id'];
    
    $query = "UPDATE trs_kunjungan SET tanggal=?, pasien_id=?, poli_id=?, tenaga_id=?, asuransi_id=? WHERE kunjungan_id=?";
    updateData($query, "siiiii", [$tanggal, $pasien_id, $poli_id, $tenaga_id, $asuransi_id, $id]);
    $_SESSION['success'] = 'Data kunjungan berhasil diupdate!';
    header('Location: ?page=transaksi_kunjungan');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if (deleteData("DELETE FROM trs_kunjungan WHERE kunjungan_id=?", "i", [$id])) {
        $_SESSION['success'] = 'Data kunjungan berhasil dihapus!';
    } else {
        $_SESSION['error'] = 'Gagal menghapus! Data sedang digunakan.';
    }
    header('Location: ?page=transaksi_kunjungan');
    exit;
}

// Get data
$kunjungan = executeQuery("SELECT k.*, p.nama as nama_pasien, p.no_rm, pol.nama_poli, 
                           t.nama_tenaga, a.nama_asuransi 
                           FROM trs_kunjungan k
                           JOIN pasien p ON k.pasien_id = p.id
                           JOIN poli pol ON k.poli_id = pol.poli_id
                           JOIN tenaga_medis t ON k.tenaga_id = t.tenaga_id
                           JOIN asuransi a ON k.asuransi_id = a.asuransi_id
                           ORDER BY k.tanggal DESC, k.created_at DESC");

$pasien = executeQuery("SELECT id, nama, no_rm FROM pasien ORDER BY nama");
$poli = executeQuery("SELECT * FROM poli ORDER BY nama_poli");
$tenaga = executeQuery("SELECT * FROM tenaga_medis ORDER BY nama_tenaga");
$asuransi = executeQuery("SELECT * FROM asuransi ORDER BY nama_asuransi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Kunjungan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'pages/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1>Transaksi Kunjungan</h1>
                <div class="breadcrumb">
                    <a href="index.php">Home</a> / <span>Transaksi</span> / <span>Kunjungan</span>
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
                    <h3 class="card-title">Daftar Kunjungan</h3>
                    <button class="btn btn-primary" onclick="showModal('addModal')">
                        <i class="fas fa-plus"></i> Tambah Kunjungan
                    </button>
                </div>
                <div class="card-body">
                    <div class="search-box">
                        <input type="text" id="searchInput" class="form-control search-input" placeholder="Cari..." onkeyup="searchTable('searchInput', 'dataTable')">
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table" id="dataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Poli</th>
                                    <th>Tenaga Medis</th>
                                    <th>Asuransi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                while ($row = $kunjungan->fetch_assoc()): 
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                        <td><?= htmlspecialchars($row['no_rm']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_tenaga']) ?></td>
                                        <td><span class="badge badge-info"><?= htmlspecialchars($row['nama_asuransi']) ?></span></td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-warning btn-sm" onclick='editData(<?= json_encode($row) ?>)'>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="?page=transaksi_kunjungan&delete=<?= $row['kunjungan_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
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
                <h3 class="modal-title">Tambah Kunjungan</h3>
                <button class="modal-close" onclick="closeModal('addModal')">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pasien</label>
                        <select name="pasien_id" class="form-control" required>
                            <option value="">Pilih Pasien</option>
                            <?php 
                            $pasien->data_seek(0);
                            while ($p = $pasien->fetch_assoc()): 
                            ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nama'] ?> (<?= $p['no_rm'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Poli</label>
                        <select name="poli_id" class="form-control" required>
                            <option value="">Pilih Poli</option>
                            <?php 
                            $poli->data_seek(0);
                            while ($pol = $poli->fetch_assoc()): 
                            ?>
                                <option value="<?= $pol['poli_id'] ?>"><?= $pol['nama_poli'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tenaga Medis</label>
                        <select name="tenaga_id" class="form-control" required>
                            <option value="">Pilih Tenaga Medis</option>
                            <?php 
                            $tenaga->data_seek(0);
                            while ($t = $tenaga->fetch_assoc()): 
                            ?>
                                <option value="<?= $t['tenaga_id'] ?>"><?= $t['nama_tenaga'] ?> (<?= $t['profesi'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Asuransi</label>
                        <select name="asuransi_id" class="form-control" required>
                            <option value="">Pilih Asuransi</option>
                            <?php 
                            $asuransi->data_seek(0);
                            while ($a = $asuransi->fetch_assoc()): 
                            ?>
                                <option value="<?= $a['asuransi_id'] ?>"><?= $a['nama_asuransi'] ?></option>
                            <?php endwhile; ?>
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
                <h3 class="modal-title">Edit Kunjungan</h3>
                <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
            </div>
            <form method="POST">
                <input type="hidden" name="kunjungan_id" id="edit_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" id="edit_tanggal" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pasien</label>
                        <select name="pasien_id" id="edit_pasien_id" class="form-control" required>
                            <option value="">Pilih Pasien</option>
                            <?php 
                            $pasien->data_seek(0);
                            while ($p = $pasien->fetch_assoc()): 
                            ?>
                                <option value="<?= $p['id'] ?>"><?= $p['nama'] ?> (<?= $p['no_rm'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Poli</label>
                        <select name="poli_id" id="edit_poli_id" class="form-control" required>
                            <?php 
                            $poli->data_seek(0);
                            while ($pol = $poli->fetch_assoc()): 
                            ?>
                                <option value="<?= $pol['poli_id'] ?>"><?= $pol['nama_poli'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tenaga Medis</label>
                        <select name="tenaga_id" id="edit_tenaga_id" class="form-control" required>
                            <?php 
                            $tenaga->data_seek(0);
                            while ($t = $tenaga->fetch_assoc()): 
                            ?>
                                <option value="<?= $t['tenaga_id'] ?>"><?= $t['nama_tenaga'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Asuransi</label>
                        <select name="asuransi_id" id="edit_asuransi_id" class="form-control" required>
                            <?php 
                            $asuransi->data_seek(0);
                            while ($a = $asuransi->fetch_assoc()): 
                            ?>
                                <option value="<?= $a['asuransi_id'] ?>"><?= $a['nama_asuransi'] ?></option>
                            <?php endwhile; ?>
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
            document.getElementById('edit_id').value = data.kunjungan_id;
            document.getElementById('edit_tanggal').value = data.tanggal;
            document.getElementById('edit_pasien_id').value = data.pasien_id;
            document.getElementById('edit_poli_id').value = data.poli_id;
            document.getElementById('edit_tenaga_id').value = data.tenaga_id;
            document.getElementById('edit_asuransi_id').value = data.asuransi_id;
            showModal('editModal');
        }
    </script>
</body>
</html>
