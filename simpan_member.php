<?php
session_start();
include 'koneksi.php';

$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$tgl = $_POST['tgl_lahir'];
$wa = mysqli_real_escape_string($koneksi, $_POST['whatsapp']);
$jk = $_POST['jk'];

$email = mysqli_real_escape_string($koneksi, $_POST['email']);

$username = mysqli_real_escape_string($koneksi, $_POST['username']);

$password = password_hash($_POST['password'], PASSWORD_DEFAULT);


// ================= CEK EMAIL =================
$cekEmail = mysqli_query($koneksi, "
SELECT * FROM members
WHERE email='$email'
");

if(mysqli_num_rows($cekEmail) > 0){

    echo "
    <script>
    alert('Email sudah terdaftar!');
    window.history.back();
    </script>
    ";

    exit;
}


// ================= CEK USERNAME =================
$cekUsername = mysqli_query($koneksi, "
SELECT * FROM members
WHERE username='$username'
");

if(mysqli_num_rows($cekUsername) > 0){

    echo "
    <script>
    alert('Username sudah digunakan!');
    window.history.back();
    </script>
    ";

    exit;
}


// ================= CEK WHATSAPP =================
$cekWa = mysqli_query($koneksi, "
SELECT * FROM members
WHERE whatsapp='$wa'
");

if(mysqli_num_rows($cekWa) > 0){

    echo "
    <script>
    alert('Nomor WhatsApp sudah terdaftar!');
    window.history.back();
    </script>
    ";

    exit;
}


// ================= SIMPAN MEMBER =================
$query = mysqli_query($koneksi, "
INSERT INTO members
(nama, tgl_lahir, whatsapp, jenis_kelamin, email, username, password)

VALUES

('$nama','$tgl','$wa','$jk','$email','$username','$password')
");


// ================= HASIL =================
if($query){

    echo "
    <script>
    alert('Pendaftaran berhasil!');
    window.location='loginmember.php';
    </script>
    ";

} else {

    echo "
    <script>
    alert('Pendaftaran gagal!');
    window.history.back();
    </script>
    ";

}
?>