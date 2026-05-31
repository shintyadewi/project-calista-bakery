<?php
include "koneksi.php";
$bulan = mysqli_real_escape_string($koneksi, $_GET['bulan']);

// ================= BATAS EXPORT PER HARI =================
$qCekData = mysqli_query($koneksi, "
SELECT COUNT(*) as total
FROM orders
WHERE tanggal_ambil LIKE '$bulan%'
");

$dCekData = mysqli_fetch_assoc($qCekData);

$maxExport = 1000;

if ($dCekData['total'] > $maxExport) {
    die("Export dibatalkan: data terlalu besar untuk diexport.");
}

$bulan = mysqli_real_escape_string($koneksi, $_GET['bulan']);

// ================= SIMPAN STATISTIK =================
$qTotal = mysqli_query($koneksi,"
SELECT SUM(total_harga) as total
FROM orders
WHERE tanggal_ambil LIKE '$bulan%'
");

$dTotal = mysqli_fetch_assoc($qTotal);

$totalPendapatan = $dTotal['total'] ?? 0;

// cek apakah bulan sudah ada
$cek = mysqli_query($koneksi,"
SELECT * FROM statistik_pendapatan
WHERE bulan='$bulan'
");

if(mysqli_num_rows($cek) == 0){

    mysqli_query($koneksi,"
    INSERT INTO statistik_pendapatan(bulan,total)
    VALUES('$bulan','$totalPendapatan')
    ");

}

// 🔥 TANDAI SUDAH EXPORT
mysqli_query($koneksi, "
UPDATE orders 
SET sudah_export = 1 
WHERE tanggal_ambil LIKE '$bulan%'
");

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=rekap-$bulan.xls");

$query = mysqli_query($koneksi,"
SELECT 
    o.id,
    o.nama_pembeli,
    o.tanggal_ambil,
    o.metode,
    o.total_harga,
    oi.nama_menu,
    oi.jumlah
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
WHERE o.tanggal_ambil LIKE '$bulan%'
ORDER BY o.id DESC
");

echo "<h3>REKAP PENJUALAN BULAN ".date("F Y", strtotime($bulan))."</h3>";

echo "<table border='1'>
<tr style='background:#f2a7b5;'>
<th>No</th>
<th>Nama</th>
<th>Tanggal</th>
<th>Menu</th>
<th>Qty</th>
<th>Metode</th>
<th>Total</th>
</tr>";

$no = 1;
$totalSemua = 0;
$lastId = null;

while($row = mysqli_fetch_assoc($query)){

    if($lastId != $row['id']){
        $nama = $row['nama_pembeli'];
        $tanggal = date("d-m-Y", strtotime($row['tanggal_ambil']));
        $metode = $row['metode'];
        $total = $row['total_harga'];

        $totalSemua += $row['total_harga'];
        $lastId = $row['id'];
    } else {
        $nama = "";
        $tanggal = "";
        $metode = "";
        $total = "";
    }

    echo "<tr>
    <td>$no</td>
    <td>$nama</td>
    <td>$tanggal</td>
    <td>{$row['nama_menu']}</td>
    <td>{$row['jumlah']}</td>
    <td>$metode</td>
    <td>$total</td>
    </tr>";

    $no++;
}

echo "<tr style='font-weight:bold'>
<td colspan='6'>TOTAL PENJUALAN BULAN INI</td>
<td>$totalSemua</td>
</tr>";

echo "</table>";
?>