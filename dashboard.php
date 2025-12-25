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
    <title>Dashboard - UKM UNESA</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
</head>
<body class="dashboard-page <?php echo (isset($_SESSION['theme']) && $_SESSION['theme'] == 'dark') ? 'dark-mode' : ''; ?>">
<?php include __DIR__ . '/partials/header.php'; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-text">
            <!-- DITAMBAHKAN: Nama mahasiswa -->
            <h1>Selamat Datang, <?php echo htmlspecialchars($nama); ?>!</h1>
            <p>Tempat berkembangnya mahasiswa yang kreatif, inovatif, dan berprestasi.</p>
            <a href="ukm-list.php" class="btn">Lihat Daftar UKM</a>
        </div>
    </section>

    <main class="dashboard-container">
        <!-- Card 1: Informasi Utama -->
        <div class="dashboard-card">
            <h2><i class="fas fa-info-circle"></i> Informasi Mahasiswa</h2>
            
            <div class="info-grid">
                <div class="info-box">
                    <h3><i class="fas fa-id-card"></i> Data Pribadi</h3>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-hashtag"></i> NIM</div>
                        <!-- DIPERBAIKI: Gunakan variabel $nim -->
                        <div class="info-value"><?php echo htmlspecialchars($nim); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user"></i> Nama Lengkap</div>
                        <!-- DIPERBAIKI: Gunakan variabel $nama -->
                        <div class="info-value"><?php echo htmlspecialchars($nama); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-envelope"></i> Email</div>
                        <!-- DIPERBAIKI: Gunakan variabel $email -->
                        <div class="info-value"><?php echo htmlspecialchars($email); ?></div>
                    </div>
                </div>
                
                <div class="info-box">
                    <h3><i class="fas fa-cog"></i> Status Sistem</h3>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user-check"></i> Status Akun</div>
                        <div class="info-value">
                            <!-- DIPERBAIKI: Gunakan variabel $status -->
                            <?php echo ucfirst($status); ?>
                            <span class="status-badge <?php echo $status === 'aktif' ? 'status-aktif' : 'status-nonaktif'; ?>">
                                <?php echo $status === 'aktif' ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user-tag"></i> Role/Permission</div>
                        <div class="info-value">
                            <!-- DIPERBAIKI: Gunakan variabel $role -->
                            <?php echo ucfirst($role); ?>
                            <span class="role-badge"><?php echo ucfirst($role); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-clock"></i> Login Terakhir</div>
                        <div class="info-value"><?php echo date('d/m/Y H:i:s'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Kegiatan Terbaru -->
        <div class="dashboard-card">
            <h2><i class="fas fa-calendar-alt"></i> Kegiatan & Pengumuman Terbaru</h2>
            
            <div class="activities-grid">
                <div class="activity-card">
                    <h4><i class="fas fa-basketball-ball"></i> Open Recruitment UKM Basket</h4>
                    <p><strong>Tanggal:</strong> 15-20 Januari 2025</p>
                    <p><strong>Lokasi:</strong> GOR UNESA Lidah Wetan</p>
                    <p><strong>Status:</strong> <span style="color: #2e7d32;">Segera Dibuka</span></p>
                </div>
                
                <div class="activity-card">
                    <h4><i class="fas fa-camera"></i> Workshop Fotografi</h4>
                    <p><strong>Tanggal:</strong> 18 Januari 2025</p>
                    <p><strong>Lokasi:</strong> Ruang Multimedia FT UNESA</p>
                    <p><strong>Status:</strong> <span style="color: #d63384;">Pendaftaran Dibuka</span></p>
                </div>
                
                <div class="activity-card">
                    <h4><i class="fas fa-users"></i> Gathering UKM Center</h4>
                    <p><strong>Tanggal:</strong> 25 Januari 2025</p>
                    <p><strong>Lokasi:</strong> Auditorium UNESA</p>
                    <p><strong>Status:</strong> <span style="color: #0d6efd;">Akan Datang</span></p>
                </div>
            </div>
            
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                <h4><i class="fas fa-bell"></i> Notifikasi Sistem</h4>
                <p><i class="fas fa-check-circle" style="color: #2e7d32;"></i> Akun Anda aktif dan siap digunakan.</p>
                <p><i class="fas fa-info-circle" style="color: #0d6efd;"></i> Pendaftaran UKM semester genap dibuka 20 Januari.</p>
                <p><i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Pastikan data diri Anda lengkap di profil.</p>
            </div>
        </div>

        <!-- Card 3: Statistik -->
        <div class="dashboard-card">
            <h2><i class="fas fa-chart-bar"></i> Statistik & Aktivitas</h2>
            
            <div class="info-grid">
                <div class="info-box">
                    <h3><i class="fas fa-chart-line"></i> Aktivitas Anda</h3>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-sign-in-alt"></i> Login Hari Ini</div>
                        <div class="info-value"><?php echo date('H:i'); ?> WIB</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-calendar-check"></i> UKM Terdaftar</div>
                        <div class="info-value">0 UKM</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-envelope-open"></i> Pesan Terkirim</div>
                        <div class="info-value">0 Pesan</div>
                    </div>
                    <a href="daftar_ukm.php" class="btn-action" style="margin-top: 15px; display: inline-block; text-decoration: none;">
                        <i class="fas fa-plus-circle"></i> Daftar UKM Sekarang
                    </a>
                </div>
                
                <div class="info-box">
                    <h3><i class="fas fa-university"></i> Info Kampus</h3>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-users"></i> Total UKM Aktif</div>
                        <div class="info-value">16 UKM</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-user-friends"></i> Total Anggota UKM</div>
                        <div class="info-value">1,250 Mahasiswa</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label"><i class="fas fa-calendar-alt"></i> Kegiatan Bulan Ini</div>
                        <div class="info-value">8 Kegiatan</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

  <!-- TESTIMONI SECTION -->
  <section class="testimoni-section" id="testimoni">
    <div class="testimoni-header">
      <h4>SUARA MAHASISWA</h4>
      <h2>Cerita dari Anggota UKM UNESA</h2>
    </div>

    <div class="testimoni-container">
      <!-- OLAHRAGA -->
      <div class="testimoni-card">
        <p class="quote">“Lewat UKM Basket aku belajar kerja sama tim dan sportivitas di setiap pertandingan.”</p>
        <div class="profile">
          <img src="gambar/profil1.jpg" alt="Rama">
          <div class="info">
            <h4>Dyah</h4>
            <p>UKM Basket UNESA</p>
          </div>
        </div>
      </div>

      <!-- BELA DIRI -->
      <div class="testimoni-card">
        <p class="quote">“Bergabung di UKM Perisai Diri membuatku lebih disiplin dan percaya diri menghadapi tantangan.”</p>
        <div class="profile">
          <img src="gambar/profil2.jpg" alt="Dewi">
          <div class="info">
            <h4>Dewi</h4>
            <p>UKM Perisai Diri UNESA</p>
          </div>
        </div>
      </div>

      <!-- KEROHANIAN -->
      <div class="testimoni-card">
        <p class="quote">“Lewat UKM Islam UNESA aku jadi lebih aktif mengikuti kajian dan mempererat ukhuwah antar mahasiswa.”</p>
        <div class="profile">
          <img src="gambar/profil3.jpg" alt="Aulia">
          <div class="info">
            <h4>Aulia</h4>
            <p>UKM Islam UNESA</p>
          </div>
        </div>
      </div>

      <!-- PEMINATAN -->
      <div class="testimoni-card">
        <p class="quote">“Gabung di UKM Fotografi bikin aku lebih berani berekspresi dan belajar menangkap momen bermakna.”</p>
        <div class="profile">
          <img src="gambar/profil4.jpg" alt="Rafi">
          <div class="info">
            <h4>Rafi</h4>
            <p>UKM Aktivitas Fotografi UNESA</p>
          </div>
        </div>
      </div>

      <!-- ILMIAH MAHASISWA -->
      <div class="testimoni-card">
        <p class="quote">“UKM Ilmiah Mahasiswa membuka pikiranku untuk lebih aktif meneliti dan menulis karya ilmiah.”</p>
        <div class="profile">
          <img src="gambar/profil5.jpg" alt="Nanda">
          <div class="info">
            <h4>Nanda</h4>
            <p>UKM Ilmiah Mahasiswa UNESA</p>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php include __DIR__ . '/partials/footer.php'; ?>


</html>
<?php
// Catat akses dashboard ke log - DIPERBAIKI
error_log("[" . date('Y-m-d H:i:s') . "] User " . $nim . " (" . $nama . ") mengakses dashboard");
?>