<?php
session_start();
require_once 'config/database.php';
require_once 'pages/auth_check.php';

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$allowed_pages = [
    'dashboard', 'master_pasien', 'master_tenaga_medis', 'master_poli', 'master_obat', 
    'master_tindakan', 'master_icdx', 'master_asuransi', 'transaksi_kunjungan', 
    'transaksi_pendaftaran', 'transaksi_pemeriksaan', 'transaksi_diagnosa', 
    'transaksi_resep_obat', 'laporan_kunjungan', 'laporan_resep', 'profile'
];

if (in_array($page, $allowed_pages)) {
    if ($page == 'dashboard') {
        // Get statistics
        $total_pasien = $conn->query("SELECT COUNT(*) as total FROM pasien")->fetch_assoc()['total'];
        $total_kunjungan = $conn->query("SELECT COUNT(*) as total FROM trs_kunjungan")->fetch_assoc()['total'];
        $kunjungan_hari_ini = $conn->query("SELECT COUNT(*) as total FROM trs_kunjungan WHERE DATE(tanggal) = CURDATE()")->fetch_assoc()['total'];
        $total_obat = $conn->query("SELECT COUNT(*) as total FROM obat")->fetch_assoc()['total'];
        ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Puskesmas</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <?php include 'pages/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="content-header">
                <h1>Dashboard</h1>
                <div class="breadcrumb">
                    <a href="index.php"><i class="fas fa-home"></i> Home</a>
                    <span>/</span>
                    <span>Dashboard</span>
                </div>
            </div>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Total Pasien</div>
                        <div class="stat-card-icon" style="background: #bee3f8; color: #2c5282;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-card-value"><?= number_format($total_pasien) ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Total Kunjungan</div>
                        <div class="stat-card-icon" style="background: #c6f6d5; color: #22543d;">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="stat-card-value"><?= number_format($total_kunjungan) ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Kunjungan Hari Ini</div>
                        <div class="stat-card-icon" style="background: #feebc8; color: #7c2d12;">
                            <i class="fas fa-user-clock"></i>
                        </div>
                    </div>
                    <div class="stat-card-value"><?= number_format($kunjungan_hari_ini) ?></div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Total Obat</div>
                        <div class="stat-card-icon" style="background: #fed7d7; color: #742a2a;">
                            <i class="fas fa-pills"></i>
                        </div>
                    </div>
                    <div class="stat-card-value"><?= number_format($total_obat) ?></div>
                </div>
            </div>
            
            <!-- Recent Visits -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kunjungan Terbaru</h3>
                    <a href="?page=transaksi_kunjungan" class="btn btn-primary btn-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="recentVisitsTable">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Pasien</th>
                                    <th>No. RM</th>
                                    <th>Poli</th>
                                    <th>Tenaga Medis</th>
                                    <th>Asuransi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT k.tanggal, p.nama, p.no_rm, pol.nama_poli, t.nama_tenaga, a.nama_asuransi 
                                         FROM trs_kunjungan k
                                         JOIN pasien p ON k.pasien_id = p.id
                                         JOIN poli pol ON k.poli_id = pol.poli_id
                                         JOIN tenaga_medis t ON k.tenaga_id = t.tenaga_id
                                         JOIN asuransi a ON k.asuransi_id = a.asuransi_id
                                         ORDER BY k.tanggal DESC, k.created_at DESC
                                         LIMIT 10";
                                $result = $conn->query($query);
                                
                                if ($result && $result->num_rows > 0):
                                    while ($row = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['no_rm']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                                        <td><?= htmlspecialchars($row['nama_tenaga']) ?></td>
                                        <td><span class="badge badge-info"><?= htmlspecialchars($row['nama_asuransi']) ?></span></td>
                                    </tr>
                                <?php 
                                    endwhile;
                                else:
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data kunjungan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
        <?php
    } else {
        // Include requested page
        $file_path = "pages/{$page}.php";
        if (file_exists($file_path)) {
            include $file_path;
        } else {
            echo '<div class="main-container"><div class="main-content"><div class="alert alert-danger">Halaman tidak ditemukan!</div></div></div>';
        }
    }
} else {
    header('Location: index.php');
    exit;
}
?>
