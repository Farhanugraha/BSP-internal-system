<?php
require "../config/koneksi.php";

// Proses jika tombol diklik
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'], $_POST['status'])) {
  $id = intval($_POST['id']);
  $status = $_POST['status'];

  $stmt = $conn->prepare("UPDATE pengajuan_barang SET status = ? WHERE id = ?");
  $stmt->bind_param("si", $status, $id);
  $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Approval Warehouse Supervisor</title>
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

    html,
    body {
      height: 100%;
      min-height: 100vh;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f3f4f6;
      margin: 0;
      padding: 0;
      color: var(--dark-color);
      line-height: 1.5;
      display: flex;
      flex-direction: column;
      position: relative;
      /* Tambahkan positioning relatif */
    }


    /* Header Styles */
    .header {
      position: relative;
      background-image: url('../img/latar 1.jpg');
      background-size: cover;
      background-position: center;
      height: 900px;
      display: flex;
      align-items: center;
      color: white;
      width: 100%;
      margin-top: 70px;
      /* Ini ditambahkan */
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
      flex: 1 0 auto;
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
      table-layout: auto;
      /* agar kolom lebih fleksibel */
    }

    .table th,
    .table td {
      padding: 0.75rem 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
      vertical-align: middle;
      white-space: nowrap;
      /* mencegah teks turun ke bawah */
      overflow: hidden;
      text-overflow: ellipsis;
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
      text-transform: none;
      display: inline-flex;
      align-items: center;
      padding: 0.25rem 0.65rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      white-space: nowrap;
      background-color: rgba(0, 0, 0, 0.05);
      /* default background */
      color: #333;
    }

    /* Tambahan warna status jika dibutuhkan */
    .status.diserahkan {
      background-color: rgba(59, 130, 246, 0.1);
      /* biru muda */
      color: #2563eb;
    }

    .status.disetujui {
      background-color: rgba(34, 197, 94, 0.1);
      /* hijau muda */
      color: #22c55e;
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

    .btn-forward {
      background-color: var(--info-color);
      color: white;
    }

    .btn-forward:hover {
      background-color: #2563eb;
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
      width: 100%;
      margin-top: auto;
      /* Ubah ke auto untuk mendorong footer ke bawah */
      display: block;
      clear: both;
      /* Memastikan footer tidak tertumpuk dengan elemen lain */
      position: relative;
      /* Memberikan posisi relatif */
      z-index: 10;
      /* Memastikan footer muncul di atas */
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
  <?php include "../includes/navbar/navbar_warehouse.php"; ?>

  <!-- Header -->
  <div class="header">
    <div class="overlay"></div>
    <div class="header-content">
      <h1>Approval Warehouse Supervisor</h1>
      <div class="breadcrumb">
        <a href="../approval/warehouse_supervisor.php">Beranda</a>
        <span class="separator"><i class="fas fa-chevron-right"></i></span>
        <span>Approval Warehouse Supervisor</span>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <!-- Main Content -->
  <div class="container">
    <div class="card">
      <div class="card-header">
        <h2>
          <i class="fas fa-boxes"></i>
          Permintaan Menunggu Pengecekan Gudang
        </h2>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>Kode</th>
                <th>Nama Barang/Jasa</th>
                <th>Qty</th>
                <th>Tanggal Diperlukan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query = "SELECT * FROM pengajuan_barang WHERE status IN ('diteruskan', 'serahkan_wh')";
              $result = $conn->query($query);

              if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                  if ($row['status'] === 'diteruskan') {
                    $status_label = 'Menunggu';
                    $status_class = 'pending';
                  } elseif ($row['status'] === 'serahkan_wh') {
                    $status_label = 'Disetujui PM';
                    $status_class = 'approved';
                  } else {
                    $status_label = 'Status Tidak Dikenal';
                    $status_class = 'unknown';
                  }
              ?>
                  <tr>
                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= $row['tanggal_diperlukan'] ?></td>
                    <td><span class="status <?= $status_class ?>"><?= $status_label ?></span></td>
                    <td>
                      <form action="" method="post" style="display:inline-block;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit" class="btn btn-success btn-sm">
                          <i class="fas fa-check"></i> Serahkan
                        </button>
                      </form>

                      <!-- Hanya tampilkan tombol ini jika statusnya bukan 'serahkan_wh' -->
                      <?php if ($row['status'] !== 'serahkan_wh'): ?>
                        <form action="" method="post" style="display:inline-block;">
                          <input type="hidden" name="id" value="<?= $row['id'] ?>">
                          <input type="hidden" name="status" value="proses_pm">
                          <button type="submit" class="btn btn-warning btn-sm">
                            <i class="fas fa-user-tie"></i> Proses ke PM
                          </button>
                        </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile;
              else: ?>
                <tr>
                  <td colspan="6">
                    <div class="empty-state">
                      <i class="fas fa-box-open"></i>
                      <p>Tidak ada permintaan yang menunggu pengecekan gudang.</p>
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




  <div style="clear: both; height: 30px;"></div> <!-- Spacer untuk memastikan tidak ada tumpukan -->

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
            <a href="../approval/warehouse_supervisor.php">
              <i class="fas fa-chevron-right"></i> Dashboard
            </a>
          </li>
          <li>
            <a href="../hal_approval/hal_warehouse.php">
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