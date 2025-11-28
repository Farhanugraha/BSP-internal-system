<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. BSP Approval System - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1f2744;
            --primary-light: #2c3760;
            --secondary-color: #28a745;
            --secondary-hover: #218838;
            --accent-color: #fdb913;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --text-light: #f8f9fa;
            --text-dark: #212529;
            --gray-color: #6c757d;
            --border-color: rgba(255, 255, 255, 0.1);
            --body-font: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--body-font);
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        /* Navbar Styles */
        .navbar-bsp {
            background-color: var(--primary-color);
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
            font-family: var(--body-font);
        }

        .navbar-bsp.scrolled {
            padding: 0.7rem 1rem;
        }

        .navbar-bsp .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-bsp .navbar-brand img {
            height: 40px;
            transition: all 0.3s ease;
        }

        .navbar-bsp .navbar-brand span {
            font-weight: 700;
            color: var(--text-light);
            font-size: 1.2rem;
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .navbar-bsp .navbar-brand span small {
            font-size: 0.75rem;
            opacity: 0.8;
            font-weight: 400;
        }

        .navbar-bsp .navbar-toggler {
            border: none;
            padding: 0;
            color: var(--text-light);
        }

        .navbar-bsp .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-bsp .navbar-nav .nav-item {
            margin-left: 0.5rem;
        }

        .navbar-bsp .navbar-nav .nav-link {
            color: var(--text-light);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-bsp .navbar-nav .nav-link i {
            margin-right: 7px;
        }

        .navbar-bsp .navbar-nav .nav-link:hover,
        .navbar-bsp .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--secondary-color);
        }

        .navbar-bsp .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        .navbar-bsp .dropdown-menu {
            background-color: var(--primary-light);
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            margin-top: 10px;
            padding: 0.5rem;
        }

        .navbar-bsp .dropdown-item {
            color: var(--text-light);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .navbar-bsp .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--secondary-color);
        }

        .navbar-bsp .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .navbar-bsp .dropdown-toggle::after {
            margin-left: 0.5rem;
            vertical-align: middle;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .user-welcome {
            color: var(--text-light);
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .navbar-profile-dropdown .dropdown-toggle {
            background: transparent;
            border: none;
            color: var(--text-light);
            display: flex;
            align-items: center;
        }

        .navbar-profile-dropdown .dropdown-toggle:focus {
            box-shadow: none;
        }

        .navbar-profile-dropdown .dropdown-toggle::after {
            display: none;
        }

        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            background-color: var(--accent-color);
            color: var(--primary-color);
            font-size: 0.7rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
        }

        .notification-icon {
            position: relative;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            transition: all 0.3s ease;
        }

        .notification-icon:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-nav-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Main Content Styles */
        .main-content {
            padding-top: 90px;
            padding-bottom: 2rem;
        }

        /* Responsive Navbar */
        @media (max-width: 992px) {
            .navbar-bsp .navbar-collapse {
                background-color: var(--primary-color);
                padding: 1rem;
                border-radius: 8px;
                margin-top: 0.5rem;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            }

            .navbar-bsp .navbar-nav .nav-item {
                margin-left: 0;
                margin-bottom: 0.5rem;
            }

            .navbar-bsp .navbar-nav .nav-link.active::after {
                display: none;
            }

            .navbar-nav-right {
                margin-top: 1rem;
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .user-welcome {
                flex-direction: column;
                align-items: flex-start;
            }

            .user-avatar {
                margin-bottom: 0.5rem;
            }
        }

        @media (max-width: 576px) {
            .navbar-bsp .navbar-brand span {
                font-size: 1rem;
            }

            .navbar-bsp .navbar-brand span small {
                font-size: 0.65rem;
            }

            .navbar-bsp .navbar-brand img {
                height: 35px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-bsp">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand" href="dashboardadmin.php">
                <img src="../img/logo.png" alt="PT. BSP Logo">
                <span>
                    PT. BSP
                    <small>APPROVAL SISTEM</small>
                </span>
            </a>

            <!-- Responsive Navbar Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarBsp" aria-controls="navbarBsp" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarBsp">
                <!-- Admin Navigation Links -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'dashboardadmin.php') ? 'active' : '' ?>" href="dashboardadmin.php">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'daftar_user.php') ? 'active' : '' ?>" href="daftar_user.php">
                            <i class="fas fa-users"></i> Manajemen User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($current_page == 'rekap.php') ? 'active' : '' ?>" href="rekap.php">
                            <i class="fas fa-chart-bar"></i> Rekap Data
                        </a>
                    </li>
                </ul>

                <!-- Right Side Navigation -->
                <!-- <div class="navbar-nav-right"> -->
                <!-- Notifications -->
                <!-- <div class="dropdown me-3">
                        <a href="notifikasi.php" class="notification-icon dropdown-toggle" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">5</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="width: 300px;">
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="me-2 text-success"><i class="fas fa-user-plus"></i></div>
                                        <div>
                                            <p class="mb-0 fw-medium">Pengguna baru terdaftar</p>
                                            <small class="text-muted">2 menit yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="me-2 text-warning"><i class="fas fa-exclamation-triangle"></i></div>
                                        <div>
                                            <p class="mb-0 fw-medium">Peringatan kapasitas database</p>
                                            <small class="text-muted">30 menit yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="me-2 text-info"><i class="fas fa-sync"></i></div>
                                        <div>
                                            <p class="mb-0 fw-medium">Sistem telah diperbarui</p>
                                            <small class="text-muted">1 jam yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="me-2 text-danger"><i class="fas fa-exclamation-circle"></i></div>
                                        <div>
                                            <p class="mb-0 fw-medium">Error saat melakukan backup</p>
                                            <small class="text-muted">3 jam yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex align-items-start">
                                        <div class="me-2 text-primary"><i class="fas fa-file-alt"></i></div>
                                        <div>
                                            <p class="mb-0 fw-medium">Laporan bulanan siap diunduh</p>
                                            <small class="text-muted">5 jam yang lalu</small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-center text-primary" href="notifikasi.php">
                                    <small>Lihat Semua Notifikasi</small>
                                </a>
                            </li>
                        </ul>
                    </div> -->

                <!-- User Account -->
                <div class="user-welcome me-3 d-none d-lg-flex">
                    <span>Selamat Datang, <b>Admin</b></span>
                </div>
                <div class="dropdown navbar-profile-dropdown">
                    <button class="dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../img/profil.png" alt="Admin Avatar" class="user-avatar">
                        <i class="fas fa-chevron-down ms-1 d-none d-lg-inline-block"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="profile_admin.php">
                                <i class="fas fa-user"></i>Profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="pengaturan.php">
                                <i class="fas fa-cog"></i>Pengaturan
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="../index.php">
                                <i class="fas fa-sign-out-alt"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        </div>
    </nav>

    <!-- Navbar spacer - to prevent content from hiding behind fixed navbar -->
    <div style="height: 76px;"></div>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-bsp');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>

</html>