<!DOCTYPE html>

<html lang="id">

<head>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>Lupa Password</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#8b0027;
    padding:20px; /* penting untuk HP */
}

/* CARD */
.member-box{
    background:white;
    width:100%;
    max-width:360px;  /* lebih fleksibel dari 320px */
    padding:30px 25px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    text-align:center;
}

/* TITLE */
.member-box h2{
    font-size:24px;
    font-weight:bold;
    color:#d4af37;
    margin-bottom:20px;
}

/* INPUT */
.input-box{
    margin-bottom:18px;
}

.input-box input{
    width:100%;
    padding:12px;
    border-radius:8px;
    border:1px solid #ddd;
    font-size:15px;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#ff4d6d;
    box-shadow:0 0 5px rgba(255,77,109,0.5);
    outline:none;
}

/* BUTTON */
.btn{
    width:100%;
    padding:12px;
    border-radius:50px;
    border:none;

    background:linear-gradient(45deg, #8c2238, #c4455f);
    color:white;

    font-weight:600;
    cursor:pointer;

    box-shadow:0 6px 18px rgba(0,0,0,0.35);
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-3px);
    background:linear-gradient(45deg, #c4455f, #e05c77);
}

/* LINK */
.forgot-password{
    text-align:center;
    margin-top:15px;
}

.forgot-password a{
    color:#b8860b;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
}

.forgot-password a:hover{
    color:#d4af37;
    text-decoration:underline;
}

/* RESPONSIVE TAMBAHAN */
@media (max-width:480px){

    .member-box{
        padding:25px 20px;
        border-radius:12px;
    }

    .member-box h2{
        font-size:20px;
    }

    .btn{
        font-size:14px;
    }
}

</style>
</head>



<body>



<div class="member-box">



<h2>LUPA PASSWORD</h2>



    <form action="kirim_otp.php" method="POST">



        <div class="input-box">

            <input type="email"

                   name="email"

                   placeholder="Masukkan Email"

                   required>

        </div>



        <button type="submit" class="btn">

            KIRIM OTP

        </button>



    </form>



    <div class="forgot-password">

        <a href="loginmember.php">

            Kembali ke Login

        </a>

    </div>



</div>



</body>

</html>