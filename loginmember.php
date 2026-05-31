<?php session_start(); ?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Member</title>

<link rel="stylesheet" href="admin_style.css">



<!-- Font -->

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">



<style>

body{

    margin:0;

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    background: #760420 ;

    font-family: 'Poppins', sans-serif;

}



.member-box{

    background:white;

    padding:30px;

    border-radius:15px;

    width:90%;

    max-width:420px;

    box-shadow:0 10px 25px rgba(0,0,0,0.15);

    text-align:center;

}



.member-box h2{

    margin-bottom:20px;

    color:#ff4d6d;

}



.member-box input{

    width:100%;

    padding:14px;

    margin:8px 0;
    font-size:16px;

    border-radius:8px;

    border:1px solid #ddd;

    transition:0.3s;

}



.member-box input:focus{

    border-color:#ff4d6d;

    outline:none;

    box-shadow:0 0 5px rgba(255,77,109,0.5);

}



/* PASSWORD BOX */

.password-box{

    position:relative;

}



.password-box input{

    padding-right:40px;

}



.toggle-pass{

    position:absolute;

    right:10px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    color:#888;

}



.toggle-pass:hover{

    color:#ff4d6d;

}



/* BUTTON */

.member-box button{

    width:100%;

    padding:12px;

    margin-top:15px;

    font-size:16px;


    border-radius:50px;

    border:2px solid rgba(255,255,255,0.25);



    background: linear-gradient(45deg, #8c2238, #c4455f);

    color:white;



    font-weight:600;

    letter-spacing:0.5px;



    cursor:pointer;

    transition:all 0.3s ease;



    box-shadow: 

        0 6px 18px rgba(0,0,0,0.35),

        inset 0 1px 0 rgba(255,255,255,0.2);

}



.member-box button:hover{

    transform:translateY(-3px);



    background: linear-gradient(45deg, #c4455f, #e05c77);



    box-shadow: 

        0 10px 25px rgba(0,0,0,0.45),

        0 0 12px rgba(255, 120, 150, 0.4);

}



/* LINK */

.member-box a{

    display:block;

    margin-top:15px;

    font-size:14px;

    color:#ff4d6d;

    text-decoration:none;

}



.warning-text{

    font-size:14px;

    margin-top:8px;

    text-align:left;

    line-height:1.8;

    display:none;

}



.valid{

    color:green;

    font-weight:600;

}



.invalid{

    color:#444;

}





.forgot-password{

    text-align: left;

    margin-top: 12px;

}



.forgot-password a{

    color: #b8860b;

    text-decoration: none;

    font-size: 14px;

    font-weight: 600;

    transition: 0.3s;

}



.forgot-password a:hover{

    color: #d4af37;

    text-decoration: underline;

}

</style>

</head>



<body>



<div class="member-box">

    <h2>LOGIN MEMBER</h2>



    <form method="POST" action="proses_login_member.php">



    <input type="text"  name="login" placeholder="Username atau Email" required>



        <!-- 🔥 PASSWORD RAPI -->

        <div class="password-box">

            <input type="password" name="password" id="password" placeholder="Password" required>

            <span class="toggle-pass" onclick="togglePassword()">👁</span>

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



        <div class="forgot-password">

    <a href="lupa_password.php">

        Lupa Password?

    </a>

</div>



        <button type="submit">LOGIN</button>

    </form>



    

</div>



<script>



function togglePassword(){



    const pass = document.getElementById("password");



    pass.type =

    pass.type === "password"

    ? "text"

    : "password";

}



const password = document.getElementById("password");



const warning = document.getElementById("warning");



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



    // MINIMAL 8 KARAKTER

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



</script>



</body>

</html>