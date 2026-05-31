<?php

session_start();
include 'koneksi.php';

$email = mysqli_real_escape_string($koneksi, $_POST['email']);

// ================= CEK EMAIL =================
$cek = mysqli_query($koneksi, "SELECT * FROM members WHERE email='$email'");

if (mysqli_num_rows($cek) == 0) {
    echo "<script>
        alert('Email tidak ditemukan!');
        window.history.back();
    </script>";
    exit;
}

// ================= OTP =================
$otp = rand(100000, 999999);
$expired = time() + 600;
// simpan OTP
mysqli_query($koneksi, "
UPDATE members 
SET otp_code='$otp', otp_expired='$expired'
WHERE email='$email'
");

// ================= BREVO API =================
$apiKey = getenv('SENDINBLUE_API_KEY');

$data = [
    "sender" => [
        "name" => "Calista Bakery",
        "email" => "calistabakery307@gmail.com"
    ],
    "to" => [
        [
            "email" => $email
        ]
    ],
    "subject" => "OTP Reset Password",
    "htmlContent" => "
        <div style='font-family:Arial;padding:20px'>
            <h2 style='color:#ff4f81'>Reset Password</h2>
            <p>Kode OTP kamu:</p>
            <h1 style='letter-spacing:5px'>$otp</h1>
            <p>OTP berlaku selama 10 menit.</p>
        </div>
    "
];

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$headers = [];
$headers[] = "accept: application/json";
$headers[] = "api-key: $apiKey";
$headers[] = "content-type: application/json";

curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
} else {
    $_SESSION['reset_email'] = $email;
    header("Location: verifikasi_otp.php");
    exit;
}

curl_close($ch);

?>