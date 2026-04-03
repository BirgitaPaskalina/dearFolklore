<?php
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, md5($_POST['password']));

$login = mysqli_query($koneksi, "SELECT * FROM admin WHERE admin_username='$username' AND admin_password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
	session_start();
	$data = mysqli_fetch_assoc($login);
	$_SESSION['id'] = $data['admin_id'];
	$_SESSION['admin_nama'] = $data['admin_nama'];
	$_SESSION['admin_username'] = $data['admin_username'];
	$_SESSION['admin_level'] = $data['admin_level'];
	$_SESSION['admin_izin'] = $data['admin_izin'];
	$_SESSION['admin_foto'] = $data['admin_foto'];
	$_SESSION['status'] = "login";

	header("location:admin/index.php");
}else{
    // FIX redirect agar tidak 404
	header("location:login.php?alert=gagal");
}
?>
