<?php
include '../koneksi.php';
$nama  = $_POST['nama'];
$username = $_POST['username'];
$password = md5($_POST['password']);
$level = $_POST['level'];

// Hak Akses Modul
$izin_array = isset($_POST['izin']) ? $_POST['izin'] : [];
$izin_string = implode(',', $izin_array);

$rand = rand();
$allowed =  array('gif','png','jpg','jpeg');
$filename = $_FILES['foto']['name'];

if($filename == ""){
	mysqli_query($koneksi, "INSERT INTO admin VALUES(NULL,'$nama','$username','$password','','$level','$izin_string')");
	header("location:admin.php?alert=berhasil");
}else{
	$ext = pathinfo($filename, PATHINFO_EXTENSION);
	if(in_array($ext,$allowed) ) {
		move_uploaded_file($_FILES['foto']['tmp_name'], '../gambar/user/'.$rand.'_'.$filename);
		$file_gambar = $rand.'_'.$filename;
		mysqli_query($koneksi, "INSERT INTO admin VALUES(NULL,'$nama','$username','$password','$file_gambar','$level','$izin_string')");
		header("location:admin.php?alert=berhasil");
	}else{
		header("location:admin.php?alert=gagal");
	}
}
?>
