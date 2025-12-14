<?= $this->extend('layouts/mahasiswa_layout') ?>

<?= $this->section('title') ?>
    Ambil KRS
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/mahasiswa/dashboard') ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
        <li><a href="<?= base_url('/mahasiswa/krs') ?>" class="active"><i class="fas fa-edit"></i> <span>Ambil KRS</span></a></li>
        <li><a href="<?= base_url('/mahasiswa/khs') ?>"><i class="fas fa-file-invoice"></i> <span>Lihat KHS & IPK</span></a></li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Pengisian KRS
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div style="background: white; border-radius: 16px; overflow: hidden; border: 1px solid #f1f5f9;">
        <table style="margin-top: 0; border: none;">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Dosen & Waktu</th>
                    <th>Ruangan</th>
                    <th style="text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semua_jadwal as $jdwl) : ?>
                    <?php $sudahDiambil = in_array($jdwl['id_jadwal'], $jadwal_diambil_ids); ?>
                    <tr style="<?= $sudahDiambil ? 'background-color: #f8fafc; opacity: 0.8;' : '' ?>">
                        <td>
                            <strong style="color: #2c3e50; font-size: 1rem;"><?= esc($jdwl['nama_mata_kuliah']) ?></strong>
                            <div style="margin-top: 4px;">
                                <span style="background: #e0f2fe; color: #0984e3; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
                                    <?= esc($jdwl['sks']) ?> SKS
                                </span>
                                <span style="background: #f1f5f9; color: #64748b; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; margin-left: 5px;">
                                    Kelas <?= esc($jdwl['nama_kelas']) ?>
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="color: #334155; font-weight: 500; margin-bottom: 3px;">
                                <i class="fas fa-user-tie" style="color: #bdc3c7; width: 18px;"></i> <?= esc($jdwl['nama_dosen']) ?>
                            </div>
                            <div style="color: #64748b; font-size: 0.9rem;">
                                <i class="far fa-clock" style="color: #f39c12; width: 18px;"></i> <?= esc($jdwl['hari']) ?>, <?= esc($jdwl['jam']) ?>
                            </div>
                        </td>
                        <td style="color: #64748b;">
                            <i class="fas fa-map-marker-alt" style="color: #e74c3c;"></i> <?= esc($jdwl['nama_ruangan']) ?>
                        </td>
                        <td style="text-align: center;">
                            <?php if ($sudahDiambil) : ?>
                                <button class="btn btn-disabled" disabled>
                                    <i class="fas fa-check"></i> Terambil
                                </button>
                            <?php else : ?>
                                <a href="<?= base_url('/mahasiswa/krs/ambil/' . $jdwl['id_jadwal']) ?>" 
                                   class="btn btn-success" 
                                   onclick="return confirm('Yakin ingin mengambil mata kuliah ini?')">
                                   <i class="fas fa-plus"></i> Ambil
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($semua_jadwal)) : ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem; color: #95a5a6;">Belum ada jadwal kuliah yang dibuka.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>