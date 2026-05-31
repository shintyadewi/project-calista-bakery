<?php

session_start();
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if (!isset($_SESSION['reset_email'])) {
    header("Location: loginmember.php");
    exit;
}

$otp = mysqli_real_escape_string($koneksi, $_POST['otp']);
$email = $_SESSION['reset_email'];

// ambil data user
$query = mysqli_query($koneksi, "
SELECT * FROM members 
WHERE email='$email' 
AND otp_code='$otp'
");

$data = mysqli_fetch_assoc($query);

// cek apakah OTP cocok
if (!$data) {
    echo "<script>
        alert('OTP salah!');
        window.location='verifikasi_otp.php';
    </script>";
    exit;
}

// cek expired di PHP (FIX UTAMA)
if ($data['otp_expired'] < time()) {
    echo "<script>
        alert('OTP sudah expired!');
        window.location='verifikasi_otp.php';
    </script>";
    exit;
}
// sukses
$_SESSION['otp_verified'] = true;

header("Location: buat_password_baru.php");
exit;

?>