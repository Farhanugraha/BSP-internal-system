<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - PT. BSP Approval System</title>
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
        
        /* Settings Tabs */
        .settings-tabs {
            display: flex;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        
        .tab-button {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            flex: 1;
            font-size: 1rem;
            font-weight: 500;
            color: var(--dark-color);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-bottom: 3px solid transparent;
        }
        
        .tab-button:hover {
            background-color: #f8f9fa;
        }
        
        .tab-button.active {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        
        /* Settings Card */
        .settings-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #eee;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--secondary-color);
        }
        
        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.2);
        }
        
        .form-actions {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.7rem 1.5rem;
            border: none;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-secondary {
            background-color: #e9ecef;
            color: var(--dark-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #dde2e6;
        }
        
        .btn-primary:hover {
            background-color: #e85a2a;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        /* Switch */
        .switch-container {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .switch-container label {
            margin-bottom: 0;
            margin-left: 0.8rem;
        }
        
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .switch input { 
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--primary-color);
        }
        
        input:focus + .slider {
            box-shadow: 0 0 1px var(--primary-color);
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Color Picker */
        .color-options {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .color-option {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
            border: 2px solid transparent;
        }
        
        .color-option.active {
            border-color: var(--secondary-color);
            transform: scale(1.1);
        }
        
        .color-option:hover {
            transform: scale(1.1);
        }
        
        /* Table Styling */
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .user-table th,
        .user-table td {
            padding: 0.8rem 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .user-table th {
            font-weight: 600;
            color: var(--secondary-color);
            background-color: #f8f9fa;
        }
        
        .user-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background-color: #e3fcef;
            color: #00a896;
        }
        
        .status-inactive {
            background-color: #ffeeee;
            color: #dc3545;
        }
        
        .action-btn {
            padding: 0.3rem 0.6rem;
            border-radius: var(--border-radius);
            font-size: 0.8rem;
            cursor: pointer;
            background: none;
            border: 1px solid #ddd;
            transition: var(--transition);
        }
        
        .action-btn:hover {
            background-color: #f8f9fa;
        }
        
        .action-btn.edit {
            color: var(--accent-color);
        }
        
        .action-btn.delete {
            color: #dc3545;
        }
        
        /* Backup Card */
        .backup-info {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            align-items: center;
        }
        
        .backup-details span {
            display: block;
        }
        
        .backup-details .backup-date {
            font-weight: 500;
            margin-bottom: 0.3rem;
        }
        
        .backup-details .backup-size {
            font-size: 0.9rem;
            color: #666;
        }
        
        /* Danger Zone */
        .danger-zone {
            border: 1px solid #ffdddd;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            background-color: #fff8f8;
        }
        
        .danger-zone h4 {
            color: #dc3545;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .danger-zone p {
            margin-bottom: 1rem;
            font-size: 0.95rem;
            color: #666;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .settings-tabs {
                flex-direction: column;
            }
            
            .tab-button {
                border-bottom: none;
                border-left: 3px solid transparent;
                justify-content: flex-start;
            }
            
            .tab-button.active {
                border-bottom: none;
                border-left: 3px solid var(--primary-color);
            }
        }
        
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
            
            .user-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        /* Tab Content */
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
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
        <a href="profile_admin.php" class="nav-item">
            <i class="fas fa-user-circle"></i>
            <span>Profil</span>
        </a>
        <a href="pengaturan.php" class="nav-item active">
            <i class="fas fa-cog"></i>
            <span>Pengaturan</span>
        </a>
        <a href="../index.php" class="nav-item">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content">
        <h1 class="page-title">
            <i class="fas fa-cog"></i> Pengaturan Sistem
        </h1>
        
        <!-- Settings Tabs -->
        <div class="settings-tabs">
            <button class="tab-button active" data-tab="general">
                <i class="fas fa-sliders-h"></i> Umum
            </button>
            <button class="tab-button" data-tab="approval">
                <i class="fas fa-clipboard-check"></i> Alur Persetujuan
            </button>
            <button class="tab-button" data-tab="notification">
                <i class="fas fa-bell"></i> Notifikasi
            </button>
            <button class="tab-button" data-tab="user">
                <i class="fas fa-users-cog"></i> Manajemen User
            </button>
            <button class="tab-button" data-tab="backup">
                <i class="fas fa-database"></i> Backup & Restore
            </button>
        </div>
        
        <!-- General Settings Tab -->
        <div id="general" class="tab-content active">
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-building"></i> Informasi Perusahaan
                </h3>
                
                <form id="company-form">
                    <div class="form-group">
                        <label for="company-name">Nama Perusahaan</label>
                        <input type="text" id="company-name" class="form-control" value="PT. BSP">
                    </div>
                    
                    <div class="form-group">
                        <label for="company-address">Alamat Perusahaan</label>
                        <textarea id="company-address" class="form-control" rows="3">Jl. Merdeka No. 123, Palembang, Sumatera Selatan</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="company-email">Email Perusahaan</label>
                        <input type="email" id="company-email" class="form-control" value="info@ptbsp.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="company-phone">Telepon Perusahaan</label>
                        <input type="tel" id="company-phone" class="form-control" value="(0711) 123456">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
            
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-palette"></i> Tampilan Sistem
                </h3>
                
                <form id="appearance-form">
                    <div class="form-group">
                        <label>Tema Warna</label>
                        <div class="color-options">
                            <div class="color-option active" style="background-color: #ff6b35;" data-color="orange"></div>
                            <div class="color-option" style="background-color: #00a896;" data-color="teal"></div>
                            <div class="color-option" style="background-color: #3498db;" data-color="blue"></div>
                            <div class="color-option" style="background-color: #9b59b6;" data-color="purple"></div>
                            <div class="color-option" style="background-color: #e74c3c;" data-color="red"></div>
                        </div>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="dark-mode-toggle">
                            <span class="slider"></span>
                        </label>
                        <label for="dark-mode-toggle">Mode Gelap</label>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="compact-toggle" checked>
                            <span class="slider"></span>
                        </label>
                        <label for="compact-toggle">Tampilan Kompak</label>
                    </div>
                    
                    <div class="form-group">
                        <label for="font-size">Ukuran Font</label>
                        <select id="font-size" class="form-control">
                            <option value="small">Kecil</option>
                            <option value="medium" selected>Sedang</option>
                            <option value="large">Besar</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary">Reset Default</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Approval Settings Tab -->
        <div id="approval" class="tab-content">
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-clipboard-check"></i> Konfigurasi Alur Persetujuan
                </h3>
                
                <form id="approval-form">
                    <div class="form-group">
                        <label for="max-levels">Jumlah Maksimum Level Persetujuan</label>
                        <select id="max-levels" class="form-control">
                            <option value="1">1 Level</option>
                            <option value="2">2 Level</option>
                            <option value="3" selected>3 Level</option>
                            <option value="4">4 Level</option>
                            <option value="5">5 Level</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="approval-timeout">Batas Waktu Persetujuan</label>
                        <select id="approval-timeout" class="form-control">
                            <option value="24">24 Jam</option>
                            <option value="48" selected>48 Jam</option>
                            <option value="72">72 Jam</option>
                            <option value="168">1 Minggu</option>
                        </select>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="auto-escalation" checked>
                            <span class="slider"></span>
                        </label>
                        <label for="auto-escalation">Eskalasi Otomatis</label>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="skip-level">
                            <span class="slider"></span>
                        </label>
                        <label for="skip-level">Izinkan Lewati Level</label>
                    </div>
                    
                    <div class="form-group">
                        <label for="rejection-process">Proses Penolakan</label>
                        <select id="rejection-process" class="form-control">
                            <option value="restart">Mulai Ulang Proses</option>
                            <option value="previous" selected>Kembali ke Level Sebelumnya</option>
                            <option value="submitter">Kembali ke Pengaju</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Notification Settings Tab -->
        <div id="notification" class="tab-content">
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-bell"></i> Pengaturan Notifikasi
                </h3>
                
                <form id="notification-form">
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="email-notification" checked>
                            <span class="slider"></span>
                        </label>
                        <label for="email-notification">Notifikasi Email</label>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="system-notification" checked>
                            <span class="slider"></span>
                        </label>
                        <label for="system-notification">Notifikasi Sistem</label>
                    </div>
                    
                    <div class="switch-container">
                        <label class="switch">
                            <input type="checkbox" id="whatsapp-notification">
                            <span class="slider"></span>
                        </label>
                        <label for="whatsapp-notification">Notifikasi WhatsApp</label>
                    </div>
                    
                    <div class="form-group">
                        <label for="notification-frequency">Frekuensi Notifikasi</label>
                        <select id="notification-frequency" class="form-control">
                            <option value="immediate" selected>Segera</option>
                            <option value="hourly">Setiap Jam</option>
                            <option value="daily">Harian</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Acara yang Memicu Notifikasi</label>
                        
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox" id="new-request-notification" checked>
                                <span class="slider"></span>
                            </label>
                            <label for="new-request-notification">Permintaan Baru</label>
                        </div>
                        
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox" id="approval-notification" checked>
                                <span class="slider"></span>
                            </label>
                            <label for="approval-notification">Persetujuan</label>
                        </div>
                        
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox" id="rejection-notification" checked>
                                <span class="slider"></span>
                            </label>
                            <label for="rejection-notification">Penolakan</label>
                        </div>
                        
                        <div class="switch-container">
                            <label class="switch">
                                <input type="checkbox" id="comment-notification" checked>
                                <span class="slider"></span>
                            </label>
                            <label for="comment-notification">Komentar Baru</label>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-user-tag"></i> Pengaturan Peran
                </h3>
                
                <div class="form-group">
                    <label for="default-role">Peran Default untuk User Baru</label>
                    <select id="default-role" class="form-control">
                        <option value="requester" selected>Pemohon</option>
                        <option value="approver">Approver</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div class="switch-container">
                    <label class="switch">
                        <input type="checkbox" id="self-registration" checked>
                        <span class="slider"></span>
                    </label>
                    <label for="self-registration">Izinkan Pendaftaran Mandiri</label>
                </div>
                
                <div class="switch-container">
                    <label class="switch">
                        <input type="checkbox" id="admin-approval" checked>
                        <span class="slider"></span>
                    </label>
                    <label for="admin-approval">Persetujuan Admin untuk Pendaftaran Baru</label>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary">Batal</button>
                    <button type="button" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>
        
        <!-- Backup & Restore Tab -->
        <div id="backup" class="tab-content">
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-database"></i> Backup & Restore Database
                </h3>
                
                <div class="form-group">
                    <label>Jadwal Backup Otomatis</label>
                    <select class="form-control">
                        <option value="daily" selected>Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                        <option value="never">Tidak Ada</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Waktu Backup</label>
                    <input type="time" class="form-control" value="02:00">
                </div>
                
                <div class="form-group">
                    <label>Jumlah Backup yang Disimpan</label>
                    <select class="form-control">
                        <option value="3">3 Backup Terakhir</option>
                        <option value="5" selected>5 Backup Terakhir</option>
                        <option value="10">10 Backup Terakhir</option>
                        <option value="all">Semua Backup</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-download"></i> Backup Sekarang
                    </button>
                </div>
                
                <h4 style="margin-top: 2rem; margin-bottom: 1rem;">Backup Terakhir</h4>
                
                <div class="backup-info">
                    <div class="backup-details">
                        <span class="backup-date">05 Mei 2025, 02:00 WIB</span>
                        <span class="backup-size">Ukuran: 24.5 MB</span>
                    </div>
                    <div>
                        <button class="btn btn-secondary">
                            <i class="fas fa-download"></i> Unduh
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-undo"></i> Restore
                        </button>
                    </div>
                </div>
                
                <div class="backup-info">
                    <div class="backup-details">
                        <span class="backup-date">04 Mei 2025, 02:00 WIB</span>
                        <span class="backup-size">Ukuran: 24.3 MB</span>
                    </div>
                    <div>
                        <button class="btn btn-secondary">
                            <i class="fas fa-download"></i> Unduh
                        </button>
                        <button class="btn btn-primary">
                            <i class="fas fa-undo"></i> Restore
                        </button>
                    </div>
                </div>
                
                <h4 style="margin-top: 2rem; margin-bottom: 1rem;">Restore dari File</h4>
                
                <div class="form-group">
                    <input type="file" class="form-control">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Restore
                    </button>
                </div>
            </div>
            
            <div class="settings-card">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-triangle"></i> Zona Berbahaya
                </h3>
                
                <div class="danger-zone">
                    <h4><i class="fas fa-trash"></i> Reset Database</h4>
                    <p>Tindakan ini akan menghapus semua data dalam sistem. Tindakan ini tidak dapat dibatalkan. Pastikan Anda telah melakukan backup data sebelum melanjutkan.</p>
                    <button class="btn btn-danger">Reset Database</button>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Tab switching functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button and corresponding content
                button.classList.add('active');
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
        
        // Color picker functionality
        const colorOptions = document.querySelectorAll('.color-option');
        
        colorOptions.forEach(option => {
            option.addEventListener('click', () => {
                colorOptions.forEach(opt => opt.classList.remove('active'));
                option.classList.add('active');
                // Here you would update the theme color
                const selectedColor = option.getAttribute('data-color');
                console.log('Selected color theme:', selectedColor);
            });
        });
        
        // Form submission handling
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                alert('Pengaturan berhasil disimpan!');
            });
        });
        
        // Confirmation for dangerous actions
        const dangerButtons = document.querySelectorAll('.btn-danger, .action-btn.delete');
        
        dangerButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const confirmed = confirm('Apakah Anda yakin ingin melakukan tindakan ini? Tindakan ini tidak dapat dibatalkan.');
                
                if (confirmed) {
                    alert('Tindakan berhasil dilakukan!');
                }
            });
        });
    </script>
</body>
</html>