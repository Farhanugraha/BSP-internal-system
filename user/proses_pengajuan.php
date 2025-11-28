<?php
// Sertakan koneksi database
include '../config/koneksi.php'; // pastikan path-nya benar

// Ambil data dari form
$no = $_POST['no'];
$kode = $_POST['kode'];
$nama = $_POST['nama'];
$qty = $_POST['qty'];
$satuan = $_POST['satuan'];
$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];
$id_user = 1; // Ganti dengan $_SESSION['id_user'] jika sudah login

// Query insert ke tabel pengajuan
$sql = "INSERT INTO pengajuan (
            no_pengajuan, kode_barang, nama_barang, qty, satuan,
            tanggal_diperlukan, keterangan, id_user
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?
        )";

$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sssisssi", $no, $kode, $nama, $qty, $satuan, $tanggal, $keterangan, $id_user);

if ($stmt->execute()) {
    // Jika berhasil, arahkan kembali ke form dengan notifikasi sukses
    header("Location: form_pengajuan.php?status=sukses");
    exit;
} else {
    // Jika gagal, tampilkan pesan error
    echo "Terjadi kesalahan: " . $stmt->error;
}
?>
