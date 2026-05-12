<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
include 'koneksi.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_SAKU.KITA.xls");

echo "<h2>LAPORAN KEUANGAN PRIBADI - SAKU.KITA</h2>";
echo "<table border='1'>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Keterangan</th>
        <th>Kategori</th>
        <th>Jenis</th>
        <th>Nominal</th>
    </tr>";

$no = 1;
$query = mysqli_query($conn, "SELECT * FROM transaksi");
while($row = mysqli_fetch_assoc($query)) {
    echo "<tr>
        <td>$no</td>
        <td>{$row['tanggal']}</td>
        <td>{$row['keterangan']}</td>
        <td>{$row['kategori']}</td>
        <td>{$row['jenis']}</td>
        <td>{$row['nominal']}</td>
    </tr>";
    $no++;
}
echo "</table>";
?>