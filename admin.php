<?php

header('Content-Type: text/html; charset=UTF-8');

session_start();

if (!isset($_SESSION['admin'])) {

    header("Location: login.php");

    exit;

}



include "koneksi.php";



$tab = $_GET['tab'] ?? 'dashboard';



// ================= DASHBOARD =================



// sapaan

date_default_timezone_set('Asia/Jakarta');



$jam = date('H:i');

$angkaJam = date('H');



if ($angkaJam >= 5 && $angkaJam < 12) {

    $sapaan = "Selamat Pagi";

} elseif ($angkaJam >= 12 && $angkaJam < 15) {

    $sapaan = "Selamat Siang";

} elseif ($angkaJam >= 15 && $angkaJam < 18) {

    $sapaan = "Selamat Sore";

} else {

    $sapaan = "Selamat Malam";

}



// filter bulan & tahun

$filter = $_GET['filter_bulan'] ?? date('Y-m');



$pecah = explode('-', $filter);



$tahun = $pecah[0];

$bulan = $pecah[1];



// total order

$qTotalOrder = mysqli_query($koneksi,"

SELECT COUNT(*) as total FROM orders

");

$dTotalOrder = mysqli_fetch_assoc($qTotalOrder);



// total member

$qTotalMember = mysqli_query($koneksi,"

SELECT COUNT(*) as total FROM members

");

$dTotalMember = mysqli_fetch_assoc($qTotalMember);



// total pendapatan sesuai bulan & tahun

$qPendapatan = mysqli_query($koneksi,"

SELECT COALESCE(SUM(total_harga),0) as total

FROM orders

WHERE MONTH(tanggal_ambil) = '$bulan'

AND YEAR(tanggal_ambil) = '$tahun'

");



$dPendapatan = mysqli_fetch_assoc($qPendapatan);



// pesanan hari ini

$today = date("Y-m-d");



$qHariIni = mysqli_query($koneksi,"

SELECT COUNT(*) as total

FROM orders

WHERE DATE(created_at)='$today'

");



$dHariIni = mysqli_fetch_assoc($qHariIni);



// belum selesai

$qBelum = mysqli_query($koneksi,"

SELECT COUNT(*) as total

FROM orders

WHERE status='belum'

");



$dBelum = mysqli_fetch_assoc($qBelum);



// kue terlaris

$qKue = mysqli_query($koneksi,"

SELECT nama_menu,SUM(jumlah) as total

FROM order_items

GROUP BY nama_menu

ORDER BY total DESC

LIMIT 1

");



$dKue = mysqli_fetch_assoc($qKue);



// ================= CHART PENDAPATAN =================

$qChart = mysqli_query($koneksi,"

SELECT 

tanggal_ambil,

total_harga

FROM orders

WHERE MONTH(tanggal_ambil) = '$bulan'

AND YEAR(tanggal_ambil) = '$tahun'

AND status='selesai'

ORDER BY tanggal_ambil ASC

");



$labelChart = [];

$dataChart = [];



while($c = mysqli_fetch_assoc($qChart)){



    $labelChart[] = date('d M', strtotime($c['tanggal_ambil']));



    $dataChart[] = $c['total_harga'];

}

// ================= CHART KUE TERLARIS =================

$qChartKue = mysqli_query($koneksi,"

SELECT nama_menu, SUM(jumlah) as total

FROM order_items

GROUP BY nama_menu

ORDER BY total DESC

LIMIT 5

");



$labelKue = [];

$dataKue = [];



while($k = mysqli_fetch_assoc($qChartKue)){



    $labelKue[] = $k['nama_menu'];



    $dataKue[] = $k['total'];

}



// ================= HAPUS DATA BULAN =================

if (isset($_GET['hapus_bulan'])) {

    $bulan = $_GET['hapus_bulan'];



    $cek = mysqli_query($koneksi, "

        SELECT COUNT(*) as total 

        FROM orders 

        WHERE DATE_FORMAT(tanggal_ambil, '%Y-%m')='$bulan'

        AND sudah_export=0

    ");



    $dataCek = mysqli_fetch_assoc($cek);



    if ($dataCek['total'] > 0) {

        echo "<script>alert('Data bulan ini belum di export!');window.location='admin.php';</script>";

        exit;

    }



    mysqli_query($koneksi, "

        DELETE oi FROM order_items oi

        JOIN orders o ON oi.order_id=o.id

        WHERE DATE_FORMAT(o.tanggal_ambil, '%Y-%m')='$bulan'

    ");



    mysqli_query($koneksi, "

        DELETE FROM orders 

        WHERE DATE_FORMAT(tanggal_ambil, '%Y-%m')='$bulan'

    ");



    echo "<script>alert('Data berhasil dihapus!');window.location='admin.php';</script>";

    exit;

}



// ================= UPDATE STATUS =================

if (isset($_GET['selesai'])) {

    $id = (int) $_GET['selesai'];

    mysqli_query($koneksi, "UPDATE orders SET status='selesai' WHERE id=$id");

    header("Location: admin.php");

    exit;

}



// ================= SEARCH =================

$cariPembeli = $_GET['cari_pembeli'] ?? '';

$cariPesanan = $_GET['cari_pesanan'] ?? '';

$cariMember  = $_GET['cari_member'] ?? '';



// ================= DATA =================

$qPembeli = mysqli_query($koneksi, "

    SELECT * FROM orders 

    WHERE nama_pembeli LIKE '%$cariPembeli%' 

    ORDER BY created_at DESC

");



$qOrder = mysqli_query($koneksi, "

    SELECT * FROM orders 

    WHERE nama_pembeli LIKE '%$cariPesanan%' 

    ORDER BY tanggal_ambil DESC

");



$qMember = mysqli_query($koneksi, "

    SELECT * FROM members 

    WHERE nama LIKE '%$cariMember%' 

    ORDER BY nama ASC

");



// GROUP PER BULAN

$data = [];

while($row = mysqli_fetch_assoc($qOrder)){

    $bulan = date("Y-m", strtotime($row['tanggal_ambil']));

    $data[$bulan][] = $row;

}

?>



<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin</title>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<style>

/* RESET */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

    font-family: Poppins;

}



/* NAVBAR */

.navbar {

    height: 60px;

    background: linear-gradient(90deg, #7b2d3a, #9a3e4d);

    color: white;

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 0 20px;

}



.navbar a {

    color: white;

    text-decoration: none;

    padding: 6px 12px;

    border-radius: 6px;

    transition: 0.3s;

}



.navbar a:hover {

    background: rgba(255,255,255,0.15);

}



/* LAYOUT */

.admin-container {

    display: flex;

    min-height: calc(100vh - 60px);

}



/* SIDEBAR */

.sidebar {

    width: 230px;

    background: linear-gradient(180deg, #8a3442, #a84a5a);

    padding: 20px;

}



.sidebar a {

    display: block;

    padding: 10px;

    margin-bottom: 8px;

    border-radius: 6px;

    text-decoration: none;

    color: white;

    transition: 0.3s;

}



.sidebar a.active,

.sidebar a:hover {

    background: rgba(255,255,255,0.18);

    transform: translateX(4px);

}



/* CONTENT */

.content{
    width: 100%;
    flex: 1;
    padding: 12px;
    overflow-x: hidden;
}


/* CARD */

.card {

    background: white;

    padding: 20px;

    border-radius: 10px;

    box-shadow: 0 3px 10px rgba(0,0,0,0.08);

}



/* TABLE */

table {

    width: 100%;

    border-collapse: collapse;

    margin-top: 15px;

}



th,

td {

    border: 1px solid #eee;

    padding: 10px;

}



th {

    background: #9a3e4d;

    color: white;

}



/* BADGE */

.badge-belum {

    background: #e74c3c;

    color: white;

    padding: 4px 8px;

    border-radius: 5px;

}



.badge-selesai {

    background: #2ecc71;

    color: white;

    padding: 4px 8px;

    border-radius: 5px;

}



/* BUTTON */

.btn {

    padding: 5px 10px;

    border-radius: 5px;

    text-decoration: none;

    font-size: 13px;

    background: linear-gradient(45deg, #8a3442, #b25566);

    color: white;

    transition: 0.3s;

}



.btn:hover {

    background: linear-gradient(45deg, #b25566, #d06a7f);

}



/* BUTTON EXCEL */

.btn-excel {

    background: #2ecc71;

    color: white;

    margin-left: 10px;

}



/* SECTION */

.section {

    display: none;

}



.section.active {

    display: block;

}



/* FOOTER */

.footer {

    text-align: center;

    padding: 10px;

    background: linear-gradient(90deg, #7b2d3a, #9a3e4d);

    color: white;

}



/* BUTTON ELEMENT */

button {

    border: none;

    background: linear-gradient(45deg, #8a3442, #b25566);

    color: white;

    padding: 6px 10px;

    border-radius: 5px;

    cursor: pointer;

    transition: 0.3s;

}



button:hover {

    background: linear-gradient(45deg, #b25566, #d06a7f);

}



/* ICON FIX */

a i,

button i {

    pointer-events: none;

}



.logo-admin {

    height: 50px;          /* ukuran pas di navbar */

    width: auto;

    object-fit: contain;



    display: block;



    /* biar agak “premium” dikit */

    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.15));



    transition: 0.3s ease;

}



/* efek hover halus */

.logo-admin:hover {

    transform: scale(1.05);

}

/* DASHBOARD */



.dashboard-header{

    background: linear-gradient(135deg,#8a3442,#c75d73);

    border-radius:20px;

    padding:35px;

    color:white;

    margin-bottom:25px;

    box-shadow:0 8px 20px rgba(0,0,0,0.12);

}



.dashboard-header h1{

    font-size:36px;

    margin-bottom:10px;

}



.dashboard-sub{

    opacity:0.9;

    margin-bottom:20px;

}



.filter-box{

    display:flex;

    gap:10px;

    margin-top:15px;

}



.filter-box select{

    padding:10px 15px;

    border:none;

    border-radius:10px;

    background:white;

    font-weight:bold;

}



.cards{

    display:grid;

    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));

    gap:16px;

}



.stat-card{

    background:white;

    border-radius:15px;

    padding:18px;

    box-shadow:0 4px 12px rgba(0,0,0,0.08);

    transition:0.3s;

    position:relative;

    overflow:hidden;

    min-height:130px;

}



.stat-card:hover{

    transform:translateY(-5px);

}



.stat-card h3{

    color:#666;

    font-size:15px;

    margin-bottom:15px;

}



.stat-card h1{

    color:#8a3442;

    font-size:25px;

}



.icon-card{

    position:absolute;

    right:15px;

    top:15px;

    font-size:28px;

    opacity:0.12;

}



.chart-card{

    background:white;

    border-radius:20px;

    margin-top:30px;

    padding:25px;

    box-shadow:0 4px 15px rgba(0,0,0,0.08);

}



.chart-title{

    margin-bottom:20px;

    color:#8a3442;

}

.sapaan-dashboard{

    font-size: 24px;

    font-weight: 700;

    line-height: 1.2;



    background: linear-gradient(to right,#ffffff,#ffe3ea);

    -webkit-background-clip: text;

    -webkit-text-fill-color: transparent;



    text-shadow: 0 4px 12px rgba(0,0,0,0.12);



    margin-bottom: 6px;

}

.chart-wrapper{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:20px;

    margin-top:30px;

}



@media(max-width:900px){

    .chart-wrapper{

        grid-template-columns:1fr;

    }

}

.chart-card{

    height: 320px;

}



.chart-card canvas{

    max-height: 220px;

}

/* tombol hamburger default disembunyikan */
.menu-toggle{
    display:none;
}
/* ================= MOBILE RESPONSIVE ================= */

/* ================= MOBILE RESPONSIVE ================= */

@media (max-width: 768px){


    /* navbar */
    .navbar{
        flex-direction: row;
        justify-content: space-between;
        align-items: center;

        height: auto;
        padding: 12px 15px;
    }

    .logo-admin{
        height: 40px;
    }

    /* layout */
    .admin-container{
        flex-direction: row;
    }

    /* sidebar tetap vertikal */
    /* tombol hamburger tampil */
.menu-toggle{
    display: block;

    background: none;
    border: none;

    color: white;
    font-size: 24px;

    cursor: pointer;
}

/* sidebar mobile */
/* sidebar mobile */
.sidebar{
    position: fixed;

    top: 0;
    left: -250px;

    width: 220px;
    height: 100vh;

    background: linear-gradient(180deg, #8a3442, #a84a5a);

    padding: 80px 20px 20px;

    z-index: 999;

    transition: 0.3s ease;

    overflow-y: auto;
}
/* saat aktif */
.sidebar.active{
    left: 0;
}

/* isi sidebar */
.sidebar a{
    display: block;

    text-align: left;

    font-size: 14px;

    padding: 12px;

    margin-bottom: 10px;
}
	
    /* icon admin */
    .sidebar div{
        font-size: 45px !important;
        margin-bottom: 15px !important;
    }
    /* dashboard */
    .dashboard-header{
        padding: 18px;
    }

    .dashboard-header h1{
        font-size: 22px;
    }

    .sapaan-dashboard{
        font-size: 20px;
    }

    /* statistik */
    .cards{
        grid-template-columns: 1fr;
    }

    .stat-card h1{
        font-size: 20px;
    }

    /* chart */
    .chart-wrapper{
        grid-template-columns: 1fr;
    }

    .chart-card{
        height: auto;
        padding: 15px;
    }

    /* tabel */
    table{
        display: block;
        overflow-x: auto;
        white-space: nowrap;
        font-size: 13px;
    }

    th,
    td{
        padding: 8px;
    }

    /* form */
    input,
    button,
    .btn{
        font-size: 13px;
    }

    /* filter */
    .filter-box{
        flex-direction: column;
    }

    .filter-box input,
    .filter-box button{
        width: 100%;
    }
}

.overlay{
    position: fixed;
    inset: 0;

    background: rgba(0,0,0,0.4);

    z-index: 998;

    display: none;
}

.overlay.active{
    display: block;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <!-- tombol garis 3 -->
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="fa fa-bars"></i>
    </button>

    <img src="img/cb.png" class="logo-admin">

    <a href="index.html">Logout</a>

</div>

<!-- OVERLAY -->
<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

<div class="admin-container">

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<!-- ICON ADMIN -->
<div style="text-align:center; color:white; margin-bottom:85px;">

    <i class="fa fa-user-shield" 
       style="font-size:55px; margin-bottom:10px; display:block;">
    </i>

</div>

<a href="?tab=dashboard"

class="menu <?= $tab=='dashboard' ? 'active' : '' ?>">

Dashboard

</a>


<a href="?tab=pesanan"

class="menu <?= $tab=='pesanan' ? 'active' : '' ?>">

Riwayat Pesanan

</a>



<a href="?tab=pembeli"

class="menu <?= $tab=='pembeli' ? 'active' : '' ?>">

Riwayat Pembeli

</a>



<a href="?tab=member"

class="menu <?= $tab=='member' ? 'active' : '' ?>">

Member

</a>



</div>



<div class="content">

<!-- ================= DASHBOARD ================= -->

<div id="dashboard" class="section <?= $tab=='dashboard' ? 'active' : '' ?>">



<div class="dashboard-header">



<h1 class="sapaan-dashboard">

<?= $sapaan ?>, Admin!

</h1>



<br>



<span style="

font-size:18px;

font-weight:400;

opacity:0.9;

">

<?= date('d F Y') ?> • <?= $jam ?>

</span>



<div class="dashboard-sub">

Calista Bakery Management System

</div>



<div style="

background:rgba(255,255,255,0.15);

display:inline-block;

padding:12px 18px;

border-radius:12px;

margin-top:10px;

">

Hari ini ada <?= $dHariIni['total'] ?> pesanan masuk

</div>



<form method="GET" class="filter-box">



<input 

type="month" 

name="filter_bulan"

value="<?= $tahun . '-' . $bulan ?>"

class="input-bulan"

>



<button type="submit" class="filter-btn">

<i class="fa fa-filter"></i> Filter

</button>



</form>



</div>



<div class="cards">



<div class="stat-card">

<div class="icon-card">

<i class="fa fa-cart-shopping"></i>

</div>



<h3>Total Order</h3>

<h1><?= $dTotalOrder['total'] ?></h1>

</div>



<div class="stat-card">

<div class="icon-card">

<i class="fa fa-users"></i>

</div>



<h3>Total Member</h3>

<h1><?= $dTotalMember['total'] ?></h1>

</div>



<div class="stat-card">

<div class="icon-card">

<i class="fa fa-money-bill-wave"></i>

</div>



<h3>Total Pendapatan</h3>

<h1>

Rp<?= number_format($dPendapatan['total'] ?? 0,0,',','.') ?>

</h1>

</div>



<div class="stat-card">

<div class="icon-card">

<i class="fa fa-clock"></i>

</div>



<h3>Belum Selesai</h3>

<h1><?= $dBelum['total'] ?></h1>

</div>



<div class="stat-card">

<div class="icon-card">



<img src="img/cake.png" style="

width:45px;

opacity:0.15;

">



</div>



<h3>Kue Terlaris</h3>

<h1 style="font-size:28px;">

<?= $dKue['nama_menu'] ?? '-' ?>

</h1>



<div style="margin-top:10px;color:#888;">

Terjual <?= $dKue['total'] ?? 0 ?> pcs

</div>

</div>



</div>



<div class="chart-wrapper">



<!-- CHART PENDAPATAN -->

<div class="chart-card">



<h2 class="chart-title">

Grafik Pendapatan Bakery

</h2>



<div style="

color:#888;

margin-bottom:20px;

">

Data pendapatan bulan 

<b><?= date('F Y', strtotime($filter)) ?></b>

</div>



<canvas id="chartPendapatan"></canvas>



</div>



<!-- CHART KUE -->

<div class="chart-card">



<h2 class="chart-title">

Kue Terlaris

</h2>



<div style="

color:#888;

margin-bottom:20px;

">

Top 5 menu paling banyak terjual

</div>



<canvas id="chartKue"></canvas>



</div>



</div>



</div>

<!-- ================= PESANAN ================= -->

<div id="pesanan" class="section card <?= $tab=='pesanan' ? 'active' : '' ?>">

<h2>Riwayat Pesanan</h2>



<form method="GET">

<input type="hidden" name="tab" value="pesanan">



<input type="text" name="cari_pesanan" placeholder="Cari..." value="<?= $cariPesanan ?>">

<button><i class="fa fa-search"></i></button>

<a href="admin.php?tab=pesanan">

<i class="fa fa-rotate"></i>

</a>

</form>



<?php foreach($data as $bulan => $orders): 

$totalBulanan = 0;



$cekExport = mysqli_query($koneksi,"

SELECT COUNT(*) as belum 

FROM orders 

WHERE DATE_FORMAT(tanggal_ambil, '%Y-%m')='$bulan'

AND sudah_export=0

");

$statusExport = mysqli_fetch_assoc($cekExport);

?>



<h3>

<?= date("F Y", strtotime($bulan)) ?>



<a href="export_excel.php?bulan=<?= $bulan ?>" class="btn btn-excel">

<i class="fa fa-file-excel"></i>

</a>



<a href="?hapus_bulan=<?= $bulan ?>" class="btn" style="background:red;margin-left:5px;" onclick="return confirm('Yakin hapus?')">

<i class="fa fa-trash"></i>

</a>



<?= $statusExport['belum'] > 0 

? '<span style="color:red;margin-left:10px;">Belum Export</span>' 

: '<span style="color:green;margin-left:10px;">Sudah Export</span>' ?>

</h3>



<table>

<tr>

<th>Nama</th>

<th>Pengambilan </th>

<th>Metode</th>

<th>Total</th>

<th>Status</th>

<th>Aksi</th>

<th>Detail</th>

</tr>



<?php foreach($orders as $o): 

$totalBulanan += $o['total_harga'];

?>



<tr>

<td><?= $o['nama_pembeli'] ?></td>

<td><?= date("d-m-Y", strtotime($o['tanggal_ambil'])) ?></td>

<td><?= $o['metode'] ?></td>

<td>Rp<?= number_format($o['total_harga'],0,',','.') ?></td>



<td>

<?= $o['status']=='belum'

? '<span class="badge-belum">Belum</span>'

: '<span class="badge-selesai">Selesai</span>' ?>

</td>



<td>

<?php if($o['status']=='belum'): ?>

<a class="btn" href="?selesai=<?= $o['id'] ?>">

<i class="fa fa-check"></i>

</a>

<?php endif; ?>

</td>



<td>

<button onclick="toggleDetail(<?= $o['id'] ?>)">

<i class="fa fa-eye"></i>

</button>

</td>

</tr>



<tr id="detail-<?= $o['id'] ?>" style="display:none;">

<td colspan="7">

<table>

<tr><th>Menu</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>



<?php

$qItem = mysqli_query($koneksi,"SELECT * FROM order_items WHERE order_id=".$o['id']);

while($i=mysqli_fetch_assoc($qItem)):

?>



<tr>

<td><?= $i['nama_menu'] ?></td>

<td><?= $i['jumlah'] ?></td>

<td>Rp<?= number_format($i['harga'],0,',','.') ?></td>

<td>Rp<?= number_format($i['subtotal'],0,',','.') ?></td>

</tr>



<?php endwhile; ?>

</table>

</td>

</tr>



<?php endforeach; ?>



<tr style="

background:#9a3e4d;

color:white;

font-weight:bold;

border-bottom:35px solid #fff6f8;

">

<td colspan="3">TOTAL BULANAN</td>

<td colspan="4">Rp<?= number_format($totalBulanan,0,',','.') ?></td>

</tr>



</table>



<?php endforeach; ?>

</div>



<!-- ================= PEMBELI ================= -->

<div id="pembeli" class="section card <?= $tab=='pembeli' ? 'active' : '' ?>">

<h2>Riwayat Pembeli</h2>

<form method="GET">

<input type="hidden" name="tab" value="pembeli">



<input type="text" name="cari_pembeli" placeholder="Cari..." value="<?= $cariPembeli ?>">

<button><i class="fa fa-search"></i></button>

<a href="admin.php?tab=pembeli">

<i class="fa fa-rotate"></i>

</a>

</form>



<table>

<tr><th>Nama</th><th>WA</th><th>Metode</th><th>Total</th><th>Status</th></tr>

<?php while($p=mysqli_fetch_assoc($qPembeli)): ?>

<tr>

<td><?= $p['nama_pembeli'] ?></td>

<td><?= $p['whatsapp'] ?></td>

<td><?= $p['metode'] ?></td>

<td>Rp<?= number_format($p['total_harga'],0,',','.') ?></td>

<td><?= $p['status']=='belum'

? '<span class="badge-belum">Belum</span>'

: '<span class="badge-selesai">Selesai</span>' ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>



<!-- ================= MEMBER ================= -->

<div id="member" class="section card <?= $tab=='member' ? 'active' : '' ?>">

<h2>Member</h2>



<form method="GET">

<input type="hidden" name="tab" value="member">



<input type="text" name="cari_member" placeholder="Cari..." value="<?= $cariMember ?>">

<button><i class="fa fa-search"></i></button>

<a href="admin.php?tab=member">

<i class="fa fa-rotate"></i>

</a>

</form>



<?php

$today = date("m-d");

?>



<!-- ================= ULANG TAHUN ================= -->

<h3 style="margin-top:20px;">🎉 Ulang Tahun Hari Ini</h3>



<table>

<tr>

<th>Nama</th>

<th>Jenis Kelamin</th>

<th>Tanggal Lahir</th>

<th>WA</th>

<th>Aksi</th>

</tr>



<?php 

$adaUltah = false;

mysqli_data_seek($qMember, 0);



while($m = mysqli_fetch_assoc($qMember)): 

$ultah = date("m-d", strtotime($m['tgl_lahir']));



$tanggalDaftar = !empty($m['created_at']) 

    ? strtotime($m['created_at']) 

    : time();



// cek sudah jadi member minimal 1 bulan

$sudah1Bulan = strtotime("+1 month", $tanggalDaftar) <= time();



/* =====================================================

   RULE:

   - harus ulang tahun hari ini

   - harus sudah member ≥ 1 bulan

===================================================== */



if ($today == $ultah && $sudah1Bulan):

$adaUltah = true;



// Format gender

$jk = ($m['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan';



// Pesan WA

$pesan = " Halo {$m['nama']}!



Selamat ulang tahun!!



Semoga sehat selalu dan bahagia ya!



 Spesial dari Calista Bakery:

Dapatkan promo menarik untuk hari spesialmu!

Yuk belanja di Calista Bakery sebagai member!



Terima kasih sudah menjadi member kami!";

$pesanWA = rawurlencode($pesan);

$no = preg_replace('/[^0-9]/', '', $m['whatsapp']);

?>



<tr>

<td><?= $m['nama'] ?></td>

<td><?= $jk ?></td>

<td><?= date("d-m-Y", strtotime($m['tgl_lahir'])) ?></td>

<td><?= $m['whatsapp'] ?></td>

<td>

<a class="btn" target="_blank"

href="https://wa.me/<?= $no ?>?text=<?= $pesanWA ?>">

<i class="fa fa-paper-plane"></i> Kirim Ucapan

</a>

</td>

</tr>



<?php 

endif;

endwhile; 



if (!$adaUltah):

?>

<tr>

<td colspan="5" style="text-align:center;color:gray;">

Tidak ada yang ulang tahun hari ini

</td>

</tr>

<?php endif; ?>

</table>





<!-- ================= SEMUA MEMBER ================= -->

<h3 style="margin-top:30px;">📋 Semua Member</h3>



<table>

<tr>

<th>Nama</th>

<th>Jenis Kelamin</th>

<th>Tanggal Lahir</th>

<th>WA</th>

</tr>



<?php 

mysqli_data_seek($qMember, 0);



while($m = mysqli_fetch_assoc($qMember)): 



$jk = ($m['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan';

?>



<tr>

<td><?= $m['nama'] ?></td>

<td><?= $jk ?></td>

<td><?= date("d-m-Y", strtotime($m['tgl_lahir'])) ?></td>

<td><?= $m['whatsapp'] ?></td>

</tr>



<?php endwhile; ?>

</table>



</div>



</div>

</div>



<div class="footer"><?= date("Y") ?> Calista Bakery</div>
<script>



function toggleDetail(id){

let el=document.getElementById("detail-"+id);

el.style.display = (el.style.display==="none") ? "table-row" : "none";

}



</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<script>



const ctx = document.getElementById('chartPendapatan');



if(ctx){



const gradient = ctx.getContext('2d').createLinearGradient(0,0,0,450);



gradient.addColorStop(0,'rgba(181,75,97,0.55)');

gradient.addColorStop(1,'rgba(181,75,97,0.02)');



new Chart(ctx,{



type:'line',



data:{

    labels: <?= json_encode($labelChart) ?>,



    datasets:[{



    label:'Pendapatan',



    data: <?= json_encode($dataChart) ?>,



    borderColor:'#b54b61',



    backgroundColor:gradient,



    fill:true,



    tension:0.5,



    pointRadius:5,



    pointHoverRadius:8,



    pointBackgroundColor:'#fff',



    pointBorderColor:'#b54b61',



    pointBorderWidth:3,



    borderWidth:4

}]



},



options:{



responsive:true,



interaction:{

    intersect:false,

    mode:'index'

},



plugins:{



legend:{

    labels:{

        color:'#8a3442',

        font:{

            size:14,

            weight:'bold'

        }

    }

},



tooltip:{

    backgroundColor:'#8a3442',

    padding:14,

    cornerRadius:12,



    callbacks:{

        label:function(context){

            return ' Rp' + context.raw.toLocaleString('id-ID');

        }

    }

}



},



scales:{



x:{

    grid:{

        display:false

    },



    ticks:{

        color:'#8a3442',

        font:{

            weight:'600'

        }

    }

},



y:{



beginAtZero:true,



ticks:{

    color:'#8a3442',



    callback:function(value){

        return 'Rp' + value.toLocaleString('id-ID');

    }

},



grid:{

    color:'rgba(138,52,66,0.08)'

}



}



}



}



});

}

const ctxKue = document.getElementById('chartKue');



if(ctxKue){



new Chart(ctxKue,{



type:'doughnut',



data:{



labels: <?= json_encode($labelKue) ?>,



datasets:[{



data: <?= json_encode($dataKue) ?>,



backgroundColor:[

'#8a3442',

'#b54b61',

'#d16d84',

'#e89cab',

'#f3c8d1'

],



borderWidth:2



}]



},



options:{



responsive:true,



plugins:{



legend:{

position:'bottom'

}



}



}



});



}



</script>

<script>

function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
    document.getElementById("overlay").classList.toggle("active");
}
</script>
</body>

</html>