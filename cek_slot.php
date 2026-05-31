<?php
include 'koneksi.php';

$tanggal = $_GET['tanggal'] ?? '';

$query = mysqli_query($koneksi, "
SELECT COUNT(*) as total
FROM orders
WHERE tanggal_ambil = '$tanggal'
");

$data = mysqli_fetch_assoc($query);

echo json_encode([
    "total" => $data['total']
]);
?>