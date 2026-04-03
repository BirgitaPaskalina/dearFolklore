<?php
include '../koneksi.php';

$id = $_POST['id'];
$kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

if($kategori == ""){
    header("location:kategori.php?alert=gagal");
} else {
    // Update data kategori berdasarkan ID
    mysqli_query($koneksi, "UPDATE kategori SET kategori_nama='$kategori' WHERE kategori_id='$id'");
    header("location:kategori.php?alert=berhasil");
}
?>
