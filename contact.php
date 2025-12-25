<?php
include 'config.php';

// Inisialisasi variabel supaya tidak undefined
$nama    = "";
$email   = "";
$pesan   = "";
$success = "";
$error   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['pesan']);

    if ($nama === "" || $email === "" || $pesan === "") {
        $error = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO contact_messages (nama_lengkap, email, pesan) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Pesan berhasil terkirim. Terima kasih!";
            // Kosongkan input setelah submit sukses
            $nama = $email = $pesan = "";
        } else {
            $error = "Pesan gagal dikirim. Silakan coba lagi.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Contact | UKM UNESA</title>
     <!-- FONT AWESOME (WAJIB) -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="style.css">

</head>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<div class="content">
    <h1>Hubungi Kami</h1>
    <p>Ingin tahu lebih banyak tentang UKM UNESA? Kirim pesan melalui form berikut:</p>

    <form method="POST" class="contact-form">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
        <input type="email" name="email" placeholder="Email Aktif" required>
        <textarea name="pesan" rows="5" placeholder="Pesan Anda" required></textarea>

        <button type="submit" class="cta">
            <i class="fa-solid fa-paper-plane"></i> Kirim Pesan
        </button>
    </form>

    <?php if ($success): ?>
        <div class="message success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
