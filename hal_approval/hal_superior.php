<?php

session_start();
include '../config/koneksi.php'; // pastikan path-nya sesuai


// notifikasi navbar
$queryNotif = "SELECT COUNT(*) as jumlah FROM pengajuan_barang WHERE status IN ('menunggu')";
$resultNotif = mysqli_query($conn, $queryNotif);
$dataNotif = mysqli_fetch_assoc($resultNotif);
$jumlahNotif = $dataNotif['jumlah'];

$success = '';
$error = '';


// Proses update status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
  // Ambil data dari form
  $id = $_POST['id'];
  $new_status = $_POST['status'];

  // Pastikan ID dan status valid
  if (empty($id) || empty($new_status)) {
    $error = "ID atau Status tidak valid.";
  } else {
    // Query update status
    $update_query = "UPDATE pengajuan_barang SET status = '$new_status' WHERE id = $id";

    // Menjalankan query
    if (mysqli_query($conn, $update_query)) {
      $success = "Status berhasil diperbarui.";  // Pesan sukses
      // Redirect untuk memuat ulang data setelah update
      header("Location: " . $_SERVER['PHP_SELF']);
      exit();
    } else {
      $error = "Gagal memperbarui status: " . mysqli_error($conn);  // Pesan error
    }
  }
}

// Fungsi hapus data pengajuan
if (isset($_POST['delete'])) {
  $id = $_POST['id'];

  // Pastikan id valid (opsional, untuk keamanan)
  if (is_numeric($id)) {
    $delete_query = "DELETE FROM pengajuan_barang WHERE id = $id";
    if (mysqli_query($conn, $delete_query)) {
      echo "<script>alert('Data berhasil dihapus.'); window.location.href='hal_superior.php';</script>";
    } else {
      echo "<script>alert('Gagal menghapus data.');</script>";
    }
  } else {
    echo "<script>alert('ID tidak valid.');</script>";
  }
}

if (isset($_POST['submitTolak'])) {

  $id = $_POST['id_pengajuan'];
  $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

  $query = "UPDATE pengajuan_barang SET status='ditolak', revisi='$keterangan' WHERE id=$id";
  $result = mysqli_query($conn, $query);

  if ($result) {
    echo "<script>alert('Pengajuan berhasil ditolak'); window.location.href='hal_superior.php';</script>";
  } else {
    echo "<script>alert('Gagal menolak pengajuan');</script>";
  }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approval Superior</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #1a56db;
      --secondary-color: #60a5fa;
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
    /* .navbar {
      background-color: #172b4d;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem 2rem;
      box-shadow: var(--shadow-md);
    }

    .navbar-left {
      display: flex;
      align-items: center;
    }

    .navbar-right {
      display: flex;
      align-items: center;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: white;
      font-weight: 700;
      font-size: 1.5rem;
    }

    .navbar-brand img {
      height: 40px;
      margin-right: 0.75rem;
    }

    .navbar-nav {
      display: flex;
      list-style: none;
      margin: 0;
      padding: 0;
      align-items: center;
    }

    .nav-item {
      margin-left: 1.5rem;
    }

    .nav-link {
      color: rgba(255, 255, 255, 0.85);
      text-decoration: none;
      padding: 0.5rem 0.75rem;
      border-radius: var(--rounded-md);
      transition: var(--transition);
      display: flex;
      align-items: center;
      font-weight: 500;
    }

    .nav-link.active {
      color: white;
      background-color: rgba(46, 204, 113, 0.2);
    }

    .nav-link:hover:not(.active) {
      color: white;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .nav-link i {
      margin-right: 0.5rem;
    }

    .notification-badge {
      background-color: #e74c3c;
      color: white;
      border-radius: 50%;
      min-width: 20px;
      height: 20px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      margin-left: 0.5rem;
      padding: 0 4px;
    } */

    .popup-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .popup-container {
      background-color: #fff;
      border-radius: 10px;
      width: 400px;
      padding: 0;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      overflow: hidden;
      font-family: sans-serif;
    }

    .popup-header {
      background-color: #dc3545;
      /* warna merah */
      color: white;
      padding: 1rem;
      font-size: 1.3rem;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .popup-body {
      padding: 1.5rem;
      font-size: 1rem;
    }

    .popup-body label {
      display: block;
      margin-bottom: 0.5rem;
      font-size: 1.1rem;
      font-weight: 500;
    }

    .popup-body textarea {
      width: 100%;
      height: 120px;
      padding: 10px;
      font-size: 1rem;
      border-radius: 8px;
      border: 1px solid #ccc;
      resize: none;
    }

    .popup-footer {
      padding: 1rem 1.5rem;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background-color: #f9f9f9;
      border-top: 1px solid #eee;
    }

    .close-btn {
      background: none;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      color: white;
    }

    textarea.form-control {
      border-radius: 8px;
    }

    .btn-secondary,
    .btn-danger {
      padding: 0.75rem 1.5rem;
      border-radius: 10px;
    }

    .btn-danger {
      background-color: red;
      color: white;
    }


    /* Ensure modal is on top of the overlay */
    .modal {
      z-index: 1050;
    }


    /* Button Tolak */
    .btn-tolak {
      background-color: #e74c3c;
      color: white;
      border-radius: 5px;
      padding: 10px 20px;
    }

    .btn-tolak:hover {
      background-color: #c0392b;
    }

    /* Header Styles */
    .header {
      margin-top: 50px;
      position: relative;
      /* gabungkan linear-gradient transparan gelap dengan gambar */
      background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.3)), url('../img/latar 1.jpg');
      background-size: cover;
      background-position: center;
      height: 200px;
      display: flex;
      align-items: center;
      color: white;
    }

    /* .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to right, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.1));
     
    } */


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


    .form-control {
      border-radius: 4px;
      padding: 12px;
    }

    .btn-secondary {
      background-color: #6c757d;
      color: white;
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
    }


    /* Main Content Styles */
    .container {
      max-width: 1600px;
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
      text-align: center;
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

    .dropdown-status {
      width: 100%;
      /* Buat mengisi kontainer */
      min-width: 220px;
      /* Lebar minimum */
      max-width: 300px;
      /* Opsional: batasi lebar maksimal */

      padding: 0.6rem 1rem;
      /* Perbesar padding */
      font-size: 0.85rem;
      /* Perbesar font sedikit */
      border: 0.5px solid var(--border-color, #d1d5db);
      border-radius: 8px;

      background-color: #f9fafb;
      color: #374151;
      text-align-last: center;

      appearance: none;
      transition: all 0.3s ease;
      box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);

      background-image: url("data:image/svg+xml,%3Csvg fill='%236b7280' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 0.75rem center;
      background-size: 1rem;

      margin-bottom: 0.5rem;
    }

    .dropdown-status:focus {
      outline: none;
      border-color: var(--primary-color, #3b82f6);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
      background-color: #fff;
    }



    .status.pending {
      background-color: rgba(245, 158, 11, 0.1);
      color: var(--warning-color);
    }



    .status.approved {
      background-color: rgba(34, 197, 94, 0.1);
      color: var(--success-color);
    }


    .status.rejected {
      background-color: rgba(239, 68, 68, 0.1);
      color: var(--danger-color);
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
      background-color: var(--info-color);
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

    .btn-update {
      background-color: #3B82F6;
      color: white;
    }

    .btn-update:hover {
      background-color: #2563EB;
      box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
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
      .header-content h1 {
        font-size: 1.75rem;
      }

      .container {
        padding: 1rem;
      }

      .footer-container {
        grid-template-columns: 1fr;
        padding: 0 1rem;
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
      .header-content {
        padding-left: 1rem;
      }

      .header-content h1 {
        font-size: 1.5rem;
      }

      .table th:nth-child(4),
      .table td:nth-child(4) {
        display: none;

      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->

  <?php include "../includes/navbar/navbar_superior.php"; ?>
  <!-- Header -->
  <div class="header">
    <div class="overlay"></div>
    <div class="header-content">
      <h1>Approval Superior</h1>
      <div class="breadcrumb">
        <a href="../approval/superior.php">Beranda</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span>Approval Superior</span>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">
    <div class="card">
      <div class="card-header">
        <h2>
          <i class="fas fa-clipboard-check"></i>
          Permintaan Menunggu Persetujuan Superior
        </h2>
      </div>
      <div class="card-body">
        <!-- Menampilkan Alert -->
        <?php if ($success): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php elseif ($error): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Pengaju</th>
                <th>Departemen</th>
                <th>Nama Barang/Jasa</th>
                <th>Qty</th>
                <th>Tanggal Diperlukan</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "
              SELECT pb.*, u.nama AS nama_pengaju, u.departemen
              FROM pengajuan_barang pb
              LEFT JOIN users u ON pb.user_id = u.id
              ";
              $result = mysqli_query($conn, $query);
              $no = 1;

              if (mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):

                  $is_dropdown_disabled = in_array(strtolower($row['status']), ['proses_pm', 'proses_gm', 'selesai']);
              ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <!-- Menambahkan Nama Pengaju -->
                    <td><?= htmlspecialchars($row['nama_pengaju']) ?></td>
                    <!-- Menambahkan Departemen -->
                    <td><?= htmlspecialchars($row['departemen']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= $row['tanggal_diperlukan'] ?></td>
                    <td><?= $row['keterangan'] ?></td>
                    <td>
                      <?php
                      $status_label = strtolower($row['status']);
                      $status_class = ''; // Untuk class tambahan sesuai status
                      $status_text = '';  // Untuk teks yang ditampilkan

                      switch ($status_label) {
                        case 'menunggu':
                          $status_class = 'pending';
                          $status_text = 'Menunggu';
                          break;
                        case 'disetujui':
                          $status_class = 'approved';
                          $status_text = 'Disetujui';
                          break;
                        case 'ditolak':
                          $status_class = 'rejected';
                          $status_text = 'Ditolak';
                          break;
                        case 'diteruskan':
                          $status_class = 'pending';
                          $status_text = 'Diteruskan';
                          break;
                        case 'proses':
                          $status_class = 'pending';
                          $status_text = 'Proses';
                          break;
                        case 'proses_pm':
                          $status_class = 'pending';
                          $status_text = 'Procurement Proses';
                          break;
                        case 'proses_gm':
                          $status_class = 'pending';
                          $status_text = 'General Manager Proses';
                          break;
                        case 'accept_gm':
                          $status_class = 'approved';
                          $status_text = 'Warehouse Ready';
                          break;
                        case 'serahkan_wh':
                          $status_class = 'pending';
                          $status_text = 'Proses Warehouse';
                          break;
                        case 'selesai':
                          $status_class = 'approved';
                          $status_text = 'Selesai';
                          break;
                        default:
                          $status_class = 'default';
                          $status_text = '-';
                          break;
                      }


                      echo '<span class="status ' . $status_class . '">' . $status_text . '</span>';

                      $disabled_statuses = ['diteruskan'];
                      $is_disabled = $is_dropdown_disabled || in_array($row['status'], $disabled_statuses);
                      ?>

                    </td>
                    <td class="text-center">
                      <form method="post" action="" class="d-flex flex-column align-items-center gap-2">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">

                        <!-- Dropdown status -->
                        <select name="status" class="form-select form-select-sm text-center dropdown-status" style="min-width: 160px;" required
                          <?= $is_disabled ? 'disabled' : '' ?>>
                          <option value="menunggu" <?= $row['status'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                          <option value="diteruskan" <?= $row['status'] == 'diteruskan' ? 'selected' : '' ?>>Validasi Warehouse</option>
                          <option value="proses" <?= $row['status'] == 'proses' ? 'selected' : '' ?>>Proses</option>
                          <option value="disetujui" <?= $row['status'] == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                        </select>

                        <!-- Tombol Aksi -->
                        <div class="btn-group">
                          <button type="submit" name="update_status" class="btn btn-update btn-sm" <?= $is_dropdown_disabled ? 'disabled' : '' ?>>
                            <i class="fas fa-save"></i> Update
                          </button>
                          <button type="button" class="btn btn-secondary btn-sm" onclick="showPopup(<?= $row['id']; ?>)">
                            Tolak
                          </button>
                          <button type="submit" name="delete" class="btn btn-reject btn-sm"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash-alt"></i> Hapus
                          </button>
                        </div>
                      </form>
                    </td>

                  </tr>
                <?php
                endwhile;
              else:
                ?>
                <tr>
                  <td colspan="9" class="text-center text-muted">
                    <i class="fas fa-clipboard-check fa-2x"></i>
                    <p class="mt-2">Tidak ada pengajuan yang menunggu persetujuan.</p>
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

  <!-- Pop Up keterangan tolak -->
  <!-- Popup -->
  <div id="popupTolak" class="popup-overlay">
    <div class="popup-container">
      <div class="popup-header">
        Konfirmasi Penolakan
        <button class="close-btn" onclick="closePopup()">&times;</button>
      </div>

      <form method="POST">
        <div class="popup-body">
          <input type="hidden" name="id_pengajuan" id="popupIdPengajuan">

          <label for="keterangan">Keterangan</label>
          <textarea name="keterangan" id="keterangan" required></textarea>
        </div>

        <div class="popup-footer">
          <button type="button" class="btn btn-secondary btn-sm" onclick="closePopup()">Batal</button>
          <button type="submit" name="submitTolak" class="btn btn-danger btn-sm">Simpan</button>
        </div>
      </form>
    </div>
  </div>



  <!-- Overlay -->
  <div id="overlay" class="overlay"></div>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.min.js"></script>


  <script>
    function showPopup(id) {
      document.getElementById('popupTolak').style.display = 'flex';
      document.getElementById('popupIdPengajuan').value = id;
    }

    function closePopup() {
      document.getElementById('popupTolak').style.display = 'none';
    }
  </script>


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
            <a href="../approval/superior.php">
              <i class="fas fa-chevron-right"></i> Beranda
            </a>
          </li>
          <li>
            <a href="../approval/superior.php">
              <i class="fas fa-chevron-right"></i> Permintaan
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> PT. Bumi Sawindo Permai. All Rights Reserved.</p>
    </div>
  </footer>


</body>

</html>