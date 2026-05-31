<?php

session_start();

include 'koneksi.php';



if(!isset($_SESSION['reset_email'])){

    header("Location: loginmember.php");

    exit;

}



$email = $_SESSION['reset_email'];



$otp = trim(mysqli_real_escape_string($koneksi, $_POST['otp']));



$passwordBaru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);





// ================= CEK OTP =================

$cek = mysqli_query($koneksi, "

SELECT * FROM members



WHERE email='$email'

AND otp_code='$otp'

AND otp_expired >= NOW()

");



if(mysqli_num_rows($cek) > 0){



    // ================= UPDATE PASSWORD =================

    mysqli_query($koneksi, "

    UPDATE members



    SET password='$passwordBaru',

        otp_code=NULL,

        otp_expired=NULL



    WHERE email='$email'

    ");





  // AMBIL DATA MEMBER
$dataMember = mysqli_fetch_assoc($cek);

// BUAT SESSION MEMBER
$_SESSION['member'] = true;
$_SESSION['member_id'] = $dataMember['id'];
$_SESSION['nama'] = $dataMember['nama'];
$_SESSION['email'] = $dataMember['email'];

// HAPUS SESSION RESET
unset($_SESSION['reset_email']);

echo "

<script>

alert('Password berhasil direset!');

window.location='pesan.php';

</script>

";


} else {



    echo "

    <script>

    alert('OTP salah atau sudah expired!');

    window.history.back();

    </script>

    ";



}

?>