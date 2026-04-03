<?php
include '../koneksi.php';
$ongkir = $_POST['ongkir'];

mysqli_query($koneksi, "UPDATE pengaturan SET pengaturan_ongkir='$ongkir' WHERE pengaturan_id='1'");

header("location:pengaturan.php?alert=sukses");
?>
