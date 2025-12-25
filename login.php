<?php
require_once 'config.php';

if (isLoggedIn()) {
    $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'dashboard.php';
    unset($_SESSION['redirect_url']);
    redirect($redirect_url);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'NIM dan password harus diisi!';
    } else {
        if (loginMahasiswa($username, $password)) {
            $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'dashboard.php';
            unset($_SESSION['redirect_url']);
            redirect($redirect_url);
        } else {
            $error = 'NIM atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UKM UNESA</title>
  
<body class="login-page <?php echo (isset($_SESSION['theme']) && $_SESSION['theme'] == 'dark') ? 'dark-mode' : ''; ?>">

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Sistem Login</h2>
                <p>UKM UNESA</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">NIM</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Masukkan NIM" autofocus>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div class="login-footer">
                <p><a href="index.php">Kembali ke beranda</a></p>
            </div>
        </div>
    </div>
</body>
</html>