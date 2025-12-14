<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'EDUSYS FTTK') ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* CSS yang sama dengan di atas, disalin agar file independen */
        :root { --sidebar-bg: #ffffff; --sidebar-text: #64748b; --primary-gradient: linear-gradient(135deg, #00b894 0%, #0984e3 100%); --active-bg: #e0fcf6; --active-text: #00b894; --body-bg: #f8fafc; --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
        body { font-family: 'Poppins', sans-serif; background-color: var(--body-bg); margin: 0; color: #334155; }
        .app-container { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background-color: var(--sidebar-bg); display: flex; flex-direction: column; border-right: 1px solid #e2e8f0; position: fixed; height: 100vh; z-index: 10; }
        .sidebar-header { padding: 2rem 1.5rem; display: flex; align-items: center; gap: 12px; color: #0f172a; font-weight: 800; font-size: 1.4rem; letter-spacing: -0.5px; }
        .brand-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%); /* Orange-ish untuk Dosen */ border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(225, 112, 85, 0.3); }
        .sidebar-menu { list-style: none; padding: 0 1rem; margin-top: 1rem; }
        .sidebar-menu li { margin-bottom: 0.5rem; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 16px; color: var(--sidebar-text); text-decoration: none; border-radius: 12px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s; }
        .sidebar-menu li a:hover { background-color: #f8fafc; color: #e17055; transform: translateX(5px); }
        .sidebar-menu li a.active { background-color: #fff1eb; color: #e17055; font-weight: 600; }
        .sidebar-menu li a i { width: 20px; text-align: center; font-size: 1.1rem; }
        .main-content { flex-grow: 1; margin-left: 280px; display: flex; flex-direction: column; }
        .header { background-color: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); padding: 1rem 2.5rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 5; border-bottom: 1px solid #e2e8f0; }
        .page-title { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0; }
        .user-profile { display: flex; align-items: center; gap: 15px; }
        .user-info { text-align: right; font-size: 0.85rem; }
        .user-info span { display: block; font-weight: 600; color: #334155; }
        .user-info small { color: #94a3b8; }
        .logout-btn { width: 35px; height: 35px; border-radius: 50%; background-color: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; }
        .logout-btn:hover { background-color: #ef4444; color: white; transform: scale(1.1); }
        .content-body { padding: 2.5rem; }
        .content-box { background: white; border-radius: 16px; padding: 2rem; box-shadow: var(--card-shadow); }
        
        .btn { padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; color: white; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: transform 0.2s; border: none; cursor: pointer; }
        .btn:hover { transform: translateY(-2px); }
        .btn-info { background-color: #0984e3; }
        .btn-submit { background-color: #00b894; }
        .btn-back { background-color: #94a3b8; margin-bottom: 1rem; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 1rem; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden; }
        th { background-color: #f8fafc; padding: 1rem; text-align: left; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }
        td { padding: 1rem; border-top: 1px solid #f1f5f9; }
        tr:hover td { background-color: #f8fafc; }
        td input[type="text"] { width: 80%; padding: 0.5rem; border: 1px solid #cbd5e1; border-radius: 6px; text-align: center; }
        
        .success-message { background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
    </style>
</head>
<body>

    <div class="app-container">
        
        <?php
            $request = \Config\Services::request();
            $segment = $request->getUri()->getSegment(2);
            $active_link = '';
            if ($segment === 'dashboard') { $active_link = 'dashboard'; } 
            elseif ($segment === 'jadwal' || $segment === 'nilai') { $active_link = 'jadwal'; }
        ?>

        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <div>EDUSYS</div>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?= base_url('/dosen/dashboard') ?>" class="<?= ($active_link === 'dashboard') ? 'active' : '' ?>">
                        <i class="fas fa-home"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('/dosen/jadwal') ?>" class="<?= ($active_link === 'jadwal') ? 'active' : '' ?>">
                        <i class="fas fa-clipboard-list"></i> <span>Jadwal & Nilai</span>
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
                        <span>Dosen Pengampu</span>
                        <small>Akademik</small>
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