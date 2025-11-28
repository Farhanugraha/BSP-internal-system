<?php
// Mulai session 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../config/koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_name'])) {
    if (isset($_SESSION['id'])) {
        $id = $_SESSION['id'];

        $query = "SELECT nama FROM users WHERE id = ?";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $_SESSION['user_name'] = $row['nama'];
            } else {
                $_SESSION['user_name'] = 'User';
            }

            $stmt->close();
        } else {
            echo "Gagal menyiapkan statement: " . $conn->error;
        }
    } else {
        $_SESSION['user_name'] = 'User';
    }
}

// Simpan ID user dari session
$user_id = $_SESSION['id'];

// Reset notifikasi jika halaman status.php dibuka
if (basename($_SERVER['PHP_SELF']) == 'status.php') {
    $reset_query = "UPDATE pengajuan_barang SET is_seen = 1 WHERE user_id = ? AND status = 'ditolak' AND is_seen = 0";
    $reset_stmt = $conn->prepare($reset_query);
    if ($reset_stmt) {
        $reset_stmt->bind_param("i", $user_id);
        $reset_stmt->execute();
        $reset_stmt->close();
    }
}

// Hitung jumlah notifikasi status ditolak yang belum dibaca
$notif_query = "SELECT COUNT(*) AS jumlah_ditolak FROM pengajuan_barang WHERE user_id = ? AND status = 'ditolak' AND is_seen = 0";
$notif_stmt = $conn->prepare($notif_query);
$jumlah_ditolak = 0;

if ($notif_stmt) {
    $notif_stmt->bind_param("i", $user_id);
    $notif_stmt->execute();
    $notif_result = $notif_stmt->get_result();
    if ($row = $notif_result->fetch_assoc()) {
        $jumlah_ditolak = $row['jumlah_ditolak'];
    }
    $notif_stmt->close();
}
?>

<style>
    /* Navbar styles */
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

    /* Logo style fix */
    .navbar-brand {
        display: flex;
        align-items: center;
    }

    .navbar-brand img {
        height: 40px;
        /* Set fixed height for logo */
        width: auto;
        /* Maintain aspect ratio */
        margin-right: 10px;
    }

    .navbar-brand span {
        color: var(--text-light);
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .navbar-brand small {
        font-size: 80%;
        opacity: 0.8;
    }

    .badge.bg-danger {
        background-color: red;
        color: white;
        font-size: 0.75rem;
        padding: 4px 7px;
        border-radius: 10px;
        margin-left: 5px;
    }
</style>


<nav class="navbar navbar-expand-lg navbar-dashboard">
    <div class="container">
        <a class="navbar-brand" href="dashboarduser.php">
            <img src="../img/logo.png" alt="PT. BSP Logo">
            <span>
                PT. BSP
                <small>APPROVAL SISTEM</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fas fa-bars text-light"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboarduser.php') ? 'active' : ''; ?>" href="dashboarduser.php">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'request_form.php') ? 'active' : ''; ?>" href="request_form.php">
                        <i class="fas fa-file-alt me-2"></i>Dokumen
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'request_status.php') ? 'active' : ''; ?>" href="request_status.php">
                        <i class="fas fa-check-circle me-2"></i>Approval
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'status.php') ? 'active' : ''; ?>" href="status.php">
                        <i class="fas fa-tasks me-2"></i>Status
                        <?php if ($jumlah_ditolak > 0): ?>
                            <span class="badge bg-danger"><?php echo $jumlah_ditolak; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <div class="user-welcome me-3">
                    <img src="../img/profil.png" alt="User Avatar" class="user-avatar">
                    <span class="d-none d-sm-inline">Selamat Datang, <b><?php echo $_SESSION['user_name'] ?? 'User'; ?></b></span>
                </div>
                <div class="dropdown">
                    <button class="btn btn-outline-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <!-- Form logout -->
                        <li>
                            <form action="../config/logout.php" method="POST">
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>