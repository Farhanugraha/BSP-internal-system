<?php
include '../config/koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=rekap_pengajuan_barang.xls");

echo "<html xmlns:x=\"urn:schemas-microsoft-com:office:excel\">";
echo "<head>";
echo "<style>";
echo "table { 
            border-collapse: collapse; 
            width: 70%; 
            margin: 0 auto; 
            border: 1px solid black;
        }";
echo "th { 
            background-color: #4CAF50; 
            color: white; 
            text-align: center; 
            padding: 20px; 
            font-size: 16pt; 
            border: 1px solid black; 
        }";
echo "td { 
            padding: 18px; 
            font-size: 16pt; 
            text-align: center; 
            border: 1px solid black; 
        }";
echo "tr:nth-child(even) { 
            background-color: #f2f2f2; 
        }";
echo "tr:nth-child(odd) { 
            background-color: #ffffff; 
        }";
echo "tr:hover { 
            background-color: #ddd; 
        }";
echo "td, th { 
            width: 180px; 
        }";
echo "table { 
            width: 1000px; 
        }";
echo "td { 
            height: 50px; 
        }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<table>";

echo "<thead>";
echo "<tr>";
echo "<th>No. Permintaan</th>";
echo "<th>Nama Pemohon</th>";
echo "<th>Departemen</th>";
echo "<th>Tanggal</th>";
echo "<th>Barang/Jasa</th>";
echo "<th>Jumlah</th>";
echo "<th>Status</th>";
echo "</tr>";
echo "</thead>";

echo "<tbody>";
$where = [];

$whereClause = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$query = "
    SELECT 
        pb.kode AS no_permintaan,
        u.nama AS nama_pemohon,
        u.departemen,
        pb.tanggal_diajukan,
        pb.nama_barang,
        pb.qty,
        pb.status
    FROM pengajuan_barang pb
    JOIN users u ON pb.user_id = u.id
    $whereClause
    ORDER BY pb.tanggal_diajukan DESC
";

$result = mysqli_query($conn, $query);

if ($result) {
    $rowCount = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $rowCount++;
        $rowColor = ($rowCount % 2 == 0) ? "#f2f2f2" : "#ffffff";

        echo "<tr style='background-color: $rowColor;'>";
        echo "<td>" . $row['no_permintaan'] . "</td>";
        echo "<td>" . $row['nama_pemohon'] . "</td>";
        echo "<td>" . $row['departemen'] . "</td>";
        echo "<td>" . $row['tanggal_diajukan'] . "</td>";
        echo "<td>" . $row['nama_barang'] . "</td>";
        echo "<td>" . $row['qty'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No data available</td></tr>";
}

echo "</tbody>";
echo "</table>";
echo "</body>";
echo "</html>";

mysqli_close($conn);
