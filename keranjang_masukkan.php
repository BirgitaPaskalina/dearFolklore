<?php
include 'koneksi.php';
session_start();

$id_produk = $_GET['id'];
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : "";

// Cek apakah keranjang sudah ada atau belum
if(!isset($_SESSION['keranjang'])){
    $_SESSION['keranjang'] = array();
}

$keranjang = $_SESSION['keranjang'];

// Cek apakah produk sudah ada di keranjang
$sudah_ada = false;
for($i=0; $i<count($keranjang); $i++){
    if($keranjang[$i]['produk'] == $id_produk){
        // Jika sudah ada, tambah jumlahnya
        $_SESSION['keranjang'][$i]['jumlah'] += 1;
        $sudah_ada = true;
        break;
    }
}

// Jika belum ada di keranjang, masukkan sebagai item baru
if($sudah_ada == false){
    $item = array(
        'produk' => $id_produk,
        'jumlah' => 1
    );
    array_push($_SESSION['keranjang'], $item);
}

// Redirect kembali ke halaman asal agar user tidak bingung
if($redirect == "index"){
    header("location:index.php");
} elseif($redirect == "detail"){
    header("location:produk_detail.php?id=$id_produk");
} else {
    header("location:keranjang.php");
}
?>
