<!-- navbar_user.php -->
<?php
include '../config/koneksi.php';

$currentPage = basename($_SERVER['PHP_SELF']);

$queryNotif = "SELECT COUNT(*) as jumlah FROM pengajuan_barang WHERE status IN ('proses_pm','accept_gm')";
$resultNotif = mysqli_query($conn, $queryNotif);
$dataNotif = mysqli_fetch_assoc($resultNotif);
$jumlahNotif = $dataNotif['jumlah'];

?>
<style>
  :root {
    --primary-color: #1f2744;
    --secondary-color: #28a745;
    --text-color: #333;
    --light-text: #fff;
    --border-color: #e0e0e0;
    --hover-color: #f5f5f5;
    --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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

  /* Animations */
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

  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .navbar {
      padding: 15px;
    }

    .navbar-right .nav-item {
      margin-left: 15px;
    }

    .overlay-content h1 {
      font-size: 2.5rem;
    }

    .overlay-content p {
      font-size: 1.2rem;
    }

    .feature-cards {
      flex-direction: column;
      align-items: center;
    }

    .feature-card {
      width: 100%;
      max-width: 100%;
    }

    .footer-company {
      font-size: 20px;
    }

    .footer-tagline {
      font-size: 14px;
      padding: 0 20px;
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

    .overlay-content h1 {
      font-size: 2rem;
    }

    .overlay-content p {
      font-size: 1rem;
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

<nav class="navbar">
  <div class="navbar-container">
    <div class="navbar-left">
      <img src="../img/logo.png" alt="Logo Superior" class="logo-navbar">
      <div class="brand-title">Procurement Manager</div>
    </div>

    <button class="mobile-menu-btn">
      <i class="fas fa-bars"></i>
    </button>

    <div class="navbar-right">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="../approval/procurement_manager.php" class="nav-link <?= $currentPage === 'procurement_manager.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="../hal_approval/hal_procurement.php" class="nav-link <?= $currentPage === 'hal_procurement.php' ? 'active' : '' ?>">
            <i class="fas fa-shopping-cart"></i>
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
          <a href="../index.php" class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>