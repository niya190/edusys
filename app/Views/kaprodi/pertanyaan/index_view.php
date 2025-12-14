<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Nilai - Dosen</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-gradient: linear-gradient(135deg, #00b894 0%, #0984e3 100%); --body-bg: #f8fafc; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--body-bg); margin: 0; color: #334155; padding: 2rem; }
        
        .container { max-width: 1100px; margin: 0 auto; background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f5f9; padding-bottom: 1.5rem; margin-bottom: 2rem; }
        .header h2 { margin: 0; color: #1e293b; font-size: 1.5rem; display: flex; align-items: center; gap: 10px; }
        
        .logout-btn { padding: 0.6rem 1.2rem; border-radius: 8px; background: #fee2e2; color: #ef4444; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .logout-btn:hover { background: #ef4444; color: white; }

        .btn-back { display: inline-flex; align-items: center; gap: 8px; background: #94a3b8; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; font-weight: 500; margin-bottom: 1.5rem; transition: 0.2s; }
        .btn-back:hover { background: #64748b; transform: translateX(-3px); }

        .info-kelas { background: #e0fcf6; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 5px solid #00b894; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .info-item label { display: block; font-size: 0.8rem; color: #00b894; font-weight: 600; text-transform: uppercase; margin-bottom: 3px; }
        .info-item span { font-weight: 600; color: #2d3436; font-size: 1.1rem; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden; }
        th { background: #f8fafc; padding: 1rem; text-align: left; font-weight: 600; color: #64748b; text-transform: uppercase; font-size: 0.85rem; border-bottom: 2px solid #e2e8f0; }
        td { padding: 1rem; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fdfdfd; }

        /* Input Styles */
        td input[type="text"] {
            width: 80%; padding: 0.7rem; border: 2px solid #dfe6e9; border-radius: 8px; 
            text-align: center; font-size: 1rem; font-weight: 600; color: #2d3436; transition: 0.2s; font-family: inherit;
        }
        td input[type="text"]:focus {
            border-color: #00b894; outline: none; box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.1);
        }
        td input[readonly] { background: #f1f5f9; border-color: transparent; color: #95a5a6; }

        .btn-submit {
            background: var(--primary-gradient); color: white; border: none; padding: 1rem 2rem; 
            font-size: 1rem; font-weight: 600; border-radius: 12px; cursor: pointer; 
            display: block; width: 100%; margin-top: 2rem; box-shadow: 0 10px 20px rgba(0, 184, 148, 0.2); transition: 0.2s;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0, 184, 148, 0.3); }

        .success-message { background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; }
        .error-message { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-chalkboard-teacher" style="color: #0984e3;"></i> Panel Penilaian</h2>
            <a href="<?= base_url('/logout') ?>" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        
        <a href="<?= base_url('/dosen/jadwal') ?>" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Jadwal</a>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if ($info_jadwal) : ?>
            <div class="info-kelas">
                <div class="info-item">
                    <label>Mata Kuliah</label>
                    <span><?= esc($info_jadwal['nama_mata_kuliah']) ?></span>
                </div>
                <div class="info-item">
                    <label>Kelas / SKS</label>
                    <span><?= esc($info_jadwal['nama_kelas']) ?> / <?= esc($info_jadwal['sks']) ?> SKS</span>
                </div>
                <div class="info-item">
                    <label>Jadwal</label>
                    <span><?= esc($info_jadwal['hari']) ?>, <?= esc($info_jadwal['jam']) ?></span>
                </div>
                <div class="info-item">
                    <label>Ruangan</label>
                    <span><?= esc($info_jadwal['nama_ruangan']) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/dosen/nilai/save') ?>" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="id_jadwal" value="<?= esc($info_jadwal['id_jadwal'] ?? '') ?>">

            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">NIM</th>
                        <th style="width: 40%;">Nama Mahasiswa</th>
                        <th style="width: 20%; text-align: center;">Nilai Angka (0-100)</th>
                        <th style="width: 20%; text-align: center;">Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa_di_kelas as $mhs) : ?>
                        <tr>
                            <td style="font-weight: 500;"><?= esc($mhs['nim']) ?></td>
                            <td><?= esc($mhs['nama']) ?></td>
                            <td style="text-align: center;">
                                <input type="text" 
                                       name="nilai[<?= esc($mhs['id_rencana_studi']) ?>][nilai_angka]" 
                                       value="<?= esc($mhs['nilai_angka'] ?? '') ?>"
                                       placeholder="0">
                            </td>
                            <td style="text-align: center;">
                                <input type="text" 
                                       name="nilai[<?= esc($mhs['id_rencana_studi']) ?>][nilai_huruf]" 
                                       value="<?= esc($mhs['nilai_huruf'] ?? '-') ?>" 
                                       readonly
                                       tabindex="-1"> </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($mahasiswa_di_kelas)) : ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 3rem; color: #95a5a6;">
                                <i class="fas fa-user-slash" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                Belum ada mahasiswa yang mengambil kelas ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if (!empty($mahasiswa_di_kelas)) : ?>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save" style="margin-right: 8px;"></i> Simpan & Kalkulasi Nilai
                </button>
            <?php endif; ?>

        </form>
    </div>

</body>
</html>