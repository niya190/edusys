<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'Admin Dashboard') ?> - EDUSYS FTTK</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Warna Utama: Mint & Biru Modern */
            --sidebar-bg: #ffffff;
            --sidebar-text: #64748b;
            --primary-gradient: linear-gradient(135deg, #00b894 0%, #0984e3 100%);
            --active-bg: #e0fcf6; /* Mint sangat muda */
            --active-text: #00b894;
            --body-bg: #f1f5f9;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--body-bg);
            margin: 0;
            color: #334155;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* --- SIDEBAR CANTIK --- */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            border-right: 1px solid #e2e8f0;
            position: fixed; /* Sidebar diam saat scroll */
            height: 100vh;
            z-index: 10;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #0f172a;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }
        
        /* Ikon Logo Buatan */
        .brand-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(9, 132, 227, 0.3);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 1rem;
            margin-top: 1rem;
            overflow-y: auto; /* Scroll jika menu panjang */
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 16px;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Efek Hover Menu */
        .sidebar-menu li a:hover {
            background-color: #f8fafc;
            color: #00b894;
            transform: translateX(5px); /* Geser sedikit ke kanan */
        }

        /* Efek Menu AKTIF */
        .sidebar-menu li a.active {
            background-color: var(--active-bg);
            color: var(--active-text);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(0, 184, 148, 0.15);
        }
        
        .sidebar-menu li a i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* --- KONTEN UTAMA --- */
        .main-content {
            flex-grow: 1;
            margin-left: 280px; /* Memberi ruang untuk fixed sidebar */
            display: flex;
            flex-direction: column;
        }

        /* Header Atas */
        .header {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px); /* Efek kaca */
            padding: 1rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 5;
            border-bottom: 1px solid #e2e8f0;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        /* Profil User di Pojok Kanan */
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-info {
            text-align: right;
            font-size: 0.85rem;
        }
        .user-info span { display: block; font-weight: 600; color: #334155; }
        .user-info small { color: #94a3b8; }
        
        .logout-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #fee2e2;
            color: #ef4444;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }
        .logout-btn:hover {
            background-color: #ef4444;
            color: white;
            transform: scale(1.1);
        }

        .content-body {
            padding: 2.5rem;
        }

        .content-box {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
        }

        /* --- Styling Tombol & Tabel (Sama seperti sebelumnya tapi diperhalus) --- */
        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: transform 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--primary-gradient); box-shadow: 0 4px 10px rgba(0, 184, 148, 0.3); }
        .btn-warning { background-color: #f59e0b; color: white; }
        .btn-danger { background-color: #ef4444; }
        .btn-back { background-color: #94a3b8; margin-bottom: 1rem; }

        /* Tabel Modern */
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 1rem; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden; }
        th { background-color: #f8fafc; padding: 1rem; text-align: left; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
        td { padding: 1rem; border-top: 1px solid #f1f5f9; color: #334155; }
        tr:hover td { background-color: #f8fafc; }

        .form-control { width: 100%; padding: 0.75rem; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 1rem; box-sizing: border-box; font-family: inherit;}
        .form-control:focus { outline: none; border-color: #00b894; box-shadow: 0 0 0 3px rgba(0, 184, 148, 0.1); }
        .success-message { background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .error-message { background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
    </style>
</head>
<body>

    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-icon"><i class="fas fa-graduation-cap"></i></div>
                <div>EDUSYS</div>
            </div>
            
            <?php $active = $active_link ?? 'dashboard'; ?>

            <ul class="sidebar-menu">
                <li>
                    <a href="<?= base_url('/admin/dashboard') ?>" class="<?= ($active == 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-th-large"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li style="margin-top: 10px; padding-left: 15px; font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Master Data</li>
                <li>
                    <a href="<?= base_url('/admin/user') ?>" class="<?= ($active == 'user') ? 'active' : '' ?>">
                        <i class="fas fa-users-cog"></i> <span>Data User</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/admin/mahasiswa') ?>" class="<?= ($active == 'mahasiswa') ? 'active' : '' ?>">
                        <i class="fas fa-user-graduate"></i> <span>Mahasiswa</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/admin/dosen') ?>" class="<?= ($active == 'dosen') ? 'active' : '' ?>">
                        <i class="fas fa-chalkboard-teacher"></i> <span>Dosen</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/admin/matakuliah') ?>" class="<?= ($active == 'matakuliah') ? 'active' : '' ?>">
                        <i class="fas fa-book"></i> <span>Mata Kuliah</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/admin/ruangan') ?>" class="<?= ($active == 'ruangan') ? 'active' : '' ?>">
                        <i class="fas fa-door-open"></i> <span>Ruangan</span>
                    </a>
                </li>
                <li style="margin-top: 10px; padding-left: 15px; font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;">Akademik</li>
                <li>
                    <a href="<?= base_url('/admin/jadwal') ?>" class="<?= ($active == 'jadwal') ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt"></i> <span>Jadwal Kuliah</span>
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <header class="header">
                <h2 class="page-title">
                    <?= $this->renderSection('page_title', 'Dashboard') ?>
                </h2>
                <div class="user-profile">
                    <div class="user-info">
                        <span>Administrator</span>
                        <small>Admin Utama</small>
                    </div>
                    <a href="<?= base_url('/logout') ?>" class="logout-btn" title="Logout">
                        <i class="fas fa-power-off"></i>
                    </a>
                </div>
            </header>

            <section class="content-body">
                <div class="content-box">
                    <?= $this->renderSection('content') ?>
                </div>
            </section>
        </main>
    </div>

</body>
</html>