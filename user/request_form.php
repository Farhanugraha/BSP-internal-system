<?php
session_start();  // Pastikan session sudah dimulai

include '../config/koneksi.php';

$berhasil = isset($_GET['status']) && $_GET['status'] === 'sukses';

if (isset($_POST['tombol'])) {
    // Ambil data dari form
    $no = $_POST['no'];  // Ini masih digunakan, pastikan ada kolom no di database
    $kode_barang = $_POST['kode'];
    $layanan = $_POST['layanan'];
    $nama_barang = $_POST['nama'];
    $qty = $_POST['qty'];
    $satuan = $_POST['satuan'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    // Pastikan session sudah di-set dengan id pengguna yang login
    $user_id = $_SESSION['id'];

    // Query untuk memasukkan data ke dalam pengajuan_barang
    $sql = "INSERT INTO pengajuan_barang (
                kode, kode_barang, jenis_layanan, nama_barang, qty, satuan, tanggal_diperlukan, keterangan, user_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Menyiapkan query dan bind parameter
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssisssi", $no, $kode_barang, $layanan, $nama_barang, $qty, $satuan, $tanggal, $keterangan, $user_id);

    // Eksekusi query
    if ($stmt->execute()) {
        echo "<script>
                alert('Data berhasil diajukan!');
                window.location.href = 'request_status.php';  // Mengarahkan kembali ke halaman ini
              </script>";
        exit;
    } else {
        echo "Terjadi kesalahan: " . $stmt->error;
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen - PT. Bumi Sawindo Permai</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reuse the styling from the dashboard page */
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

        .document-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
        }

        .btn-submit {
            background-color: var(--secondary-color);
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: var(--secondary-hover);
        }

        .alert-custom {
            border-radius: 10px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-custom i {
            font-size: 1.5rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar/navbar_user.php'; ?>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Form Pengajuan Barang dan Jasa</h1>
            <p>Buat dokumen pesanan barang dan jasa untuk diproses</p>
        </div>
    </div>

    <!-- Document Form -->
    <div class="container">
        <div class="document-form">
            <?php if ($berhasil): ?>
                <div class="alert alert-custom alert-success mb-4">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        Pengajuan berhasil diajukan.
                        <a href="request_status.php" class="text-success fw-bold ms-2">Cek status pengajuan</a>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="no" class="form-label">No</label>
                            <div class="position-relative">
                                <input type="text" id="no" name="no" class="form-control" required placeholder="Masukkan nomor pengajuan">
                                <span class="form-icon"><i class="fas fa-hashtag"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="kode" class="form-label">Kode Barang / Jasa</label>
                            <div class="position-relative">
                                <input type="text" id="kode" name="kode" class="form-control" required placeholder="Masukkan kode barang/jasa">
                                <span class="form-icon"><i class="fas fa-barcode"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-group">
                        <label for="layanan" class="form-label">Jenis Pengadaan</label>
                        <div class="position-relative">
                            <select id="layanan" name="layanan" class="form-control" required>
                                <option value="" disabled selected>Pilih jenis pengadaan</option>
                                <option value="Pengadaan Barang">Pengadaan Barang</option>
                                <option value="Pengadaan Jasa">Pengadaan Jasa</option>
                            </select>
                        </div>
                    </div>
                </div>


                <div class="mb-3">
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Barang / Jasa</label>
                        <div class="position-relative">
                            <input type="text" id="nama" name="nama" class="form-control" required placeholder="Masukkan nama barang/jasa">
                            <span class="form-icon"><i class="fas fa-box"></i></span>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="qty" class="form-label">QTY</label>
                            <div class="position-relative">
                                <input type="number" id="qty" name="qty" class="form-control" required placeholder="Jumlah">
                                <span class="form-icon"><i class="fas fa-sort-numeric-up"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="satuan" class="form-label">Satuan</label>
                            <div class="position-relative">
                                <input type="text" id="satuan" name="satuan" class="form-control" required placeholder="pcs, unit, dll">
                                <span class="form-icon"><i class="fas fa-balance-scale"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-group">
                        <label for="tanggal" class="form-label">Tanggal Diperlukan</label>
                        <div class="position-relative">
                            <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-group">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea id="keterangan" name="keterangan" class="form-control" rows="4" placeholder="Masukkan keterangan tambahan jika diperlukan"></textarea>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo-alt me-2"></i>Reset
                    </button>
                    <button type="submit" name="tombol" class="btn btn-submit">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add required attribute indicator to form labels
        document.addEventListener('DOMContentLoaded', function() {
            const requiredInputs = document.querySelectorAll('input[required], textarea[required]');
            requiredInputs.forEach(input => {
                const labelFor = input.id;
                const label = document.querySelector(`label[for="${labelFor}"]`);
                if (label) {
                    label.innerHTML += ' <span style="color: #e11d48;">*</span>';
                }
            });
        });
    </script>

    <?php include '../includes/footer_user.php'; ?>
</body>

</html>