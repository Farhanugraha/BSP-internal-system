<?php
include '../config/koneksi.php'; // Pastikan path ke file koneksi sudah benar

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $no_permintaan = $_POST['no_permintaan'];
    $nama_pemohon = $_POST['nama_pemohon'];
    $departemen = $_POST['departemen'];
    $tanggal = $_POST['tanggal'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $status = $_POST['status'];

    $query = "INSERT INTO permintaan_barang (no_permintaan, nama_pemohon, departemen, tanggal, nama_barang, jumlah, status)
              VALUES ('$no_permintaan', '$nama_pemohon', '$departemen', '$tanggal', '$nama_barang', '$jumlah', '$status')";

    if (mysqli_query($conn, $query)) {
        $success = "✅ Data berhasil ditambahkan!";
        header("Location: rekap.php");
        exit;
    } else {
        $error = "❌ Gagal menambahkan data: " . mysqli_error($conn);
    }
}
?>

<?php include '../includes/header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 p-4 shadow rounded bg-light" style="max-width: 700px;">
    <h3 class="mb-4 text-center text-success fw-bold">Tambah Permintaan Barang / Jasa</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">No. Permintaan</label>
                <input type="text" name="no_permintaan" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Pemohon</label>
                <input type="text" name="nama_pemohon" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Departemen</label>
                <input type="text" name="departemen" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Permintaan</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="col-md-8">
                <label class="form-label">Nama Barang / Jasa</label>
                <input type="text" name="nama_barang" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="col-md-12">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Disetujui">Disetujui</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
        </div>

        <div class="text-end mt-4">
            <a href="rekap_permintaan.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include '../includes/footer.php'; ?>