<?php
include 'koneksi.php';
session_start();
$id = $_SESSION['customer_id'];
$password = md5($_POST['password']);

mysqli_query($koneksi, "UPDATE customer SET customer_password='$password' WHERE customer_id='$id'");
header("location:customer_password.php?alert=sukses");
?>
