<?php
include 'config.php';
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim          = htmlspecialchars($_POST['nim']);
    $nama_lengkap = htmlspecialchars($_POST['nama_lengkap']);
    $angkatan     = $_POST['angkatan'];
    $prodi        = htmlspecialchars($_POST['prodi']);
    $nama_ukm     = htmlspecialchars($_POST['nama_ukm']);
    $alasan       = htmlspecialchars($_POST['alasan_mendaftar']);

    $cek = mysqli_prepare($conn, "SELECT id FROM mahasiswa WHERE username = ?");
    mysqli_stmt_bind_param($cek, "s", $nim);
    mysqli_stmt_execute($cek);
    $result = mysqli_stmt_get_result($cek);

    if (mysqli_num_rows($result) == 0) {
        $pesan = "NIM tidak terdaftar.";
    } else {
        $data = mysqli_fetch_assoc($result);
        $mahasiswa_id = $data['id'];

        $insert = mysqli_prepare($conn, "
            INSERT INTO pendaftaran_ukm
            (mahasiswa_id, nim, nama_lengkap, angkatan, prodi, nama_ukm, alasan_mendaftar)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $insert,
            "ississs",
            $mahasiswa_id,
            $nim,
            $nama_lengkap,
            $angkatan,
            $prodi,
            $nama_ukm,
            $alasan
        );

        if (mysqli_stmt_execute($insert)) {
            $pesan = "Pendaftaran UKM berhasil!";
        } else {
            $pesan = "Gagal menyimpan data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran UKM</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">
    <h2>Pendaftaran UKM</h2>

    <?php if ($pesan != ""): ?>
        <div class="pesan <?= ($pesan == 'Pendaftaran UKM berhasil!') ? 'success' : 'error' ?>">
            <?= $pesan ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap" required>

        <label>Angkatan</label>
        <input type="number" name="angkatan" required>

        <label>Program Studi</label>
        <input type="text" name="prodi" required>

        <label>Pilih UKM</label>
        <input list="ukm_list" name="nama_ukm" required>
        <datalist id="ukm_list">
            <option value="UKM Olahraga-Softball">
            <option value="UKM Olahraga-Basket">
            <option value="UKM Olahraga-Catur">
            <option value="UKM Olahraga-Badminton">
            <option value="UKM Bela Diri-Perisai Diri">
            <option value="UKM Bela Diri-Hapkido">
            <option value="UKM Bela Diri-Taekwondo">
            <option value="UKM Bela Diri-Karate">
            <option value="UKM Kerohanian-Hindu">
            <option value="UKM Kerohanian-Protestan">
            <option value="UKM Kerohanian-Islam">
            <option value="UKM Kerohanian-Katolik ">
            <option value="UKM Peminatan-Aktivitas Fotografi">
            <option value="UKM Peminatan-Ilmiah Mahasiswa">
            <option value="UKM Peminatan-Peduli Kemanusiaan">
            <option value="UKM Peminatan-Radio Muda">
        </datalist>

        <label>Alasan Mendaftar</label>
        <textarea name="alasan_mendaftar"></textarea>

        <button type="submit">Daftar UKM</button>
    </form>
</div>

</body>
</html>
