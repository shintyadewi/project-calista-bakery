<?php session_start(); ?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Form Member</title>

<link rel="stylesheet" href="admin_style.css">



<style>

/* PASSWORD BOX */

.password-box {

    position: relative;

    width: 100%;

    margin-top: 10px;

}



.password-box input {

    width: 100%;

    padding: 10px 40px 10px 10px;

    border-radius: 6px;

    border: 1px solid #ccc;

}



/* ICON MATA */

.toggle-pass {

    position: absolute;

    right: 10px;

    top: 50%;

    transform: translateY(-50%);

    cursor: pointer;

    font-size: 16px;

    color: #666;

}



.warning-text{

    color:#444;

    font-size:12px;

    margin-top:8px;

    text-align:left;

    line-height:1.8;

    display: none; /* AWALNYA DISEMBUNYIKAN */

}



.valid-rule{

    color:green;

    font-weight:bold;

}



.invalid-rule{

    color:red;

    font-weight:bold;

}



.match{

    color:green;

    font-weight:bold;

}



.not-match{

    color:red;

    font-weight:bold;

}



#whatsapp{

    width:100%;

    padding:12px;

    border-radius:8px;

    border:1px solid #ccc;

    box-sizing:border-box;

    margin-bottom:12px;

    font-size:14px;

}



.member-box form input[type="email"]{

    width:100%;

    padding:12px;

    border-radius:8px;

    border:1px solid #ccc;

    box-sizing:border-box;

    margin-bottom:12px;

    font-size:14px;

}

@media (max-width: 768px){

    .member-box{
        width: 85%;
        max-width: 400px;
        padding: 20px;
        margin: 20px auto;
    }

    .member-box h2{
        font-size: 24px;
    }

    .member-box input{
        font-size: 16px;
        padding: 14px;
    }

    .nav-btn a{
        font-size: 16px;
        padding: 12px;
    }

}

</style>



</head>

<body>



<div class="member-box">

    <h2>FORM MEMBER</h2>



    <form id="formMember">



        <input type="text" name="nama" placeholder="Nama Lengkap" required>

        <input 

        type="text"

        name="tgl_lahir"

        id="tgl_lahir"

        placeholder="Tanggal Lahir"

        onfocus="(this.type='date')"

        onblur="if(!this.value)this.type='text'"

        required

>

        <input 

            type="tel"

            name="whatsapp"

            id="whatsapp"

            placeholder="No WhatsApp"

            maxlength="15"

            required

        >

        <input 

    type="email" 

    name="email" 

    placeholder="Email Aktif"

    required

>



        <input type="text" name="username" placeholder="Username" required>



        <!-- PASSWORD -->

        <div class="password-box">

            <input type="password" name="password" id="password" placeholder="Password" required>

            <span class="toggle-pass" onclick="togglePassword('password')">👁</span>

        </div>



        <!-- SYARAT PASSWORD -->

        <div id="warning" class="warning-text">

            <p>Password harus mengandung:</p>



            <div id="rule-length">✖ Minimal 8 karakter</div>

            <div id="rule-uppercase">✖ Huruf besar</div>

            <div id="rule-number">✖ Angka</div>

            <div id="rule-symbol">✖ Simbol (!@#$)</div>

        </div>



        <!-- KONFIRMASI PASSWORD -->

        <div class="password-box">

            <input type="password" id="confirmPassword" placeholder="Konfirmasi Password" required>

            <span class="toggle-pass" onclick="togglePassword('confirmPassword')">👁</span>

        </div>



        <!-- STATUS KONFIRMASI -->

        <div id="confirmText" class="warning-text" style="display:none;"></div>



        <div class="radio">

            <label><input type="radio" name="jk" value="Laki-laki" required> Laki-laki</label>

            <label><input type="radio" name="jk" value="Perempuan" required> Perempuan</label>

        </div>



    </form>



    <div class="nav-btn">

        <a href="index.html">← Kembali</a>

        <a href="#" id="btnSubmit">Submit →</a>

    </div>



    <p style="text-align:center; margin-top:15px; font-size:14px;">

        Sudah mempunyai akun member? 

        <a href="loginmember.php" style="color:#ff4d6d; font-weight:bold; text-decoration:none;">

            Login

        </a>

    </p>

    

</div>



<script>



function togglePassword(id){

    const pass = document.getElementById(id);



    if(pass.type === "password"){

        pass.type = "text";

    } else {

        pass.type = "password";

    }

}



const passwordInput = document.getElementById("password");

const confirmPassword = document.getElementById("confirmPassword");

const warningBox = document.getElementById("warning");

const confirmText = document.getElementById("confirmText");

// INPUT WA HANYA ANGKA +62

const waInput = document.getElementById("whatsapp");



// otomatis isi +62

waInput.addEventListener("focus", function () {

    if (waInput.value === "") {

        waInput.value = "+62";

    }

});



// hanya boleh angka setelah +62

waInput.addEventListener("input", function () {



    // kalau +62 dihapus

    if (!waInput.value.startsWith("+62")) {

        waInput.value = "+62";

    }



    // ambil angka saja

    let angka = waInput.value.replace(/[^0-9]/g, "");



    // hapus 62 depan biar tidak dobel

    if (angka.startsWith("62")) {

        angka = angka.substring(2);

    }



    // gabungkan lagi

    waInput.value = "+62" + angka;

});



passwordInput.addEventListener("input", function(){



    let password = passwordInput.value;



    // TAMPILKAN SYARAT SAAT MULAI MENGETIK

    if(password.length > 0){

        warningBox.style.display = "block";

    } else {

        warningBox.style.display = "none";

    }



    let panjang = password.length >= 8;

    let hurufBesar = /[A-Z]/.test(password);

    let angka = /[0-9]/.test(password);

    let simbol = /[!@#$%^&*]/.test(password);



    document.getElementById("rule-length").classList.toggle("valid-rule", panjang);

    document.getElementById("rule-uppercase").classList.toggle("valid-rule", hurufBesar);

    document.getElementById("rule-number").classList.toggle("valid-rule", angka);

    document.getElementById("rule-symbol").classList.toggle("valid-rule", simbol);



    document.getElementById("rule-length").innerHTML =

        (panjang ? "✔" : "✖") + " Minimal 8 karakter";



    document.getElementById("rule-uppercase").innerHTML =

        (hurufBesar ? "✔" : "✖") + " Huruf besar";



    document.getElementById("rule-number").innerHTML =

        (angka ? "✔" : "✖") + " Angka";



    document.getElementById("rule-symbol").innerHTML =

        (simbol ? "✔" : "✖") + " Simbol (!@#$)";



    cekPasswordSama();

});



confirmPassword.addEventListener("input", cekPasswordSama);



function cekPasswordSama(){



    let pass = passwordInput.value;

    let confirm = confirmPassword.value;



    if(confirm.length > 0){

        confirmText.style.display = "block";



        if(pass === confirm){

            confirmText.innerHTML = "✔ Password cocok";

            confirmText.className = "warning-text match";

        } else {

            confirmText.innerHTML = "✖ Password tidak cocok";

            confirmText.className = "warning-text not-match";

        }

    } else {

        confirmText.style.display = "none";

    }

}



document.getElementById("btnSubmit").addEventListener("click", function() {



    let form = document.getElementById("formMember");



    let password = passwordInput.value;

    let confirm = confirmPassword.value;



    let panjang = password.length >= 8;

    let hurufBesar = /[A-Z]/.test(password);

    let angka = /[0-9]/.test(password);

    let simbol = /[!@#$%^&*]/.test(password);



    if (!panjang || !hurufBesar || !angka || !simbol) {

        alert("Password belum memenuhi syarat!");

        return;

    }



    if(password !== confirm){

        alert("Konfirmasi password tidak cocok!");

        return;

    }

    // VALIDASI NOMOR WA

    let wa = waInput.value;



    if (!/^\+62[0-9]{8,11}$/.test(wa)){

        alert("Nomor WhatsApp tidak valid!");

        return;

    }

    if (form.checkValidity()) {

        form.action = "simpan_member.php";

        form.method = "post";

        form.submit();

    } else {

        alert("Semua data harus diisi!");

    }

});

</script>



</body>

</html>