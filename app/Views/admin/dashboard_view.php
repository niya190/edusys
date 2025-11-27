<!-- 1. Gunakan layout master -->
<?= $this->extend('layouts/admin_layout') ?>

<?php
    // 2. Beri tahu layout, link 'dashboard' yang aktif
    $this->setVar('active_link', 'dashboard');
?>

<!-- 3. Set judul tab browser -->
<?= $this->section('title') ?>
    Admin Dashboard
<?= $this->endSection() ?>

<!-- 4. Set judul halaman -->
<?= $this->section('page_title') ?>
    ADMIN DASHBOARD
<?= $this->endSection() ?>

<!-- 5. Isi konten halaman -->
<?= $this->section('content') ?>
    
    <h2>Selamat Datang, Admin!</h2>
    <p>Pilih menu di sebelah kiri untuk mulai mengelola data.</p>
    <p>Anda dapat mengelola data User, Mahasiswa, Dosen, Ruangan, dan Jadwal Kuliah.</p>

<?= $this->endSection() ?>

