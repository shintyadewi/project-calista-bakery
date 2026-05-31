<?php

session_start();





$pesanan = [];

$items   = [];

$total   = 0;



/* ================= HARGA ================= */



// ?? harga default (biar gampang ubah nanti)

$hargaDefault = 3000;



$hargaSatuan = [

"karamel"=>$hargaDefault,"roti_ban"=>$hargaDefault,"roti_zebra"=>$hargaDefault,

"risol_mayo"=>$hargaDefault,"risol_sayur"=>$hargaDefault,"lumpia_sayur"=>$hargaDefault,

"lemper"=>$hargaDefault,"sus"=>$hargaDefault,"pastel"=>$hargaDefault,"spiku"=>$hargaDefault,

"pie_buah"=>$hargaDefault,"roll_cake"=>$hargaDefault,"sus_buah"=>$hargaDefault,

"brownies_kukus"=>$hargaDefault,"brownies_panggang"=>$hargaDefault,

"bolu_pisang"=>$hargaDefault,"kue_ku"=>$hargaDefault,"cum_cum"=>$hargaDefault

];



$hargaTambahan = [

"kotak_kue"=>2000,

"mika_plastik"=>2000,

"mika_hampers"=>4000

];



/* ================= SATUAN ================= */



if (!empty($_POST['satuan'])) {

    foreach ($_POST['satuan'] as $nama => $qty) {



        $qty = (int)$qty;



        if ($qty > 0 && isset($hargaSatuan[$nama])) {



            $harga = $hargaSatuan[$nama];

            $subtotal = $qty * $harga;



            $pesanan[] = ucwords(str_replace("_"," ",$nama)) . " x$qty";



            $items[] = [

                "menu"     => ucwords(str_replace("_"," ",$nama)),

                "jumlah"   => $qty,

                "harga"    => $harga,

                "kategori" => "satuan"

            ];



            $total += $subtotal;

        }

    }

}



/* ================= TAMBAHAN ================= */



if (!empty($_POST['tambahan'])) {

    foreach ($_POST['tambahan'] as $nama => $qty) {



        $qty = (int)$qty;



        if ($qty > 0 && isset($hargaTambahan[$nama])) {



            $harga = $hargaTambahan[$nama];

            $subtotal = $qty * $harga;



            $pesanan[] = "Packaging " . ucwords(str_replace("_"," ",$nama)) . " x$qty";



            $items[] = [

                "menu"     => "Packaging " . ucwords(str_replace("_"," ",$nama)),

                "jumlah"   => $qty,

                "harga"    => $harga,

                "kategori" => "tambahan"

            ];



            $total += $subtotal;

        }

    }

}



/* ================= SIMPAN ================= */



$_SESSION['pesanan'] = $pesanan;

$_SESSION['items']   = $items;

$_SESSION['total']   = $total;



header("Location: checkout.php");

exit;