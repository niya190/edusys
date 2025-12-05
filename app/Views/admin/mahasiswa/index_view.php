<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'mahasiswa'); ?>

<?= $this->section('title') ?>
    Kelola Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    <i class="fas fa-user-graduate" style="color: #00b894; margin-right: 10px;"></i> Data Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div style="margin-bottom: 1.5rem;">
        <a href="<?= base_url('/admin/mahasiswa/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Tambah Mahasiswa Baru
        </a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">NIM</th>
                    <th>Nama Lengkap</th>
                    <th style="width: 20%; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswa as $mhs) : ?>
                    <tr>
                        <td style="font-weight: 500; color: #2c3e50;">
                            <i class="fas fa-id-card" style="color: #bdc3c7; margin-right: 8px;"></i>
                            <?= esc($mhs['nim']) ?>
                        </td>
                        <td><?= esc($mhs['nama']) ?></td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 5px;">
                                <a href="<?= base_url('/admin/mahasiswa/edit/' . $mhs['nim']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/admin/mahasiswa/delete/' . $mhs['nim']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($mahasiswa)) : ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 2rem; color: #95a5a6;">
                            <i class="fas fa-folder-open" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                            Tidak ada data mahasiswa.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>