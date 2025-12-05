<?= $this->extend('layouts/mahasiswa_layout') ?>

<?= $this->section('title') ?>
    Mahasiswa Dashboard
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('/mahasiswa/dashboard') ?>" class="active">
                <i class="fas fa-home"></i> <span>Dashboard</span>
            </a>
        </li>
        <li style="margin-top: 10px; padding-left: 15px; font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Akademik</li>
        <li>
            <a href="<?= base_url('/mahasiswa/krs') ?>">
                <i class="fas fa-edit"></i> <span>Ambil KRS</span>
            </a>
        </li>
        <li>
            <a href="<?= base_url('/mahasiswa/khs') ?>">
                <i class="fas fa-file-invoice"></i> <span>Lihat KHS & IPK</span>
            </a>
        </li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Dashboard Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div class="content-box" style="border-left: 5px solid #0984e3;">
        <h3 style="margin-top:0; color: #1e293b;">Selamat Datang, <?= esc($mahasiswa['nama'] ?? 'Mahasiswa') ?>!</h3>
        <p style="color: #64748b;">Anda login sebagai mahasiswa dengan NIM: <strong><?= esc($mahasiswa['nim'] ?? '-') ?></strong></p>
    </div>

    <div class="content-box">
        <h3 style="margin-top:0; color: #1e293b;"><i class="fas fa-chart-pie" style="color: #00b894; margin-right: 8px;"></i> Ringkasan Akademik</h3>
        <p style="color: #64748b; margin-bottom: 20px;">Anda telah mengambil <strong style="color: #00b894; font-size: 1.2rem;"><?= esc($total_sks_diambil) ?></strong> SKS pada semester ini.</p>
        
        <a href="<?= base_url('/mahasiswa/krs') ?>" class="btn btn-success">
            <i class="fas fa-plus-circle"></i> Mulai Ambil KRS
        </a>
    </div>
<?= $this->endSection() ?>