<?= $this->extend('layouts/dosen_layout') ?>

<?php 
$this->setVar('active_link', 'dashboard'); 
?>

<?= $this->section('title') ?>
    Dosen Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Dashboard Dosen
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div class="info-box welcome-box">
        <h3>Selamat Datang, <?= esc($dosen['nama'] ?? 'Dosen') ?>!</h3>
        <p>Anda login sebagai dosen pengampu di EDUSYS FTTK.</p>
    </div>

    <div class="info-box">
        <h3 style="color: var(--primary-blue);">Ringkasan</h3>
        <p>Anda memiliki <strong style="color: var(--active-mint); font-size: 1.2rem;"><?= esc($jumlah_jadwal) ?></strong> jadwal mengajar yang ditugaskan pada semester ini.</p>
        <p style="color: #636e72;">Silakan pilih menu <strong>"Jadwal Mengajar & Isi Nilai"</strong> di sidebar untuk melihat detail dan melakukan input nilai mahasiswa.</p>
        <br>
        <a href="<?= base_url('/dosen/jadwal') ?>" class="btn btn-info">Lihat Jadwal Saya</a>
    </div>

<?= $this->endSection() ?>