<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login/login.php");
    exit();
}
include '../db_config.php';

$query = "SELECT requests.*, users.username FROM requests 
          JOIN users ON requests.user_id = users.id";
$result = mysqli_query($conn, $query);
?>

<?php include '../includes/header.php'; ?>
<div class="container">
    <h2 class="mt-5">Data Review Admin</h2>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Satuan</th>
            <th>Status</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['kode_barang'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td><?= $row['qty'] ?></td>
                <td><?= $row['satuan'] ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include '../includes/footer.php'; ?>
