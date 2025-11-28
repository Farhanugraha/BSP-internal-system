<?php include __DIR__ . '/../includes/navbar/navbar_admin.php'; ?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        .carousel-container {
            position: relative;
            height: 100vh;
            overflow: hidden;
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
            background-color: rgba(0, 0, 0, 0.5);
            /* transparan hitam agar teks terbaca */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            flex-direction: column;
            padding: 0 20px;
        }

        .overlay-content h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .overlay-content p {
            font-size: 20px;
            font-weight: 300;
            margin-bottom: 25px;
        }

        .logo {
            width: 180px;
            margin-top: 20px;
        }

        .navbar {
            width: 100%;
            padding: 15px 30px;
            position: absolute;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            font-weight: bold;
            color: white;
            font-size: 18px;
        }

        .navbar-right .navbar-nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .navbar-right .nav-item {
            margin-left: 20px;
        }

        .navbar-right .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-right .nav-link:hover {
            color: #28a745;
            /* Hijau saat hover */
        }

        .info-section {
            background-color: white;
            padding: 60px 20px;
            text-align: center;
        }

        .info-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .info-section h2 {
            font-size: 28px;
            color: #333;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .info-section p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }

        /* Footer */
        .footer-dashboard {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 3rem 0 1.5rem;
        }

        .footer-title {
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-title:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background-color: var(--secondary-color);
            bottom: 0;
            left: 0;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-links a:before {
            content: '›';
            margin-right: 0.5rem;
            color: var(--secondary-color);
        }

        .footer-links a:hover {
            color: var(--secondary-color);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
            margin-top: 2rem;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="carousel-container">
        <div class="carousel-slide active" style="background-image: url('../img/latar 1.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 5.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 10.jpg');"></div>

        <!-- Text overlay -->
        <div class="overlay-content">
            <h1>Selamat Datang Admin!</h1>
            <p>Aplikasi Approval Surat Pesanan Barang dan Jasa</p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <img src="../img/logo.png" alt="PT. BSP Logo" style="height: 60px; margin-bottom: 1.5rem;">
                    <h4>PT. Bumi Sawindo Permai</h4>
                    <p class="mb-4">Sistem Approval Pesanan Barang dan Jasa</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 PT. Bumi Sawindo Permai. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        const slides = document.querySelectorAll('.carousel-slide');
        let currentSlide = 0;

        function showNextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(showNextSlide, 4000); // Ganti setiap 4 detik
    </script>


</body>

</html>