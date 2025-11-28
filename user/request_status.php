<?php
session_start();
// Sertakan koneksi database
include '../config/koneksi.php';
if (!isset($_SESSION['username'])) {
    header("Location: ../index.php"); // Redirect ke halaman login jika belum login
    exit;
}

$id_user = $_SESSION['id'];
// Query untuk mengambil data pengajuan_barang
$sql = "SELECT * FROM pengajuan_barang WHERE user_id = '$id_user'";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Approval - PT. Bumi Sawindo Permai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reuse styling from previous pages */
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
            --body-font: 'Poppins', sans-serif;
        }

        body {
            font-family: var(--body-font);
            background-color: #f5f7fa;
            padding-top: 76px;
        }

        .navbar-dashboard {
            background-color: var(--primary-color);
            padding: 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .page-header {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 2rem 0;
            margin-bottom: 2rem;
            text-align: center;
        }

        .page-header h1 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        /* Table Styles */
        .approval-table {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .approval-table thead {
            background-color: var(--primary-color);
            color: var(--text-light);
        }

        .approval-table th {
            font-weight: 600;
            vertical-align: middle;
        }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-forwarded {
            background-color: #fff3cd;
            color: #1f2744;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-selesai {
            background-color: #d4edda;
            color: #28a745;
        }

        .status-process {
            background-color: #f5f7fa;
            color: #fdb913;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }


        .action-btn {
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
        }

        /* Footer and other common styles remain the same as in previous pages */
        .footer-dashboard {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 3rem 0 1.5rem;
            margin-top: 50px;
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

        /* Navbar and user dropdown styles */
        .navbar-dashboard .navbar-nav .nav-link {
            color: var(--text-light);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .navbar-dashboard .navbar-nav .nav-link:hover,
        .navbar-dashboard .navbar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--secondary-color);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }

        .user-welcome {
            color: var(--text-light);
            font-weight: 500;
            display: flex;
            align-items: center;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../includes/navbar/navbar_user.php'; ?>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Approval Dokumen</h1>
            <p>Daftar dokumen yang menunggu persetujuan</p>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card approval-table">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Jenis Layanan</th>
                                    <th>Nama Barang/Jasa</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result->num_rows > 0) {
                                    // Tampilkan data dari database
                                    while ($row = $result->fetch_assoc()) {
                                        // Format tanggal sesuai kebutuhan (contoh: dd-mm-yyyy)
                                        $tanggal_pengajuan = date('d F Y', strtotime($row['tanggal_diajukan']));
                                        // Tentukan kelas status berdasarkan status
                                        $status_class = '';
                                        $status_label = ''; // Variabel untuk menyimpan label status

                                        if ($row['status'] == 'menunggu') {
                                            $status_class = 'status-pending';
                                            $status_label = 'Menunggu';
                                        } elseif ($row['status'] == 'proses') {
                                            $status_class = 'status-process';
                                            $status_label = 'Proses';
                                        } elseif ($row['status'] == 'diteruskan') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Validasi Warehouse';
                                        } elseif ($row['status'] == 'disetujui') {
                                            $status_class = 'status-approved';
                                            $status_label = 'Disetujui';
                                        } elseif ($row['status'] == 'ditolak') {
                                            $status_class = 'status-rejected';
                                            $status_label = 'Ditolak';
                                        } elseif ($row['status'] == 'selesai') {
                                            $status_class = 'status-selesai';
                                            $status_label = 'Selesai';
                                        } elseif ($row['status'] == 'proses_gm') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Proses GM';
                                        } elseif ($row['status'] == 'accept_gm') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Proses GM (Diterima)';
                                        } elseif ($row['status'] == 'serahkan_wh') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Warehouse Proses';
                                        } elseif ($row['status'] == 'proses_pm') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Proses PM';
                                        }


                                ?>
                                        <tr>
                                            <td><?php echo $row['kode']; ?></td>
                                            <td><?php echo $row['jenis_layanan']; ?></td>
                                            <td><?php echo $row['nama_barang']; ?></td>
                                            <td><?php echo $tanggal_pengajuan; ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $status_class; ?>">
                                                    <?php echo $status_label; ?> <!-- Menampilkan status sesuai label yang ditentukan -->
                                                </span>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-dashboard">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Tentang Kami</h4>
                    <p>PT. Bumi Sawindo Permai - Sistem Approval Pesanan Barang dan Jasa</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Kontak</h4>
                    <ul class="footer-links">
                        <li><a href="#">Email: info@bumisawindo.com</a></li>
                        <li><a href="#">Telepon: (021) 1234 5678</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Navigasi</h4>
                    <ul class="footer-links">
                        <li><a href="dashboarduser.php">Dashboard</a></li>
                        <li><a href="dokumen.php">Dokumen</a></li>
                        <li><a href="user_approval.php">Approval</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 PT. Bumi Sawindo Permai. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>