<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'matakuliah'); ?>

<?= $this->section('title') ?>
    Kelola Mata Kuliah
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    <i class="fas fa-book" style="color: #00b894; margin-right: 10px;"></i> Data Mata Kuliah
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div style="margin-bottom: 1.5rem;">
        <a href="<?= base_url('/admin/matakuliah/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Mata Kuliah
        </a>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="error-message"><i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th style="width: 10%; text-align: center;">SKS</th>
                    <th style="width: 20%; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mata_kuliah as $mk) : ?>
                    <tr>
                        <td>
                            <span style="background: #f1f5f9; color: #475569; padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 0.9rem;">
                                <?= esc($mk['kode_mata_kuliah']) ?>
                            </span>
                        </td>
                        <td style="font-weight: 500; color: #2c3e50;">
                            <?= esc($mk['nama_mata_kuliah']) ?>
                        </td>
                        <td style="text-align: center;">
                            <span style="background: #e0fcf6; color: #00b894; width: 30px; height: 30px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold;">
                                <?= esc($mk['sks']) ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 5px;">
                                <a href="<?= base_url('/admin/matakuliah/edit/' . $mk['id_mata_kuliah']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/admin/matakuliah/delete/' . $mk['id_mata_kuliah']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>