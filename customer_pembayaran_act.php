<?php
include 'koneksi.php';
session_start();

$id_invoice = $_POST['id'];
$rand = rand();
$allowed = array('gif','png','jpg','jpeg');
$filename = $_FILES['bukti']['name'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);

if(!in_array($ext, $allowed)) {
    header("location:customer_pesanan.php?alert=gagal");
} else {
    move_uploaded_file($_FILES['bukti']['tmp_name'], 'gambar/bukti_pembayaran/'.$rand.'_'.$filename);
    $bukti_bayar = $rand.'_'.$filename;

    // Update status ke "1" (Menunggu Verifikasi) dan masukkan nama file bukti
    mysqli_query($koneksi, "UPDATE invoice SET invoice_bukti='$bukti_bayar', invoice_status='1' WHERE invoice_id='$id_invoice'");

    header("location:customer_pesanan.php?alert=sukses");
}
?>
