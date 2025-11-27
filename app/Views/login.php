<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD FTTK</title>
    
    <style>
        body { font-family: sans-serif; display: grid; place-items: center; min-height: 90vh; background-color: #f4f4f4; }
        .login-container { background-color: #fff; border: 1px solid #ccc; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; }
        .form-group input { width: 300px; padding: 0.5rem; font-size: 1rem; border: 1px solid #ddd; border-radius: 4px; }
        .error-message { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem; }
        .btn { background-color: #007bff; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        .btn:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Login SIAKAD FTTK</h2>
        <p>Silakan login dengan akun Anda.</p>
        
        <?php 
        // Menampilkan pesan error jika ada
        $session = session();
        $error = $session->getFlashdata('error');
        if($error){
            echo '<div class="error-message">' . esc($error) . '</div>';
        }
        ?>

        <form action="<?= base_url('/login') ?>" method="POST"> 
            <?= csrf_field(); // Proteksi CSRF dari CodeIgniter ?>
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
    </div>

</body>
</html>