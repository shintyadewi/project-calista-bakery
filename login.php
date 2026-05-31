<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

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

    background: #760420;

    font-family: 'Poppins', sans-serif;

}



/* BOX */

.login-box{

    background:white;

    padding:25px;

    border-radius:15px;

    width:90%;

    max-width:360px;

    box-shadow:0 10px 25px rgba(0,0,0,0.15);

    text-align:center;

}



/* TITLE */

.login-box h2{

    margin-bottom:20px;

    font-weight: 700;

    letter-spacing: 1px;



    background: linear-gradient(135deg, #f7e27a, #d4af37, #b8962e);

    -webkit-background-clip: text;

    -webkit-text-fill-color: transparent;



    text-shadow: 0 2px 8px rgba(0,0,0,0.20);

}



/* INPUT */

.login-box input{

    width:100%;

    padding:10px;

    margin:8px 0;

    border-radius:8px;

    border:1px solid #ddd;

    transition:0.3s;

}



.login-box input:focus{

    border-color:#ff2d55;

    outline:none;

    box-shadow:0 0 5px rgba(255,45,85,0.4);

}



/* PASSWORD */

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

    color:#ff2d55;

}



/* BUTTON */

.login-box button{

    width:100%;

    padding:10px;

    margin-top:15px;

    border:none;

    border-radius:25px;

    background:#760420 ; /*linear-gradient(45deg,#ff2d55,#ff6a88)*/

    color:white;

    font-weight:bold;

    cursor:pointer;

    transition:0.3s;

}



.login-box button:hover{

    transform:translateY(-2px);

    box-shadow:0 5px 15px rgba(0,0,0,0.2);

}

@media (max-width: 768px){

    body{

        padding:15px;

    }

    .login-box{

        width:100%;
        padding:22px;

    }

    .login-box h2{

        font-size:22px;

    }

    .login-box input{

        padding:12px;
        font-size:16px;

    }

    .login-box button{

        padding:12px;
        font-size:16px;

    }

}</style>

</head>



<body>



<div class="login-box">

    <h2>LOGIN ADMIN</h2>



    <form action="proses_login.php" method="post">



        <input type="text" name="username" placeholder="Username" required>



        <!-- PASSWORD RAPI -->

        <div class="password-box">

            <input type="password" name="password" id="password" placeholder="Password" required>

            <span class="toggle-pass" onclick="togglePassword()">👁</span>

        </div>



        <button type="submit">LOGIN</button>

    </form>

</div>



<script>

function togglePassword(){

    const pass = document.getElementById("password");

    pass.type = pass.type === "password" ? "text" : "password";

}

</script>



</body>

</html>