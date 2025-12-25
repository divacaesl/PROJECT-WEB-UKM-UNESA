<?php
require_once 'config.php';
requireLogin();

/* ===== BLOK AKSES LANGSUNG ===== */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('contact.php?status=error');
    exit;
}

/* ===== AMBIL DATA ===== */
$pesan = trim($_POST['pesan'] ?? '');
$mahasiswa_id = (int) ($_SESSION['mhs_id'] ?? 0);

/* ===== VALIDASI ===== */
if ($mahasiswa_id === 0 || $pesan === '') {
    redirect('contact.php?status=error');
    exit;
}

/* ===== SIMPAN ===== */
$pesan = escape($pesan);

$sql = "INSERT INTO kontak_pesan (mahasiswa_id, pesan)
        VALUES ($mahasiswa_id, '$pesan')";

if (query($sql)) {
    redirect('contact.php?status=success');
    exit;
} else {
    redirect('contact.php?status=error');
    exit;
}
