<?php
session_start();
include 'koneksi.php';

$login = mysqli_real_escape_string($koneksi, $_POST['login']);
$password = $_POST['password'];

// ================= CEK USERNAME ATAU EMAIL =================
$query = mysqli_query($koneksi, "
SELECT * FROM members 
WHERE username='$login' 
OR email='$login'
");

if(mysqli_num_rows($query) == 0){
    echo "
    <script>
    alert('Username atau email tidak ditemukan!');
    window.history.back();
    </script>
    ";
    exit;
}

$data = mysqli_fetch_assoc($query);

// ================= CEK PASSWORD =================
if(password_verify($password, $data['password'])){

    $_SESSION['member'] = $data['id'];
    $_SESSION['nama_member'] = $data['nama'];

    header("Location: pesan.php");
    exit;

} else {

    echo "
    <script>
    alert('Password salah!');
    window.history.back();
    </script>
    ";
}
?>