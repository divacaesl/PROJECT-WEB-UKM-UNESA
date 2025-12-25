<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $nama_lengkap = sanitize($_POST['nama_lengkap'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $no_hp = sanitize($_POST['no_hp'] ?? '');

    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = 'NIM, Password, dan Nama Lengkap wajib diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        $data = [
            'username'      => $username,
            'password'      => $password,
            'nama_lengkap'  => $nama_lengkap,
            'email'         => $email,
            'no_hp'         => $no_hp
        ];

        $result = registerMahasiswa($data);

        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi Akun - UKM UNESA</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="register-page <?php echo (isset($_SESSION['theme']) && $_SESSION['theme'] == 'dark') ? 'dark-mode' : ''; ?>">
<?php include __DIR__ . '/partials/header.php'; ?>



<div class="register-container">
    <div class="register-card">

        <div class="register-header">
            <h2>Daftar Akun</h2>
            <p>UKM UNESA – Sistem Informasi </p>
        </div>

        <div class="register-body">

            <?php if ($error): ?>
                <div class="message error-message"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="message success-message">
                    <?= $success ?><br>
                    <small>Silakan login menggunakan akun Anda</small>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label>NIM *</label>
                    <input type="text" name="username" required autofocus placeholder="Contoh: 20241001">
                    <div class="form-hint">Gunakan NIM sebagai username</div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required placeholder="Minimal 6 karakter">
                        <div class="form-hint">Gunakan kombinasi huruf dan angka</div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password *</label>
                        <input type="password" name="confirm_password" required placeholder="Ulangi Password">
                    </div>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" required placeholder="Nama lengkap sesuai KTM">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="20241001@mhs.unesa.ac.id">
                    <div class="form-hint">Gunakan email aktif</div>
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="tel" name="no_hp" placeholder="081234567890">
                    <div class="form-hint">Nomor WhatsApp aktif</div>
                </div>

                <button type="submit" class="btn-register">📝 Daftar Sekarang</button>

            </form>

            <div class="login-link">
                <p>Sudah punya akun? <a href="index.php">Login di sini</a></p>
            </div>

        </div>
    </div>
</div>

</body>
</html>
