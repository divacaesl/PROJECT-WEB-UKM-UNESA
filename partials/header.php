<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = basename($_SERVER['PHP_SELF']);

// Ambil nama dari session login
$nama_user = isset($_SESSION['mhs_nama']) ? $_SESSION['mhs_nama'] : 'Guest';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKM UNESA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* RESET & BASE */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            padding-top: 85px; /* Menghindari konten tertutup header karena position: fixed */
            background-color: #f4f4f4;
        }

        /* STICKY NAVBAR CUSTOM */
        .navbar-custom {
            background-color: #a31d37; 
            color: white;
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 85px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            position: fixed; /* Membuat header tetap di atas */
            top: 0;
            left: 0;
            z-index: 1000;
        }

        /* KIRI: BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            line-height: 1.1;
            cursor: default;
        }
        .brand i { font-size: 28px; color: #ffdb4d; }
        .brand span { font-weight: 400; font-size: 16px; opacity: 0.9; }

        /* TENGAH: NAVIGASI */
        .nav-center {
            display: flex;
            list-style: none;
            gap: 15px;
            height: 100%;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            border-bottom: 4px solid transparent;
            padding: 0 15px;
            min-width: 80px;
        }

        .nav-item i { font-size: 20px; margin-bottom: 5px; }

        .nav-item:hover, .nav-item.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-bottom: 4px solid #ffdb4d; /* Warna kuning biar kontras */
        }

        /* KANAN: USER INFO */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-meta {
            text-align: right;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
            padding-right: 15px;
        }

        .login-label {
            display: block;
            font-size: 10px;
            text-transform: uppercase;
            opacity: 0.7;
            letter-spacing: 1px;
        }

        .user-real-name {
            font-size: 14px;
            font-weight: 700;
            color: white;
        }

        .logout-btn {
            background-color: transparent;
            color: white;
            padding: 8px 16px;
            border: 1.5px solid white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 800;
            font-size: 11px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            text-transform: uppercase;
        }

        .logout-btn:hover {
            background-color: white;
            color: #a31d37;
        }

        .theme-icon {
            color: #ffdb4d;
            font-size: 18px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .theme-icon:hover { transform: rotate(20deg); }

        /* Responsive Mobile */
        @media (max-width: 992px) {
            .navbar-custom { padding: 0 15px; }
            .user-meta { display: none; }
            .nav-center { gap: 5px; }
            .nav-item { min-width: 60px; font-size: 10px; padding: 0 5px; }
        }
    </style>
</head>
<body>

<nav class="navbar-custom">
    <div class="brand">
        <i class="fa-solid fa-fire-glow"></i> 
        <div>UKM<br><span>UNESA</span></div>
    </div>

    <div class="nav-center">
        <a href="dashboard.php" class="nav-item <?= $page=='dashboard.php'?'active':'' ?>">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="ukm-list.php" class="nav-item <?= $page=='ukm-list.php'?'active':'' ?>">
            <i class="fa-solid fa-users"></i> Daftar UKM
        </a>
        <a href="about.php" class="nav-item <?= $page=='about.php'?'active':'' ?>">
            <i class="fa-solid fa-circle-info"></i> About
        </a>
        <a href="contact.php" class="nav-item <?= $page=='contact.php'?'active':'' ?>">
            <i class="fa-solid fa-paper-plane"></i> Kontak
        </a>
        <a href="profile.php" class="nav-item <?= $page=='profile.php'?'active':'' ?>">
            <i class="fa-solid fa-circle-user"></i> Profile
        </a>
    </div>

    <div class="nav-right">
        <div class="user-meta">
            <span class="login-label">Login as:</span>
            <span class="user-real-name"><?= htmlspecialchars($nama_user) ?></span>
        </div>

        <a href="logout.php" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i> LOGOUT
        </a>

        <i class="fa-solid fa-moon theme-icon" title="Toggle Dark Mode"></i>
    </div>
</nav>
<script>
const themeIcon = document.querySelector('.theme-icon');
const body = document.body;

// load mode dari localStorage
if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark-mode');
    themeIcon.classList.replace('fa-moon', 'fa-sun');
}

themeIcon.addEventListener('click', () => {
    body.classList.toggle('dark-mode');

    if (body.classList.contains('dark-mode')) {
        themeIcon.classList.replace('fa-moon', 'fa-sun');
        localStorage.setItem('theme', 'dark');
    } else {
        themeIcon.classList.replace('fa-sun', 'fa-moon');
        localStorage.setItem('theme', 'light');
    }
});
</script>

</body>
</html>