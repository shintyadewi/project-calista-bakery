<?php
include 'koneksi.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["status"=>"error","error"=>"Data kosong"]);
    exit;
}

$nama = $data['nama'];
$wa = $data['wa'];
$metode = $data['metode'];
$total = $data['total'];
$tanggal = $data['tanggal_ambil'];

$query = "INSERT INTO orders 
(nama_pembeli, whatsapp, metode, total_harga, tanggal_ambil) 
VALUES 
('$nama','$wa','$metode','$total','$tanggal')";

if(mysqli_query($koneksi,$query)){

    $order_id = mysqli_insert_id($koneksi);

    foreach($data['items'] as $item){

        $menu = $item['menu'];
        $jumlah = $item['jumlah'];
        $harga = $item['harga'];
        $subtotal = $jumlah * $harga;

        mysqli_query($koneksi,"INSERT INTO order_items 
        (order_id, nama_menu, jumlah, harga, subtotal)
        VALUES 
        ('$order_id','$menu','$jumlah','$harga','$subtotal')");
    }

    echo json_encode(["status"=>"success"]);

}else{
    echo json_encode([
        "status"=>"error",
        "error"=>mysqli_error($koneksi)
    ]);
}
?>