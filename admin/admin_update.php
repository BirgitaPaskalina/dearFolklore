<?php
include '../koneksi.php';
$id = $_POST['id'];
$nama  = $_POST['nama'];
$username = $_POST['username'];
$pwd = $_POST['password'];
$level = $_POST['level'];

// Hak Akses Modul
$izin_array = isset($_POST['izin']) ? $_POST['izin'] : [];
$izin_string = implode(',', $izin_array);

// Cek apakah password diganti
if($pwd == ""){
	mysqli_query($koneksi, "UPDATE admin SET admin_nama='$nama', admin_username='$username', admin_level='$level', admin_izin='$izin_string' WHERE admin_id='$id'");
}else{
	$password = md5($pwd);
	mysqli_query($koneksi, "UPDATE admin SET admin_nama='$nama', admin_username='$username', admin_password='$password', admin_level='$level', admin_izin='$izin_string' WHERE admin_id='$id'");
}

// Proses Foto
$rand = rand();
$allowed =  array('gif','png','jpg','jpeg');
$filename = $_FILES['foto']['name'];

if($filename != ""){
	$ext = pathinfo($filename, PATHINFO_EXTENSION);
	if(in_array($ext,$allowed) ) {
		move_uploaded_file($_FILES['foto']['tmp_name'], '../gambar/user/'.$rand.'_'.$filename);
		$x = $rand.'_'.$filename;
		mysqli_query($koneksi, "UPDATE admin SET admin_foto='$x' WHERE admin_id='$id'");
	}
}

header("location:admin.php?alert=berhasil");
?>
