<?php
include "../config/koneksi.php";

$aksi     = $_POST['aksi'];
$id       = isset($_POST['id']) ? $_POST['id'] : '';
$nama     = isset($_POST['nama']) ? mysqli_real_escape_string($koneksi, $_POST['nama']) : '';
$status   = isset($_POST['status']) ? mysqli_real_escape_string($koneksi, $_POST['status']) : '';
$username = isset($_POST['username']) ? mysqli_real_escape_string($koneksi, $_POST['username']) : '';

if ($aksi == 'tambah') {
    $query = mysqli_query($koneksi, "INSERT INTO akun (nama, status, username) VALUES ('$nama', '$status', '$username')");
    echo $query ? "success" : "error";

} elseif ($aksi == 'edit') {
    $query = mysqli_query($koneksi, "UPDATE akun SET nama='$nama', status='$status', username='$username' WHERE id='$id'");
    echo $query ? "updated" : "error";

} elseif ($aksi == 'hapus') {
    $query = mysqli_query($koneksi, "DELETE FROM akun WHERE id='$id'");
    echo $query ? "deleted" : "error";

} else {
    echo "invalid";
}
?>
