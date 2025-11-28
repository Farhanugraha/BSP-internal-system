<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard GM - Aplikasi Approval SPB</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<style>
        :root {
            --primary-color: #1f2744;
            --secondary-color: #28a745;
            --accent-color: #007bff;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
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

        body, html {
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

        /* Dashboard Container */
        .dashboard-container {
            padding-top: 80px;
            max-width: 1200px;
            margin: 0 auto;
            padding-bottom: 40px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 0 15px;
        }

        .dashboard-title {
            font-size: 24px;
            color: var(--primary-color);
            font-weight: 600;
        }

        .dashboard-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .btn-primary {
            background-color: var(--accent-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: #0069d9;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .btn i {
            margin-right: 5px;
        }

        /* Stat Cards Row */
        .stats-overview {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px 30px;
        }

        .stat-card {
            flex: 1;
            min-width: 200px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .stat-card .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 40px;
            opacity: 0.2;
            color: var(--primary-color);
        }

        .stat-title {
            font-size: 14px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .stat-footer {
            display: flex;
            align-items: center;
            font-size: 13px;
            color: #666;
        }

        .stat-badge {
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 8px;
        }

        .badge-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--secondary-color);
        }

        .badge-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }

        .badge-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        /* Chart Containers */
        .chart-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px 30px;
        }

        .chart-container {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px;
            box-shadow: var(--shadow);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .chart-filters {
            display: flex;
            gap: 10px;
        }

        .chart-filter {
            background-color: #f5f7fa;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            padding: 5px 10px;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .chart-filter:hover,
        .chart-filter.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Table Styles */
        .table-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin: 15px;
            box-shadow: var(--shadow);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .table-search {
            display: flex;
            align-items: center;
            background-color: #f5f7fa;
            border-radius: 5px;
            padding: 5px 10px;
            border: 1px solid var(--border-color);
        }

        .table-search input {
            border: none;
            background: transparent;
            padding: 5px;
            font-size: 14px;
            width: 200px;
            outline: none;
        }

        .table-search i {
            color: #6c757d;
            margin-right: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        table th {
            background-color: #f5f7fa;
            font-weight: 600;
            color: var(--primary-color);
            font-size: 14px;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover {
            background-color: var(--hover-color);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .approved {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--secondary-color);
        }

        .pending {
            background-color: rgba(255, 193, 7, 0.1);
            color: var(--warning-color);
        }

        .rejected {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--danger-color);
        }

        .action-btn {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            margin-right: 5px;
        }

        .view-btn {
            background-color: var(--accent-color);
            color: white;
        }

        .view-btn:hover {
            background-color: #0069d9;
        }

        /* Footer Styles */
    .footer {
      background-color: #172b4d;
      color: white;
      padding: 2rem 0;
      margin-top: auto;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 2rem;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
    }

    .footer-section h3 {
      font-size: 1.2rem;
      margin-bottom: 1rem;
      color: white;
      font-weight: 600;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--primary-color);
      display: inline-block;
    }

    .footer-section p {
      color: rgba(255, 255, 255, 0.7);
      font-size: 0.875rem;
      margin-bottom: 0.5rem;
    }

    .footer-section ul {
      list-style: none;
      padding: 0;
    }

    .footer-section li {
      margin-bottom: 0.5rem;
    }

    .footer-section a {
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      transition: var(--transition);
      display: flex;
      align-items: center;
      font-size: 0.875rem;
    }

    .footer-section a:hover {
      color: white;
    }

    .footer-section a i {
      margin-right: 0.5rem;
      font-size: 0.75rem;
    }

    .footer-bottom {
      max-width: 1200px;
      margin: 0 auto;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1.5rem 2rem 0;
      margin-top: 2rem;
      text-align: center;
      font-size: 0.75rem;
      color: rgba(255, 255, 255, 0.6);
    }


        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .chart-row {
                flex-direction: column;
            }
            
            .chart-container {
                width: calc(100% - 30px);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px;
            }
            
            .navbar-right .nav-item {
                margin-left: 15px;
            }
            
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .dashboard-actions {
                margin-top: 15px;
            }
            
            .stats-overview {
                flex-direction: column;
            }
            
            .stat-card {
                width: calc(100% - 30px);
            }
            
            .table-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .table-search {
                margin-top: 15px;
                width: 100%;
            }
            
            .table-search input {
                width: 100%;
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
                        <a href="../approval/general_manager.php" class="nav-link">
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
                                <div class="notification-count">7</div>
                            </div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../approval/dashboard_general.php" class="nav-link active">
                            <i class="fas fa-chart-bar"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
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

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard General Manager</h1>
            <div class="dashboard-actions">
                <button class="btn btn-primary"><i class="fas fa-file-export"></i> Export Data</button>
                <button class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-overview">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="stat-title">Total SPB</div>
                <div class="stat-value">145</div>
                <div class="stat-footer">
                    <span class="stat-badge badge-success">+12%</span>
                    <span>dibanding bulan lalu</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-title">SPB Disetujui</div>
                <div class="stat-value">112</div>
                <div class="stat-footer">
                    <span class="stat-badge badge-success">+8%</span>
                    <span>tingkat persetujuan</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-title">SPB Ditolak</div>
                <div class="stat-value">26</div>
                <div class="stat-footer">
                    <span class="stat-badge badge-danger">+3%</span>
                    <span>dibanding bulan lalu</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-title">Total Nilai Pengadaan</div>
                <div class="stat-value">Rp 1,45 M</div>
                <div class="stat-footer">
                    <span class="stat-badge badge-warning">-5%</span>
                    <span>dibanding anggaran</span>
                </div>
            </div>
        </div>

        <!-- Chart Row -->
        <div class="chart-row">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Tren SPB Bulanan</h3>
                    <div class="chart-filters">
                        <div class="chart-filter active">Bulan</div>
                        <div class="chart-filter">Triwulan</div>
                        <div class="chart-filter">Tahun</div>
                    </div>
                </div>
                <canvas id="spbTrend" height="250"></canvas>
            </div>

            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Distribusi SPB per Departemen</h3>
                    <div class="chart-filters">
                        <div class="chart-filter active">Jumlah</div>
                        <div class="chart-filter">Nilai</div>
                    </div>
                </div>
                <canvas id="departmentChart" height="250"></canvas>
            </div>
        </div>

        <div class="chart-row">
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Perbandingan Anggaran & Realisasi</h3>
                    <div class="chart-filters">
                        <div class="chart-filter active">2025</div>
                        <div class="chart-filter">2024</div>
                    </div>
                </div>
                <canvas id="budgetChart" height="250"></canvas>
            </div>

            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Status Approval SPB</h3>
                    <div class="chart-filters">
                        <div class="chart-filter active">Semua</div>
                        <div class="chart-filter">Q1 2025</div>
                        <div class="chart-filter">Q2 2025</div>
                    </div>
                </div>
                <canvas id="approvalStatusChart" height="250"></canvas>
            </div>
        </div>

        <!-- Recent SPB Table -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="table-title">SPB Terkini yang Membutuhkan Persetujuan</h3>
                <div class="table-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari SPB...">
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No. SPB</th>
                        <th>Tanggal</th>
                        <th>Departemen</th>
                        <th>Deskripsi</th>
                        <th>Nilai (Rp)</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>SPB-2025-05-001</td>
                        <td>03 Mei 2025</td>
                        <td>Produksi</td>
                        <td>Pengadaan Spare Part Conveyor</td>
                        <td>45.750.000</td>
                        <td><span class="status-badge pending">Menunggu</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-05-002</td>
                        <td>04 Mei 2025</td>
                        <td>Maintenance</td>
                        <td>Perbaikan Genset Utama</td>
                        <td>32.500.000</td>
                        <td><span class="status-badge pending">Menunggu</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-05-003</td>
                        <td>04 Mei 2025</td>
                        <td>IT</td>
                        <td>Pembaruan Server Database</td>
                        <td>28.750.000</td>
                        <td><span class="status-badge pending">Menunggu</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-05-004</td>
                        <td>05 Mei 2025</td>
                        <td>HSE</td>
                        <td>Pengadaan APAR dan Alat Safety</td>
                        <td>15.250.000</td>
                        <td><span class="status-badge pending">Menunggu</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-05-005</td>
                        <td>05 Mei 2025</td>
                        <td>HRD</td>
                        <td>Training Leadership untuk Supervisor</td>
                        <td>22.500.000</td>
                        <td><span class="status-badge pending">Menunggu</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Recently Approved SPB Table -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="table-title">SPB Terakhir Diproses</h3>
                <div class="table-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari SPB...">
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No. SPB</th>
                        <th>Tanggal</th>
                        <th>Departemen</th>
                        <th>Deskripsi</th>
                        <th>Nilai (Rp)</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>SPB-2025-04-098</td>
                        <td>30 Apr 2025</td>
                        <td>Produksi</td>
                        <td>Perawatan Mesin Pengolahan</td>
                        <td>56.800.000</td>
                        <td><span class="status-badge approved">Disetujui</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-04-097</td>
                        <td>29 Apr 2025</td>
                        <td>Logistik</td>
                        <td>Pembelian Sparepart Kendaraan</td>
                        <td>18.950.000</td>
                        <td><span class="status-badge approved">Disetujui</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-04-096</td>
                        <td>28 Apr 2025</td>
                        <td>Procurement</td>
                        <td>Pengadaan Alat Ukur Laboratorium</td>
                        <td>43.750.000</td>
                        <td><span class="status-badge rejected">Ditolak</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-04-095</td>
                        <td>28 Apr 2025</td>
                        <td>Maintenance</td>
                        <td>Perbaikan Sistem Penerangan</td>
                        <td>12.500.000</td>
                        <td><span class="status-badge approved">Disetujui</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                    <tr>
                        <td>SPB-2025-04-094</td>
                        <td>27 Apr 2025</td>
                        <td>HSE</td>
                        <td>Pembelian APD untuk Karyawan</td>
                        <td>35.250.000</td>
                        <td><span class="status-badge approved">Disetujui</span></td>
                        <td><button class="action-btn view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-section">
        <h3>Tentang Kami</h3>
        <p>PT. Bumi Sawindo Permai - Sistem Approval</p>
        <p>Pesanan Barang dan Jasa</p>
      </div>
      <div class="footer-section">
        <h3>Kontak</h3>
        <ul>
          <li>
            <a href="mailto:info@bumisawindo.com">
              <i class="fas fa-envelope"></i> info@bumisawindo.com
            </a>
          </li>
          <li>
            <a href="tel:(021)1234-5678">
              <i class="fas fa-phone"></i> (0711) 7445-788
            </a>
          </li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Navigasi</h3>
        <ul>
          <li>
            <a href="../approval/general_manager.php">
              <i class="fas fa-chevron-right"></i> Beranda
            </a>
          </li>
          <li>
            <a href="../hal_approval/hal_general.php">
              <i class="fas fa-chevron-right"></i> Permintaan
            </a>
              </li>
              <li>
            <a href="../approval/dashboard_general.php">
              <i class="fas fa-chevron-right"></i> Dashboard
            </a>
              </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> PT. Bumi Sawindo Permai. All Rights Reserved.</p>
    </div>
  </footer>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const navbarRight = document.querySelector('.navbar-right');

        mobileMenuBtn.addEventListener('click', () => {
            navbarRight.classList.toggle('active');
            mobileMenuBtn.innerHTML = navbarRight.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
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

        // Chart.js Implementation
        // Monthly SPB Trend Chart
        const spbTrendCtx = document.getElementById('spbTrend').getContext('2d');
        const spbTrendChart = new Chart(spbTrendCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [
                    {
                        label: 'SPB Diajukan',
                        data: [18, 25, 22, 30, 27, 23],
                        backgroundColor: 'rgba(31, 39, 68, 0.1)',
                        borderColor: 'rgba(31, 39, 68, 1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'SPB Disetujui',
                        data: [15, 20, 18, 25, 23, 18],
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderColor: 'rgba(40, 167, 69, 1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });

        // Department Distribution Chart
        const deptChartCtx = document.getElementById('departmentChart').getContext('2d');
        const deptChart = new Chart(deptChartCtx, {
            type: 'bar',
            data: {
                labels: ['Produksi', 'Maintenance', 'IT', 'HSE', 'HRD', 'Logistik'],
                datasets: [{
                    label: 'Jumlah SPB',
                    data: [45, 32, 18, 22, 15, 13],
                    backgroundColor: [
                        'rgba(31, 39, 68, 0.7)',
                        'rgba(40, 167, 69, 0.7)',
                        'rgba(0, 123, 255, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(220, 53, 69, 0.7)',
                        'rgba(108, 117, 125, 0.7)'
                    ],
                    borderColor: [
                        'rgba(31, 39, 68, 1)',
                        'rgba(40, 167, 69, 1)',
                        'rgba(0, 123, 255, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.raw} SPB`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah SPB'
                        }
                    }
                }
            }
        });

        // Budget vs Actual Chart
        const budgetChartCtx = document.getElementById('budgetChart').getContext('2d');
        const budgetChart = new Chart(budgetChartCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [
                    {
                        label: 'Anggaran',
                        data: [250, 300, 280, 320, 270, 290],
                        backgroundColor: 'rgba(31, 39, 68, 0.7)',
                        borderColor: 'rgba(31, 39, 68, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Realisasi',
                        data: [230, 280, 300, 290, 250, 220],
                        backgroundColor: 'rgba(0, 123, 255, 0.7)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: Rp ${context.raw} Juta`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Nilai (Juta Rupiah)'
                        }
                    }
                }
            }
        });

        // Approval Status Chart (Doughnut)
        const statusChartCtx = document.getElementById('approvalStatusChart').getContext('2d');
        const statusChart = new Chart(statusChartCtx, {
            type: 'doughnut',
            data: {
                labels: ['Disetujui', 'Menunggu', 'Ditolak'],
                datasets: [{
                    data: [112, 7, 26],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(220, 53, 69, 0.7)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                                const percentage = Math.round((context.raw / total) * 100);
                                return `${context.label}: ${context.raw} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });

        // Filter functionality for charts
        const chartFilters = document.querySelectorAll('.chart-filter');
        chartFilters.forEach(filter => {
            filter.addEventListener('click', function() {
                // Remove active class from all filters in the same container
                const filterContainer = this.parentElement;
                filterContainer.querySelectorAll('.chart-filter').forEach(f => {
                    f.classList.remove('active');
                });
                
                // Add active class to clicked filter
                this.classList.add('active');
                
                // Here you would typically update the chart data based on the selected filter
                // This is a placeholder for that functionality
                console.log(`Filter selected: ${this.textContent}`);
            });
        });

        // Search functionality for tables
        const tableSearchInputs = document.querySelectorAll('.table-search input');
        tableSearchInputs.forEach(input => {
            input.addEventListener('keyup', function() {
                const searchValue = this.value.toLowerCase();
                const table = this.closest('.table-container').querySelector('table');
                const rows = table.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    let found = false;
                    const cells = row.querySelectorAll('td');
                    
                    cells.forEach(cell => {
                        if (cell.textContent.toLowerCase().includes(searchValue)) {
                            found = true;
                        }
                    });
                    
                    if (found) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });