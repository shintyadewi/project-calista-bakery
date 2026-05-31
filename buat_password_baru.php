<?php

session_start();



if(!isset($_SESSION['otp_verified'])){

    header("Location:lupa_password.php");

    exit;

}

?>



<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>Buat Password Baru</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#8b0027;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px; /* penting biar tidak mepet HP */
}

/* CARD */
.container{
    width:100%;
    max-width:420px; /* responsive */
    background:#fff;
    padding:30px 25px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.2);
}

/* TITLE */
.title{
    text-align:center;
    font-size:24px;
    font-weight:bold;
    color:#d4af37;
    margin-bottom:20px;
}

/* DESC */
.desc{
    text-align:center;
    font-size:14px;
    color:#666;
    margin-bottom:20px;
    line-height:1.4;
}

/* INPUT */
.input-box{
    margin-bottom:18px;
}

.input-box input{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
    outline:none;
    font-size:15px;
}

/* FOCUS */
.input-box input:focus{
    border-color:#d4af37;
    box-shadow:0 0 5px rgba(212,175,55,0.4);
}

/* PASSWORD BOX */
.password-box{
    position:relative;
}

/* TOGGLE ICON */
.toggle-pass{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:18px;
    color:#888;
}

/* BUTTON */
.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:40px;
    background:linear-gradient(to right,#9b1c43,#c44569);
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    opacity:0.95;
    transform:translateY(-2px);
}

/* VALIDATION BOX */
.warning-text{
    font-size:13px;
    margin-top:8px;
    text-align:left;
    line-height:1.6;
    display:none;
}

/* VALID / INVALID */
.valid{
    color:green;
    font-weight:600;
}

.invalid{
    color:#777;
}

/* MATCH INFO */
#match-info{
    font-size:13px;
    margin-top:5px;
    text-align:left;
}

/* RESPONSIVE HP */
@media (max-width:480px){

    .container{
        padding:25px 20px;
        border-radius:15px;
    }

    .title{
        font-size:20px;
    }

    .btn{
        font-size:14px;
    }

    .toggle-pass{
        font-size:16px;
    }
}

</style>
</head>



<body>



<div class="container">



    <div class="title">

        PASSWORD BARU

    </div>



    <div class="desc">

        Silakan buat password baru Anda

    </div>



    <form action="proses_reset_password.php" method="POST">



        <!-- PASSWORD BARU -->

        <div class="input-box password-box">



            <input type="password"

                   name="password_baru"

                   id="passwordBaru"

                   placeholder="Password Baru"

                   required>



            <span class="toggle-pass"

                  onclick="togglePassword('passwordBaru')">

                  👁

            </span>



        </div>



        <div id="warning" class="warning-text">



<div id="char" class="invalid">

✖ Minimal 8 karakter

</div>



<div id="upper" class="invalid">

✖ Huruf besar

</div>



<div id="number" class="invalid">

✖ Angka

</div>



<div id="symbol" class="invalid">

✖ Simbol (!@#$)

</div>



</div>



        <!-- KONFIRMASI PASSWORD -->

        <div class="input-box password-box">



            <input type="password"

                   name="konfirmasi_password"

                   id="konfirmasiPassword"

                   placeholder="Konfirmasi Password Baru"

                   required>



            <span class="toggle-pass"

                  onclick="togglePassword('konfirmasiPassword')">

                  👁

            </span>



        </div>



        <div id="match-info"></div>



        <button type="submit" class="btn">

            RESET PASSWORD

        </button>



    </form>



</div>



<script>



function togglePassword(id){



    const password = document.getElementById(id);



    password.type =

    password.type === "password"

    ? "text"

    : "password";



}



const password = document.getElementById("passwordBaru");



const konfirmasi = document.getElementById("konfirmasiPassword");



const warning = document.getElementById("warning");



const matchInfo = document.getElementById("match-info");



const char = document.getElementById("char");

const upper = document.getElementById("upper");

const number = document.getElementById("number");

const symbol = document.getElementById("symbol");



warning.style.display = "none";



password.addEventListener("input", function(){



    let value = password.value;



    if(value.length === 0){



        warning.style.display = "none";



        return;

    }



    warning.style.display = "block";



    // MINIMAL 8

    if(value.length >= 8){



        char.innerHTML = "✔ Minimal 8 karakter";

        char.className = "valid";



    }else{



        char.innerHTML = "✖ Minimal 8 karakter";

        char.className = "invalid";

    }



    // HURUF BESAR

    if(/[A-Z]/.test(value)){



        upper.innerHTML = "✔ Huruf besar";

        upper.className = "valid";



    }else{



        upper.innerHTML = "✖ Huruf besar";

        upper.className = "invalid";

    }



    // ANGKA

    if(/[0-9]/.test(value)){



        number.innerHTML = "✔ Angka";

        number.className = "valid";



    }else{



        number.innerHTML = "✖ Angka";

        number.className = "invalid";

    }



    // SIMBOL

    if(/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value)){



        symbol.innerHTML = "✔ Simbol (!@#$)";

        symbol.className = "valid";



    }else{



        symbol.innerHTML = "✖ Simbol (!@#$)";

        symbol.className = "invalid";

    }



});



konfirmasi.addEventListener("input", function(){



    if(konfirmasi.value.length === 0){



        matchInfo.innerHTML = "";


        return;



    }



    if(konfirmasi.value === password.value){



        matchInfo.innerHTML = "✔ Password cocok";



        matchInfo.style.color = "green";



    }else{



        matchInfo.innerHTML = "✖ Password tidak cocok";



        matchInfo.style.color = "red";



    }



});



</script>



</body>

</html>