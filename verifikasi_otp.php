<?php

session_start();



if(!isset($_SESSION['reset_email'])){

    header("Location: loginmember.php");

    exit;

}

?>



<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>Verifikasi OTP</title>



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
    padding:20px; /* penting biar tidak nempel di HP */
}

/* CARD RESPONSIVE */
.container{
    width:100%;
    max-width:420px;   /* batas maksimal di desktop */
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
    margin-bottom:25px;
    line-height:1.5;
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
    font-size:16px;
}

.input-box input:focus{
    border-color:#d4af37;
    box-shadow:0 0 5px rgba(212,175,55,0.4);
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

/* EXTRA RESPONSIVE TAMBAHAN */
@media (max-width:480px){

    .container{
        padding:25px 20px;
        border-radius:15px;
    }

    .title{
        font-size:20px;
    }

    .btn{
        font-size:15px;
    }
}

</style>
</head>



<body>



<div class="container">



    <div class="title">

        VERIFIKASI OTP

    </div>



    <div class="desc">

        Masukkan kode OTP yang telah dikirim ke email Anda

    </div>



    <form action="cek_otp.php" method="POST">



        <div class="input-box">

            <input type="text"

                   name="otp"

                   placeholder="Masukkan OTP"

                   maxlength="6"

                   required>

        </div>



        <button type="submit" class="btn">

            VERIFIKASI OTP

        </button>



    </form>



</div>



</body>

</html>