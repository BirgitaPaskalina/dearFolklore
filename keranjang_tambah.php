<?php
include 'koneksi.php';
session_start();

$id_produk = $_GET['id'];

// Cari produk di dalam session keranjang
$keranjang = $_SESSION['keranjang'];

for($i=0; $i<count($keranjang); $i++){
    if($keranjang[$i]['produk'] == $id_produk){
        // Tambah jumlahnya
        $_SESSION['keranjang'][$i]['jumlah'] += 1;
        break;
    }
}

header("location:keranjang.php");
?>
