<?php
// ================== TIMEZONE ==================
date_default_timezone_set('Asia/Jakarta');
// ================== KONEKSI DB ==================
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'ukm_unesa';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Koneksi database gagal!");
}
$conn->set_charset("utf8mb4");

// ================== SESSION ==================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ================== HELPER ==================
function query($sql) {
    global $conn;
    return $conn->query($sql);
}

function escape($val) {
    global $conn;
    return $conn->real_escape_string($val);
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

// ================== CEK & UPDATE TABEL ==================
// ================== CEK & UPDATE TABEL ==================
function checkAndUpdateTable() {

    // 1. CEK APAKAH TABEL mahasiswa ADA
    $cekTabel = query("SHOW TABLES LIKE 'mahasiswa'");
    if ($cekTabel->num_rows === 0) {
        die("
            <h3>ERROR DATABASE</h3>
            <p>Tabel <b>mahasiswa</b> belum ada.</p>
            <p>Silakan jalankan file SQL di phpMyAdmin terlebih dahulu.</p>
        ");
    }

    // 2. CEK KOLOM status
    $cekStatus = query("SHOW COLUMNS FROM mahasiswa LIKE 'status'");
    if ($cekStatus->num_rows === 0) {
        query("ALTER TABLE mahasiswa ADD status VARCHAR(20) DEFAULT 'aktif'");
    }

    // 3. CEK KOLOM role
    $cekRole = query("SHOW COLUMNS FROM mahasiswa LIKE 'role'");
    if ($cekRole->num_rows === 0) {
        query("ALTER TABLE mahasiswa ADD role VARCHAR(20) DEFAULT 'mahasiswa'");
    }
}

// WAJIB DIPANGGIL
checkAndUpdateTable();

// ================== AUTH ==================
function isLoggedIn() {
    return isset($_SESSION['mhs_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        redirect('index.php');
    }
}

function logoutUser() {
    session_unset();
    session_destroy();
    redirect('index.php');
}

// ================== LOGIN ==================
function loginMahasiswa($nim, $password) {
    $nim = escape($nim);

    $sql = "SELECT * FROM mahasiswa 
            WHERE username='$nim' AND status='aktif' LIMIT 1";
    $res = query($sql);

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        // DEMO: password masih plaintext
        if ($password === $user['password']) {
            $_SESSION['mhs_id'] = $user['id'];
            $_SESSION['mhs_nim'] = $user['username'];
            $_SESSION['mhs_nama'] = $user['nama_lengkap'];
            $_SESSION['mhs_email'] = $user['email'];
            $_SESSION['mhs_role'] = $user['role'];
            $_SESSION['mhs_status'] = $user['status'];
            return true;
        }
    }
    return false;
}

// ================== REGISTRASI ==================
function registerMahasiswa($data) {
    $username = escape($data['username']);
    $password = escape($data['password']); // demo
    $nama     = escape($data['nama_lengkap']);
    $email    = escape($data['email'] ?? '');
    $no_hp    = escape($data['no_hp'] ?? '');

    if (query("SELECT id FROM mahasiswa WHERE username='$username'")->num_rows > 0) {
        return ['success'=>false,'message'=>'NIM sudah terdaftar'];
    }

    if (!empty($email)) {
        if (query("SELECT id FROM mahasiswa WHERE email='$email'")->num_rows > 0) {
            return ['success'=>false,'message'=>'Email sudah terdaftar'];
        }
    }

    $sql = "INSERT INTO mahasiswa 
            (username,password,nama_lengkap,email,no_hp,status,role)
            VALUES ('$username','$password','$nama','$email','$no_hp','aktif','mahasiswa')";

    if (query($sql)) {
        return ['success'=>true,'message'=>'Registrasi berhasil!'];
    }

    return ['success'=>false,'message'=>'Gagal registrasi'];
}

// ================== LUPA PASSWORD (WAJIB ADA) ==================
function getUserByUsername($username) {
    $username = escape($username);
    $sql = "SELECT * FROM mahasiswa WHERE username='$username' LIMIT 1";
    $res = query($sql);
    return $res->fetch_assoc();
}

function updatePasswordById($id, $newPassword) {
    $id = (int)$id;
    $newPassword = escape($newPassword);
    return query("UPDATE mahasiswa SET password='$newPassword' WHERE id=$id");
}

// ================== AMBIL DATA USER ==================
function getMahasiswaData() {
    if (!isLoggedIn()) return null;

    $id = $_SESSION['mhs_id'];
    $res = query("SELECT * FROM mahasiswa WHERE id=$id LIMIT 1");

    if ($res->num_rows === 1) {
        return $res->fetch_assoc();
    }
    return null;
}
?>
