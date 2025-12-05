<?= $this->extend('layouts/admin_layout') ?>

<?php $this->setVar('active_link', 'dashboard'); ?>

<?= $this->section('title') ?>
    Admin Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
    Dashboard Utama
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <div style="background: linear-gradient(135deg, #0984e3 0%, #6c5ce7 100%); padding: 2rem; border-radius: 16px; color: white; margin-bottom: 2rem; box-shadow: 0 10px 20px rgba(9, 132, 227, 0.2);">
        <h2 style="margin: 0; font-size: 1.8rem;">Selamat Datang, Administrator!</h2>
        <p style="margin-top: 0.5rem; opacity: 0.9;">Sistem Informasi Akademik FTTK siap digunakan. Pilih menu di bawah untuk mulai mengelola data.</p>
    </div>

    <h3 style="color: #2c3e50; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-rocket" style="color: #00b894;"></i> Akses Cepat
    </h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        
        <a href="<?= base_url('/admin/mahasiswa') ?>" style="text-decoration: none; color: inherit;">
            <div style="background: white; padding: 2rem; border-radius: 16px; border: 1px solid #f1f5f9; text-align: center; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width: 60px; height: 60px; background: #e0fcf6; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; color: #00b894; font-size: 1.5rem;">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h4 style="margin: 0; color: #2c3e50;">Mahasiswa</h4>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">Kelola data mahasiswa</p>
            </div>
        </a>

        <a href="<?= base_url('/admin/dosen') ?>" style="text-decoration: none; color: inherit;">
            <div style="background: white; padding: 2rem; border-radius: 16px; border: 1px solid #f1f5f9; text-align: center; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width: 60px; height: 60px; background: #fff1eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; color: #e17055; font-size: 1.5rem;">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h4 style="margin: 0; color: #2c3e50;">Dosen</h4>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">Kelola data pengajar</p>
            </div>
        </a>

        <a href="<?= base_url('/admin/jadwal') ?>" style="text-decoration: none; color: inherit;">
            <div style="background: white; padding: 2rem; border-radius: 16px; border: 1px solid #f1f5f9; text-align: center; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width: 60px; height: 60px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; color: #0984e3; font-size: 1.5rem;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h4 style="margin: 0; color: #2c3e50;">Jadwal Kuliah</h4>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">Atur jadwal & ruangan</p>
            </div>
        </a>

        <a href="<?= base_url('/admin/user') ?>" style="text-decoration: none; color: inherit;">
            <div style="background: white; padding: 2rem; border-radius: 16px; border: 1px solid #f1f5f9; text-align: center; transition: transform 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05);" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width: 60px; height: 60px; background: #f3e5f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem auto; color: #9c27b0; font-size: 1.5rem;">
                    <i class="fas fa-users-cog"></i>
                </div>
                <h4 style="margin: 0; color: #2c3e50;">Manajemen User</h4>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">Akun & hak akses</p>
            </div>
        </a>

    </div>

<?= $this->endSection() ?>