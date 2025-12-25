<?php
require_once 'config.php';
requireLogin();

$mahasiswa = getMahasiswaData();

// Jika tidak ada data atau status nonaktif, logout
if (!$mahasiswa || $mahasiswa['status'] !== 'aktif') {
    logoutUser();
}

// ==== PERBAIKAN: GUNAKAN KEY YANG BENAR DARI DATABASE ====
$nama = $mahasiswa['nama_lengkap'] ?? 'Tidak tersedia';
$nim = $mahasiswa['username'] ?? 'Tidak tersedia'; // PERHATIAN: di database kolom NIM disebut 'username'
$email = $mahasiswa['email'] ?? 'Tidak tersedia';
$role = $mahasiswa['role'] ?? 'mahasiswa';
$status = $mahasiswa['status'] ?? 'aktif';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang UKM - UKM UNESA</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<?php include __DIR__ . '/partials/header.php'; ?>

  <!-- Popular UKM Categories Section (GRID DI ATAS) -->
  <section class="about-header">
    <h2 class="page-title">Tentang Platform UKM UNESA</h2>
    <p class="page-subtitle">Membangun ekosistem UKM yang lebih kuat dan terhubung</p>
  </section>

  <!-- Popular UKM Categories Section (GRID DI ATAS) -->
  <section class="popular-section" id="popular">
    <h2 class="kategori-title">KATEGORI UKM</h2>

    <div class="card-container">
      <a href="ukm-list.php#olahraga" class="ukm-card">
        <img src="gambar/olahraga.jpg" alt="UKM Olahraga">
        <div class="card-text">  
          <h3>UKM Olahraga</h3>
          <p>Wadah bagi mahasiswa yang ingin menyalurkan bakat dan minat dalam bidang olahraga seperti futsal, basket, tenis, dan menembak.</p>
        </div>
      </a>
      <a href="ukm-list.php#beladiri" class="ukm-card">
        <img src="gambar/beladiri.jpg" alt="UKM Bela Diri">
        <div class="card-text">
          <h3>UKM Bela Diri</h3>
          <p>Tempat untuk mengasah kemampuan bela diri serta membentuk kedisiplinan dan mental juang melalui karate, taekwondo, hapkido, dan perisai diri.</p>
        </div>
      </a>
      <a href="ukm-list.php#kerohanian" class="ukm-card">
        <img src="gambar/kerohanian.jpg" alt="UKM Kerohanian">
        <div class="card-text">
          <h3>UKM Kerohanian</h3>
          <p>Membangun nilai spiritual dan kebersamaan antar umat beragama melalui UKM Kerohanian Islam, Katolik, Protestan, dan Hindu.</p>
        </div>
      </a>
      <a href="ukm-list.php#peminatan" class="ukm-card">
        <img src="gambar/peminatan.jpg" alt="UKM Peminatan">
        <div class="card-text">
          <h3>UKM Peminatan</h3>
          <p>UKM yang mengembangkan minat khusus seperti fotografi, ilmiah mahasiswa, massase, dan resimen mahasiswa.</p>
        </div>
      </a>
    </div>
  </section>

  <!-- Join Section - SECTION BARU -->
  <section class="join-section">
    <div class="join-header">
      <h2>Tertarik Bergabung dengan UKM?</h2>
      <p>Bergabunglah dengan ribuan mahasiswa lainnya dan kembangkan potensi diri Anda melalui berbagai kegiatan UKM di UNESA</p>
    </div>

    <!-- Benefits Grid -->
    <div class="benefits-grid">
      <div class="benefit-item">
        <div class="benefit-icon">
          <i class="fas fa-certificate"></i>
        </div>
        <h4>Pengembangan Diri</h4>
        <p>Asah soft skill dan hard skill melalui berbagai kegiatan dan pelatihan yang terstruktur</p>
      </div>

      <div class="benefit-item">
        <div class="benefit-icon">
          <i class="fas fa-users"></i>
        </div>
        <h4>Jaringan Luas</h4>
        <p>Bangun relasi dengan mahasiswa dari berbagai fakultas dan tingkatan</p>
      </div>

      <div class="benefit-item">
        <div class="benefit-icon">
          <i class="fas fa-trophy"></i>
        </div>
        <h4>Prestasi & Kompetisi</h4>
        <p>Kesempatan mengikuti kompetisi tingkat regional hingga nasional</p>
      </div>

      <div class="benefit-item">
        <div class="benefit-icon">
          <i class="fas fa-calendar-check"></i>
        </div>
        <h4>Event & Kegiatan</h4>
        <p>Ikuti berbagai event menarik dan jadikan pengalaman kampus lebih berkesan</p>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
      <p class="cta-text">Siap untuk bergabung dan berkembang bersama?</p>
      <a href="daftar_ukm.php" class="cta-button">
        <i class="fas fa-user-plus"></i> Daftar UKM Sekarang
      </a>
      <p class="cta-note">Proses pendaftaran mudah dan cepat, hanya perlu beberapa menit!</p>
    </div>
  </section>

  <script src="script.js"></script>
</body>
<?php include __DIR__ . '/partials/footer.php'; ?>
</html>