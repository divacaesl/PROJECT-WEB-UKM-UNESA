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

</head>
<body>



  <!-- HEADER -->
  <!-- Header Hero Section -->
  <section class="hero-section">
    <div class="hero-content">
      <h1 class="hero-title">Daftar Unit Kegiatan Mahasiswa UNESA</h1>
      <p class="hero-subtitle">Berbagai kategori UKM untuk menyalurkan minat, bakat, dan potensi mahasiswa</p>
      
      <!-- Stats Section -->
      <div class="stats-container">
        <div class="stat-item">
          <div class="stat-number">16+</div>
          <div class="stat-label">UKM Aktif</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <div class="stat-number">4</div>
          <div class="stat-label">Kategori</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <div class="stat-number">500+</div>
          <div class="stat-label">Anggota</div>
        </div>
      </div>

      <!-- Quick Filter Pills -->
      <div class="filter-container">
        <button class="filter-pill active" data-filter="all">
          <i class="fas fa-th"></i> Semua
        </button>
        <button class="filter-pill" data-filter="olahraga">
          <i class="fas fa-futbol"></i> Olahraga
        </button>
        <button class="filter-pill" data-filter="beladiri">
          <i class="fas fa-hand-rock"></i> Bela Diri
        </button>
        <button class="filter-pill" data-filter="kerohanian">
          <i class="fas fa-pray"></i> Kerohanian
        </button>
        <button class="filter-pill" data-filter="peminatan">
          <i class="fas fa-camera"></i> Peminatan
        </button>
      </div>
    </div>
  </section>

  <!-- =====================================================
       🏅 UKM OLAHRAGA
  ====================================================== -->
  <section id="olahraga" class="ukm-category">
    <h2>🏅 UKM OLAHRAGA</h2>

    <!-- SOFTBALL -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/SOFTBALL1.jpg" alt="Softball UNESA">
          <img src="gambar/SOFTBALL2.jpg" alt="Softball UNESA">
          <img src="gambar/SOFTBALL3.jpg" alt="Softball UNESA">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Softball UNESA</h3>
        <p>UKM Softball UNESA menjadi wadah bagi mahasiswa yang memiliki minat di bidang olahraga softball. Melalui kegiatan latihan terarah, UKM ini membentuk karakter sportif, tangguh, dan kompak dalam permainan beregu yang membutuhkan strategi dan ketepatan tinggi.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan mingguan teknik dan fisik di lapangan UNESA.</p>
        <p>2. Sparing dengan universitas dan klub softball lain.</p>
        <p>3. Keikutsertaan dalam turnamen regional dan nasional.</p>
        <p>4. Pelatihan anggota baru dan pembinaan atlet berprestasi.</p>
        <p>5. Event internal dan lomba antar fakultas setiap tahun.</p>
        <br>
        <h4>Contact</h4>
         <a href="https://www.instagram.com/softball.unesa" target="_blank" class="ig-icon">
         <i class="fa-brands fa-instagram"></i>
         </a>

      </div>
    </div>

    <!-- BASKET -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/BASKET1.jpg" alt="Basket UNESA">
          <img src="gambar/BASKET2.jpg" alt="Basket UNESA">
          <img src="gambar/BASKET3.jpg" alt="Basket UNESA">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Basket UNESA</h3>
        <p>UKM Basket UNESA merupakan wadah bagi mahasiswa Universitas Negeri Surabaya yang memiliki minat dan bakat di bidang olahraga bola basket. UKM ini berkomitmen mengembangkan kemampuan teknis, taktis, dan sportivitas anggota sekaligus mempererat solidaritas melalui kegiatan positif dan kompetitif.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan rutin mingguan (teknik, fisik, strategi).</p>
        <p>2. Sparing antar fakultas dan universitas lain.</p>
        <p>3. Keikutsertaan dalam turnamen internal dan eksternal.</p>
        <p>4. Pelatihan dan regenerasi anggota baru.</p>
        <p>5. Event tahunan “UNESA Basketball Cup”.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/timbasketunesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>

    <!-- CATUR -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/CATUR1.jpg" alt="Catur UNESA">
          <img src="gambar/CATUR2.jpg" alt="Catur UNESA">
          <img src="gambar/CATUR3.jpg" alt="Catur UNESA">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Catur UNESA</h3>
        <p>UKM Catur UNESA menjadi wadah pengembangan kemampuan berpikir strategis dan ketelitian bagi mahasiswa yang mencintai olahraga intelektual ini. Melalui pembinaan rutin, anggota dilatih agar mampu berpikir cepat, tepat, dan sportif dalam setiap pertandingan.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan rutin dan analisis permainan setiap minggu.</p>
        <p>2. Oprec dan pelatihan dasar bagi anggota baru.</p>
        <p>3. Turnamen internal dan sparing antarkampus.</p>
        <p>4. Keikutsertaan dalam POMDA, POMNAS, dan kejuaraan nasional.</p>
        <p>5. Seminar dan workshop strategi catur tingkat lanjut.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/catur_unesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>

    <!-- BADMINTON -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/BADMINTON1.jpg" alt="Badminton UNESA">
          <img src="gambar/BADMINTON2.jpg" alt="Badminton UNESA">
          <img src="gambar/BADMINTON3.jpg" alt="Badminton UNESA">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Badminton UNESA</h3>
        <p>UKM Badminton UNESA merupakan wadah bagi mahasiswa yang gemar bermain bulu tangkis untuk mengembangkan potensi, teknik, serta semangat kompetitif. Melalui latihan rutin dan kejuaraan, UKM ini membentuk mahasiswa yang disiplin dan sportif.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan rutin 2–3 kali seminggu di GOR kampus.</p>
        <p>2. Sparing dan pertandingan persahabatan dengan universitas lain.</p>
        <p>3. Keikutsertaan dalam “UNESA Badminton Championship”.</p>
        <p>4. Pembinaan atlet dan perekrutan anggota baru.</p>
        <p>5. Gathering dan kegiatan kebersamaan antar anggota.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/ukmbadmintonunesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>
  </section>

  <!-- =====================================================
       🥋 UKM BELA DIRI
  ====================================================== -->
  <section id="beladiri" class="ukm-category">
    <h2>🥋 UKM BELA DIRI</h2>

    <!-- PERISAI DIRI -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/PD1.jpg" alt="Perisai Diri">
          <img src="gambar/PD2.jpg" alt="Perisai Diri">
          <img src="gambar/PD3.jpg" alt="Perisai Diri">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Perisai Diri UNESA</h3>
        <p>UKM Perisai Diri UNESA menjadi wadah pelestarian bela diri asli Indonesia yang memadukan keindahan gerak dengan kekuatan pertahanan diri. Filosofinya menanamkan ketenangan, fokus, dan kebijaksanaan dalam menghadapi setiap tantangan kehidupan.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan rutin jurus dasar dan lanjutan.</p>
        <p>2. Ujian tingkat dan pelatihan sabuk.</p>
        <p>3. Partisipasi dalam kejuaraan silat regional dan nasional.</p>
        <p>4. Pelatihan bela diri tradisional Nusantara.</p>
        <p>5. Promosi budaya bela diri melalui expo dan demonstrasi kampus.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/perisaidiriunesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>

    <!-- HAPKIDO -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/HAPKIDO1.jpg" alt="Hapkido">
          <img src="gambar/HAPKIDO2.jpg" alt="Hapkido">
          <img src="gambar/HAPKIDO3.jpg" alt="Hapkido">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Hapkido UNESA</h3>
        <p>UKM Hapkido UNESA merupakan wadah bagi mahasiswa yang ingin mempelajari bela diri asal Korea yang menekankan keseimbangan tubuh, kelincahan, dan pengendalian diri. Latihan menggabungkan kekuatan fisik dengan teknik kuncian dan lemparan yang efektif.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan fisik dan teknik dasar setiap minggu.</p>
        <p>2. Ujian kenaikan sabuk dan pelatihan bersama antaruniversitas.</p>
        <p>3. Keikutsertaan dalam seminar bela diri dan kejuaraan nasional.</p>
        <p>4. Workshop teknik pertahanan diri untuk umum.</p>
        <p>5. Latihan bersama komunitas Hapkido Jawa Timur.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/hapkido_unesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>

    <!-- TAEKWONDO -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/TK1.jpg" alt="Taekwondo">
          <img src="gambar/TK2.jpg" alt="Taekwondo">
          <img src="gambar/TK3.jpg" alt="Taekwondo">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Taekwondo UNESA</h3>
        <p>UKM Taekwondo UNESA melatih mahasiswa dalam seni bela diri modern asal Korea dengan fokus pada teknik tendangan cepat dan disiplin mental. Melalui latihan intensif, anggota dilatih menjadi pribadi yang kuat, tangguh, dan berkarakter.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan teknik dasar dan sparring rutin.</p>
        <p>2. Ujian sabuk dan sertifikasi tingkat.</p>
        <p>3. Keikutsertaan dalam turnamen antaruniversitas.</p>
        <p>4. Pelatihan gabungan antar daerah.</p>
        <p>5. Pelatihan bela diri untuk mahasiswa baru.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/taekwondo_unesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>

    <!-- KARATE -->
    <div class="ukm-item">
      <div class="carousel">
        <div class="ukm-gallery">
          <img src="gambar/KARATE1.jpg" alt="Karate">
          <img src="gambar/KARATE2.jpg" alt="Karate">
          <img src="gambar/KARATE3.jpg" alt="Karate">
        </div>
        <button class="carousel-btn prev">‹</button>
        <button class="carousel-btn next">›</button>
        <div class="carousel-dots"></div>
      </div>
      <div class="ukm-info">
        <h3>UKM Karate UNESA</h3>
        <p>UKM Karate UNESA menjadi tempat bagi mahasiswa yang ingin mengasah disiplin, kekuatan, dan ketenangan batin melalui seni bela diri Jepang. Latihan difokuskan pada keseimbangan teknik pukulan, tendangan, dan kata dengan filosofi sportivitas.</p>
        <br>
        <h4>Kegiatan Rutin</h4>
        <p>1. Latihan teknik dasar dan kata setiap minggu.</p>
        <p>2. Ujian kenaikan sabuk dan pelatihan intensif.</p>
        <p>3. Turnamen antaruniversitas dan kompetisi nasional.</p>
        <p>4. Workshop bela diri bersama pelatih profesional.</p>
        <p>5. Kegiatan sosial dan promosi UKM di kampus.</p>
        <br>
        <h4>Contact</h4>
        <a href="https://www.instagram.com/karateunesa" target="_blank" class="ig-icon">
        <i class="fa-brands fa-instagram"></i>
        </a> 
      </div>
    </div>
  </section>

  <!-- =====================================================
         🙏 UKM KEROHANIAN
    ====================================================== -->
    <section id="kerohanian" class="ukm-category">
      <h2>🙏 UKM KEROHANIAN</h2>

      <!-- HINDU -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/HINDU1.jpg" alt="Hindu">
            <img src="gambar/HINDU2.jpg" alt="Hindu">
            <img src="gambar/HINDU3.jpg" alt="Hindu">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Hindu UNESA</h3>
          <p>Wadah pembinaan rohani mahasiswa Hindu untuk memperdalam ajaran dharma, spiritualitas, dan kebersamaan. UKM ini mengembangkan toleransi dan nilai kemanusiaan dalam lingkungan kampus.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Satsang dan diskusi keagamaan mingguan.</p>
          <p>2. Perayaan hari besar Hindu seperti Saraswati dan Nyepi.</p>
          <p>3. Bakti sosial dan kegiatan lingkungan.</p>
          <p>4. Meditasi dan pembinaan rohani mahasiswa.</p>
          <p>5. Kegiatan lintas agama mempererat toleransi.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/ukkhunesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- PROTESTAN -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/UKKP1.jpg" alt="Protestan">
            <img src="gambar/UKKP2.jpg" alt="Protestan">
            <img src="gambar/UKKP3.jpg" alt="Protestan">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Protestan UNESA</h3>
          <p>Wadah pengembangan iman mahasiswa Kristen Protestan melalui ibadah, pelayanan, dan pembinaan karakter rohani. UKM ini mendorong pertumbuhan iman dan solidaritas antar mahasiswa.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Ibadah dan persekutuan mingguan.</p>
          <p>2. Diskusi Alkitab dan pendalaman iman.</p>
          <p>3. Pelayanan sosial dan kegiatan kemanusiaan.</p>
          <p>4. Perayaan Natal dan Paskah bersama.</p>
          <p>5. Pelatihan kepemimpinan rohani mahasiswa.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/uk3p_unesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- ISLAM -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/ISLAM1.jpg" alt="Islam">
            <img src="gambar/ISLAM2.jpg" alt="Islam">
            <img src="gambar/ISLAM3.jpg" alt="Islam">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Islam UNESA</h3>
          <p>Wadah bagi mahasiswa muslim untuk memperdalam ilmu agama, memperkuat ukhuwah, dan membangun akhlak melalui kegiatan keagamaan dan sosial kampus.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Kajian dan diskusi keislaman mingguan.</p>
          <p>2. Bimbingan tilawah dan tahsin Al-Qur’an.</p>
          <p>3. Kegiatan sosial dan santunan masyarakat.</p>
          <p>4. Pesantren kilat dan mentoring rohani.</p>
          <p>5. Peringatan hari besar Islam di kampus.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/ukkiunesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- KATOLIK -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/KATOLIK1.jpg" alt="Katolik">
            <img src="gambar/KATOLIK2.jpg" alt="Katolik">
            <img src="gambar/KATOLIK3.jpg" alt="Katolik">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Katolik UNESA</h3>
          <p>Tempat pembinaan iman dan pelayanan mahasiswa Katolik untuk menumbuhkan kasih, persaudaraan, dan semangat pengabdian di kampus.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Misa dan doa bersama mingguan.</p>
          <p>2. Pendalaman iman dan refleksi rohani.</p>
          <p>3. Kegiatan sosial dan bakti mahasiswa.</p>
          <p>4. Perayaan Natal dan Paskah bersama komunitas Katolik.</p>
          <p>5. Retret dan pembinaan rohani tahunan.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/kmkunesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>
    </section>

  <!-- =====================================================
         🎨 UKM PEMINATAN
    ====================================================== -->
    <section id="peminatan" class="ukm-category">
      <h2>🎨 UKM PEMINATAN</h2>

      <!-- FOTOGRAFI -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/AFO1.jpg" alt="Fotografi">
            <img src="gambar/AFO2.jpg" alt="Fotografi">
            <img src="gambar/AFO3.jpg" alt="Fotografi">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Aktivitas Fotografi UNESA</h3>
          <p>Wadah mahasiswa yang mengembangkan kreativitas visual melalui seni fotografi dan media visual. Mengajarkan teknik, komposisi, dan storytelling visual yang berkesan.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Workshop fotografi dasar dan lanjutan.</p>
          <p>2. Hunting foto tematik di dalam dan luar kampus.</p>
          <p>3. Pameran hasil karya mahasiswa.</p>
          <p>4. Dokumentasi acara kampus.</p>
          <p>5. Pelatihan editing dan lomba foto tahunan.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/afo_aktifitasfotografi" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- ILMIAH MAHASISWA -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/UKIM1.jpg" alt="Ilmiah Mahasiswa">
            <img src="gambar/UKIM2.jpg" alt="Ilmiah Mahasiswa">
            <img src="gambar/UKIM3.jpg" alt="Ilmiah Mahasiswa">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Ilmiah Mahasiswa UNESA (UKIM)</h3>
          <p>Pusat kegiatan penelitian dan inovasi mahasiswa di bidang ilmiah. UKIM menumbuhkan kreativitas, logika berpikir, serta kontribusi nyata melalui karya tulis dan riset.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Pelatihan karya tulis ilmiah dan metodologi riset.</p>
          <p>2. Seminar nasional dan diskusi ilmiah.</p>
          <p>3. Pembinaan tim PKM dan lomba penelitian.</p>
          <p>4. Pendampingan publikasi jurnal mahasiswa.</p>
          <p>5. Workshop proposal hibah riset mahasiswa.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/ukim_unesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- PEDULI KEMANUSIAAN -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/PEDULIKEMANUSIAAN1.jpg" alt="Peduli Kemanusiaan">
            <img src="gambar/PEDULIKEMANUSIAAN2.jpg" alt="Peduli Kemanusiaan">
            <img src="gambar/PEDULIKEMANUSIAAN3.jpg" alt="Peduli Kemanusiaan">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Peduli Kemanusiaan UNESA</h3>
          <p>Bergerak di bidang sosial dan kemanusiaan, UKM ini mengajarkan nilai empati, solidaritas, dan tanggap terhadap situasi darurat.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Aksi donor darah dan bakti sosial.</p>
          <p>2. Pelatihan tanggap bencana dan pertolongan pertama.</p>
          <p>3. Relawan di daerah terdampak bencana.</p>
          <p>4. Edukasi kemanusiaan dan kesehatan.</p>
          <p>5. Kolaborasi sosial lintas kampus.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/pedulikemanusiaan.unesa" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>

      <!-- RADIO MUDA -->
      <div class="ukm-item">
        <div class="carousel">
          <div class="ukm-gallery">
            <img src="gambar/RADIOMUDA1.jpg" alt="Radio Muda">
            <img src="gambar/RADIOMUDA2.jpg" alt="Radio Muda">
            <img src="gambar/RADIOMUDA3.jpg" alt="Radio Muda">
          </div>
          <button class="carousel-btn prev">‹</button>
          <button class="carousel-btn next">›</button>
          <div class="carousel-dots"></div>
        </div>
        <div class="ukm-info">
          <h3>UKM Radio Muda UNESA</h3>
          <p>Wadah mahasiswa untuk belajar penyiaran, produksi konten, dan komunikasi publik. UKM ini mengasah kemampuan berbicara dan kreativitas media digital.</p>
          <br>
          <h4>Kegiatan Rutin</h4>
          <p>1. Siaran mingguan di studio kampus.</p>
          <p>2. Workshop penyiaran dan public speaking.</p>
          <p>3. Produksi konten podcast dan berita kampus.</p>
          <p>4. Liputan kolaboratif dengan UKM lain.</p>
          <p>5. Pelatihan jurnalistik dan editing audio.</p>
          <br>
          <h4>Contact</h4>
          <a href="https://www.instagram.com/ramufmsurabaya" target="_blank" class="ig-icon">
          <i class="fa-brands fa-instagram"></i>
          </a> 
        </div>
      </div>
    </section>


  <script src="carousel.js"></script>
  <script src="script.js"></script>
</body>
<?php include __DIR__ . '/partials/footer.php'; ?>
</html>