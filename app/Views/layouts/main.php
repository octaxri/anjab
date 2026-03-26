<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Anjab ABK Evjab System') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --sidebar-width: 260px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color) 0%, #1a252f 100%);
            color: white;
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        
        .sidebar-brand h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }
        
        .sidebar-brand small {
            font-size: 11px;
            opacity: 0.7;
        }
        
        .sidebar-menu {
            padding: 15px 0;
        }
        
        .sidebar-menu .menu-header {
            padding: 10px 20px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.6;
            margin-top: 15px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid var(--secondary-color);
        }
        
        .sidebar-menu a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        .top-navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--secondary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .content-area {
            padding: 30px;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 20px;
            font-weight: 600;
        }
        
        .stat-card {
            text-align: center;
            padding: 25px;
        }
        
        .stat-card .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
        }
        
        .stat-card .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-card .stat-label {
            color: #6c757d;
            font-size: 14px;
        }
        
        .btn-primary {
            background: var(--secondary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background: #2980b9;
        }
        
        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
        }
        
        .badge-role {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4><i class="fas fa-building"></i> ANJAB ABK EVJAB</h4>
            <small>Sistem Informasi Manajemen</small>
        </div>
        
        <div class="sidebar-menu">
            <a href="<?= base_url('/dashboard') ?>" class="<?= active_menu('dashboard') ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            
            <div class="menu-header">Master Data</div>
            
            <?php if (session('role_level') <= 2): ?>
            <a href="<?= base_url('/perangkat-daerah') ?>" class="<?= active_menu('perangkat-daerah') ?>">
                <i class="fas fa-sitemap"></i> Perangkat Daerah
            </a>
            <?php endif; ?>
            
            <a href="<?= base_url('/unit-kerja') ?>" class="<?= active_menu('unit-kerja') ?>">
                <i class="fas fa-network-wired"></i> Unit Kerja
            </a>
            
            <a href="<?= base_url('/jabatan') ?>" class="<?= active_menu('jabatan') ?>">
                <i class="fas fa-briefcase"></i> Data Jabatan
            </a>
            
            <a href="<?= base_url('/pegawai') ?>" class="<?= active_menu('pegawai') ?>">
                <i class="fas fa-users"></i> Data Pegawai
            </a>
            
            <div class="menu-header">Analisis</div>
            
            <a href="<?= base_url('/anjab') ?>" class="<?= active_menu('anjab') ?>">
                <i class="fas fa-file-alt"></i> Analisis Jabatan (Anjab)
            </a>
            
            <a href="<?= base_url('/abk') ?>" class="<?= active_menu('abk') ?>">
                <i class="fas fa-calculator"></i> Analisis Beban Kerja (ABK)
            </a>
            
            <div class="menu-header">Evaluasi</div>
            
            <a href="<?= base_url('/evjab/struktural') ?>" class="<?= active_menu('evjab') ?>">
                <i class="fas fa-chart-line"></i> Evjab Struktural
            </a>
            
            <a href="<?= base_url('/evjab/fungsional') ?>" class="<?= active_menu('evjab') ?>">
                <i class="fas fa-chart-bar"></i> Evjab Fungsional
            </a>
            
            <div class="menu-header">Laporan</div>
            
            <a href="<?= base_url('/laporan') ?>" class="<?= active_menu('laporan') ?>">
                <i class="fas fa-print"></i> Cetak Laporan
            </a>
            
            <?php if (session('role_level') == 1): ?>
            <div class="menu-header">Administrasi</div>
            
            <a href="<?= base_url('/pengaturan') ?>" class="<?= active_menu('pengaturan') ?>">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
            
            <a href="<?= base_url('/users') ?>" class="<?= active_menu('users') ?>">
                <i class="fas fa-user-shield"></i> Manajemen User
            </a>
            <?php endif; ?>
            
            <?php if (session('role_level') == 3): ?>
            <div class="menu-header">Validasi</div>
            
            <a href="<?= base_url('/validasi') ?>" class="<?= active_menu('validasi') ?>">
                <i class="fas fa-check-circle"></i> Validasi Data
            </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <h5 style="margin: 0;"><?= esc($page_title ?? '') ?></h5>
            </div>
            
            <div class="user-info">
                <div style="text-align: right;">
                    <div style="font-weight: 600;"><?= esc(session('nama_lengkap')) ?></div>
                    <small style="color: #6c757d;"><?= esc(session('role_name')) ?></small>
                </div>
                <div class="user-avatar">
                    <?= strtoupper(substr(session('nama_lengkap'), 0, 1)) ?>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-cog"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= base_url('/profile') ?>"><i class="fas fa-user"></i> Profil</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('/auth/change-password') ?>"><i class="fas fa-key"></i> Ganti Password</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= base_url('/auth/logout') ?>" onclick="return confirm('Yakin ingin logout?')"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Content Area -->
        <div class="content-area">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?= $this->renderSection('content') ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
