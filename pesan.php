<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toko Kue</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="header-inner">
        <img src="img/cb.png" class="logo">
        <!--<h1 class="store-name">TOKO KUE</h1>-->
    </div>
</header>

<form method="POST" action="proses_pesan.php">

<h2 class="judul">Menu Jajanan Pasar</h2>
<div class="menu-grid">

<div class="card">
<img src="img/karamel.jpeg">
<h3>Karamel</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('karamel')">-</button>
<input type="text" inputmode="numeric" id="karamel" name="satuan[karamel]" value="0" min="0">
<button type="button" onclick="tambah('karamel')">+</button>
</div>
</div>

<div class="card">
<img src="img/roti ban.jpeg">
<h3>Roti Ban</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('roti_ban')">-</button>
<input type="text" inputmode="numeric" id="roti_ban" name="satuan[roti_ban]" value="0" min="0">
<button type="button" onclick="tambah('roti_ban')">+</button>
</div>
</div>

<div class="card">
<img src="img/roti zebra.jpeg">
<h3>Roti Zebra</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('roti_zebra')">-</button>
<input type="text" inputmode="numeric" id="roti_zebra" name="satuan[roti_zebra]" value="0" min="0">
<button type="button" onclick="tambah('roti_zebra')">+</button>
</div>
</div>

<div class="card">
<img src="img/risol mayo.jpeg">
<h3>Risol Mayo</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('risol_mayo')">-</button>
<input type="text" inputmode="numeric" id="risol_mayo" name="satuan[risol_mayo]" value="0" min="0">
<button type="button" onclick="tambah('risol_mayo')">+</button>
</div>
</div>

<div class="card">
<img src="img/risol sayur.jpeg">
<h3>Risol Sayur</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('risol_sayur')">-</button>
<input type="text" inputmode="numeric" id="risol_sayur" name="satuan[risol_sayur]" value="0" min="0">
<button type="button" onclick="tambah('risol_sayur')">+</button>
</div>
</div>

<div class="card">
<img src="img/lumpia sayur.jpeg">
<h3>Lumpia Sayur</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('lumpia_sayur')">-</button>
<input type="text" inputmode="numeric" id="lumpia_sayur" name="satuan[lumpia_sayur]" value="0" min="0">
<button type="button" onclick="tambah('lumpia_sayur')">+</button>
</div>
</div>

<div class="card">
<img src="img/lemper.jpeg">
<h3>Lemper</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('lemper')">-</button>
<input type="text" inputmode="numeric" id="lemper" name="satuan[lemper]" value="0" min="0">
<button type="button" onclick="tambah('lemper')">+</button>
</div>
</div>

<div class="card">
<img src="img/sus.jpeg">
<h3>Sus</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('sus')">-</button>
<input type="text" inputmode="numeric" id="sus" name="satuan[sus]" value="0" min="0">
<button type="button" onclick="tambah('sus')">+</button>
</div>
</div>

<div class="card">
<img src="img/pastel.jpeg">
<h3>Pastel</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('pastel')">-</button>
<input type="text" inputmode="numeric" id="pastel" name="satuan[pastel]" value="0" min="0">
<button type="button" onclick="tambah('pastel')">+</button>
</div>
</div>

<div class="card">
<img src="img/spiku.jpeg">
<h3>Spiku</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('spiku')">-</button>
<input type="text" inputmode="numeric" id="spiku" name="satuan[spiku]" value="0" min="0">
<button type="button" onclick="tambah('spiku')">+</button>
</div>
</div>

<div class="card">
<img src="img/pie buah.jpeg">
<h3>Pie Buah</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('pie_buah')">-</button>
<input type="text" inputmode="numeric" id="pie_buah" name="satuan[pie_buah]" value="0" min="0">
<button type="button" onclick="tambah('pie_buah')">+</button>
</div>
</div>

<div class="card">
<img src="img/roll cake.jpeg">
<h3>Roll Cake</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('roll_cake')">-</button>
<input type="text" inputmode="numeric" id="roll_cake" name="satuan[roll_cake]" value="0" min="0">
<button type="button" onclick="tambah('roll_cake')">+</button>
</div>
</div>

<div class="card">
<img src="img/sus buah.jpg">
<h3>Sus Buah</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('sus_buah')">-</button>
<input type="text" inputmode="numeric" id="sus_buah" name="satuan[sus_buah]" value="0" min="0">
<button type="button" onclick="tambah('sus_buah')">+</button>
</div>
</div>

<div class="card">
<img src="img/brownies kukus.jpeg">
<h3>Brownies Kukus</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('brownies_kukus')">-</button>
<input type="text" inputmode="numeric" id="brownies_kukus" name="satuan[brownies_kukus]" value="0" min="0">
<button type="button" onclick="tambah('brownies_kukus')">+</button>
</div>
</div>

<div class="card">
<img src="img/brownies panggang.jpeg">
<h3>Brownies Panggang</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('brownies_panggang')">-</button>
<input type="text" inputmode="numeric" id="brownies_panggang" name="satuan[brownies_panggang]" value="0" min="0">
<button type="button" onclick="tambah('brownies_panggang')">+</button>
</div>
</div>

<div class="card">
<img src="img/bolu pisang.jpeg">
<h3>Bolu Pisang</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('bolu_pisang')">-</button>
<input type="text" inputmode="numeric" id="bolu_pisang" name="satuan[bolu_pisang]" value="0" min="0">
<button type="button" onclick="tambah('bolu_pisang')">+</button>
</div>
</div>

<div class="card">
<img src="img/kue ku.jpeg">
<h3>Kue Ku</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('kue_ku')">-</button>
<input type="text" inputmode="numeric" id="kue_ku" name="satuan[kue_ku]" value="0" min="0">
<button type="button" onclick="tambah('kue_ku')">+</button>
</div>
</div>

<div class="card">
<img src="img/cum cum.jpeg">
<h3>Cum Cum</h3>
<p>Rp3.000 /pcs</p>
<div class="counter">
<button type="button" onclick="kurang('cum_cum')">-</button>
<input type="text" inputmode="numeric" id="cum_cum" name="satuan[cum_cum]" value="0" min="0">
<button type="button" onclick="tambah('cum_cum')">+</button>
</div>
</div>

</div>

<h2 class="judul">Packaging Tambahan</h2>
<div class="menu-grid">

<div class="card">
    <img src="img/kotak kue.jpeg" alt="Kotak Kue">

    <h3>Kotak Kue</h3>
    <small class="desc">(Untuk isi 4 pcs kue)</small>

    <p>Rp2.000 /pcs</p>

    <div class="counter">
        <button type="button" onclick="kurang('kotak_kue')">-</button>

        <input 
            type="text"
            inputmode="numeric"
            id="kotak_kue"
            name="tambahan[kotak_kue]"
            value="0"
            min="0"
        >

        <button type="button" onclick="tambah('kotak_kue')">+</button>
    </div>
</div>

<div class="card">
    <img src="img/mika plastik.jpeg" alt="Mika Kecil">

    <h3>Mika Kecil</h3>
    <small class="desc">(Untuk isi 5 pcs kue)</small>

    <p>Rp2.000 /pcs</p>

    <div class="counter">
        <button type="button" onclick="kurang('mika_plastik')">-</button>

        <input 
            type="text"
            inputmode="numeric"
            id="mika_plastik"
            name="tambahan[mika_plastik]"
            value="0"
            min="0"
        >

        <button type="button" onclick="tambah('mika_plastik')">+</button>
    </div>
</div>

<div class="card">
    <img src="img/mika hampers.jpeg" alt="Mika Hampers">

    <h3>Mika Hampers</h3>
    <small class="desc">(Untuk isi 30 pcs kue)</small>

    <p>Rp4.000 /pcs</p>

    <div class="counter">
        <button type="button" onclick="kurang('mika_hampers')">-</button>

        <input 
            type="text"
            inputmode="numeric"
            id="mika_hampers"
            name="tambahan[mika_hampers]"
            value="0"
            min="0"
        >

        <button type="button" onclick="tambah('mika_hampers')">+</button>
    </div>
</div>
</div>

<button class="next-btn" type="submit">SELANJUTNYA</button>

</form>
<script>
function tambah(id){
    let input = document.getElementById(id);

    let angka = parseInt(input.value) || 0;

    if(angka < 150){
        input.value = angka + 1;
    }
}

function kurang(id){
    let input = document.getElementById(id);

    let angka = parseInt(input.value) || 0;

    if(angka > 0){
        input.value = angka - 1;
    }
}

document.querySelectorAll("input[type='text']").forEach(input => {

    // saat diklik, kalau 0 jadi kosong
    input.addEventListener("focus", function(){
        if(this.value == "0"){
            this.value = "";
        }
    });

    // kalau kosong pas keluar jadi 0 lagi
    input.addEventListener("blur", function(){
        if(this.value == ""){
            this.value = "0";
        }
    });

    // hanya angka + max 150
    input.addEventListener("input", function(){

        this.value = this.value.replace(/[^0-9]/g, '');

        let angka = parseInt(this.value) || 0;

        if(angka > 150){
            angka = 150;
        }

        this.value = angka;
    });

});
</script>

<script>
document.querySelector("form").addEventListener("submit", function(e){

    // HANYA menu satuan
    let inputs = document.querySelectorAll('input[name^="satuan"]');

    let adaPesanan = false;

    for(let i = 0; i < inputs.length; i++){

        let qty = parseInt(inputs[i].value) || 0;

        // cek apakah ada pesanan
        if(qty > 0){
            adaPesanan = true;
        }

        // kalau pilih menu tapi kurang dari 30
        if(qty > 0 && qty < 30){

            e.preventDefault();

            let namaMenu = inputs[i]
                .closest(".card")
                .querySelector("h3").innerText;

            alert(" Minimal pesanan untuk " + namaMenu + " adalah 30 pcs.");

            return;
        }
    }

    // kalau belum pilih menu
    if(!adaPesanan){

        e.preventDefault();

        alert(" Kamu belum memilih menu apapun!");

        return;
    }

});
</script>

</body>
</html>