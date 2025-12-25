<?php
// ================================
// index.php (LOGIN UTAMA)
// ================================
require_once 'config.php';

// Jika sudah login, langsung ke dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'NIM dan password wajib diisi!';
    } else {
        if (loginMahasiswa($username, $password)) {
            redirect('dashboard.php');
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
    <title>UKM UNESA - Sistem Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="index-page <?php echo (isset($_SESSION['theme']) && $_SESSION['theme'] == 'dark') ? 'dark-mode' : ''; ?>">
<?php include __DIR__ . '/partials/header.php'; ?>


</head>
<body>

<div class="container">
    <div class="header">
        <h1>UKM UNESA</h1>
        <p>Unit Kegiatan Mahasiswa</p>
    </div>

    <div class="content">
        <div class="welcome-text">
            <p>Akses informasi dan kegiatan UKM</p>
        </div>

        <?php if ($error): ?>
            <div class="error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="username" placeholder="Masukkan NIM" required autofocus>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn-login">🔐 Login ke Akun</button>
        </form>

        <div class="login-footer">
            <a href="password.php">Lupa Password?</a>
            <a href="register.php">Daftar</a>
        </div>
    </div>
</div>

</body>
</html>

