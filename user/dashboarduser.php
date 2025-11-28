<?php
session_start();
include '../config/koneksi.php';

if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    // Mengambil total dokumen
    $query_total = "SELECT COUNT(*) AS total_dokumen FROM pengajuan_barang WHERE user_id = ?";
    $stmt_total = $conn->prepare($query_total);
    $stmt_total->bind_param("i", $id);
    $stmt_total->execute();
    $result_total = $stmt_total->get_result();
    $total_row = $result_total->fetch_assoc();
    $total_dokumen = $total_row['total_dokumen'];

    // Mengambil jumlah dokumen dengan status 'menunggu'
    $query_pending = "SELECT COUNT(*) AS pending 
                      FROM pengajuan_barang 
                      WHERE user_id = ? 
                      AND status IN ('disetujui','menunggu', 'diteruskan', 'proses', 'proses_pm', 'proses_gm', 'accept_gm', 'serahkan_wh')";
    $stmt_pending = $conn->prepare($query_pending);
    $stmt_pending->bind_param("i", $id);
    $stmt_pending->execute();
    $result_pending = $stmt_pending->get_result();
    $pending_row = $result_pending->fetch_assoc();
    $pending_dokumen = $pending_row['pending'];

    // Mengambil jumlah dokumen dengan status 'disetujui'
    $query_approved = "SELECT COUNT(*) AS approved FROM pengajuan_barang WHERE user_id = ? AND status = 'selesai'";
    $stmt_approved = $conn->prepare($query_approved);
    $stmt_approved->bind_param("i", $id);
    $stmt_approved->execute();
    $result_approved = $stmt_approved->get_result();
    $approved_row = $result_approved->fetch_assoc();
    $approved_dokumen = $approved_row['approved'];

    // Mengambil jumlah dokumen dengan status 'ditolak'
    $query_rejected = "SELECT COUNT(*) AS rejected FROM pengajuan_barang WHERE user_id = ? AND status = 'ditolak'";
    $stmt_rejected = $conn->prepare($query_rejected);
    $stmt_rejected->bind_param("i", $id);
    $stmt_rejected->execute();
    $result_rejected = $stmt_rejected->get_result();
    $rejected_row = $result_rejected->fetch_assoc();
    $rejected_dokumen = $rejected_row['rejected'];

    // Ambil aktivitas terbaru
    // Aktivitas terbaru (4 aktivitas terbaru)
    $query_activities = "SELECT pengajuan_barang.id AS dokumen_id, pengajuan_barang.status, pengajuan_barang.tanggal_diajukan 
                         FROM pengajuan_barang 
                         WHERE pengajuan_barang.user_id = ? 
                         ORDER BY pengajuan_barang.tanggal_diajukan ASC
                         LIMIT 4";

    $stmt_activities = $conn->prepare($query_activities);
    $stmt_activities->bind_param("i", $id);
    $stmt_activities->execute();
    $result_activities = $stmt_activities->get_result();

    $activities = [];
    while ($row = $result_activities->fetch_assoc()) {
        // Tentukan ikon dan warna berdasarkan status
        switch ($row['status']) {
            case 'selesai':
                $icon_class = 'green fas fa-check-circle';
                $status_label = 'Selesai';
                break;
            case 'ditolak':
                $icon_class = 'red fas fa-times-circle';
                $status_label = 'Ditolak';
                break;
            case 'menunggu':
            case 'diteruskan':
            case 'proses':
            case 'proses_pm':
            case 'proses_gm':
            case 'accept_gm':
            case 'serahkan_wh':
                $icon_class = 'orange fas fa-clock';
                $status_label = 'Menunggu Persetujuan';
                break;
            default:
                $icon_class = 'blue fas fa-file-alt';
                $status_label = 'Dokumen Baru Dibuat';
                break;
        }

        // Format waktu
        $datetime = new DateTime($row['tanggal_diajukan']);
        $formatted_time = $datetime->format('d M Y, H:i') . ' WIB';

        $activities[] = [
            'id' => $row['dokumen_id'],  // gunakan alias yang aman
            'icon_class' => $icon_class,
            'status' => $status_label,
            'formatted_time' => $formatted_time,
        ];
    }
} else {
    // Jika session id tidak ada, arahkan ke halaman login
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - PT. Bumi Sawindo Permai</title>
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: var(--body-font);
            background-color: #f5f7fa;
            overflow-x: hidden;
        }

        /* Hero Section */
        .hero-dashboard {
            height: 100vh;
            position: relative;
            overflow: hidden;
            padding-top: 76px;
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
            transition: opacity 1.5s ease-in-out;
        }

        .carousel-slide.active {
            opacity: 1;
        }

        .carousel-slide.slide1 {
            background-image: url('../img/bg 2.jpg');
        }

        .carousel-slide.slide2 {
            background-image: url('../img/bg 5.jpg');
            /* Jika ada spasi */
            /* Disarankan ganti nama file ke bg5.jpg */
        }

        .carousel-slide.slide3 {
            background-image: url('../img/logo.jpg');
            /* Disarankan ganti ke bg10.jpg */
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

        .hero-content {
            background-color: rgba(0, 0, 0, 0.5);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            color: var(--text-light);
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease;
        }

        .hero-content p {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 2rem;
            max-width: 800px;
            animation: fadeInUp 1.2s ease;
        }

        .btn-dashboard {
            background-color: var(--secondary-color);
            color: var(--text-light);
            padding: 1rem 2rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: fadeInUp 1.4s ease;
            font-size: 1rem;
        }

        .btn-dashboard:hover {
            background-color: transparent;
            color: var(--text-light);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Dashboard Cards Section */
        .dashboard-section {
            padding: 5rem 0;
            background-color: #f5f7fa;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--secondary-color);
            border-radius: 2px;
        }

        .dashboard-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
        }

        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card-header {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .dashboard-card-header:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
            transform: rotate(30deg);
        }

        .dashboard-card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }

        .dashboard-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .dashboard-card-subtitle {
            font-size: 1rem;
            opacity: 0.8;
        }

        .dashboard-card-body {
            padding: 2rem;
            text-align: center;
        }

        .dashboard-card-text {
            color: var(--gray-color);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .dashboard-card-count {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .dashboard-card-status {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Quick Access */
        .quick-access-section {
            background-color: white;
            padding: 5rem 0;
        }

        .quick-access-card {
            text-align: center;
            padding: 2rem;
            border-radius: 10px;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
        }

        .quick-access-card:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .quick-access-card:hover .quick-access-icon {
            background-color: var(--accent-color);
            color: var(--primary-color);
        }

        .quick-access-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            transition: all 0.3s ease;
        }

        .quick-access-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .quick-access-description {
            font-size: 0.9rem;
            color: var(--gray-color);
            transition: all 0.3s ease;
        }

        .quick-access-card:hover .quick-access-description {
            color: rgba(255, 255, 255, 0.8);
        }

        /* Recent Activity Section */
        .activity-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .activity-card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 1.5rem;
            border-radius: 10px 10px 0 0;
        }

        .activity-card-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .activity-item {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-icon.blue {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .activity-icon.green {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .activity-icon.red {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .activity-icon.orange {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .activity-content {
            flex-grow: 1;
        }

        .activity-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .activity-time {
            font-size: 0.85rem;
            color: var(--gray-color);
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

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.2rem;
            }

            .navbar-dashboard .navbar-nav {
                margin-top: 1rem;
            }

            .navbar-dashboard .nav-item {
                margin-bottom: 0.5rem;
            }

            .user-welcome {
                margin-bottom: 1rem;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .dashboard-card {
                margin-bottom: 2rem;
            }

            .quick-access-card {
                margin-bottom: 1.5rem;
            }

            .section-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 1.75rem;
            }

            .btn-dashboard {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }

            .dashboard-card-header {
                padding: 1.25rem;
            }

            .dashboard-card-body {
                padding: 1.5rem;
            }

            .dashboard-card-icon {
                font-size: 2.5rem;
            }

            .dashboard-card-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar/navbar_user.php'; ?>

    <div class="carousel-container">
        <div class="carousel-slide active" style="background-image: url('../img/latar 1.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 5.jpg');"></div>
        <div class="carousel-slide" style="background-image: url('../img/bg 10.jpg');"></div>

        <!-- Text overlay -->
        <div class="overlay-content">
            <h1>Selamat Datang di Dashboard User</h1>
            <p>Sistem Approval Pesanan Barang dan Jasa PT. Bumi Sawindo Permai</p>
            <a href="request_form.php" class="btn-dashboard">
                <i class="fas fa-plus-circle me-2"></i>Buat Pesanan Baru
            </a>
        </div>
    </div>



    <!-- Dashboard Cards Section -->
    <section class="dashboard-section">
        <div class="container">
            <h2 class="section-title">Ringkasan Dokumen</h2>
            <div class="row">
                <!-- Total Dokumen -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <div class="dashboard-card-icon"><i class="fas fa-file-alt"></i></div>
                            <h3 class="dashboard-card-title">Total Dokumen</h3>
                            <p class="dashboard-card-subtitle">Seluruh Dokumen</p>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="dashboard-card-count"><?php echo $total_dokumen; ?></div>
                            <p class="dashboard-card-text">Jumlah seluruh dokumen yang telah dibuat di sistem</p>
                        </div>
                    </div>
                </div>
                <!-- Menunggu -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <div class="dashboard-card-icon"><i class="fas fa-clock"></i></div>
                            <h3 class="dashboard-card-title">Menunggu</h3>
                            <p class="dashboard-card-subtitle">Proses Persetujuan</p>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="dashboard-card-count"><?php echo $pending_dokumen; ?></div>
                            <p class="dashboard-card-text">Dokumen yang sedang dalam proses persetujuan</p>
                            <span class="dashboard-card-status status-pending">Menunggu</span>
                        </div>
                    </div>
                </div>
                <!-- Disetujui -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <div class="dashboard-card-icon"><i class="fas fa-check-circle"></i></div>
                            <h3 class="dashboard-card-title">Selesai</h3>
                            <p class="dashboard-card-subtitle">Dokumen Disetujui</p>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="dashboard-card-count"><?php echo $approved_dokumen; ?></div>
                            <p class="dashboard-card-text">Dokumen yang telah mendapatkan persetujuan</p>
                            <span class="dashboard-card-status status-approved">Disetujui</span>
                        </div>
                    </div>
                </div>
                <!-- Ditolak -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="dashboard-card">
                        <div class="dashboard-card-header">
                            <div class="dashboard-card-icon"><i class="fas fa-times-circle"></i></div>
                            <h3 class="dashboard-card-title">Ditolak</h3>
                            <p class="dashboard-card-subtitle">Dokumen Ditolak</p>
                        </div>
                        <div class="dashboard-card-body">
                            <div class="dashboard-card-count"><?php echo $rejected_dokumen; ?></div>
                            <p class="dashboard-card-text">Dokumen yang ditolak dan memerlukan revisi</p>
                            <span class="dashboard-card-status status-rejected">Ditolak</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Access Section -->
    <section class="quick-access-section">
        <div class="container">
            <h2 class="section-title">Akses Cepat</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="quick-access-card" onclick="window.location.href='request_form.php'">
                        <div class="quick-access-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h3 class="quick-access-title">Buat Dokumen</h3>
                        <p class="quick-access-description">Buat dokumen baru untuk persetujuan pesanan barang dan jasa</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="quick-access-card" onclick="window.location.href='request_status.php'">
                        <div class="quick-access-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h3 class="quick-access-title">Tracking Approval</h3>
                        <p class="quick-access-description">Lacak status persetujuan dokumen-dokumen Anda</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="quick-access-card" onclick="window.location.href='status.php'">
                        <div class="quick-access-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="quick-access-title">Cari Dokumen</h3>
                        <p class="quick-access-description">Telusuri dan cari dokumen-dokumen yang telah dibuat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    if (!empty($activities)) {
        // Membalik urutan agar terbaru di atas
        $activities = array_reverse($activities);
        $total = count($activities); // Hitung total aktivitas
    }
    ?>

    <section class="dashboard-section">
        <div class="container">
            <h2 class="section-title">Aktivitas Terbaru</h2>
            <div class="row">
                <div class="col-lg-8 mb-4 mx-auto">
                    <div class="activity-card">
                        <div class="activity-card-header">
                            <h3 class="activity-card-title">Log Aktivitas</h3>
                        </div>
                        <ul class="activity-list">
                            <?php if (!empty($activities)): ?>
                                <?php foreach ($activities as $index => $activity): ?>
                                    <li class="activity-item">
                                        <div class="activity-icon <?= explode(' ', $activity['icon_class'])[0] ?>">
                                            <i class="<?= $activity['icon_class'] ?>"></i>
                                        </div>
                                        <div class="activity-content">
                                            <h4 class="activity-title">Dokumen #<?= $total - $index ?> <?= htmlspecialchars($activity['status']) ?></h4>
                                            <p class="activity-time"><?= htmlspecialchars($activity['formatted_time']) ?></p>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="activity-item">
                                    <div class="activity-icon blue">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="activity-content">
                                        <h4 class="activity-title">Belum ada aktivitas</h4>
                                        <p class="activity-time">-</p>
                                    </div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

</html>
</body>