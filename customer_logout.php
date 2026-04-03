<?php
session_start();
// Hapus semua session terkait pelanggan
unset($_SESSION['customer_id']);
unset($_SESSION['customer_nama']);
unset($_SESSION['customer_status']);

header("location:index.php?alert=logout");
?>
