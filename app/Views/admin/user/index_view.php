<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'user'); ?>

<?= $this->section('title') ?>
    Kelola User
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    <i class="fas fa-users-cog" style="color: #00b894; margin-right: 10px;"></i> Manajemen User
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div style="margin-bottom: 1.5rem;">
        <a href="<?= base_url('/admin/user/create') ?>" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah User Baru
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
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kode Peran</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) : ?>
                    <tr>
                        <td style="font-weight: 500; color: #2c3e50;">
                            <i class="fas fa-user-circle" style="color: #bdc3c7; margin-right: 8px;"></i>
                            <?= esc($user['nama_user']) ?>
                        </td>
                        <td>
                            <?php 
                                $badgeColor = '#95a5a6'; // Default abu
                                $icon = 'fa-user';
                                if($user['role'] == 'admin') { $badgeColor = '#6c5ce7'; $icon = 'fa-user-shield'; }
                                elseif($user['role'] == 'dosen') { $badgeColor = '#e17055'; $icon = 'fa-chalkboard-teacher'; }
                                elseif($user['role'] == 'mahasiswa') { $badgeColor = '#00b894'; $icon = 'fa-user-graduate'; }
                            ?>
                            <span style="background-color: <?= $badgeColor ?>; color: white; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fas <?= $icon ?>"></i> <?= ucfirst(esc($user['role'])) ?>
                            </span>
                        </td>
                        <td style="font-family: monospace; color: #636e72;">
                            <?= !empty($user['kode_peran']) ? esc($user['kode_peran']) : '<span style="color:#b2bec3; font-style:italic;">-</span>' ?>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 5px;">
                                <a href="<?= base_url('/admin/user/edit/' . $user['id_user']) ?>" class="btn btn-warning btn-sm" title="Edit Password & Data">
                                    <i class="fas fa-key"></i>
                                </a>
                                
                                <?php if(session()->get('id_user') != $user['id_user']): ?>
                                    <a href="<?= base_url('/admin/user/delete/' . $user['id_user']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus user ini?')" title="Hapus User">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>