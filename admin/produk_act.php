<?php 
include '../koneksi.php';
$nama  = isset($_POST['nama']) ? $_POST['nama'] : '';
$kategori = isset($_POST['kategori']) ? $_POST['kategori'] : '';
$harga = isset($_POST['harga']) ? $_POST['harga'] : 0;
$keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : '';
$berat = isset($_POST['berat']) ? $_POST['berat'] : 0;
$jumlah = isset($_POST['jumlah']) ? $_POST['jumlah'] : 0;

$rand = rand();
$allowed =  array('gif','png','jpg','jpeg');

$filename1 = isset($_FILES['foto1']['name']) ? $_FILES['foto1']['name'] : '';
$filename2 = isset($_FILES['foto2']['name']) ? $_FILES['foto2']['name'] : '';
$filename3 = isset($_FILES['foto3']['name']) ? $_FILES['foto3']['name'] : '';

mysqli_query($koneksi, "insert into produk values (NULL,'$nama','$kategori','$harga','$keterangan','$jumlah','$berat','','','')");


$last_id = mysqli_insert_id($koneksi);


if($filename1 != ""){
	$ext = strtolower(pathinfo($filename1, PATHINFO_EXTENSION));

	if(in_array($ext,$allowed) && is_uploaded_file($_FILES['foto1']['tmp_name'])) {
		$file_gambar = $rand.'_'.$filename1;
		move_uploaded_file($_FILES['foto1']['tmp_name'], '../gambar/produk/'.$file_gambar);

		mysqli_query($koneksi,"update produk set produk_foto1='$file_gambar' where produk_id='$last_id'");
	}
}

if($filename2 != ""){
	$ext = strtolower(pathinfo($filename2, PATHINFO_EXTENSION));

	if(in_array($ext,$allowed) && is_uploaded_file($_FILES['foto2']['tmp_name'])) {
		$file_gambar = $rand.'_'.$filename2;
		move_uploaded_file($_FILES['foto2']['tmp_name'], '../gambar/produk/'.$file_gambar);

		mysqli_query($koneksi,"update produk set produk_foto2='$file_gambar' where produk_id='$last_id'");
	}
}

if($filename3 != ""){
	$ext = strtolower(pathinfo($filename3, PATHINFO_EXTENSION));

	if(in_array($ext,$allowed) && is_uploaded_file($_FILES['foto3']['tmp_name'])) {
		$file_gambar = $rand.'_'.$filename3;
		move_uploaded_file($_FILES['foto3']['tmp_name'], '../gambar/produk/'.$file_gambar);

		mysqli_query($koneksi,"update produk set produk_foto3='$file_gambar' where produk_id='$last_id'");
	}
}

header("location:produk.php");