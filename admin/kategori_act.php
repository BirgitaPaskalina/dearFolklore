<?php
include '../koneksi.php';

// Menangkap data yang dikirim dari form
// Pastikan nama di dalam $_POST[] sama dengan 'name' di input HTML
$kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

if($kategori == ""){
    header("location:kategori.php?alert=gagal");
} else {
    // Masukkan data ke tabel kategori
    mysqli_query($koneksi, "INSERT INTO kategori VALUES (NULL, '$kategori')");
    header("location:kategori.php?alert=berhasil");
}
?>
