<?php
include 'koneksi.php';
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$password = md5($_POST['password']);

$login = mysqli_query($koneksi, "SELECT * FROM customer WHERE customer_email='$email' AND customer_password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    session_start();
    $data = mysqli_fetch_assoc($login);

    // INI BAGIAN PENTING: Simpan data ke session
    $_SESSION['customer_id'] = $data['customer_id'];
    $_SESSION['customer_nama'] = $data['customer_nama']; // Data yang dicari customer.php
    $_SESSION['customer_status'] = "login";

    header("location:customer.php");
} else {
    header("location:masuk.php?alert=gagal");
}
?>
