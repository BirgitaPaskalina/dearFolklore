<?php
include 'koneksi.php';
session_start();

$id_produk = $_GET['id'];
$keranjang = $_SESSION['keranjang'];

for($i=0; $i<count($keranjang); $i++){
    if($keranjang[$i]['produk'] == $id_produk){
        // Hanya kurangi jika jumlah lebih dari 1
        if($_SESSION['keranjang'][$i]['jumlah'] > 1){
            $_SESSION['keranjang'][$i]['jumlah'] -= 1;
        }
        break;
    }
}

header("location:keranjang.php");
?>
