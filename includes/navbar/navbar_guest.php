<?php
// Mendapatkan nama file halaman saat ini, misal: index.php, about.php, kontak.php
$currentPage = basename($_SERVER['PHP_SELF']);
?>


<style>
    :root {
        --primary-color: #1f2744;
        --primary-light: #2c3760;
        --secondary-color: #28a745;
        --secondary-hover: #218838;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
        --text-light: #f8f9fa;
        --text-dark: #212529;
        --body-font: 'Poppins', sans-serif;
    }

    /* Navbar Styles */
    .navbar {
        background-color: rgba(31, 39, 68, 0.9) !important;
        padding: 1rem 2rem;
        transition: all 0.3s ease;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .navbar.scrolled {
        background-color: rgba(31, 39, 68, 1) !important;
        padding: 0.7rem 2rem;
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .navbar-brand img {
        height: 40px;
        transition: all 0.3s ease;
    }

    .navbar-brand span {
        font-weight: 600;
        color: var(--text-light);
        font-size: 1.2rem;
        line-height: 1.2;
    }

    .navbar-nav .nav-item {
        margin-left: 1rem;
    }

    .navbar-nav .nav-link {
        color: var(--text-light) !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        color: var(--secondary-color) !important;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-toggler {
        border: none;
        color: var(--text-light);
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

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

    /* Button Styles */
    .btn-primary-custom {
        background-color: var(--secondary-color);
        color: var(--text-light);
        padding: 0.75rem 2rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        border: 2px solid var(--secondary-color);
        text-transform: uppercase;
        letter-spacing: 1px;
        animation: fadeInUp 1.4s ease;
    }

    .btn-primary-custom:hover {
        background-color: var(--secondary-hover);
        border-color: var(--secondary-hover);
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
    }

    /* Login Modal Styles */
    .modal-content {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background-color: var(--primary-color);
        color: var(--text-light);
        border-bottom: none;
        padding: 1.5rem;
        position: relative;
        text-align: center;
    }

    .modal-title {
        font-weight: 700;
        margin: 0 auto;
    }

    .modal-body {
        padding: 2rem;
    }

    .modal-footer {
        border-top: none;
        padding: 1.5rem 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-control {
        padding: 0.75rem 1rem 0.75rem 3rem;
        border-radius: 50px;
        border: 1px solid #ddd;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .form-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary-color);
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .hero-content h1 {
            font-size: 2rem;
        }

        .hero-content p {
            font-size: 1rem;
        }

        .navbar-collapse {
            background-color: var(--primary-color);
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .navbar-nav .nav-item {
            margin-left: 0;
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 768px) {
        .footer-column {
            margin-bottom: 2rem;
        }

        .info-card {
            margin-bottom: 2rem;
        }

        .navbar-brand span {
            font-size: 1rem;
        }

        .navbar-brand img {
            height: 35px;
        }
    }

    @media (max-width: 576px) {
        .hero-content h1 {
            font-size: 1.75rem;
        }

        .btn-primary-custom {
            padding: 0.6rem 1.5rem;
        }

        .navbar {
            padding: 0.75rem 1rem;
        }

        .navbar.scrolled {
            padding: 0.5rem 1rem;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="img/logo.png" alt="PT. BSP Logo">
            <span>PT. BUMI SAWINDO PERMAI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>s
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'index.php') echo 'active'; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'about.php') echo 'active'; ?>" href="about.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if ($currentPage == 'kontak.php') echo 'active'; ?>" href="kontak.php">Kontak</a>
                </li>
                <li class="nav-item">
                    <!-- Login modal link biasanya tidak perlu active -->
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <img src="img/logo.png" alt="PT. BSP Logo" class="me-2" style="height: 30px;">
                    <h5 class="modal-title mb-0" id="loginModalLabel">Login Sistem</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="config/login.php" method="POST">
                    <div class="form-group">
                        <i class="fas fa-user form-icon"></i>
                        <input type="text" name="username" class="form-control" placeholder="Username" required autofocus>
                    </div>
                    <div class="form-group">
                        <i class="fas fa-lock form-icon"></i>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary-custom btn-block">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#' && this.getAttribute('data-bs-toggle') !== 'modal') {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                if (targetSection) {
                    window.scrollTo({
                        top: targetSection.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
</script>