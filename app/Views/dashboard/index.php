<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(52, 152, 219, 0.1); color: #3498db;">
                <i class="fas fa-briefcase"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_jabatan']) ?></div>
            <div class="stat-label">Total Jabatan</div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_anjab']) ?></div>
            <div class="stat-label">Anjab</div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(155, 89, 182, 0.1); color: #9b59b6;">
                <i class="fas fa-calculator"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_abk']) ?></div>
            <div class="stat-label">ABK</div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(241, 196, 15, 0.1); color: #f1c40f;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_evjab_struktural']) ?></div>
            <div class="stat-label">Evjab Struktural</div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(230, 126, 34, 0.1); color: #e67e22;">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_evjab_fungsional']) ?></div>
            <div class="stat-label">Evjab Fungsional</div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card stat-card">
            <div class="stat-icon" style="background: rgba(52, 73, 94, 0.1); color: #2c3e50;">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number"><?= number_format($statistics['total_pegawai']) ?></div>
            <div class="stat-label">Pegawai</div>
        </div>
    </div>
</div>

<!-- Quick Actions & Pending Validations -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt"></i> Akses Cepat
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (session('role_level') <= 2): ?>
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/jabatan/create') ?>" class="btn btn-outline-primary w-100" style="padding: 20px;">
                            <i class="fas fa-plus-circle" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Tambah Jabatan
                        </a>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/anjab/create') ?>" class="btn btn-outline-success w-100" style="padding: 20px;">
                            <i class="fas fa-file-medical" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Input Anjab
                        </a>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/abk/create') ?>" class="btn btn-outline-info w-100" style="padding: 20px;">
                            <i class="fas fa-calculator" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Input ABK
                        </a>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/evjab/struktural/create') ?>" class="btn btn-outline-warning w-100" style="padding: 20px;">
                            <i class="fas fa-chart-line" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Evjab Struktural
                        </a>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/evjab/fungsional/create') ?>" class="btn btn-outline-danger w-100" style="padding: 20px;">
                            <i class="fas fa-chart-bar" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Evjab Fungsional
                        </a>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/pegawai/create') ?>" class="btn btn-outline-secondary w-100" style="padding: 20px;">
                            <i class="fas fa-user-plus" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Tambah Pegawai
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (session('role_level') == 3): ?>
                    <div class="col-md-6 mb-3">
                        <a href="<?= base_url('/validasi/anjab') ?>" class="btn btn-outline-primary w-100" style="padding: 20px;">
                            <i class="fas fa-check-double" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Validasi Anjab
                        </a>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <a href="<?= base_url('/validasi/abk') ?>" class="btn btn-outline-success w-100" style="padding: 20px;">
                            <i class="fas fa-check-double" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Validasi ABK
                        </a>
                    </div>
                    <?php endif; ?>
                    
                    <div class="col-md-4 mb-3">
                        <a href="<?= base_url('/laporan') ?>" class="btn btn-outline-dark w-100" style="padding: 20px;">
                            <i class="fas fa-print" style="font-size: 24px; margin-bottom: 10px;"></i><br>
                            Cetak Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <?php if (session('role_level') == 3 && $statistics['pending_validations'] > 0): ?>
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-clock"></i> Menunggu Validasi
            </div>
            <div class="card-body text-center">
                <h2 style="font-size: 48px; font-weight: bold; color: #f39c12;">
                    <?= $statistics['pending_validations'] ?>
                </h2>
                <p class="text-muted">Data menunggu validasi Anda</p>
                <a href="<?= base_url('/validasi') ?>" class="btn btn-warning">
                    <i class="fas fa-eye"></i> Lihat Data
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Informasi Sistem
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td><strong>Perangkat Daerah:</strong></td>
                        <td><?= session('nama_perangkat_daerah') ?? '-' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Jabatan:</strong></td>
                        <td><?= session('jabatan_struktural') ?? '-' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Role:</strong></td>
                        <td><span class="badge bg-primary"><?= session('role_name') ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>Last Login:</strong></td>
                        <td><?= date('d/m/Y H:i') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <i class="fas fa-book"></i> Dasar Hukum
            </div>
            <div class="card-body" style="font-size: 12px;">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><i class="fas fa-bookmark text-primary"></i> PermenPANRB No. 1 Tahun 2020 (Anjab & ABK)</li>
                    <li class="mb-2"><i class="fas fa-bookmark text-primary"></i> PermenPANRB No. 34 Tahun 2011 (Evjab)</li>
                    <li class="mb-2"><i class="fas fa-bookmark text-primary"></i> PermenPANRB No. 39 Tahun 2013 (Evjab)</li>
                    <li class="mb-2"><i class="fas fa-bookmark text-primary"></i> PermenPANRB No. 1 Tahun 2023 (Jabatan Fungsional)</li>
                    <li><i class="fas fa-bookmark text-primary"></i> KepmenPANRB No. 11 Tahun 2024 (Jabatan Pelaksana)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
