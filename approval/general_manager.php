<?php
include '../config/koneksi.php';
$queryNotif = "SELECT COUNT(*) as jumlah FROM pengajuan_barang WHERE status IN ('proses_gm')";
$resultNotif = mysqli_query($conn, $queryNotif);
$dataNotif = mysqli_fetch_assoc($resultNotif);
$jumlahNotif = $dataNotif['jumlah'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Manager - Aplikasi Approval SPB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1f2744;
            --secondary-color: #28a745;
            --text-color: #333;
            --light-text: #fff;
            --border-color: #e0e0e0;
            --hover-color: #f5f5f5;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            background-color: #f8f9fa;
        }

        /* Navbar Styles */
        .navbar {
            width: 100%;
            background-color: var(--primary-color);
            padding: 15px 30px;
            position: fixed;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .navbar-left {
            display: flex;
            align-items: center;
        }

        .logo-navbar {
            height: 40px;
            margin-right: 10px;
        }

        .brand-title {
            font-weight: 700;
            color: var(--light-text);
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .navbar-right .navbar-nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .navbar-right .nav-item {
            margin-left: 30px;
            position: relative;
        }

        .navbar-right .nav-link {
            color: var(--light-text);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            font-size: 15px;
        }

        .navbar-right .nav-link i {
            margin-right: 6px;
        }

        .navbar-right .nav-link:hover {
            color: var(--secondary-color);
        }

        .nav-link.active {
            color: var(--secondary-color);
            position: relative;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--secondary-color);
            border-radius: 5px;
        }

        /* Notification Bell */
        .notification-bell {
            position: relative;
            display: inline-flex;
            margin-left: 8px;
            cursor: pointer;
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        /* Hero Section / Carousel */
        .carousel-container {
            position: relative;
            height: 100vh;
            overflow: hidden;
            margin-top: 0;
        }

        .carousel-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .overlay-content {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 10;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.4));
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            flex-direction: column;
            padding: 0 20px;
        }

        .overlay-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease;
        }

        .overlay-content p {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 30px;
            max-width: 700px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1.2s ease;
        }

        .cta-button {
            padding: 12px 30px;
            background-color: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            animation: fadeInUp 1.4s ease;
        }

        .cta-button:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }

        /* Info Section */
        .info-section {
            background-color: white;
            padding: 80px 20px;
            text-align: center;
        }

        .info-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .info-section h2 {
            font-size: 32px;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .info-section h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 3px;
            background-color: var(--secondary-color);
        }

        .info-section p {
            font-size: 16px;
            color: #555;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .feature-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }

        .feature-card {
            flex: 1;
            min-width: 250px;
            max-width: 300px;
            background-color: #fff;
            border-radius: 10px;
            padding: 30px 20px;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 40px;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        .feature-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 0;
        }

        /* Dashboard Stats Section */
        .stats-section {
            background-color: #f5f7fa;
            padding: 60px 20px;
        }

        .stats-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .stats-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 0 -15px;
        }

        .stat-card {
            flex: 1;
            min-width: 200px;
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin: 15px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            font-size: 32px;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* New Footer Style */
        .footer {
            background-color: #1f2738;
            color: white;
            padding: 40px 0 20px;
            text-align: center;
        }

        .footer-logo {
            max-width: 150px;
            margin: 0 auto 20px;
            display: block;
        }

        .footer-company {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .footer-tagline {
            font-size: 16px;
            font-weight: 400;
            margin-bottom: 30px;
        }

        .footer-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.1);
            margin: 30px auto;
            max-width: 800px;
        }

        .footer-copyright {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px;
            }

            .navbar-right .nav-item {
                margin-left: 15px;
            }

            .overlay-content h1 {
                font-size: 2.5rem;
            }

            .overlay-content p {
                font-size: 1.2rem;
            }

            .feature-cards {
                flex-direction: column;
                align-items: center;
            }

            .feature-card {
                width: 100%;
                max-width: 100%;
            }

            .stats-row {
                flex-direction: column;
            }

            .stat-card {
                width: 100%;
            }

            .footer-company {
                font-size: 20px;
            }

            .footer-tagline {
                font-size: 14px;
                padding: 0 20px;
            }
        }

        @media (max-width: 576px) {
            .navbar-right .nav-link span {
                display: none;
            }

            .navbar-right .nav-link i {
                margin-right: 0;
                font-size: 18px;
            }

            .navbar-right .nav-item {
                margin-left: 20px;
            }

            .overlay-content h1 {
                font-size: 2rem;
            }

            .overlay-content p {
                font-size: 1rem;
            }
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }

            .navbar-right {
                position: fixed;
                top: 70px;
                left: -100%;
                width: 80%;
                height: calc(100vh - 70px);
                background-color: var(--primary-color);
                transition: left 0.3s ease;
                z-index: 1000;
                padding: 20px;
            }

            .navbar-right.active {
                left: 0;
            }

            .navbar-right .navbar-nav {
                flex-direction: column;
            }

            .navbar-right .nav-item {
                margin: 15px 0;
            }

            .navbar-right .nav-link {
                font-size: 18px;
            }

            .navbar-right .nav-link span {
                display: inline-block;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-left">
                <img src="../img/logo.png" alt="Logo Superior" class="logo-navbar">
                <div class="brand-title">General Manager</div>
            </div>

            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>

            <div class="navbar-right">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../hal_approval/hal_general.php" class="nav-link">
                            <i class="fas fa-check-circle"></i>
                            <span>Permintaan</span>
                            <div class="notification-bell">
                                <i class="fas fa-bell"></i>
                                <?php if ($jumlahNotif > 0): ?>
                                    <div class="notification-count"><?= $jumlahNotif ?></div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </li>
                    <!-- <li class="nav-item">
                        <a href="../approval/dashboard_general.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Dashboard</span>
                        </a>
                    </li> -->
                    <li class="nav-item">
                        <a href="../index.php" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section / Carousel -->
    <div class="carousel-container">
        <div class="carousel-slide active" style="background-image: url('../img/latar 1.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 5.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 10.jpg');"></div>

        <!-- Text overlay -->
        <div class="overlay-content">
            <h1>Selamat Datang General Manager!</h1>
            <p>Aplikasi Approval Surat Pesanan Barang dan Jasa</p>

            <?php
            if ($jumlahNotif > 0) {
                echo "<p>Anda mempunyai <strong>$jumlahNotif</strong> pengajuan yang perlu ditinjau.</p>";
            } else {
                echo "<p>Tidak ada pengajuan yang perlu ditinjau.</p>";
            }
            ?>

            <a href="../hal_approval/hal_general.php" class="cta-button">Lihat Approval</a>
        </div>
    </div>


    <!-- Info Section -->
    <section class="info-section">
        <div class="info-container">
            <h2>Tentang Peran General Manager</h2>
            <p>Sebagai General Manager, Anda memiliki peran penting dalam mengawasi dan menyetujui pesanan barang dan jasa yang signifikan. Dengan sistem approval yang terintegrasi, Anda dapat dengan mudah meninjau permintaan, melihat riwayat approval sebelumnya, dan membuat keputusan berdasarkan data lengkap yang tersedia.</p>

            <div class="feature-cards">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h3>Approval Final</h3>
                    <p>Berikan persetujuan akhir untuk pesanan barang dan jasa yang telah melewati proses approval dari Superior dan Procurement.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Dashboard Eksekutif</h3>
                    <p>Pantau kinerja pengadaan perusahaan melalui dashboard yang komprehensif dengan visualisasi data yang jelas.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Pengawasan & Kontrol</h3>
                    <p>Pastikan seluruh proses pengadaan berjalan sesuai dengan kebijakan dan anggaran perusahaan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- New Footer -->
    <footer class="footer">
        <img src="../img/logo.png" alt="BSP Logo" class="footer-logo">
        <h2 class="footer-company">PT. Bumi Sawindo Permai</h2>
        <p class="footer-tagline">Sistem Approval Pesanan Barang dan Jasa</p>
        <div class="footer-divider"></div>
        <p class="footer-copyright">© 2025 PT. Bumi Sawindo Permai. All Rights Reserved.</p>
    </footer>

    <script>
        // Carousel Script
        const slides = document.querySelectorAll('.carousel-slide');
        let currentSlide = 0;

        function showNextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(showNextSlide, 5000); // Ganti setiap 5 detik

        // Mobile Menu Toggle
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const navbarRight = document.querySelector('.navbar-right');

        mobileMenuBtn.addEventListener('click', () => {
            navbarRight.classList.toggle('active');
            mobileMenuBtn.innerHTML = navbarRight.classList.contains('active') ?
                '<i class="fas fa-times"></i>' :
                '<i class="fas fa-bars"></i>';
        });

        // Active Nav Link
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                // Close mobile menu when link is clicked
                if (window.innerWidth <= 768) {
                    navbarRight.classList.remove('active');
                    mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        });

        // Scroll Navbar Effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.padding = '10px 30px';
                navbar.style.backgroundColor = 'rgba(31, 39, 68, 0.95)';
            } else {
                navbar.style.padding = '15px 30px';
                navbar.style.backgroundColor = 'var(--primary-color)';
            }
        });
    </script>
</body>

</html>