<?php
session_start();
include '../config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION['id'];
$sql = "SELECT * FROM pengajuan_barang WHERE user_id = '$id_user' ORDER BY tanggal_diajukan DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Approval - PT. Bumi Sawindo Permai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Root Variables for consistent theming */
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

        /* Base styles */
        body {
            font-family: var(--body-font);
            background-color: #f5f7fa;
            padding-top: 76px;
            color: var(--text-dark);
        }

       

        /* Page header styling */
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

        .page-header p {
            font-size: 1.1rem;
            margin-bottom: 0;
            opacity: 0.8;
        }

        /* User profile and dropdown */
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

        .dropdown-menu {
            padding: 0.5rem 0;
            margin-top: 0.5rem;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
        }

        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        /* Filter section styling */
        .filter-section {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .filter-section .form-label {
            font-weight: 500;
            color: var(--dark-color);
        }

        .filter-section .form-select,
        .filter-section .form-control {
            border-radius: 5px;
            border: 1px solid #e0e0e0;
            padding: 0.5rem 1rem;
            font-size: 0.95rem;
        }

        .filter-section .form-select:focus,
        .filter-section .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(31, 39, 68, 0.25);
            border-color: var(--primary-light);
        }

        .filter-section .btn-secondary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .filter-section .btn-secondary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-light);
        }

        /* Status table styling */
        .status-table {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .status-table .card-body {
            padding: 0;
        }

        .status-table table {
            margin-bottom: 0;
        }

        .status-table thead {
            background-color: var(--primary-color);
            color: var(--text-light);
        }

        .status-table th {
            font-weight: 600;
            vertical-align: middle;
            padding: 1rem;
            border-bottom: none;
        }

        .status-table td {
            padding: 1rem;
            vertical-align: middle;
        }

        .status-table tbody tr {
            transition: all 0.2s ease;
        }

        .status-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        /* Status badges */
        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-selesai {
            background-color: #d4edda;
            color: #28a745;
        }

        .status-forwarded {
            background-color: #fff3cd;
            color: #1f2744;
        }

        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-progress {
            background-color: #e2e3e5;
            color: #383d41;
        }

        /* Action buttons */
        .action-btn {
            margin-right: 0.5rem;
            margin-bottom: 0.25rem;
            border-radius: 5px;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.2s ease;
        }

        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
            color: white;
        }

        /* Pagination styling */
        .pagination {
            margin-top: 2rem;
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .page-link {
            color: var(--primary-color);
        }

        .page-link:hover {
            color: var(--primary-light);
        }

        /* Modal styling */
        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }

        .modal-title {
            font-weight: 600;
        }

        .modal-body h6 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .modal-body .table-sm td {
            padding: 0.5rem;
        }

        .list-group-item {
            border-left: none;
            border-right: none;
            padding: 0.75rem 0;
        }

        .list-group-item:first-child {
            border-top: none;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        /* Footer styling */
        .footer-dashboard {
            background-color: var(--primary-color);
            color: var(--text-light);
            padding: 3rem 0 1.5rem;
            margin-top: 3rem;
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

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar-dashboard .navbar-nav {
                margin-top: 1rem;
            }

            .user-welcome {
                margin: 1rem 0;
            }
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem 0;
            }

            .status-table {
                overflow-x: auto;
            }

            .footer-dashboard {
                text-align: center;
            }

            .footer-title:after {
                left: 50%;
                transform: translateX(-50%);
            }
        }

        @media (max-width: 576px) {
            .action-btn {
                margin-bottom: 0.5rem;
            }

            .user-welcome span {
                display: none;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar/navbar_user.php'; ?>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Status Dokumen</h1>
            <p>Pantau status dokumen Anda secara lengkap</p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="container">
        <div class="filter-section">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="selesai">Diserahkan</option>
                        <option value="rejected">Ditolak</option>
                        <option value="progress">Diteruskan</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Periode</label>
                    <select class="form-select" id="filterPeriod">
                        <option value="">Semua Periode</option>
                        <option value="last-month">Bulan Lalu</option>
                        <option value="this-month">Bulan Ini</option>
                        <option value="last-3-months">3 Bulan Terakhir</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Pencarian</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari Dokumen.....">
                        <button class="btn btn-secondary" type="button" id="searchButton">
                            <i class="fas fa-search"></i>
                        </button>
                        <button class="btn btn-warning" type="button" id="resetButton">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card status-table">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No. Dokumen</th>
                                    <th>Jenis Layanan</th>
                                    <th>Nama Barang/Jasa</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && $result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <?php
                                        // Mapping status
                                        $status_class = '';
                                        $status_label = '';

                                        if ($row['status'] == 'menunggu') {
                                            $status_class = 'status-pending';
                                            $status_label = 'Menunggu';
                                        } elseif ($row['status'] == 'proses') {
                                            $status_class = 'status-process';
                                            $status_label = 'Proses';
                                        } elseif ($row['status'] == 'diteruskan') {
                                            $status_class = 'status-forwarded';
                                            $status_label = 'Validasi Warehouse';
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
                                        } elseif ($row['status'] == 'disetujui') {
                                            $status_class = 'status-approved';
                                            $status_label = 'Disetujui';
                                        } elseif ($row['status'] == 'ditolak') {
                                            $status_class = 'status-rejected';
                                            $status_label = 'Ditolak';
                                        } elseif ($row['status'] == 'selesai') {
                                            $status_class = 'status-selesai';
                                            $status_label = 'Selesai';
                                        } else {
                                            $status_class = 'status-unknown';
                                            $status_label = ucfirst($row['status']);
                                        }

                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['kode']) ?></td>
                                            <td><?= htmlspecialchars($row['jenis_layanan']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                                            <td><?= date('d F Y', strtotime($row['tanggal_diajukan'])) ?></td>
                                            <td>
                                                <span class="status-badge <?= $status_class ?>"><?= $status_label ?></span>
                                            </td>
                                            <td>
                                                <?= !empty($row['revisi']) ? htmlspecialchars($row['revisi']) : '-' ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data pengajuan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="container mb-5">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Modal Detail Document -->
    <div class="modal fade" id="documentDetailModal" tabindex="-1" aria-labelledby="documentDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="documentDetailModalLabel">Detail Dokumen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Informasi Dokumen</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%">No. Dokumen</td>
                                    <td>: <strong id="modalDocumentNo">SPB-2023-115</strong></td>
                                </tr>
                                <tr>
                                    <td>Jenis Layanan</td>
                                    <td>: <span id="modalServiceType">Pengadaan Barang</span></td>
                                </tr>
                                <tr>
                                    <td>Nama Barang/Jasa</td>
                                    <td>: <span id="modalItemName">Laptop Kantor</span></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Pengajuan</td>
                                    <td>: <span id="modalSubmitDate">15 Mei 2024</span></td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>: <span class="status-badge status-pending" id="modalStatus">Menunggu</span></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Proses Persetujuan</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <i class="fas fa-check-circle text-success me-2"></i> <strong>Supervisor</strong>
                                    <div class="small text-muted ms-4">Disetujui oleh Budi Santoso pada 16 Mei 2024</div>
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-clock text-warning me-2"></i> <strong>Manager</strong>
                                    <div class="small text-muted ms-4">Menunggu persetujuan</div>
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-hourglass-half text-secondary me-2"></i> <strong>Direktur</strong>
                                    <div class="small text-muted ms-4">Belum diproses</div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="fw-bold">Detail Permintaan</h6>
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Item</th>
                                                    <th>Spesifikasi</th>
                                                    <th>Jumlah</th>
                                                    <th>Unit</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Laptop</td>
                                                    <td>Dell Latitude 5420, Core i5, 16GB RAM, 512GB SSD</td>
                                                    <td>5</td>
                                                    <td>Unit</td>
                                                </tr>
                                                <tr>
                                                    <td>Mouse Wireless</td>
                                                    <td>Logitech M585</td>
                                                    <td>5</td>
                                                    <td>Unit</td>
                                                </tr>
                                                <tr>
                                                    <td>Laptop Bag</td>
                                                    <td>15-inch Laptop Carrying Case</td>
                                                    <td>5</td>
                                                    <td>Pcs</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-3">
                                        <strong>Alasan Permintaan:</strong>
                                        <p>Penggantian laptop lama di Departemen Finance yang sudah berusia lebih dari 5 tahun, untuk meningkatkan produktivitas karyawan.</p>
                                    </div>
                                    <div class="mt-3">
                                        <strong>Catatan Approval:</strong>
                                        <p>Supervisor: Disetujui sesuai anggaran departemen yang telah dialokasikan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-success" id="downloadPdf"><i class="fas fa-download me-1"></i> Unduh PDF</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        // Document detail data
        const documentData = {
            'SPB-2023-115': {
                docNo: 'SPB-2023-115',
                serviceType: 'Pengadaan Barang',
                itemName: 'Laptop Kantor',
                submitDate: '15 Mei 2024',
                status: 'Menunggu',
                statusClass: 'status-pending',
                approvals: [{
                        level: 'Supervisor',
                        status: 'approved',
                        by: 'Budi Santoso',
                        date: '16 Mei 2024'
                    },
                    {
                        level: 'Manager',
                        status: 'waiting',
                        by: '',
                        date: ''
                    },
                    {
                        level: 'Direktur',
                        status: 'pending',
                        by: '',
                        date: ''
                    }
                ],
                items: [{
                        name: 'Laptop',
                        specs: 'Dell Latitude 5420, Core i5, 16GB RAM, 512GB SSD',
                        qty: 5,
                        unit: 'Unit'
                    },
                    {
                        name: 'Mouse Wireless',
                        specs: 'Logitech M585',
                        qty: 5,
                        unit: 'Unit'
                    },
                    {
                        name: 'Laptop Bag',
                        specs: '15-inch Laptop Carrying Case',
                        qty: 5,
                        unit: 'Pcs'
                    }
                ],
                reason: 'Penggantian laptop lama di Departemen Finance yang sudah berusia lebih dari 5 tahun, untuk meningkatkan produktivitas karyawan.',
                notes: 'Supervisor: Disetujui sesuai anggaran departemen yang telah dialokasikan.'
            },
            'SPB-2023-114': {
                docNo: 'SPB-2023-114',
                serviceType: 'Pengadaan Jasa',
                itemName: 'Konsultan IT',
                submitDate: '10 Mei 2024',
                status: 'Disetujui',
                statusClass: 'status-approved',
                approvals: [{
                        level: 'Supervisor',
                        status: 'approved',
                        by: 'Budi Santoso',
                        date: '11 Mei 2024'
                    },
                    {
                        level: 'Manager',
                        status: 'approved',
                        by: 'Andi Wijaya',
                        date: '12 Mei 2024'
                    },
                    {
                        level: 'Direktur',
                        status: 'approved',
                        by: 'Hendra Gunawan',
                        date: '13 Mei 2024'
                    }
                ],
                items: [{
                    name: 'Konsultan IT',
                    specs: 'Pengembangan Sistem Informasi Keuangan',
                    qty: 1,
                    unit: 'Paket'
                }],
                reason: 'Pengembangan sistem informasi keuangan berbasis web untuk meningkatkan efisiensi pelaporan keuangan.',
                notes: 'Direktur: Proyek strategis perusahaan untuk digitalisasi proses keuangan.'
            },
            'SPB-2023-113': {
                docNo: 'SPB-2023-113',
                serviceType: 'Pengadaan Barang',
                itemName: 'Peralatan Kantor',
                submitDate: '05 Mei 2024',
                status: 'Ditolak',
                statusClass: 'status-rejected',
                approvals: [{
                        level: 'Supervisor',
                        status: 'approved',
                        by: 'Budi Santoso',
                        date: '06 Mei 2024'
                    },
                    {
                        level: 'Manager',
                        status: 'rejected',
                        by: 'Andi Wijaya',
                        date: '07 Mei 2024'
                    },
                    {
                        level: 'Direktur',
                        status: 'pending',
                        by: '',
                        date: ''
                    }
                ],
                items: [{
                        name: 'Printer',
                        specs: 'HP LaserJet Pro M404dn',
                        qty: 3,
                        unit: 'Unit'
                    },
                    {
                        name: 'Scanner',
                        specs: 'Epson DS-530 II',
                        qty: 2,
                        unit: 'Unit'
                    }
                ],
                reason: 'Penggantian printer dan scanner yang rusak di departemen HR dan Admin.',
                notes: 'Manager: Ditolak karena masih ada printer yang bisa direlokasi dari departemen lain. Mohon koordinasi dengan IT untuk optimalisasi peralatan yang ada.'
            },
            'SPB-2023-112': {
                docNo: 'SPB-2023-112',
                serviceType: 'Pengadaan Jasa',
                itemName: 'Pelatihan Karyawan',
                submitDate: '28 April 2024',
                status: 'Dalam Proses',
                statusClass: 'status-progress',
                approvals: [{
                        level: 'Supervisor',
                        status: 'approved',
                        by: 'Budi Santoso',
                        date: '29 April 2024'
                    },
                    {
                        level: 'Manager',
                        status: 'approved',
                        by: 'Andi Wijaya',
                        date: '01 Mei 2024'
                    },
                    {
                        level: 'Direktur',
                        status: 'progress',
                        by: '',
                        date: ''
                    }
                ],
                items: [{
                    name: 'Pelatihan Leadership',
                    specs: 'Program pelatihan kepemimpinan untuk supervisor',
                    qty: 1,
                    unit: 'Batch'
                }],
                reason: 'Meningkatkan kemampuan kepemimpinan para supervisor untuk mendukung pengembangan tim.',
                notes: 'Manager: Disetujui sebagai bagian dari program pengembangan SDM tahunan.'
            }
        };

        // Detail buttons click handler
        document.querySelectorAll('.action-btn').forEach(button => {
            button.addEventListener('click', function() {
                const docId = this.getAttribute('data-doc-id');
                const docData = documentData[docId];

                if (docData) {
                    // Populate modal with document data
                    document.getElementById('modalDocumentNo').textContent = docData.docNo;
                    document.getElementById('modalServiceType').textContent = docData.serviceType;
                    document.getElementById('modalItemName').textContent = docData.itemName;
                    document.getElementById('modalSubmitDate').textContent = docData.submitDate;

                    const statusEl = document.getElementById('modalStatus');
                    statusEl.textContent = docData.status;
                    statusEl.className = 'status-badge ' + docData.statusClass;

                    // Set download link
                    document.getElementById('downloadPdf').href = 'download.php?doc=' + docData.docNo;

                    // Clear and populate approval process
                    const approvalList = document.querySelector('.list-group');
                    approvalList.innerHTML = '';

                    docData.approvals.forEach(approval => {
                        let icon, iconClass, statusText;

                        if (approval.status === 'approved') {
                            icon = 'check-circle';
                            iconClass = 'text-success';
                            statusText = `Disetujui oleh ${approval.by} pada ${approval.date}`;
                        } else if (approval.status === 'rejected') {
                            icon = 'times-circle';
                            iconClass = 'text-danger';
                            statusText = `Ditolak oleh ${approval.by} pada ${approval.date}`;
                        } else if (approval.status === 'waiting') {
                            icon = 'clock';
                            iconClass = 'text-warning';
                            statusText = 'Menunggu persetujuan';
                        } else {
                            icon = 'hourglass-half';
                            iconClass = 'text-secondary';
                            statusText = 'Belum diproses';
                        }

                        const li = document.createElement('li');
                        li.className = 'list-group-item';
                        li.innerHTML = `
                            <i class="fas fa-${icon} ${iconClass} me-2"></i> <strong>${approval.level}</strong>
                            <div class="small text-muted ms-4">${statusText}</div>
                        `;
                        approvalList.appendChild(li);
                    });

                    // Clear and populate items table
                    const itemsTableBody = document.querySelector('.table-responsive tbody');
                    itemsTableBody.innerHTML = '';

                    docData.items.forEach(item => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${item.name}</td>
                            <td>${item.specs}</td>
                            <td>${item.qty}</td>
                            <td>${item.unit}</td>
                        `;
                        itemsTableBody.appendChild(tr);
                    });

                    // Set reason and notes
                    document.querySelector('.modal-body .mt-3 p').textContent = docData.reason;
                    document.querySelector('.modal-body .mt-3:last-child p').textContent = docData.notes;
                }

                // Show modal
                var modal = new bootstrap.Modal(document.getElementById('documentDetailModal'));
                modal.show();
            });
        });

        // Filter functionality
        document.querySelectorAll('.filter-section select').forEach(select => {
            select.addEventListener('change', function() {
                applyFilters();
            });
        });

        // Search functionality
        document.querySelector('#searchButton').addEventListener('click', function() {
            applyFilters();
        });

        document.querySelector('#searchInput').addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
        document.querySelector('#resetButton').addEventListener('click', function() {
            // Kosongkan input pencarian
            document.querySelector('#searchInput').value = '';

            // Kembalikan tampilan semua baris
            const rows = document.querySelectorAll('.status-table tbody tr');
            rows.forEach(row => {
                row.style.display = ''; // Menampilkan semua baris
            });

            // Reset semua filter lainnya jika ada
            resetFilters();
            applyFilters(); // Terapkan filter setelah reset
        });


        function resetFilters() {
            document.querySelector('#filterStatus').value = ''; // Reset status filter
            document.querySelector('#filterPeriod').value = ''; // Reset filter tanggal mulaiS
        }

        function applyFilters() {
            const statusFilter = document.getElementById('filterStatus').value;
            const periodFilter = document.getElementById('filterPeriod').value;
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();

            // Get all rows
            const rows = document.querySelectorAll('.status-table tbody tr');

            rows.forEach(row => {
                let shouldShow = true;

                // Apply status filter
                if (statusFilter) {
                    const statusText = row.querySelector('.status-badge').textContent.toLowerCase().trim();

                    if (statusFilter === 'pending' && statusText !== 'menunggu') shouldShow = false;
                    if (statusFilter === 'approved' && statusText !== 'disetujui') shouldShow = false;
                    if (statusFilter === 'selesai' && statusText !== 'selesai') shouldShow = false;
                    if (statusFilter === 'rejected' && statusText !== 'ditolak') shouldShow = false;
                    if (statusFilter === 'progress') {
                        const progressStatuses = ['diteruskan', 'proses', 'proses_pm', 'proses_gm', 'accept_gm', 'serahkan_wh'];
                        if (!progressStatuses.includes(statusText)) {
                            shouldShow = false;
                        }
                    }
                }
                // Apply search filter
                if (searchTerm) {
                    const docNo = row.cells[0].textContent.toLowerCase(); // No. Dokumen
                    const serviceType = row.cells[1].textContent.toLowerCase(); // Jenis Layanan
                    const itemName = row.cells[2].textContent.toLowerCase(); // Nama Item
                    const statusText = row.querySelector('.status-badge').textContent.toLowerCase(); // Status

                    // Check if search term is present in any of the relevant columns
                    if (!docNo.includes(searchTerm) &&
                        !serviceType.includes(searchTerm) &&
                        !itemName.includes(searchTerm) &&
                        !statusText.includes(searchTerm)) {
                        shouldShow = false;
                    }
                }

                // Apply period filter (simplified for demo)
                if (periodFilter) {
                    const today = new Date();
                    const submitDate = new Date(row.cells[3].textContent.replace('Mei', 'May'));

                    if (periodFilter === 'this-month') {
                        if (submitDate.getMonth() !== today.getMonth() ||
                            submitDate.getFullYear() !== today.getFullYear()) {
                            shouldShow = false;
                        }
                    } else if (periodFilter === 'last-month') {
                        const lastMonth = today.getMonth() === 0 ? 11 : today.getMonth() - 1;
                        const lastMonthYear = today.getMonth() === 0 ? today.getFullYear() - 1 : today.getFullYear();

                        if (submitDate.getMonth() !== lastMonth ||
                            submitDate.getFullYear() !== lastMonthYear) {
                            shouldShow = false;
                        }
                    } else if (periodFilter === 'last-3-months') {
                        const threeMonthsAgo = new Date(today);
                        threeMonthsAgo.setMonth(today.getMonth() - 3);

                        if (submitDate < threeMonthsAgo) {
                            shouldShow = false;
                        }
                    }
                }

                // Show or hide row
                if (shouldShow) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Reset filters button (could be added to the UI)
        function resetFilters() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterPeriod').value = '';
            document.getElementById('searchInput').value = '';

            document.querySelectorAll('.status-table tbody tr').forEach(row => {
                row.style.display = '';
            });
        }
    </script>

    <?php include '../includes/footer_user.php'; ?>