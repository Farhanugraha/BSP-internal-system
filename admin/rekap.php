<?php

include '../config/koneksi.php';

$where = [];

if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "pb.status = '$status'";
}

if (!empty($_GET['departemen'])) {
    $departemen = mysqli_real_escape_string($conn, $_GET['departemen']);
    $where[] = "u.departemen = '$departemen'";
}
if (!empty($_GET['tanggal_diajukann'])) {
    $tanggal = mysqli_real_escape_string($conn, $_GET['tanggal_diajukan']);
    $where[] = "pb.tanggal_diajukan = '$tanggal'";
}

$whereClause = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$query = "
    SELECT 
        pb.kode AS no_permintaan,
        u.nama AS nama_pemohon,
        u.departemen,
        pb.tanggal_diajukan,
        pb.nama_barang,
        pb.qty,
        pb.status
    FROM pengajuan_barang pb
    JOIN users u ON pb.user_id = u.id
    $whereClause
    ORDER BY pb.tanggal_diajukan DESC
";

$result = mysqli_query($conn, $query);


function getCountByStatus($conn, $status)
{
    $status = mysqli_real_escape_string($conn, $status);
    $query = "SELECT COUNT(*) AS total FROM pengajuan_barang WHERE status = '$status'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}
function getCountByMultipleStatus($conn, $statuses)
{
    $escapedStatuses = array_map(function ($status) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, $status) . "'";
    }, $statuses);
    $inClause = implode(",", $escapedStatuses);
    $query = "SELECT COUNT(*) AS total FROM pengajuan_barang WHERE status IN ($inClause)";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

$jumlahDisetujui = getCountByStatus($conn, 'selesai');
$jumlahDitolak = getCountByStatus($conn, 'ditolak');
$statusDiproses = ['menunggu', 'proses', 'diteruskan', 'proses_gm', 'proses_pm', 'accept_gm', 'serahkan_wh'];
$jumlahDiproses = getCountByMultipleStatus($conn, $statusDiproses);

// Total semua permintaan (tanpa memfilter status)
$totalPermintaanQuery = "SELECT COUNT(*) AS total FROM pengajuan_barang";
$totalPermintaanResult = mysqli_query($conn, $totalPermintaanQuery);
$totalPermintaan = mysqli_fetch_assoc($totalPermintaanResult)['total'];


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Permintaan Barang dan Jasa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4CAF50;
            --primary-dark: #3e8e41;
            --secondary: #007BFF;
            --secondary-dark: #0056b3;
            --light-gray: #f4f4f4;
            --dark-gray: #555;
            --white: #ffffff;
            --black: #333;
            --danger: #dc3545;
            --warning: #ffc107;
            --success: #28a745;
            --border-radius: 8px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
            /* Remove padding-top to prevent space at top */
            padding: 0;
        }

        /* Header Section */
        .header-section {
            position: relative;
            height: 180px;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('../img/latar 1.jpg') center center / cover no-repeat;
            display: flex;
            align-items: center;
            padding: 20px 30px;
            color: var(--white);
            /* Fixed margin to ensure proper spacing below navbar */
            margin-top: 0;
        }

        .header-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-content h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .breadcrumb {
            font-size: 14px;
            color: #ddd;
            padding: 0;
            margin: 0;
            background: transparent;
        }

        .breadcrumb a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }

        .breadcrumb a:hover {
            color: var(--white);
            text-decoration: underline;
        }

        /* Main Container */
        /* .container {
            width: 90%;
            max-width: 1200px;
            margin: -40px auto 40px;
            background-color: var(--white);
            padding: 25px;
            box-shadow: var(--box-shadow);
            border-radius: var(--border-radius);
            position: relative;
            z-index: 1;
        } */

        /* Dashboard Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            margin: 20px;
        }

        .stat-card {
            background-color: var(--white);
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }



        .stat-card i {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .stat-card .stat-value {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .stat-card .stat-label {
            font-size: 14px;
            color: var(--dark-gray);
        }

        /* Filter and Search Section */
        .filter-section {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .filter-header h2 {
            font-size: 18px;
            font-weight: 500;
            color: var(--black);
            margin: 0;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: var(--white);
        }

        .btn-secondary:hover {
            background-color: var(--secondary-dark);
        }

        .btn-light {
            background-color: #e9ecef;
            /* Warna latar belakang normal */
            color: var(--black);
            /* Warna teks */
        }

        .btn-light:hover {
            background-color: #adb5bd;
            /* Warna latar belakang gelap saat hover */
            color: white;
            /* Warna teks putih saat hover */
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            margin-bottom: 5px;
            color: var(--black);
        }

        .form-control {
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }

        .search-container {
            position: relative;
            margin-top: 20px;
        }

        .search-container input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-gray);
        }

        /* Table Section */
        .table-container {
            overflow-x: auto;
            margin-bottom: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table th,
        table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        table th {
            background-color: #f8f9fa;
            color: var(--black);
            font-weight: 500;
            white-space: nowrap;
        }

        table tr:hover {
            background-color: #f1f3f5;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 20px;
            white-space: nowrap;
            text-align: center;
        }

        /* Warna status */
        .status-disetujui {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .status-ditolak {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .status-menunggu {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .status-diteruskan {
            background-color: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        .status-proses {
            background-color: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .status-proses_pm {
            background-color: rgba(111, 66, 193, 0.1);
            color: #6f42c1;
        }

        .status-proses_gm {
            background-color: rgba(255, 87, 34, 0.1);
            color: #ff5722;
        }

        .status-accept_gm {
            background-color: rgba(0, 150, 136, 0.1);
            color: #009688;
        }

        .status-serahkan_wh {
            background-color: rgba(108, 117, 125, 0.1);
            color: #6c757d;
        }

        .status-selesai {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }


        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            background-color: #f8f9fa;
            color: var(--dark-gray);
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-action:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 25px;
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 5px;
            background-color: var(--white);
            color: var(--dark-gray);
            text-decoration: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .pagination .page-link:hover {
            background-color: #f8f9fa;
        }

        .pagination .active .page-link {
            background-color: var(--primary);
            color: var(--white);
        }

        .footer {
            width: 100%;
            background-color: #f5f5f5;
            padding: 10px 0;
            /* dll */
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                width: 95%;
                padding: 20px;
            }

            .filter-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .filter-actions {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 768px) {
            .header-section {
                height: 150px;
            }

            .dashboard-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .btn {
                font-size: 13px;
                padding: 7px 12px;
            }
        }

        @media (max-width: 576px) {
            .container {
                width: 100%;
                margin: -30px 0 0;
                border-radius: 0;
                padding: 20px 15px;
            }

            .header-section {
                height: 150px;
            }

            .header-content h1 {
                font-size: 22px;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            table th,
            table td {
                padding: 10px;
            }
        }
    </style>
    <?php include '../includes/navbar/navbar_admin.php'; ?>
</head>

<body>
    <!-- Header Section -->
    <header>
        <div class="header-section">
            <div class="header-content">
                <h1>Rekap Permintaan Barang dan Jasa</h1>
                <div class="breadcrumb">
                    <a href="dashboardadmin.php">
                        <i class="fas fa-home"></i> Beranda
                    </a> &gt; Rekap
                </div>
            </div>
        </div>
    </header>

    <!-- Dashboard Stats -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <div class="stat-value"><?= $jumlahDisetujui ?></div>
            <div class="stat-label">Selesai</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-times-circle"></i>
            <div class="stat-value"><?= $jumlahDitolak ?></div>
            <div class="stat-label">Ditolak</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <div class="stat-value"><?= $jumlahDiproses ?></div>
            <div class="stat-label">Dalam Proses</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-chart-line"></i>
            <div class="stat-value"><?= $totalPermintaan ?></div>
            <div class="stat-label">Total Permintaan</div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-header">
            <h2><i class="fas fa-filter"></i> Filter dan Pencarian</h2>
            <div class="filter-actions">
                <button type="button" class="btn btn-light" id="resetFilter">
                    <i class="fas fa-undo"></i> Reset
                </button>
                <a href="export_excel.php" class="btn btn-secondary">
                    <i class="fas fa-file-excel"></i> Ekspor Excel
                </a>
            </div>
        </div>

        <form action="" method="GET" class="filter-form">
            <div class="form-group">
                <label for="status">Status:</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diteruskan">Diteruskan</option>
                    <option value="proses">Proses</option>
                    <option value="proses_pm">Proses PM</option>
                    <option value="proses_gm">Proses GM</option>
                    <option value="accept_gm">Disetujui GM</option>
                    <option value="serahkan_wh">Serahkan WH</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <div class="form-group">
                <label for="departemen">Departemen:</label>
                <select name="departemen" id="departemen" class="form-control">
                    <option value="">Semua Departemen</option>
                    <option value="Administrasi" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Administrasi') ? 'selected' : '' ?>>Administrasi</option>
                    <option value="Superior" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Superior') ? 'selected' : '' ?>>Superior</option>
                    <option value="General Manager" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'General Manager') ? 'selected' : '' ?>>General Manager</option>
                    <option value="Procurement Manager" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Procurement Manager') ? 'selected' : '' ?>>Procurement Manager</option>
                    <option value="Warehouse Supervisor" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Warehouse Supervisor') ? 'selected' : '' ?>>Warehouse Supervisor</option>
                    <option value="IT" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'IT') ? 'selected' : '' ?>>IT</option>
                    <option value="Keuangan" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Keuangan') ? 'selected' : '' ?>>Keuangan</option>
                    <option value="Pemasaran" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Pemasaran') ? 'selected' : '' ?>>Pemasaran</option>
                    <option value="Sumber Daya Manusia" <?= (isset($_GET['departemen']) && $_GET['departemen'] == 'Sumber Daya Manusia') ? 'selected' : '' ?>>Sumber Daya Manusia</option>
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_diajukan">Tanggal Diajukan:</label>
                <input type="date" name="tanggal_diajukan" id="tanggal_diajukan" class="form-control" value="<?= isset($_GET['tanggal_diajukan']) ? $_GET['tanggal_diajukan'] : '' ?>">
            </div>

            <div class="form-group" style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" id="applyFilter"><i class="fas fa-search"></i> Terapkan Filter</button>
            </div>
        </form>

        <div class="search-container" style="margin-top: 20px;">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari berdasarkan nama pemohon, no. permintaan, atau barang/jasa...">
        </div>

        <!-- Table Section -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag"></i> No. Permintaan</th>
                        <th><i class="fas fa-user"></i> Nama Pemohon</th>
                        <th><i class="fas fa-building"></i> Departemen</th>
                        <th><i class="fas fa-calendar-alt"></i> Tanggal</th>
                        <th><i class="fas fa-box"></i> Barang/Jasa</th>
                        <th><i class="fas fa-sort-amount-up"></i> Jumlah</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="no_permintaan"><?= htmlspecialchars($row['no_permintaan']) ?></td>
                            <td class="nama_pemohon"><?= htmlspecialchars($row['nama_pemohon']) ?></td>
                            <td class="departemen"><?= htmlspecialchars($row['departemen']) ?></td>
                            <td class="tanggal"><?= date('d-m-Y', strtotime($row['tanggal_diajukan'])) ?></td>
                            <td class="nama_barang"><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td class="qty"><?= htmlspecialchars($row['qty']) ?></td>
                            <td>
                                <?php
                                $status = strtolower($row['status']);
                                $statusLabels = [
                                    'disetujui' => 'Disetujui',
                                    'ditolak' => 'Ditolak',
                                    'menunggu' => 'Menunggu',
                                    'diteruskan' => 'Diteruskan',
                                    'proses' => 'Diproses',
                                    'proses_pm' => 'Proses Procurement',
                                    'proses_gm' => 'Proses General Manager',
                                    'accept_gm' => 'Disetujui GM',
                                    'serahkan_wh' => 'Diserahkan ke Warehouse',
                                    'selesai' => 'Selesai'
                                ];
                                $label = isset($statusLabels[$status]) ? $statusLabels[$status] : ucfirst($status);
                                ?>
                                <span class="status-badge status-<?= $status ?>"><?= $label ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <ul class="pagination">
            <li class="page-item"><a class="page-link" href="#"><i class="fas fa-angle-left"></i></a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
            <li class="page-item"><a class="page-link" href="#"><i class="fas fa-angle-right"></i></a></li>
        </ul>
    </div>

    <script>
        function formatTanggalInputToTabel(tanggalInput) {
            if (!tanggalInput) return '';
            const [year, month, day] = tanggalInput.split("-");
            return `${day}-${month}-${year}`;
        }

        function applyFilters() {
            const status = document.getElementById('status').value.toLowerCase();
            const departemen = document.getElementById('departemen').value.toLowerCase();
            const tanggal = document.getElementById('tanggal_diajukan').value.trim();
            const searchText = document.getElementById('searchInput').value.toLowerCase();

            const formattedTanggal = formatTanggalInputToTabel(tanggal);

            const rows = document.querySelectorAll('#tableBody tr');

            rows.forEach(row => {
                const statusBadge = row.querySelector('.status-badge');
                const statusCell = statusBadge ? statusBadge.classList.contains('status-' + status) : false;
                const departemenCell = row.querySelector('.departemen')?.textContent.toLowerCase() || '';
                const tanggalCell = row.querySelector('.tanggal')?.textContent.trim() || '';
                const rowText = row.textContent.toLowerCase();

                let match = true;

                if (status && !statusCell) match = false;
                if (departemen && !departemenCell.includes(departemen)) match = false;
                if (tanggal && tanggalCell !== formattedTanggal) match = false;
                if (searchText && !rowText.includes(searchText)) match = false;

                row.style.display = match ? '' : 'none';
            });
        }

        // Terapkan filter saat form disubmit
        document.querySelector('.filter-form').addEventListener('submit', function(event) {
            event.preventDefault();
            applyFilters();
        });

        // Filter langsung saat mengetik di kolom search
        document.getElementById('searchInput').addEventListener('keyup', function() {
            applyFilters();
        });

        // Reset filter ke kondisi awal
        document.getElementById('resetFilter').addEventListener('click', function() {
            document.getElementById('status').value = '';
            document.getElementById('departemen').value = '';
            document.getElementById('tanggal_diajukan').value = '';
            document.getElementById('searchInput').value = '';
            applyFilters();
        });
    </script>


    <footer>
        <?php include '../includes/footer_admin.php'; ?>
    </footer>


</body>

</html>