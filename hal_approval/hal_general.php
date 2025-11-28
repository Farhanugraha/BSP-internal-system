<?php
include '../config/koneksi.php'; // pastikan path-nya sesuai
error_reporting(0);

$queryNotif = "SELECT COUNT(*) as jumlah FROM pengajuan_barang WHERE status IN ('proses_gm')";
$resultNotif = mysqli_query($conn, $queryNotif);
$dataNotif = mysqli_fetch_assoc($resultNotif);
$jumlahNotif = $dataNotif['jumlah'];


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['aksi'], $_POST['id'])) {
  $id = intval($_POST['id']); // pastikan ID berupa angka
  $aksi = $_POST['aksi'];

  // Tentukan status berdasarkan aksi
  if ($aksi === 'setujui') {
    $status_baru = 'accept_gm';
  } elseif ($aksi === 'tolak') {
    $status_baru = 'ditolak';
  }

  // Jalankan update jika ada status yang ditentukan
  if (isset($status_baru)) {
    $query_update = "UPDATE pengajuan_barang SET status = '$status_baru' WHERE id = $id";
    mysqli_query($conn, $query_update);
  }

  // Redirect untuk mencegah resubmit saat refresh
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}
?>
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approval General Manager</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #1f2744;
      --secondary-color: #28a745;
      --text-color: #333;
      --light-text: #fff;
      --success-color: #22c55e;
      --danger-color: #ef4444;
      --warning-color: #f59e0b;
      --info-color: #3b82f6;
      --light-color: #f9f9f9;
      --dark-color: #1f2937;
      --grey-color: #6b7280;
      --border-color: #e5e7eb;
      --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
      --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --rounded-sm: 0.125rem;
      --rounded-md: 0.375rem;
      --rounded-lg: 0.5rem;
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f3f4f6;
      margin: 0;
      padding: 0;
      color: var(--dark-color);
      line-height: 1.5;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar Styles */
    .navbar {
      width: 100%;
      background-color: var(--primary-color);
      padding: 15px 30px;
      position: fixed;
      top: 0;
      z-index: 1000;
      box-shadow: var(--shadow-md);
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

    /* Mobile Menu Button */
    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      color: white;
      font-size: 24px;
      cursor: pointer;
    }

    /* Header Styles */
    .header {
      position: relative;
      background-image: url('../img/latar 1.jpg');
      background-size: cover;
      background-position: center;
      height: 200px;
      display: flex;
      align-items: center;
      color: white;
      /* Added to account for fixed navbar */
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.4));
    }

    .header-content {
      position: relative;
      z-index: 1;
      padding-left: 2rem;
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    .header-content h1 {
      margin: 0;
      font-size: 2.25rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .breadcrumb {
      display: flex;
      align-items: center;
      font-size: 0.875rem;
    }

    .breadcrumb a {
      color: white;
      text-decoration: none;
      transition: var(--transition);
    }

    .breadcrumb a:hover {
      color: #e0e0ff;
      text-decoration: underline;
    }

    .breadcrumb .separator {
      margin: 0 0.5rem;
      color: rgba(255, 255, 255, 0.7);
    }

    /* Main Content Styles */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
      flex: 1;
    }

    .card {
      background-color: white;
      border-radius: var(--rounded-lg);
      box-shadow: var(--shadow-md);
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .card-header {
      background-color: white;
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid var(--border-color);
    }

    .card-header h2 {
      margin: 0;
      font-size: 1.25rem;
      font-weight: 600;
      color: var(--dark-color);
      display: flex;
      align-items: center;
    }

    .card-header h2 i {
      margin-right: 0.75rem;
      color: var(--primary-color);
    }

    .card-body {
      padding: 1.5rem;
    }

    /* Table Styles */
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      font-size: 0.875rem;
    }

    .table th,
    .table td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
      vertical-align: middle;
    }

    .table th {
      background-color: var(--primary-color);
      color: white;
      font-weight: 500;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
    }

    .table th:first-child {
      border-top-left-radius: var(--rounded-md);
    }

    .table th:last-child {
      border-top-right-radius: var(--rounded-md);
    }

    .table tr:hover {
      background-color: rgba(0, 0, 0, 0.02);
    }

    .table tr:last-child td {
      border-bottom: none;
    }

    .status {
      font-weight: 600;
      text-transform: capitalize;
      display: inline-flex;
      align-items: center;
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
    }

    .status.pending {
      background-color: rgba(245, 158, 11, 0.1);
      color: var(--warning-color);
    }

    .status.pending::before {
      content: "";
      display: inline-block;
      width: 0.5rem;
      height: 0.5rem;
      border-radius: 50%;
      background-color: var(--warning-color);
      margin-right: 0.375rem;
    }

    .status.approved {
      background-color: rgba(34, 197, 94, 0.1);
      color: var(--success-color);
    }

    .status.approved::before {
      content: "";
      display: inline-block;
      width: 0.5rem;
      height: 0.5rem;
      border-radius: 50%;
      background-color: var(--success-color);
      margin-right: 0.375rem;
    }

    .status.rejected {
      background-color: rgba(239, 68, 68, 0.1);
      color: var(--danger-color);
    }

    .status.rejected::before {
      content: "";
      display: inline-block;
      width: 0.5rem;
      height: 0.5rem;
      border-radius: 50%;
      background-color: var(--danger-color);
      margin-right: 0.375rem;
    }

    /* Button Styles */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.5rem 1rem;
      border: none;
      border-radius: var(--rounded-md);
      cursor: pointer;
      font-weight: 500;
      font-size: 0.875rem;
      transition: var(--transition);
    }

    .btn i {
      margin-right: 0.5rem;
    }

    .btn-approve {
      background-color: var(--success-color);
      color: white;
    }

    .btn-approve:hover {
      background-color: #1da750;
      box-shadow: 0 2px 4px rgba(34, 197, 94, 0.3);
    }

    .btn-reject {
      background-color: var(--danger-color);
      color: white;
    }

    .btn-reject:hover {
      background-color: #dc2626;
      box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
    }

    .btn-group {
      display: flex;
      gap: 0.5rem;
    }

    /* Empty state */
    .empty-state {
      text-align: center;
      padding: 3rem 1.5rem;
      color: var(--grey-color);
    }

    .empty-state i {
      font-size: 3rem;
      margin-bottom: 1rem;
      color: #d1d5db;
    }

    .empty-state p {
      font-size: 1rem;
      margin-bottom: 1.5rem;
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


    /* Responsive styles */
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

      .header-content h1 {
        font-size: 1.75rem;
      }

      .container {
        padding: 1rem;
      }

      .btn {
        padding: 0.375rem 0.75rem;
        font-size: 0.75rem;
      }

      .table th,
      .table td {
        padding: 0.75rem;
      }

      .status {
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
      }
    }

    @media (max-width: 576px) {
      .navbar-right .nav-link span {
        display: none;
      }

      .navbar-right .nav-link i {
        margin-right: 0;
        font-size: 18px;
      }

      .navbar-right .nav-item {
        margin-left: 20px;
      }

      .header-content {
        padding-left: 1rem;
      }

      .header-content h1 {
        font-size: 1.5rem;
      }

      .table th:nth-child(4),
      .table td:nth-child(4) {
        display: none;
        /* Sembunyikan kolom yang kurang penting di mobile */
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar-container">
      <div class="navbar-left">
        <img src="../img/logo.png" alt="Logo PT. BSP" class="logo-navbar">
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
            <a href="../hal_approval/hal_general_manager.php" class="nav-link active">
              <i class="fas fa-check-circle"></i>
              <span>Permintaan</span>
              <div class="notification-bell">
                <i class="fas fa-bell"></i>
                <?php if ($jumlahNotif > 0): ?>
                  <div class="notification-count"><?= $jumlahNotif ?></div>
                <?php endif; ?>
              </div>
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

  <!-- Header -->
  <div class="header">
    <div class="overlay"></div>
    <div class="header-content">
      <h1>Approval General Manager</h1>
      <div class="breadcrumb">
        <a href="../approval/general_manager.php">Beranda</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span>Approval General Manager</span>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['aksi'], $_POST['id'])) {
    $id = intval($_POST['id']); // pastikan ID berupa angka
    $aksi = $_POST['aksi'];

    // Tentukan status berdasarkan aksi
    if ($aksi === 'setujui') {
      $status_baru = 'accept_gm';
    } elseif ($aksi === 'tolak') {
      $status_baru = 'ditolak';
    }

    // Jalankan update jika ada status yang ditentukan
    if (isset($status_baru)) {
      $query_update = "UPDATE pengajuan_barang SET status = '$status_baru' WHERE id = $id";
      mysqli_query($conn, $query_update);
    }

    // Redirect untuk mencegah resubmit saat refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
  }
  ?>

  <div class="container">
    <div class="card">
      <div class="card-header">
        <h2>
          <i class="fas fa-clipboard-check"></i>
          Permintaan Menunggu Persetujuan General Manager
        </h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Barang/Jasa</th>
                <th>Qty</th>
                <th>Tanggal Diperlukan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT * FROM pengajuan_barang WHERE status = 'proses_gm'";
              $result = $conn->query($query);
              $no = 1;

              if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
              ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= $row['tanggal_diperlukan'] ?></td>
                    <td>
                      <?php if ($row['status'] === 'proses_gm'): ?>
                        <span class="status pending">Menunggu Persetujuan</span>
                      <?php elseif ($row['status'] === 'accept_gm'): ?>
                        <span class="status approved">Disetujui</span>
                      <?php elseif ($row['status'] === 'ditolak'): ?>
                        <span class="status rejected">Ditolak</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group">
                        <form action="" method="post" style="display:inline;">
                          <input type="hidden" name="id" value="<?= $row['id'] ?>">
                          <button type="submit" name="aksi" value="setujui" class="btn btn-approve">
                            <i class="fas fa-check"></i> Setujui
                          </button>
                        </form>
                        <form action="" method="post" style="display:inline;">
                          <input type="hidden" name="id" value="<?= $row['id'] ?>">
                          <button type="submit" name="aksi" value="tolak" class="btn btn-reject">
                            <i class="fas fa-times"></i> Tolak
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php
                endwhile;
              else:
                ?>
                <tr>
                  <td colspan="6">
                    <div class="empty-state">
                      <i class="fas fa-clipboard-check"></i>
                      <p>Tidak ada pengajuan yang menunggu persetujuan General Manager.</p>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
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
      mobileMenuBtn.innerHTML = navbarRight.classList.contains('active') ?
        '<i class="fas fa-times"></i>' :
        '<i class="fas fa-bars"></i>';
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
  </script>
</body>

</html>