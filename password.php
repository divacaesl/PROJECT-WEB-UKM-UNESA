<?php
require_once 'config.php';

$error   = '';
$success = '';
$showOtp = false;

/* =========================
   CEK NIM/USERNAME & BUAT OTP
========================= */
if (isset($_POST['cek_nim'])) {
    $username = sanitize($_POST['username'] ?? '');

    if ($username === '') {
        $error = 'NIM wajib diisi!';
    } else {
        $user = getUserByUsername($username);

        if (!$user) {
            $error = 'NIM tidak terdaftar!';
        } else {
            $otp = rand(100000, 999999);

            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_otp']     = $otp;
            $_SESSION['otp_expired']   = time() + 300; // 5 menit

            $showOtp = true;
        }
    }
}

/* =========================
   STEP 2: VERIFIKASI OTP
========================= */
if (isset($_POST['reset_password'])) {
    $otpInput = $_POST['otp'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (time() > ($_SESSION['otp_expired'] ?? 0)) {
        $error = 'OTP sudah kedaluwarsa!';
    } elseif ($otpInput != ($_SESSION['reset_otp'] ?? '')) {
        $error = 'OTP salah!';
    } elseif ($password !== $confirm) {
        $error = 'Password tidak cocok!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    } else {
        // DEMO: plaintext (mengikuti sistem login-mu)
        updatePasswordById($_SESSION['reset_user_id'], $password);

        unset(
            $_SESSION['reset_user_id'],
            $_SESSION['reset_otp'],
            $_SESSION['otp_expired']
        );

        $success = 'Password berhasil diubah. Silakan login.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - UKM UNESA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<div class="card">

    <div class="header">
        <h2>Lupa Password</h2>
        <p>Sistem Informasi UKM UNESA</p>
    </div>

    <div class="body">

        <?php if ($error): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>

        <?php if ($showOtp && !$success): ?>

            <div class="otp-box">
                OTP DEMO: <?= $_SESSION['reset_otp'] ?>
            </div>

            <form method="POST">
                <input type="text" name="otp" placeholder="Masukkan OTP" required>
                <input type="password" name="password" placeholder="Password baru" required>
                <input type="password" name="confirm_password" placeholder="Ulangi password" required>
                <button name="reset_password">Simpan Password</button>
            </form>

        <?php elseif (!$success): ?>

            <form method="POST">
                <input type="text" name="username" placeholder="Masukkan NIM" required autofocus>
                <button name="cek_nim">🔑 Generate OTP</button>
            </form>

        <?php endif; ?>

        <p style="text-align:center;margin-top:15px">
            <a href="index.php">← Kembali ke Login</a>
        </p>

    </div>

</div>

</body>
</html>

