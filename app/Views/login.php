<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EDUSYS FTTK</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0;
            background: linear-gradient(135deg, #00b894 0%, #0984e3 100%);
            color: #333;
        }
        .login-container { 
            background-color: #ffffff; width: 100%; max-width: 380px; padding: 3rem 2.5rem; border-radius: 24px; 
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); text-align: center;
        }
        .icon-circle {
            width: 70px; height: 70px; background: #e0fcf6; color: #00b894; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem auto;
        }
        .login-container h2 { margin-top: 0; color: #1e293b; font-weight: 700; }
        .login-container p { color: #64748b; font-size: 0.9rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.5rem; text-align: left; position: relative; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-size: 0.85rem; font-weight: 600; color: #334155; }
        .form-group input { width: 100%; padding: 0.9rem 1rem 0.9rem 2.5rem; font-size: 0.95rem; border: 2px solid #e2e8f0; border-radius: 12px; box-sizing: border-box; transition: all 0.3s; font-family: inherit; }
        .form-group i { position: absolute; left: 12px; top: 40px; color: #94a3b8; }
        .form-group input:focus { border-color: #00b894; outline: none; box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.1); }
        .btn { background: linear-gradient(to right, #00b894, #00cec9); color: white; padding: 1rem; border: none; border-radius: 12px; cursor: pointer; font-size: 1rem; font-weight: 600; width: 100%; transition: transform 0.2s; box-shadow: 0 10px 20px rgba(0, 184, 148, 0.2); }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(0, 184, 148, 0.3); }
        .error-message { background-color: #fee2e2; color: #ef4444; padding: 0.8rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem; }
        .footer-text { margin-top: 2rem; font-size: 0.8rem; color: #94a3b8; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="icon-circle">
            <i class="fas fa-university"></i>
        </div>
        <h2>EDUSYS FTTK</h2>
        <p>Silakan masuk ke akun Anda</p>
        
        <?php 
        $session = session();
        $error = $session->getFlashdata('error');
        if($error){
            echo '<div class="error-message"><i class="fas fa-exclamation-circle"></i> ' . esc($error) . '</div>';
        }
        ?>

        <form action="<?= base_url('/login') ?>" method="POST"> 
            <?= csrf_field(); ?>
            
            <div class="form-group">
                <label for="username">Username</label>
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
            </div>
            
            <button type="submit" class="btn">LOGIN</button>
        </form>
        
        <div class="footer-text">
            &copy; <?= date('Y') ?> EDUSYS FTTK. All rights reserved.
        </div>
    </div>

</body>
</html>