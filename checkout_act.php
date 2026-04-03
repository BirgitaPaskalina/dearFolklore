<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['customer_status'])){
	header("location:masuk.php?alert=belum_masuk");
	exit();
}

// AMBIL ONGKIR DARI DATABASE
$pengaturan = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE pengaturan_id='1'");
$p = mysqli_fetch_assoc($pengaturan);
$ongkir = $p['pengaturan_ongkir'];

$customer = $_SESSION['customer_id'];
$tanggal = date('Y-m-d');
$nama = mysqli_real_escape_string($koneksi, $_POST['nama'] ?? '');
$hp = mysqli_real_escape_string($koneksi, $_POST['hp'] ?? '');
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat'] ?? '');
$provinsi = mysqli_real_escape_string($koneksi, $_POST['provinsi'] ?? '');
$kabupaten = mysqli_real_escape_string($koneksi, $_POST['kabupaten'] ?? '');
$kurir = mysqli_real_escape_string($koneksi, $_POST['kurir'] ?? '');
$berat = isset($_POST['berat']) && is_numeric($_POST['berat']) ? intval($_POST['berat']) : 0;

$keranjang = isset($_SESSION['keranjang']) && is_array($_SESSION['keranjang']) ? $_SESSION['keranjang'] : array();
if (count($keranjang) === 0) {
    header('location:keranjang.php');
    exit();
}

$total_harga = 0;
for($a=0;$a<count($keranjang);$a++){
	$id_produk = $keranjang[$a]['produk'];
	$jumlah = $keranjang[$a]['jumlah'];
	$isi = mysqli_query($koneksi,"select * from produk where produk_id='$id_produk'");
	$i = mysqli_fetch_assoc($isi);
	$total_harga += ($i['produk_harga'] * $jumlah);
}

$total_bayar = $total_harga + $ongkir;

$query = "INSERT INTO invoice VALUES (NULL, '$tanggal', '$customer', '$nama', '$hp', '$alamat', '$provinsi', '$kabupaten', '$kurir', '$berat', '$ongkir', '$total_bayar', '0', '', '')";
mysqli_query($koneksi, $query) or die(mysqli_error($koneksi));

$last_id = mysqli_insert_id($koneksi);

for($a=0;$a<count($keranjang);$a++){
	$id_produk = $keranjang[$a]['produk'];
	$jumlah = $keranjang[$a]['jumlah'];
	$isi = mysqli_query($koneksi,"select * from produk where produk_id='$id_produk'");
	$i = mysqli_fetch_assoc($isi);
	$harga = $i['produk_harga'];

	mysqli_query($koneksi, "INSERT INTO transaksi (transaksi_id, transaksi_invoice, transaksi_produk, transaksi_jumlah, transaksi_harga) VALUES (NULL, $last_id, $id_produk, $jumlah, $harga)") or die(mysqli_error($koneksi));
}

unset($_SESSION['keranjang']);
header("location:customer_pesanan.php?alert=sukses");
?>
