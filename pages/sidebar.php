<aside class="sidebar">
    <div class="sidebar-header">
        <h2>🏥 Puskesmas</h2>
        <p>Management System</p>
    </div>
    
    <nav class="sidebar-menu">
        <div class="menu-section">
            <div class="menu-section-title">Main</div>
            <a href="index.php" class="menu-item">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </div>
        
        <div class="menu-section">
            <div class="menu-section-title">Master Data</div>
            <a href="?page=master_pasien" class="menu-item">
                <i class="fas fa-user-injured"></i> Data Pasien
            </a>
            <a href="?page=master_tenaga_medis" class="menu-item">
                <i class="fas fa-user-md"></i> Tenaga Medis
            </a>
            <a href="?page=master_poli" class="menu-item">
                <i class="fas fa-clinic-medical"></i> Poli
            </a>
            <a href="?page=master_obat" class="menu-item">
                <i class="fas fa-pills"></i> Obat
            </a>
            <a href="?page=master_tindakan" class="menu-item">
                <i class="fas fa-procedures"></i> Tindakan
            </a>
            <a href="?page=master_icdx" class="menu-item">
                <i class="fas fa-file-medical"></i> ICD-X
            </a>
            <a href="?page=master_asuransi" class="menu-item">
                <i class="fas fa-shield-alt"></i> Asuransi
            </a>
        </div>
        
        <div class="menu-section">
            <div class="menu-section-title">Transaksi</div>
            <a href="?page=transaksi_kunjungan" class="menu-item">
                <i class="fas fa-calendar-check"></i> Kunjungan
            </a>
            <a href="?page=transaksi_pendaftaran" class="menu-item">
                <i class="fas fa-clipboard-list"></i> Pendaftaran
            </a>
            <a href="?page=transaksi_pemeriksaan" class="menu-item">
                <i class="fas fa-stethoscope"></i> Pemeriksaan
            </a>
            <a href="?page=transaksi_diagnosa" class="menu-item">
                <i class="fas fa-diagnoses"></i> Diagnosa
            </a>
            <a href="?page=transaksi_resep_obat" class="menu-item">
                <i class="fas fa-prescription"></i> Resep Obat
            </a>
        </div>
        
        <div class="menu-section">
            <div class="menu-section-title">Laporan</div>
            <a href="?page=laporan_kunjungan" class="menu-item">
                <i class="fas fa-chart-line"></i> Lap. Kunjungan
            </a>
            <a href="?page=laporan_resep" class="menu-item">
                <i class="fas fa-chart-bar"></i> Lap. Resep Obat
            </a>
        </div>
        
        <div class="menu-section">
            <div class="menu-section-title">System</div>
            <a href="?page=profile" class="menu-item">
                <i class="fas fa-user-circle"></i> Profile
            </a>
            <a href="pages/logout.php" class="menu-item" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>
</aside>
