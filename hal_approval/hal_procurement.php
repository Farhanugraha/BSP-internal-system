<?php
include '../config/koneksi.php'; // pastikan path-nya sesuai
error_reporting(0);

$queryNotif = "SELECT COUNT(*) as jumlah FROM pengajuan_barang WHERE status IN ('proses_pm','accept_gm')";
$resultNotif = mysqli_query($conn, $queryNotif);
$dataNotif = mysqli_fetch_assoc($resultNotif);
$jumlahNotif = $dataNotif['jumlah'];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['aksi'], $_POST['id'])) {
  $id = intval($_POST['id']);
  $aksi = $_POST['aksi'];
  $status_baru = '';

  switch ($aksi) {
    case 'setujui':
      $status_baru = 'proses_gm';
      break;
    case 'tolak':
      $status_baru = 'ditolak';
      if (isset($_POST['revisi']) && !empty($_POST['revisi'])) {
        $revisi = mysqli_real_escape_string($conn, $_POST['revisi']);
      } else {
        echo "<script>alert('Keterangan penolakan harus diisi!');</script>";
        exit;
      }
      break;
    case 'serahkan':
      $status_baru = 'serahkan_wh';
      break;
  }

  // Update status dan revisi
  if (isset($status_baru)) {
    if ($aksi == 'tolak') {
      $query_update = "UPDATE pengajuan_barang SET status = '$status_baru', revisi = '$revisi' WHERE id = $id";
    } else {
      $query_update = "UPDATE pengajuan_barang SET status = '$status_baru' WHERE id = $id";
    }

    if (mysqli_query($conn, $query_update)) {
      header("Location: " . $_SERVER['PHP_SELF']);
      exit;
    } else {
      echo "<script>alert('Terjadi kesalahan dalam mengupdate status.');</script>";
    }
  }
}



?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approval Procurement Manager</title>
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



    /* Label untuk keterangan */
    .label-revisi {
      font-size: 1.1rem;
      font-weight: bold;
      margin-bottom: 5px;
      display: block;
    }

    /* Input textarea untuk keterangan */
    .input-revisi {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      resize: vertical;
      min-height: 120px;
    }

    /* Popup Overlay */
    .popup-overlay {
      display: none;
      /* Sembunyikan popup di awal */
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.5);
      /* Latar belakang transparan */
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    /* Popup Container */
    .popup-container {
      background-color: #fff;
      border-radius: 15px;
      /* Border radius untuk sudut pop-up */
      width: 400px;
      padding: 0;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      font-family: sans-serif;
    }

    /* Header Popup */
    .popup-header {
      background-color: #dc3545;
      /* Merah untuk header */
      color: white;
      padding: 1rem;
      font-size: 1.3rem;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top-left-radius: 15px;
      /* Menggunakan border-radius di sudut kiri atas */
      border-top-right-radius: 15px;
      /* Menggunakan border-radius di sudut kanan atas */
    }

    /* Body Popup */
    .popup-body {
      padding: 1.5rem;
      font-size: 1rem;
      border-bottom-left-radius: 15px;
      /* Menambahkan border-radius pada bagian bawah kiri */
      border-bottom-right-radius: 15px;
      /* Menambahkan border-radius pada bagian bawah kanan */
    }

    /* Label dan Textarea */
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
      /* Sudut melengkung pada textarea */
      border: 1px solid #ccc;
      resize: none;
    }

    /* Footer Popup */
    .popup-footer {
      padding: 1rem 1.5rem;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      background-color: #f9f9f9;
      border-top: 1px solid #eee;
      border-bottom-left-radius: 15px;
      /* Border radius untuk bagian bawah kiri */
      border-bottom-right-radius: 15px;
      /* Border radius untuk bagian bawah kanan */
    }

    /* Tombol Batal dan Simpan */
    .btn-secondary {
      background-color: #6c757d;
      color: white;
      padding: 8px 15px;
      font-size: 1rem;
      border-radius: 5px;
      /* Menambahkan border radius pada tombol */
      border: none;
      cursor: pointer;
    }

    .btn-secondary:hover {
      background-color: #5a6268;
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
      padding: 8px 15px;
      font-size: 1rem;
      border-radius: 5px;
      /* Menambahkan border radius pada tombol */
      border: none;
      cursor: pointer;
    }

    .btn-danger:hover {
      background-color: #c82333;
    }

    /* Tombol Tutup */
    .close-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: white;
    }


    /* Tombol Batal dan Simpan */
    .btn-second {
      background-color: #6c757d;
      color: white;
      padding: 8px 15px;
      font-size: 1rem;
      border-radius: 5px;
      border: none;
      cursor: pointer;
    }

    .btn-second:hover {
      background-color: #5a6268;
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
      padding: 8px 15px;
      font-size: 1rem;
      border-radius: 5px;
      border: none;
      cursor: pointer;
    }

    .btn-danger:hover {
      background-color: #c82333;
    }

    /* Tombol Tutup */
    .close-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: white;
    }



    /* Label dan Textarea */
    .label-revisi {
      font-size: 1.2rem;
      margin-bottom: 10px;
      display: block;
    }

    .input-revisi {
      width: 100%;
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
    }

    /* Footer Popup */
    .popup-footer {
      display: flex;
      justify-content: center;
    }

    .btn-danger {
      background-color: #dc3545;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      font-size: 1rem;
      border: none;
      cursor: pointer;
    }

    .btn-danger:hover {
      background-color: #c82333;
    }

    /* Tampilan button yang memicu pop-up */
    .btn-reject {
      background-color: #dc3545;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
    }

    .btn-reject:hover {
      background-color: #c82333;
    }



    /* Styling untuk tombol */
    .btn-danger {
      background-color: #f44336;
      color: white;
      border: none;
      cursor: pointer;
    }

    .btn-danger:hover {
      background-color: #d32f2f;
    }

    /* Tombol Nonaktif yang Diperlebar */
    .btn-second[disabled] {
      background-color: #dcdcdc;
      /* Warna abu-abu lembut */
      color: #888;
      /* Teks berwarna abu-abu */
      border: 0.5px solid #ccc;
      /* Border dengan warna yang lebih lembut */
      cursor: not-allowed;
      /* Menunjukkan bahwa tombol tidak bisa diklik */
      box-shadow: none;
      /* Menghilangkan bayangan */
      opacity: 0.6;
      /* Mengurangi kecerahan tombol */
      width: 200px;
      /* Menentukan lebar tombol yang lebih besar (sesuaikan sesuai kebutuhan) */
      padding: 0.75rem 1.5rem;
      /* Menambahkan padding untuk membuat tombol lebih besar */
      font-size: 0.85rem;
      /* Ukuran font yang lebih besar */
      text-align: center;
      /* Menjaga teks tetap terpusat */
    }

    .btn-second[disabled]:hover {
      background-color: #dcdcdc;
      /* Warna tetap sama saat hover */
      color: #888;
      /* Teks tetap sama saat hover */
      border: 1px solid #ccc;
      /* Border tetap sama saat hover */
    }




    /* Header Styles */
    .header {
      position: relative;
      margin-top: 50px;
      background-image: url('../img/latar 1.jpg');
      background-size: cover;
      background-position: center;
      height: 200px;
      display: flex;
      align-items: center;
      color: white;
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
      white-space: nowrap;
      /* mencegah teks pecah baris */
    }

    .status.pending {
      background-color: rgba(245, 158, 11, 0.1);
      /* kuning transparan */
      color: #b45309;
      /* warna teks kuning tua */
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

    .btn-action {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.6rem 1rem;
      font-size: 0.85rem;
      border: none;
      border-radius: 0.375rem;
      cursor: pointer;
      white-space: nowrap;
    }

    .btn-approve {
      background-color: #1d4ed8;
      color: white;
    }

    .btn-approve:hover {
      background-color: #2563eb;
    }

    .btn-reject {
      background-color: #ef4444;
      color: white;
    }

    .btn-reject:hover {
      background-color: #dc2626;
    }

    .btn-action i {
      font-size: 1rem;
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
        /* Sembunyikan kolom yang kurang penting di mobile */
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <?php include "../includes/navbar/navbar_procurement.php"; ?>

  <!-- Header -->
  <div class="header">
    <div class="overlay"></div>
    <div class="header-content">
      <h1>Approval Procurement Manager</h1>
      <div class="breadcrumb">
        <a href="../approval/procurement_manager.php">Beranda</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span>Approval Procurement Manager</span>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container">
    <div class="card">
      <div class="card-header">
        <h2><i class="fas fa-clipboard-check"></i> Permintaan Pengajuan Barang</h2>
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
                <th>Status Superior</th>
                <th>Status Procurement</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT * FROM pengajuan_barang WHERE status IN ('proses_pm', 'proses_gm', 'accept_gm')";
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

                    <!-- Status Superior -->
                    <td>
                      <?php if ($row['status'] === 'proses_pm'): ?>
                        <span class="status pending">Menunggu Procurement</span>
                      <?php elseif ($row['status'] === 'proses_gm'): ?>
                        <span class="status pending">Menunggu General Manager</span>
                      <?php elseif ($row['status'] === 'accept_gm'): ?>
                        <span class="status approved">Disetujui GM</span>
                      <?php elseif ($row['status'] === 'ditolak'): ?>
                        <span class="status rejected">Ditolak</span>
                      <?php elseif ($row['status'] === 'serahkan_wh'): ?>
                        <span class="status success">Diserahkan ke Warehouse</span>
                      <?php endif; ?>
                    </td>

                    <!-- Status Procurement -->
                    <td>
                      <?php if ($row['status'] === 'proses_pm'): ?>
                        <span class="status pending">Menunggu Procurement</span>
                      <?php elseif ($row['status'] === 'proses_gm'): ?>
                        <span class="status pending">Menunggu General Manager</span>
                      <?php elseif ($row['status'] === 'accept_gm'): ?>
                        <span class="status approved">Warehouse Ready</span>
                      <?php elseif ($row['status'] === 'serahkan_wh'): ?>
                        <span class="status process">Proses Warehouse</span>
                      <?php endif; ?>
                    </td>

                    <!-- Aksi -->
                    <!-- Aksi -->
                    <td>
                      <div class="btn-group">
                        <?php if ($row['status'] === 'proses_pm'): ?>
                          <!-- Tombol aktif -->
                          <form method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="aksi" value="setujui" class="btn btn-approve btn-action">
                              <i class="fas fa-user-shield"></i> <span>Proses GM</span>
                            </button>
                          </form>

                          <button type="button" class="btn btn-reject btn-action" onclick="bukaPopupPenolakan(<?= $row['id'] ?>)">
                            <i class="fas fa-times"></i> <span>Tolak</span>
                          </button>

                        <?php elseif ($row['status'] === 'proses_gm'): ?>
                          <!-- Tombol nonaktif -->
                          <button class="btn btn-second" disabled><i class="fas fa-check"></i> Telah Diserahkan</button>

                        <?php elseif ($row['status'] === 'accept_gm'): ?>
                          <!-- Tombol Serahkan ke Warehouse -->
                          <form method="post" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="aksi" value="serahkan" class="btn btn-success">
                              <i class="fas fa-truck"></i> Serahkan Warehouse
                            </button>
                          </form>
                        <?php endif; ?>
                      </div>
                    </td>

                  </tr>
                <?php endwhile;
              else: ?>
                <tr>
                  <td colspan="7">
                    <div class="empty-state">
                      <i class="fas fa-clipboard-check"></i>
                      <p>Tidak ada pengajuan yang menunggu.</p>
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


  <!-- Popup Penolakan -->
  <!-- Popup -->
  <div id="popupPenolakan" class="popup-overlay">
    <div class="popup-container">
      <div class="popup-header">
        Konfirmasi Penolakan
        <button class="close-btn" onclick="tutupPopupPenolakan()">&times;</button>
      </div>
      <form method="POST">
        <div class="popup-body">
          <input type="hidden" name="id" id="popupIdPengajuan">
          <label for="revisi">Keterangan Penolakan</label>
          <textarea name="revisi" id="revisi" required></textarea>
        </div>
        <div class="popup-footer">
          <button type="button" class="btn btn-secondary btn-sm" onclick="tutupPopupPenolakan()">Batal</button>
          <button type="submit" name="aksi" value="tolak" class="btn btn-danger btn-sm">Simpan</button>
        </div>
      </form>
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
            <a href="tel:(0711)7445-788">
              <i class="fas fa-phone"></i> (0711) 7445-788
            </a>
          </li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Navigasi</h3>
        <ul>
          <li>
            <a href="../approval/procurement_manager.php">
              <i class="fas fa-chevron-right"></i> Beranda
            </a>
          </li>
          <li>
            <a href="../hal_approval/hal_procurement.php">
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
  <script>
    // Fungsi untuk membuka popup
    function bukaPopupPenolakan(id) {
      document.getElementById('popupIdPengajuan').value = id;
      document.getElementById('popupPenolakan').style.display = 'flex';
    }

    // Fungsi untuk menutup popup
    function tutupPopupPenolakan() {
      document.getElementById('popupPenolakan').style.display = 'none';
    }
  </script>

</body>

</html>