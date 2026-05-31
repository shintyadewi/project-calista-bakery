<?php

session_start();

include 'koneksi.php';



if(!isset($_SESSION['otp_verified'])){

    header("Location:lupa_password.php");

    exit;

}



$password = $_POST['password_baru'];

$konfirmasi = $_POST['konfirmasi_password'];



if($password != $konfirmasi){



    echo "

    <script>

    alert('Konfirmasi password tidak cocok!');

    window.location='buat_password_baru.php';

    </script>

    ";



    exit;

}



if(

    strlen($password) < 8 ||

    !preg_match('/[A-Z]/', $password) ||

    !preg_match('/[0-9]/', $password) ||

    !preg_match('/[\W]/', $password)

){



    echo "

    <script>

    alert('Password tidak memenuhi syarat!');

    window.location='buat_password_baru.php';

    </script>

    ";



    exit;

}



$password_hash = password_hash($password, PASSWORD_DEFAULT);



$email = $_SESSION['reset_email'];



// === AMBIL DATA MEMBER SEBELUM DATA EMAIL DI-UNSET ===
$get_member = mysqli_query($koneksi, "SELECT nama FROM members WHERE email='$email'");
if ($get_member && mysqli_num_rows($get_member) > 0) {
    $data_member = mysqli_fetch_assoc($get_member);
    
    // 1. Simpan nama ke session 'nama' agar bisa divalidasi
    $_SESSION['nama'] = $data_member['nama']; 
    
    // 2. TAMBAHKAN BARIS INI: Set status member menjadi true agar checkout.php mengenalinya
    $_SESSION['member'] = true; 
}


mysqli_query($koneksi,"

UPDATE members

SET password='$password_hash',

otp_code=NULL,

otp_expired=NULL

WHERE email='$email'

");



unset($_SESSION['otp_verified']);

unset($_SESSION['reset_email']);



echo "

<script>

alert('Password berhasil direset!');

window.location='pesan.php';

</script>

";

?>