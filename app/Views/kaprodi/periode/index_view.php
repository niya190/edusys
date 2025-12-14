<?= $this->extend('layouts/dosen_layout') ?>

<?php $this->setVar('active_link', 'jadwal'); ?>

<?= $this->section('title') ?>
    Jadwal Mengajar
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    <i class="fas fa-chalkboard-teacher" style="color: #00b894; margin-right: 10px;"></i> Jadwal Mengajar
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="success-message"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div style="background: white; border-radius: 16px; overflow: hidden; border: 1px solid #f1f5f9;">
        <table style="margin-top: 0; border: none;">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Kelas / SKS</th>
                    <th>Waktu & Ruang</th>
                    <th style="text-align: center;">Input Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jadwal_mengajar as $jdwl) : ?>
                    <tr>
                        <td>
                            <strong style="color: #2c3e50; font-size: 1.05rem;"><?= esc($jdwl['nama_mata_kuliah']) ?></strong>
                        </td>
                        <td>
                            <span style="background: #e0fcf6; color: #00b894; padding: 4px 10px; border-radius: 8px; font-weight: 600;">
                                Kelas <?= esc($jdwl['nama_kelas']) ?>
                            </span>
                            <span style="margin-left: 5px; color: #95a5a6; font-size: 0.9rem;">(<?= esc($jdwl['sks']) ?> SKS)</span>
                        </td>
                        <td>
                            <div style="margin-bottom: 3px;">
                                <i class="fas fa-clock" style="color: #f1c40f; width: 18px;"></i> <?= esc($jdwl['hari']) ?>, <?= esc($jdwl['jam']) ?>
                            </div>
                            <div style="color: #64748b;">
                                <i class="fas fa-door-open" style="color: #e17055; width: 18px;"></i> <?= esc($jdwl['nama_ruangan']) ?>
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <a href="<?= base_url('/dosen/nilai/kelas/' . $jdwl['id_jadwal']) ?>" class="btn btn-info" style="font-size: 0.85rem;">
                                <i class="fas fa-pen-alt"></i> Isi Nilai
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($jadwal_mengajar)) : ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 3rem; color: #95a5a6;">
                            <i class="fas fa-coffee" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                            Anda tidak memiliki jadwal mengajar semester ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?= $this->endSection() ?>