<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'jadwal'); ?>

<?= $this->section('title') ?>
    Kelola Jadwal
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    <i class="fas fa-calendar-alt" style="color: #00b894; margin-right: 10px;"></i> Jadwal Kuliah
<?= $this->endSection() ?>

<?= $this->section('content') ?>

    <div style="margin-bottom: 1.5rem;">
        <a href="<?= base_url('/admin/jadwal/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Jadwal Baru
        </a>
    </div>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mata Kuliah / Kelas</th>
                    <th>Dosen Pengampu</th>
                    <th>Waktu & Tempat</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal as $jdwl) : ?>
                    <tr>
                        <td>
                            <strong style="display: block; color: #2c3e50; font-size: 1rem;"><?= esc($jdwl['nama_mata_kuliah']) ?></strong>
                            <small style="color: #64748b;">
                                <i class="fas fa-layer-group"></i> Kelas: <span style="color: #0984e3; font-weight: 600;"><?= esc($jdwl['nama_kelas']) ?></span> 
                                &bull; <?= esc($jdwl['sks']) ?> SKS
                            </small>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 35px; height: 35px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #64748b;">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <span><?= esc($jdwl['nama_dosen']) ?></span>
                            </div>
                        </td>
                        <td>
                            <div style="margin-bottom: 4px;">
                                <i class="far fa-clock" style="color: #f39c12; width: 20px;"></i> 
                                <?= esc($jdwl['hari']) ?>, <?= esc($jdwl['jam']) ?>
                            </div>
                            <div style="color: #64748b; font-size: 0.9rem;">
                                <i class="fas fa-map-marker-alt" style="color: #e74c3c; width: 20px;"></i> 
                                <?= esc($jdwl['nama_ruangan']) ?>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 5px;">
                                <a href="<?= base_url('/admin/jadwal/edit/' . $jdwl['id_jadwal']) ?>" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('/admin/jadwal/delete/' . $jdwl['id_jadwal']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jadwal ini?')" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($jadwal)) : ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem; color: #95a5a6;">Belum ada jadwal kuliah yang dibuat.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>