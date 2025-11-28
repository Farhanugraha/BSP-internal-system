<?php
include "../config/koneksi.php";
error_reporting(0);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen User - PT. Bumi Sawindo Permai</title>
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
      --danger-color: #dc3545;
      --danger-hover: #c82333;
      --info-color: #17a2b8;
      --info-hover: #138496;
      --light-color: #f8f9fa;
      --dark-color: #343a40;
      --text-light: #f8f9fa;
      --text-dark: #212529;
      --gray-color: #6c757d;
      --gray-light: #e9ecef;
      --border-color: #dee2e6;
      --body-font: 'Poppins', sans-serif;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: var(--body-font);
      background-color: #f5f7fa;
      color: var(--text-dark);
    }

    /* Header Section */
    .page-header {
      position: relative;
      background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('../img/latar 1.jpg') no-repeat center center;
      background-size: cover;
      height: 250px;
      display: flex;
      align-items: flex-end;
      padding: 2rem;
      color: var(--text-light);
    }

    .page-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .breadcrumb {
      background: transparent;
      padding: 0;
      margin: 0;
    }

    .breadcrumb-item,
    .breadcrumb-item a {
      color: var(--text-light);
      opacity: 0.8;
      font-size: 0.9rem;
    }

    .breadcrumb-item a {
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
      opacity: 1;
      color: var(--secondary-color);
    }

    .breadcrumb-item.active {
      opacity: 1;
    }

    .breadcrumb-item+.breadcrumb-item::before {
      color: var(--text-light);
      opacity: 0.5;
    }

    /* Content Section */
    .content-section {
      padding: 2rem 0;
    }

    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      margin-bottom: 2rem;
    }

    .card-header {
      background-color: var(--primary-color);
      color: var(--text-light);
      padding: 1.25rem 1.5rem;
      font-weight: 600;
      border-bottom: none;
    }

    .card-body {
      padding: 1.5rem;
    }

    /* Buttons */
    .btn {
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background-color: var(--secondary-color);
      border-color: var(--secondary-color);
    }

    .btn-primary:hover {
      background-color: var(--secondary-hover);
      border-color: var(--secondary-hover);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(40, 167, 69, 0.2);
    }

    .btn-danger {
      background-color: var(--danger-color);
      border-color: var(--danger-color);
    }

    .btn-danger:hover {
      background-color: var(--danger-hover);
      border-color: var(--danger-hover);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(220, 53, 69, 0.2);
    }

    .btn-info {
      background-color: var(--info-color);
      border-color: var(--info-color);
      color: white;
    }

    .btn-info:hover {
      background-color: var(--info-hover);
      border-color: var(--info-hover);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(23, 162, 184, 0.2);
    }

    .btn-icon {
      display: inline-flex;
      align-items: center;
    }

    .btn-icon i {
      margin-right: 0.5rem;
    }

    /* Table Styles */
    .table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }

    .table thead th {
      background-color: #f8f9fa;
      color: var(--primary-color);
      font-weight: 600;
      border-bottom: 2px solid #e9ecef;
      padding: 1rem;
      vertical-align: middle;
    }

    .table tbody td {
      padding: 1rem;
      vertical-align: middle;
      border-bottom: 1px solid #e9ecef;
      color: var(--text-dark);
    }

    .table tbody tr:hover {
      background-color: rgba(0, 0, 0, 0.02);
    }

    .table .action-btns {
      display: flex;
      gap: 0.5rem;
    }

    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    .status-badge {
      display: inline-block;
      padding: 5px 15px;
      /* Sesuaikan padding agar lebih besar */
      border-radius: 20px;
      /* Membulatkan pojok status */
      font-size: 14px;
      /* Ukuran font agar lebih konsisten */
      font-weight: 600;
      /* Membuat teks lebih tebal */
      white-space: nowrap;
      /* Menjaga teks dalam satu baris */
      overflow: hidden;
      /* Menghindari overflow jika teks panjang */
      text-overflow: ellipsis;
      /* Menambahkan elipsis jika teks lebih panjang dari container */
    }

    .status-admin {
      background-color: rgba(40, 167, 69, 0.1);
      color: #28a745;
    }

    .status-user {
      background-color: rgba(23, 162, 184, 0.1);
      color: #17a2b8;
    }

    .status-general {
      background-color: rgba(255, 193, 7, 0.1);
      color: #ffc107;
    }

    .status-procurement {
      background-color: rgba(111, 66, 193, 0.1);
      color: #6f42c1;
    }

    .status-superior {
      background-color: rgba(0, 123, 255, 0.1);
      color: #007bff;
    }

    .status-warehouse {
      background-color: rgba(108, 117, 125, 0.1);
      color: #6c757d;
    }

    /* Modal Styles */
    .modal-content {
      border: none;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .modal-header {
      background-color: var(--primary-color);
      color: var(--text-light);
      border-bottom: none;
      border-radius: 10px 10px 0 0;
      padding: 1.5rem;
    }

    .modal-body {
      padding: 1.5rem;
    }

    .modal-footer {
      border-top: none;
      padding: 1rem 1.5rem 1.5rem;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 0.5rem;
      color: var(--text-dark);
    }

    .form-control {
      border: 1px solid #e1e1e1;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .form-select {
      border: 1px solid #e1e1e1;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .form-select:focus {
      border-color: var(--secondary-color);
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    /* Search and Filter */
    .search-filter {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-bottom: 1.5rem;
    }

    .search-box {
      position: relative;
      max-width: 300px;
    }

    .search-box .form-control {
      padding-left: 40px;
    }

    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-color);
    }

    /* Pagination */
    .pagination {
      margin-top: 1.5rem;
      justify-content: flex-end;
    }

    .pagination .page-item .page-link {
      border: none;
      color: var(--primary-color);
      padding: 0.5rem 0.75rem;
      margin: 0 0.25rem;
      border-radius: 50%;
      font-size: 0.9rem;
      transition: all 0.3s ease;
    }

    .pagination .page-item .page-link:hover {
      background-color: rgba(40, 167, 69, 0.1);
      color: var(--secondary-color);
    }

    .pagination .page-item.active .page-link {
      background-color: var(--secondary-color);
      color: white;
    }

    .pagination .page-item.disabled .page-link {
      color: var(--gray-color);
      opacity: 0.5;
    }

    /* Responsive Styles */
    @media (max-width: 992px) {
      .page-header {
        height: 200px;
      }

      .search-filter {
        flex-direction: column;
        align-items: stretch;
      }

      .search-box {
        margin-bottom: 1rem;
        max-width: 100%;
      }
    }

    @media (max-width: 768px) {
      .page-header {
        height: 180px;
      }

      .page-title {
        font-size: 1.75rem;
      }

      .table .action-btns {
        flex-direction: column;
        gap: 0.5rem;
      }

      .table .btn {
        width: 100%;
      }
    }

    @media (max-width: 576px) {
      .page-header {
        height: 150px;
      }

      .page-title {
        font-size: 1.5rem;
      }

      .card-header {
        padding: 1rem;
      }

      .card-body {
        padding: 1rem;
      }
    }
  </style>
</head>

<body>

  <?php include '../includes/navbar/navbar_admin.php'; ?>

  <!-- Header Section -->
  <header class="page-header">
    <div class="container">
      <h1 class="page-title">Manajemen User</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="dashboardadmin.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
          <li class="breadcrumb-item active" aria-current="page">Manajemen User</li>
        </ol>
      </nav>
    </div>
  </header>

  <?php
  // Tambah

  if (isset($_POST['tSubmit'])) {
    $id_user = isset($_POST['id_user']) ? $_POST['id_user'] : '';
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $departemen = mysqli_real_escape_string($conn, $_POST['departemen']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (!empty($id_user)) {
      // Mode Edit
      $update = mysqli_query($conn, "UPDATE users SET 
      nama = '$nama',
      departemen = '$departemen',
      role = '$role',
      username = '$username',
      password = '$password'
      WHERE id = '$id_user'
    ");
    } else {
      // Mode Tambah
      $insert = mysqli_query($conn, "INSERT INTO users (nama, departemen, role, username, password) VALUES (
      '$nama',
      '$departemen',
      '$role',
      '$username',
      '$password'
    )");
    }

    echo "<script>window.location.href='daftar_user.php';</script>";
    exit();
  }

  if (isset($_GET['delete_id']) && isset($_GET['nama'])) {
    $id = intval($_GET['delete_id']);
    $nama = htmlspecialchars($_GET['nama']);

    // Tampilkan pesan untuk memastikan penghapusan
    echo "<script>
        if (confirm('Apakah Anda yakin ingin menghapus pengguna bernama: $nama?')) {
            window.location.href = 'daftar_user.php?delete_id=$id&confirm_delete=true';
        } else {
            window.location.href = 'daftar_user.php';
        }
    </script>";
    exit();
  }

  if (isset($_GET['delete_id']) && isset($_GET['confirm_delete']) && $_GET['confirm_delete'] == 'true') {
    $id = intval($_GET['delete_id']);

    // Periksa apakah user memiliki pengajuan barang yang statusnya selain 'selesai' atau 'ditolak'
    $checkPengajuan = mysqli_query($conn, "SELECT COUNT(*) as total FROM pengajuan_barang WHERE user_id = '$id' AND status NOT IN ('selesai', 'ditolak')");

    if (!$checkPengajuan) {
      echo "Query error: " . mysqli_error($conn);
      exit();
    }

    $dataPengajuan = mysqli_fetch_assoc($checkPengajuan);

    // Jika ada pengajuan barang yang statusnya selain 'selesai' atau 'ditolak', penghapusan dibatalkan
    if ($dataPengajuan['total'] > 0) {
      echo "<script>alert('Pengguna ini memiliki pengajuan barang yang statusnya selain selesai atau ditolak. Penghapusan tidak diperbolehkan.'); window.location.href='daftar_user.php';</script>";
      exit();
    } else {
      // Jika semua pengajuan berstatus 'selesai' atau 'ditolak', lanjutkan penghapusan
      $deleteUser = mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");

      if ($deleteUser) {
        echo "<script>alert('Pengguna berhasil dihapus!'); window.location.href='daftar_user.php';</script>";
      } else {
        echo "Error: " . mysqli_error($conn);
      }
    }
  }

  ?>
  <!-- Content Section -->
  <section class="content-section">
    <div class="container">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Daftar Pengguna</h5>
          <button type="button" class="btn btn-primary btn-icon" data-bs-toggle="modal" data-bs-target="#modalTambah" onclick="bukaModalTambah()">
            <i class="fas fa-plus"></i> Tambah User
          </button>
        </div>
        <div class="card-body">
          <div class="search-filter">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" class="form-control" id="searchInput" placeholder="Cari pengguna...">
            </div>
            <div class="d-flex align-items-center">
              <label class="me-2 mb-0">Filter:</label>
              <select class="form-select" id="statusFilter">
                <option value="">Semua Status</option>
                <option value="Admin">Admin</option>
                <option value="User">User</option>
                <option value="General Manager">General Manager</option>
                <option value="Procurement Manager">Procurement Manager</option>
                <option value="Superior">Superior</option>
                <option value="Warehouse Supervisor">Warehouse Supervisor</option>
              </select>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover" id="userTable">
              <thead>
                <tr>
                  <th width="5%">No</th>
                  <th width="20%">Nama</th>
                  <th width="20%">Departemen</th>
                  <th width="15%">Status</th>
                  <th width="20%">Username</th>
                  <th width="20%">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                $users = mysqli_query($conn, "SELECT * FROM users");
                while ($user = mysqli_fetch_array($users)) :
                  // Menentukan label role
                  switch ($user['role']) {
                    case 'procurement_manager':
                      $role = 'Procurement Manager';
                      $roleClass = 'status-procurement';
                      break;
                    case 'admin':
                      $role = 'Admin';
                      $roleClass = 'status-admin';
                      break;
                    case 'user':
                      $role = 'User';
                      $roleClass = 'status-user';
                      break;
                    case 'general_manager':
                      $role = 'General Manager';
                      $roleClass = 'status-general';
                      break;
                    case 'superior':
                      $role = 'Superior';
                      $roleClass = 'status-superior';
                      break;
                    case 'warehouse_supervisor':
                      $role = 'Warehouse Supervisor';
                      $roleClass = 'status-warehouse';
                      break;
                    default:
                      $role = ucfirst($user['role']); // Menampilkan role yang tidak dikenal secara default
                      $roleClass = 'status-user'; // Default class jika role tidak ditemukan
                  }
                ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($user['nama']) ?></td>
                    <td><?= htmlspecialchars($user['departemen']) ?></td> <!-- Isi departemen -->
                    <td>
                      <span class="status-badge <?= $roleClass ?>"><?= $role ?></span> <!-- Menampilkan role yang sudah diganti -->
                    </td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td>
                      <button
                        class="btn btn-sm btn-info"
                        onclick="bukaModalEdit(
                                '<?= $user['id'] ?>',
                                '<?= htmlspecialchars($user['nama']) ?>',
                                '<?= $role ?>', <!-- Ganti dengan role yang sudah diproses -->
                                '<?= $user['username'] ?>',
                                '<?= htmlspecialchars($user['departemen']) ?>'
                            )">
                        <i class="fas fa-edit"></i> Edit
                      </button>

                      <a href="daftar_user.php?delete_id=<?= $user['id'] ?>&nama=<?= urlencode($user['nama']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                        <i class="fas fa-trash"></i> Hapus
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <nav aria-label="Page navigation">
            <ul class="pagination">
              <li class="page-item disabled">
                <a class="page-link" href="#" aria-label="Previous">
                  <span aria-hidden="true">&laquo;</span>
                </a>
              </li>
              <li class="page-item active"><a class="page-link" href="#">1</a></li>
              <li class="page-item"><a class="page-link" href="#">2</a></li>
              <li class="page-item"><a class="page-link" href="#">3</a></li>
              <li class="page-item">
                <a class="page-link" href="#" aria-label="Next">
                  <span aria-hidden="true">&raquo;</span>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <!-- Modal User -->
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah User</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formUser" method="POST">
          <div class="modal-body">
            <!-- id_user hanya akan diisi saat edit, via JavaScript -->
            <input type="hidden" name="id_user" id="id_user">

            <div class="mb-3">
              <label for="inputNama" class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" name="nama" id="inputNama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
              <label for="inputDepartemen" class="form-label">Departemen</label>
              <select class="form-select" name="departemen" id="inputDepartemen" required>
                <option selected disabled>Pilih Departemen</option>
                <option>Administrasi</option>
                <option>Superior</option>
                <option>General Manager</option>
                <option>Procurement Manager</option>
                <option>Warehouse Supervisor</option>
                <option>IT</option>
                <option>keuangan</option>
                <option>Pemasaran</option>
                <option>Sumber Daya Manusia</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="inputStatus" class="form-label">Status</label>
              <select class="form-select" name="role" id="inputStatus" required>
                <option value="" selected disabled>Pilih Status</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
                <option value="general_manager">General Manager</option>
                <option value="procurement_manager">Procurement</option>
                <option value="superior">Superior</option>
                <option value="warehouse_supervisor">Warehouse</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="inputUsername" class="form-label">Username</label>
              <input type="text" class="form-control" name="username" id="inputUsername" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
              <label for="inputPassword" class="form-label">Password</label>
              <div class="input-group">
                <input type="password" class="form-control" name="password" id="inputPassword" placeholder="Masukkan password" required>
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                  <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" name="tSubmit" class="btn btn-primary">Simpan</button>
          </div>
        </form>

      </div>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show/Hide Password
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('inputPassword');
      const eyeIcon = document.getElementById('eyeIcon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      }
    });

    // Modal Functions
    function bukaModalTambah() {
      document.getElementById('modalTitle').textContent = "Tambah User";
      document.getElementById('formUser').reset();
      document.getElementById('id_user').value = "";

      // Reset ikon password
      const passwordInput = document.getElementById('inputPassword');
      const eyeIcon = document.getElementById('eyeIcon');
      passwordInput.type = 'password';
      eyeIcon.classList.remove('fa-eye-slash');
      eyeIcon.classList.add('fa-eye');
    }

    function bukaModalEdit(id, nama, role, username) {
      document.getElementById('modalTitle').textContent = "Edit User";
      document.getElementById('id_user').value = id;
      document.getElementById('inputNama').value = nama;
      document.getElementById('inputStatus').value = role;
      document.getElementById('inputUsername').value = username;
      document.getElementById('inputPassword').value = ""; // kosongkan password agar tidak tampil

      // Reset ikon password
      const passwordInput = document.getElementById('inputPassword');
      const eyeIcon = document.getElementById('eyeIcon');
      passwordInput.type = 'password';
      eyeIcon.classList.remove('fa-eye-slash');
      eyeIcon.classList.add('fa-eye');

      // Tampilkan modal
      const modal = new bootstrap.Modal(document.getElementById('modalTambah'));
      modal.show();
    }


    // Search and Filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
      const searchValue = this.value;
      filterTable(searchValue, document.getElementById('statusFilter').value);
    });

    document.getElementById('statusFilter').addEventListener('change', function() {
      const statusValue = this.value;
      filterTable(document.getElementById('searchInput').value, statusValue);
    });

    function filterTable(searchValue, statusValue) {
      const table = document.getElementById('userTable');
      const rows = table.getElementsByTagName('tr');

      for (let i = 1; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByTagName('td')[1];
        const statusCell = rows[i].getElementsByTagName('td')[3];
        const usernameCell = rows[i].getElementsByTagName('td')[4];

        if (nameCell && statusCell && usernameCell) {
          const nameValue = nameCell.textContent.trim().toLowerCase();
          const statusText = statusCell.textContent.trim();
          const usernameValue = usernameCell.textContent.trim().toLowerCase();

          const matchesSearch =
            nameValue.includes(searchValue.toLowerCase()) ||
            usernameValue.includes(searchValue.toLowerCase());

          const matchesStatus = statusValue === '' || statusText === statusValue;

          rows[i].style.display = matchesSearch && matchesStatus ? '' : 'none';
        }
      }
    }
  </script>

  <?php include '../includes/footer_admin.php'; ?>
</body>

</html>