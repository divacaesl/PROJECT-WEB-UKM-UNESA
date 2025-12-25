    <!-- Footer untuk Dashboard -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-about">
                <img src="gambar/Logo.png" alt="Logo UNESA" class="footer-logo">
                <h3>UKM <span>UNESA</span></h3>
                <p>Sistem Dashboard Mahasiswa - Pusat informasi dan kegiatan UKM Universitas Negeri Surabaya.</p>
            </div>

            <div class="footer-links">
                <h4>Navigasi Dashboard</h4>
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Utama</a></li>
                    <li><a href="ukm-list.php"><i class="fas fa-list"></i> UKM List</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>
                    <li><a href="profile.php"><i class="fas fa-user"></i> Profil Saya</a></li>
                    <li><a href="contact.php"><i class="fas fa-envelope"></i> Hubungi Admin</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Bantuan & Dukungan</h4>
                <p>Email: <a href="mailto:ukmcenter@unesa.ac.id">ukmcenter@unesa.ac.id</a></p>
                <p>Telp: (031) 9944-1234</p>
                <p><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout dari Sistem</a></p>
            </div>
        </div>

        <div class="footer-bottom">
            <!-- DIPERBAIKI: Gunakan variabel $nama -->
            <p>© 2025 <strong>UKM UNESA </strong> | User: <?php echo htmlspecialchars($nama); ?> | Login: <?php echo date('d/m/Y H:i'); ?></p>
        </div>
    </footer>

    <script>
        // Auto-refresh dashboard setiap 10 menit
        setTimeout(function() {
            window.location.reload();
        }, 600000); // 10 menit = 600000 ms
        
        // Tambahkan class active ke navbar
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-links a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>