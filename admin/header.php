<?php
session_start();
include '../koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("location:../login.php?alert=belum_login");
    exit();
}

$level_user = isset($_SESSION['admin_level']) ? strtolower($_SESSION['admin_level']) : 'staff';
$admin_id   = $_SESSION['id'];
$izin_user  = isset($_SESSION['admin_izin']) ? explode(',', $_SESSION['admin_izin']) : [];
$admin_nama = $_SESSION['admin_nama'];
$admin_foto = $_SESSION['admin_foto'];

// Point 2 Penjual: Akun Owner (Super Admin / ID 1) akses mutlak
$is_owner = ($level_user == 'super_admin' || $level_user == 'seller' || $admin_id == 1);

// Point 4 Penjual: PROTEKSI AKSES URL (Anti-bypass)
$current_page = basename($_SERVER['PHP_SELF'], ".php");
$restricted_pages = ['kategori', 'produk', 'transaksi', 'customer', 'laporan', 'admin', 'pengaturan'];

if(!$is_owner && in_array($current_page, $restricted_pages)){
    // Jika halaman butuh izin spesifik dan user adalah staff
    if(!in_array($current_page, $izin_user)){
        header("location:index.php?alert=akses_ditolak");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Management Panel - Dear Folklore</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { gold: '#b8944d', sage: '#7d8f78', earth: '#332d1d', beige: '#d1cfbb' },
                    fontFamily: { serif: ['"Playfair Display"', 'serif'], sans: ['Montserrat', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/bower_components/font-awesome/css/font-awesome.min.css">
    <style>
        body { font-size: 14px; }
        .mandatory { color: #ef4444; margin-left: 2px; } /* Point 5 Penjual: Tanda * */
        .preview-img { width: 100px; height: 100px; object-fit: cover; border: 1px solid #ddd; padding: 2px; }
    </style>
</head>
<body class="bg-gray-100 text-earth font-sans antialiased flex min-h-screen">

    <aside id="admin-sidebar" class="fixed md:sticky top-0 left-0 w-64 bg-earth text-white h-screen z-[1001] flex flex-col">
        <div class="p-8 border-b border-white/10">
            <h1 class="font-serif text-xl tracking-widest uppercase font-bold text-gold italic">Folklore</h1>
            <p class="text-[10px] tracking-[2px] uppercase opacity-40 mt-1">Management System</p>
        </div>

        <nav class="flex-grow py-6 overflow-y-auto">
            <ul class="space-y-1">
                <li><a href="index.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-dashboard w-6 opacity-40"></i> Dashboard</a></li>

                <?php if($is_owner || in_array('kategori', $izin_user)): ?>
                <li><a href="kategori.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-th w-6 opacity-40"></i> Kategori</a></li>
                <?php endif; ?>

                <?php if($is_owner || in_array('produk', $izin_user)): ?>
                <li><a href="produk.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-shopping-bag w-6 opacity-40"></i> Produk</a></li>
                <?php endif; ?>

                <?php if($is_owner || in_array('transaksi', $izin_user)): ?>
                <li><a href="transaksi.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-list-alt w-6 opacity-40"></i> Transaksi</a></li>
                <?php endif; ?>

                <?php if($is_owner || in_array('customer', $izin_user)): ?>
                <li><a href="customer.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-users w-6 opacity-40"></i> Pelanggan</a></li>
                <?php endif; ?>

                <?php if($is_owner || in_array('laporan', $izin_user)): ?>
                <li><a href="laporan.php" class="flex items-center px-8 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-file-text-o w-6 opacity-40"></i> Laporan</a></li>
                <?php endif; ?>

                <li class="pt-6 mt-6 border-t border-white/5">
                    <p class="px-8 mb-2 text-[9px] tracking-[3px] uppercase opacity-30 font-bold italic">Private Area</p>
                    <a href="gantipassword.php" class="flex items-center px-8 py-3 text-[11px] tracking-[3px] uppercase font-bold hover:bg-white/5"><i class="fa fa-lock w-6 opacity-40"></i> Ganti Password</a>

                    <?php if($is_owner): ?>
                    <a href="admin.php" class="flex items-center px-8 py-3 text-[11px] tracking-[3px] uppercase font-bold text-gold hover:bg-white/5 transition-all"><i class="fa fa-user-circle w-6"></i> Manajemen Staf</a>
                    <a href="pengaturan.php" class="flex items-center px-8 py-3 text-[11px] tracking-[3px] uppercase font-bold text-sage hover:bg-white/5 transition-all"><i class="fa fa-wrench w-6 opacity-40"></i> Toko & Ongkir</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>

        <div class="p-8 border-t border-white/10">
            <a href="logout.php" class="block text-[11px] tracking-[3px] uppercase font-bold text-red-300 hover:text-red-400 transition-colors"><i class="fa fa-power-off mr-2"></i> Logout System</a>
        </div>
    </aside>

    <main class="flex-grow flex flex-col min-w-0">
        <header class="bg-white h-24 border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-[1000]">
            <h2 class="text-[11px] tracking-[4px] uppercase font-bold text-earth/30 italic">Folklore Boutique Management</h2>
            <div class="flex items-center space-x-6">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold uppercase tracking-wider"><?php echo $admin_nama; ?></p>
                    <p class="text-[10px] uppercase opacity-40 font-bold text-gold"><?php echo ($is_owner) ? 'Owner / Super Admin' : 'Staff Member'; ?></p>
                </div>
                <img src="../gambar/user/<?php echo ($admin_foto == "") ? "user.png" : $admin_foto; ?>" class="w-12 h-12 rounded-full border border-gray-100 object-cover bg-beige shadow-sm">
            </div>
        </header>
        <div class="p-10 md:p-14">
            <?php if(isset($_GET['alert']) && $_GET['alert'] == 'akses_ditolak'): ?>
                <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 text-xs font-bold uppercase tracking-widest">
                    Peringatan: Anda tidak memiliki hak akses untuk membuka halaman tersebut.
                </div>
            <?php endif; ?>
