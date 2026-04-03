<?php
include 'koneksi.php';

$nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$hp_raw = mysqli_real_escape_string($koneksi, $_POST['hp']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$password = md5($_POST['password']);

// NORMALISASI NOMOR TELEPON
// 1. Hapus karakter selain angka
$hp = preg_replace('/[^0-9]/', '', $hp_raw);

// 2. Ubah awalan 62 ke 0
if (substr($hp, 0, 2) == "62") {
    $hp = "0" . substr($hp, 2);
}

// 3. Batasi maksimal 13 digit
$hp = substr($hp, 0, 13);

// Cek apakah email sudah terdaftar
$cek_email = mysqli_query($koneksi, "SELECT * FROM customer WHERE customer_email='$email'");
if(mysqli_num_rows($cek_email) > 0){
    header("location:daftar.php?alert=duplikat");
} else {
    mysqli_query($koneksi, "INSERT INTO customer VALUES (NULL, '$nama', '$email', '$hp', '$alamat', '$password')");
    header("location:masuk.php?alert=daftar");
}
?>
