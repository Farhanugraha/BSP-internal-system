<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - PT. BSP Approval System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset dan variabel */
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #2d3e50;
            --accent-color: #00a896;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f0f2f5;
            color: var(--dark-color);
        }
        
        /* Header */
        .header {
            background-color: var(--secondary-color);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo img {
            width: 120px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        /* Navigation */
        .sidebar {
            background-color: var(--secondary-color);
            width: 250px;
            height: calc(100vh - 72px);
            position: fixed;
            left: 0;
            padding: 1rem 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: white;
            text-decoration: none;
            gap: 0.8rem;
            transition: var(--transition);
            border-left: 4px solid transparent;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid var(--primary-color);
        }
        
        .nav-item i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        
        .page-title {
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Notification Styles */
        .notification-controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            align-items: center;
        }
        
        .notification-filters {
            display: flex;
            gap: 0.8rem;
        }
        
        .filter-btn {
            padding: 0.6rem 1.2rem;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .filter-btn:hover:not(.active) {
            background-color: #f8f9fa;
        }
        
        .action-btns {
            display: flex;
            gap: 0.8rem;
        }
        
        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-secondary {
            background-color: #e9ecef;
            color: var(--dark-color);
        }
        
        .btn-primary:hover {
            background-color: #e85a2a;
        }
        
        .btn-secondary:hover {
            background-color: #dde2e6;
        }
        
        .notification-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 1rem;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .notification-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        
        .notification-card.unread {
            border-left: 4px solid var(--primary-color);
        }
        
        .notification-card.read {
            opacity: 0.7;
        }
        
        .notification-content {
            display: flex;
            padding: 1.2rem;
            gap: 1rem;
        }
        
        .notification-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        
        .notification-icon.user {
            background-color: #4285f4;
        }
        
        .notification-icon.warning {
            background-color: #fbbc05;
        }
        
        .notification-icon.update {
            background-color: #34a853;
        }
        
        .notification-icon.error {
            background-color: #ea4335;
        }
        
        .notification-icon.report {
            background-color: #00a896;
        }
        
        .notification-details {
            flex-grow: 1;
        }
        
        .notification-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }
        
        .notification-message {
            color: #666;
            margin-bottom: 0.8rem;
        }
        
        .notification-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #888;
        }
        
        .notification-time {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .notification-actions {
            display: flex;
            gap: 0.8rem;
        }
        
        .action-link {
            color: var(--accent-color);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .action-link:hover {
            color: #008b7d;
            text-decoration: underline;
        }
        
        .notification-footer {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 1.2rem;
            background-color: #f8f9fa;
            border-top: 1px solid #eee;
            align-items: center;
        }
        
        .notification-footer select {
            padding: 0.4rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .pagination {
            display: flex;
            gap: 0.3rem;
        }
        
        .page-item {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 4px;
            background-color: white;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .page-item.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .page-item:hover:not(.active) {
            background-color: #f0f0f0;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        .empty-icon {
            font-size: 3rem;
            color: #ccc;
            margin-bottom: 1rem;
        }
        
        .empty-text {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 1rem;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 60px;
            }
            
            .nav-item span {
                display: none;
            }
            
            .main-content {
                margin-left: 60px;
            }
            
            .notification-controls {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .notification-filters {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <img src="../img/logo.png" alt="PT. BSP Logo">
        </div>
        <div class="user-info">
            <span>Selamat Datang, Admin</span>
            <div class="user-avatar">A</div>
        </div>
    </header>
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="dashboardadmin.php" class="nav-item">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        <a href="daftar_user.php" class="nav-item">
            <i class="fas fa-users"></i>
            <span>Manajemen User</span>
        </a>
        <a href="rekap.php" class="nav-item">
            <i class="fas fa-chart-bar"></i>
            <span>Rekap Data</span>
        </a>
        <a href="notifikasi.php" class="nav-item active">
            <i class="fas fa-bell"></i>
            <span>Notifikasi</span>
        </a>
        <a href="profile_admin.php" class="nav-item">
            <i class="fas fa-user-circle"></i>
            <span>Profil</span>
        </a>
        <a href="pengaturan.php" class="nav-item">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
        <a href="../index.php.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <h1 class="page-title">
            <i class="fas fa-bell"></i> Notifikasi
        </h1>
        
        <!-- Notification Controls -->
        <div class="notification-controls">
            <div class="notification-filters">
                <button class="filter-btn active">
                    <i class="fas fa-inbox"></i> Semua
                </button>
                <button class="filter-btn">
                    <i class="fas fa-envelope"></i> Belum Dibaca
                </button>
                <button class="filter-btn">
                    <i class="fas fa-exclamation-circle"></i> Penting
                </button>
                <button class="filter-btn">
                    <i class="fas fa-users"></i> User
                </button>
                <button class="filter-btn">
                    <i class="fas fa-server"></i> Sistem
                </button>
            </div>
            
            <div class="action-btns">
                <button class="btn btn-secondary">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-sync"></i> Segarkan
                </button>
            </div>
        </div>
        
        <!-- Notification List -->
        <div class="notification-list">
            <!-- Notification Card 1 -->
            <div class="notification-card unread">
                <div class="notification-content">
                    <div class="notification-icon user">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Pengguna baru terdaftar</h3>
                        <p class="notification-message">
                            User baru dengan username "johndoe" telah mendaftar dan menunggu persetujuan.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 2 menit yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                                <a href="#" class="action-link">Tandai Dibaca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 2 -->
            <div class="notification-card unread">
                <div class="notification-content">
                    <div class="notification-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Peringatan kapasitas database</h3>
                        <p class="notification-message">
                            Kapasitas penyimpanan database Anda telah mencapai 80%. Pertimbangkan untuk membersihkan data lama.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 30 menit yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                                <a href="#" class="action-link">Tandai Dibaca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 3 -->
            <div class="notification-card unread">
                <div class="notification-content">
                    <div class="notification-icon update">
                        <i class="fas fa-sync"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Sistem telah diperbarui</h3>
                        <p class="notification-message">
                            Sistem telah berhasil diperbarui ke versi terbaru (v2.5.3). Lihat catatan rilis untuk detail perubahan.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 2 jam yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                                <a href="#" class="action-link">Tandai Dibaca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 4 -->
            <div class="notification-card unread">
                <div class="notification-content">
                    <div class="notification-icon error">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Error saat melakukan backup</h3>
                        <p class="notification-message">
                            Terjadi error saat melakukan backup otomatis. Silakan periksa log sistem untuk informasi lebih lanjut.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 5 jam yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                                <a href="#" class="action-link">Tandai Dibaca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 5 -->
            <div class="notification-card unread">
                <div class="notification-content">
                    <div class="notification-icon report">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Laporan bulanan siap diunduh</h3>
                        <p class="notification-message">
                            Laporan bulanan untuk bulan April 2025 telah selesai dibuat dan siap untuk diunduh.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 6 jam yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Unduh Laporan</a>
                                <a href="#" class="action-link">Tandai Dibaca</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 6 (Read) -->
            <div class="notification-card read">
                <div class="notification-content">
                    <div class="notification-icon update">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Maintenance terjadwal selesai</h3>
                        <p class="notification-message">
                            Maintenance terjadwal telah selesai dilakukan. Semua sistem kembali berfungsi normal.
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 1 hari yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notification Card 7 (Read) -->
            <div class="notification-card read">
                <div class="notification-content">
                    <div class="notification-icon user">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div class="notification-details">
                        <h3 class="notification-title">Perubahan hak akses</h3>
                        <p class="notification-message">
                            Hak akses untuk user "budi" telah diubah dari "Requester" menjadi "Approver".
                        </p>
                        <div class="notification-meta">
                            <div class="notification-time">
                                <i class="far fa-clock"></i> 2 hari yang lalu
                            </div>
                            <div class="notification-actions">
                                <a href="#" class="action-link">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination and Show Options -->
        <div class="notification-footer">
            <div class="show-options">
                <span>Tampilkan:</span>
                <select>
                    <option value="10">10</option>
                    <option value="25" selected>25</option>
                    <option value="50">50</option>
                    <option value="