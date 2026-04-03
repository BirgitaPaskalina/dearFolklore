<?php
include '../koneksi.php';

$id     = $_POST['id'];
$status = $_POST['status'];
$resi   = mysqli_real_escape_string($koneksi, $_POST['resi']);

// Update status dan resi pada tabel invoice
// Status: 0=Menunggu, 1=Verifikasi, 2=Ditolak, 3=Diproses, 4=Dikirim, 5=Selesai
mysqli_query($koneksi, "UPDATE invoice SET invoice_status='$status', invoice_resi='$resi' WHERE invoice_id='$id'");

header("location:transaksi.php?alert=sukses_status");
?>
