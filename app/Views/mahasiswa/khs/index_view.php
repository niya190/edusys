<?= $this->extend('layouts/mahasiswa_layout') ?>

<?= $this->section('title') ?>
    Kartu Hasil Studi (KHS)
<?= $this->endSection() ?>

<?= $this->section('sidebar_menu') ?>
    <ul class="sidebar-menu">
        <li><a href="<?= base_url('/mahasiswa/dashboard') ?>"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
        <li><a href="<?= base_url('/mahasiswa/krs') ?>"><i class="fas fa-edit"></i> <span>Ambil KRS</span></a></li>
        <li><a href="<?= base_url('/mahasiswa/khs') ?>" class="active"><i class="fas fa-file-invoice"></i> <span>Lihat KHS & IPK</span></a></li>
    </ul>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Hasil Studi & IPK
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div class="ipk-box">
        <i class="fas fa-award" style="font-size: 3rem; color: #00b894; margin-bottom: 1rem; display: block;"></i>
        <p style="margin: 0; font-size: 1.1rem; color: #64748b;">Indeks Prestasi Kumulatif (IPK)</p>
        <h2 style="margin: 0.5rem 0; font-size: 4rem; text-shadow: 2px 2px 0px rgba(0,0,0,0.05);">
            <?= esc($ipk) ?>
        </h2>
        <div style="display: inline-flex; gap: 20px; margin-top: 1rem; background: rgba(255,255,255,0.6); padding: 0.5rem 1.5rem; border-radius: 50px;">
            <span style="font-size: 0.9rem; color: #2c3e50;"><i class="fas fa-layer-group" style="color: #0984e3;"></i> Total SKS: <strong><?= esc($total_sks) ?></strong></span>
            <span style="border-left: 1px solid #ccc;"></span>
            <span style="font-size: 0.9rem; color: #2c3e50;"><i class="fas fa-star" style="color: #f1c40f;"></i> Total Mutu: <strong><?= number_format($total_mutu_x_sks, 2) ?></strong></span>
        </div>
    </div>

    <h3 style="color: #2c3e50; margin-bottom: 1rem; font-size: 1.2rem;"><i class="fas fa-list-alt"></i> Rincian Mata Kuliah</h3>
    
    <div style="background: white; border-radius: 12px; overflow: hidden; border: 1px solid #f1f5f9;">
        <table style="margin-top: 0; border: none;">
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th style="text-align: center;">SKS</th>
                    <th style="text-align: center;">Nilai Huruf</th>
                    <th style="text-align: center;">Nilai Angka</th>
                    <th style="text-align: center;">Mutu x SKS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($khs as $matkul) : ?>
                    <tr>
                        <td>
                            <strong style="display: block; color: #2c3e50;"><?= esc($matkul['nama_mata_kuliah']) ?></strong>
                            <small style="color: #95a5a6;"><?= esc($matkul['kode_mata_kuliah']) ?></small>
                        </td>
                        <td style="text-align: center;"><?= esc($matkul['sks']) ?></td>
                        
                        <td style="text-align: center;">
                            <?php if(!empty($matkul['nilai_huruf'])): ?>
                                <span style="
                                    display: inline-block; padding: 4px 12px; border-radius: 20px; font-weight: bold; font-size: 0.9rem;
                                    background: <?= ($matkul['nilai_huruf'] == 'A' || $matkul['nilai_huruf'] == 'A-') ? '#d1fae5' : (($matkul['nilai_huruf'] == 'E' || $matkul['nilai_huruf'] == 'D') ? '#fee2e2' : '#e0f2fe') ?>;
                                    color: <?= ($matkul['nilai_huruf'] == 'A' || $matkul['nilai_huruf'] == 'A-') ? '#065f46' : (($matkul['nilai_huruf'] == 'E' || $matkul['nilai_huruf'] == 'D') ? '#991b1b' : '#0369a1') ?>;
                                ">
                                    <?= esc($matkul['nilai_huruf']) ?>
                                </span>
                            <?php else: ?>
                                <span style="color: #bdc3c7;">-</span>
                            <?php endif; ?>
                        </td>

                        <td style="text-align: center;"><?= esc($matkul['nilai_angka'] ?? '-') ?></td>
                        
                        <?php
                            $bobot = 0;
                            if ($matkul['nilai_mutu'] !== null) {
                                $bobot = (int)$matkul['sks'] * (float)$matkul['nilai_mutu'];
                            }
                        ?>
                        <td style="text-align: center; font-weight: 500;"><?= number_format($bobot, 2) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($khs)) : ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: #95a5a6;">Belum ada data KHS.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>