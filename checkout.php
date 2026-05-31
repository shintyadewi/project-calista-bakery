<?php

session_start();



$items = $_SESSION['items'] ?? [];

$total = 0;



foreach ($items as $item) {

    $total += $item['jumlah'] * $item['harga'];

}



$isMember = isset($_SESSION['member']);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="checkout-page">



<div class="checkout-container">



<section class="checkout-card">

<h3>Ringkasan Pesanan

<p style="margin:8px 0; font-size:13px; color:#b91c1c; font-weight:bold;">

Note: Transaksi melalui cash atau transfer tetap ada DP 50%

</p><h3>



<?php if (empty($items)) { ?>

<p>Belum ada pesanan</p>

<?php } else { ?>



<ul class="order-list">

<?php foreach ($items as $item) { ?>

<li>

<div>

<strong><?= $item['menu'] ?></strong><br>

<small><?= $item['jumlah'] ?> x Rp<?= number_format($item['harga']) ?></small>

</div>

<span>Rp<?= number_format($item['jumlah'] * $item['harga']) ?></span>

</li>

<?php } ?>

</ul>



<div class="total-box">

<span>Total</span>

<strong>Rp<?= number_format($total) ?></strong>

</div>



<?php } ?>

</section>



<section class="checkout-card">

<h3>Data Pembeli</h3>



<form id="formPesan" onsubmit="return false;">



<div class="form-group">

<label>Nama Pembeli</label>

<input type="text" id="nama" required>

</div>



<div class="form-group">

<label>Nomor WhatsApp</label>



<div style="

    display:flex;

    align-items:center;

    border:1px solid #ccc;

    border-radius:12px;

    overflow:hidden;

    background:#fff;

">



    <span style="

        padding:12px;

        background:#f3f3f3;

        font-weight:bold;

        color:#444;

    ">

        +62

    </span>



    <input 

        type="text"

        id="wa"

        maxlength="13"

        placeholder="Nomor WhatsApp"

        style="

            border:none;

            outline:none;

            width:100%;

            padding:12px;

            font-size:15px;

        "

        oninput="this.value=this.value.replace(/[^0-9]/g,'')"

    >



</div>

</div>



<div class="form-group">

<label>Tanggal Ambil Pesanan</label>

<input type="date" id="tanggal_ambil" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>

</div>

<div id="slotWarning" style="

    display:none;

    margin-top:10px;

    padding:10px;

    background:#ffe3e3;

    color:#b91c1c;

    font-weight:bold;

    border-radius:10px;

">

⚠️ Maaf orderan hari ini full! harap pilih tanggal lain

</div>



<!-- 🌤 PREDIKSI CUACA PICKUP -->

<div id="cuacaBox" style="

    margin-top:10px;

    padding:10px;

    border-radius:10px;

    background:#fff3f3;

    font-size:13px;

    color:#7a1f1f;

    display:none;

">

    🌤 Mengecek cuaca di tanggal pengambilan...

</div>



<div class="form-group">

<label>Metode Pembayaran</label>



<div class="payment-method">



<label class="method-card">

    <input type="radio" name="metode" value="Cash">

    <span>Cash</span>

</label>



<label class="method-card">

    <input type="radio" name="metode" value="Transfer">

    <span>Transfer</span>

</label>



</div>



<div id="rekeningBox" style="display:none;">

    <p>Silakan transfer ke rekening berikut:</p>

    <img src="./img/rekening.jpeg" width="250">

</div>



</div>



<!-- 🔥 BUTTON HARUS TYPE BUTTON -->

<button type="button" id="btnPesan" class="next-btn">

PESAN SEKARANG

</button>



</form>

</section>



</div>



<script src="script.js?v=2"></script>

<script>

const daftarPesanan = <?= json_encode($items) ?>;

const isMember = <?= isset($_SESSION['member']) ? 'true' : 'false' ?>;

</script>

<script>

document.getElementById("tanggal_ambil").addEventListener("change", async function () {



    let date = this.value;

    let box = document.getElementById("cuacaBox");

    box.style.display = "block";



    let today = new Date();

    let pickDate = new Date(date);



    let diff = (pickDate - today) / (1000 * 60 * 60 * 24);



    // 🔥 FALLBACK

    if (diff > 16) {

        box.innerHTML = `

            ⚠️ Prediksi cuaca belum tersedia untuk tanggal ini.<br><br>

            📍 Lokasi toko (Calista Bakery)<br>

            ☀️ Umumnya cuaca cenderung panas<br>

            💡 Saran: simpan kue di tempat aman ❄️

        `;

        return;

    }



    let lat = -8.2;

    let lon = 113.7;



    try {

        let res = await fetch(

            `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&daily=temperature_2m_max,weathercode&start_date=${date}&end_date=${date}`

        );



        let data = await res.json();



        let suhu = data.daily.temperature_2m_max[0];

        let code = data.daily.weathercode[0];



        let info = "";

        let icon = "🌤";



        // 🌦️ mapping weathercode ke icon

        if (code === 0) icon = "☀️";

        else if (code <= 3) icon = "🌤";

        else if (code <= 48) icon = "🌫️";

        else if (code <= 67) icon = "🌧️";

        else if (code <= 77) icon = "🌨️";

        else if (code <= 82) icon = "🌦️";

        else if (code <= 99) icon = "⛈️";



        // 💡 saran berdasarkan suhu

        if (suhu >= 30) {

            info = "Cuaca panas, gunakan packing yang aman untuk kue agar tetap fresh";

        } 

        else if (suhu >= 24) {

            info = "Cuaca aman untuk ambil kue ";

        } 

        else {

            info = "Kemungkinan hujan/dingin, hati-hati 🌂";

        }



        box.innerHTML = `

            ${icon} <b>Cuaca di lokasi toko: ${suhu}°C</b><br>

            📍 (Calista Bakery - Jember)<br><br>

            💡 ${info}

        `;



    } catch (e) {

        box.innerHTML = "⚠️ Gagal mengambil data cuaca.";

    }



});

document.getElementById("btnPesan").addEventListener("click", async function () {



    const nama = document.getElementById("nama").value.trim();

    const waInput = document.getElementById("wa").value.trim();

    const tanggal = document.getElementById("tanggal_ambil").value;

    const metode = document.querySelector('input[name="metode"]:checked');



    // 🔥 VALIDASI INPUT

    if (!nama || !waInput || !tanggal || !metode) {

        alert("Lengkapi semua data terlebih dahulu!");

        return;

    }



    // 🔥 VALIDASI NOMOR WA 10-13 DIGIT

if (!/^[0-9]{10,13}$/.test(waInput)) {



    return;

}



    const wa = "+62" + waInput;





    // 🔥 CEK SLOT BERDASARKAN TANGGAL

    let res = await fetch("cek_slot.php?tanggal=" + tanggal);

    let data = await res.json();



    if (data.total >= 2) {

        alert("⚠️ Maaf, tanggal ini sudah penuh. Maksimal 2 order per hari.");

        return;

    }



    /// 🔥 JIKA LOLOS SEMUA

    //alert("Pesanan berhasil diproses!");



    // 🔥 DISABLE BUTTON BIAR TIDAK DOUBLE CLICK

    document.getElementById("btnPesan").disabled = true;

    document.getElementById("btnPesan").style.opacity = "0.5";



    // lanjut submit / simpan database

    // contoh:

    // document.getElementById("formPesan").submit();





});



</script>

<script>



document.getElementById("tanggal_ambil").addEventListener("change", async function () {



    let tanggal = this.value;



    try {



        let res = await fetch("cek_slot.php?tanggal=" + tanggal);

        let data = await res.json();



        let warning = document.getElementById("slotWarning");

        let btn = document.getElementById("btnPesan");



        if (data.total >= 2) {



            warning.style.display = "block";



            btn.disabled = true;

            btn.style.opacity = "0.5";



        } else {



            warning.style.display = "none";



            btn.disabled = false;

            btn.style.opacity = "1";

        }



    } catch (e) {



        console.log("Gagal cek slot");



    }



});



</script>



</body>

</html>