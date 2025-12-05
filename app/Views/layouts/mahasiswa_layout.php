<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'EDUSYS FTTK') ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --sidebar-bg: #ffffff;
            --sidebar-text: #64748b;
            --primary-gradient: linear-gradient(135deg, #00b894 0%, #0984e3 100%);
            --active-bg: #e0fcf6;
            --active-text: #00b894;
            --body-bg: #f8fafc;
            --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        body { font-family: 'Poppins', sans-serif; background-color: var(--body-bg); margin: 0; color: #334155; }
        .app-container { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 280px; background-color: var(--sidebar-bg); display: flex; flex-direction: column; border-right: 1px solid #e2e8f0; position: fixed; height: 100vh; z-index: 10; }
        .sidebar-header { padding: 2rem 1.5rem; display: flex; align-items: center; gap: 12px; color: #0f172a; font-weight: 800; font-size: 1.4rem; letter-spacing: -0.5px; }
        .brand-icon { width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(9, 132, 227, 0.3); }
        .sidebar-menu { list-style: none; padding: 0 1rem; margin-top: 1rem; }
        .sidebar-menu li { margin-bottom: 0.5rem; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 16px; color: var(--sidebar-text); text-decoration: none; border-radius: 12px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-menu li a:hover { background-color: #f8fafc; color: #00b894; transform: translateX(5px); }
        .sidebar-menu li a.active { background-color: var(--active-bg); color: var(--active-text); font-weight: 600; box-shadow: 0 4px 12px rgba(0, 184, 148, 0.15); }
        .sidebar-menu li a i { width: 20px; text-align: center; font-size: 1.1rem; }

        /* Content */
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
        
        /* Box UI */
        .content-box, .info-box { background: white; border-radius: 16px; padding: 2rem; box-shadow: var(--card-shadow); margin-bottom: 1.5rem; }
        
        /* Spesifik Mahasiswa: IPK BOX */
        .ipk-box { background: linear-gradient(135deg, #e0fcf6 0%, #ffffff 100%); border: 1px solid #ccfbf1; color: #0f766e; padding: 2rem; border-radius: 16px; margin-bottom: 2rem; text-align: center; box-shadow: 0 4px 15px rgba(0, 184, 148, 0.1); }
        .ipk-box h2 { font-size: 3rem; margin: 0.5rem 0; color: #00b894; font-weight: 800; }

        /* Tombol & Tabel */
        .btn { padding: 0.6rem 1.2rem; border-radius: 8px; text-decoration: none; color: white; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: transform 0.2s; border: none; cursor: pointer; }
        .btn:hover { transform: translateY(-2px); }
        .btn-success { background: #00b894; box-shadow: 0 4px 10px rgba(0, 184, 148, 0.3); }
        .btn-disabled { background: #cbd5e1; cursor: not-allowed; box-shadow: none; color: #64748b; }
        
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 1rem; border: 1px solid #f1f5f9; border-radius: 12px; overflow: hidden; }
        th { background-color: #f8fafc; padding: 1rem; text-align: left; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.8rem; }
        td { padding: 1rem; border-top: 1px solid #f1f5f9; }
        tr:hover td { background-color: #f8fafc; }
        
        .message { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .success-message { background: #d1fae5; color: #065f46; }
        .error-message { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="brand-icon" style="background: linear-gradient(135deg, #0984e3 0%, #6c5ce7 100%);"><i class="fas fa-user-graduate"></i></div>
                <div>EDUSYS</div>
            </div>
            <?= $this->renderSection('sidebar_menu') ?>
        </aside>

        <main class="main-content">
            <header class="header">
                <h2 class="page-title">
                    <?= $this->renderSection('page_title', 'Dashboard') ?>
                </h2>
                <div class="user-profile">
                    <div class="user-info">
                        <span>Mahasiswa</span>
                        <small>Semester Aktif</small>
                    </div>
                    <a href="<?= base_url('/logout') ?>" class="logout-btn" title="Logout">
                        <i class="fas fa-power-off"></i>
                    </a>
                </div>
            </header>

            <section class="content-body">
                <?= $this->renderSection('content') ?>
            </section>
        </main>
    </div>

</body>
</html>