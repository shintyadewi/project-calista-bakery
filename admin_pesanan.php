<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<h2>Data Pesanan</h2>
<table border="1" cellpadding="10">
<tr>
    <th>Nama</th>
    <th>WhatsApp</th>
    <th>Metode</th>
    <th>Total</th>
    <th>Tanggal</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['nama_pembeli'] ?></td>
    <td><?= $row['whatsapp'] ?></td>
    <td><?= $row['metode'] ?></td>
    <td>Rp<?= number_format($row['total_harga']) ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
