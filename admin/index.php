<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="mb-12">
        <h1 class="font-serif text-3xl md:text-5xl tracking-widest uppercase font-bold text-earth mb-2">Dashboard</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic">Selamat datang kembali di pusat kendali Dear Folklore</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
        <div class="bg-white p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
            <div class="flex justify-between items-start mb-4">
                <i class="fa fa-th text-sage text-2xl"></i>
                <span class="text-xs tracking-widest uppercase font-bold opacity-30">Products</span>
            </div>
            <div class="text-3xl font-bold text-earth mb-2">
                <?php echo mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM produk")); ?>
            </div>
            <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold">Total Koleksi</p>
        </div>

        <div class="bg-white p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <i class="fa fa-users text-gold text-2xl"></i>
                <span class="text-xs tracking-widest uppercase font-bold opacity-30">Customers</span>
            </div>
            <div class="text-3xl font-bold text-earth mb-2">
                <?php echo mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM customer")); ?>
            </div>
            <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold">Anggota Aktif</p>
        </div>

        <div class="bg-white p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <i class="fa fa-file-text-o text-earth text-2xl"></i>
                <span class="text-xs tracking-widest uppercase font-bold opacity-30">Invoices</span>
            </div>
            <div class="text-3xl font-bold text-earth mb-2">
                <?php echo mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM transaksi")); ?>
            </div>
            <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold">Total Pesanan</p>
        </div>

        <div class="bg-white p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-4">
                <i class="fa fa-user-secret text-sage text-2xl"></i>
                <span class="text-xs tracking-widest uppercase font-bold opacity-30">Admin</span>
            </div>
            <div class="text-3xl font-bold text-earth mb-2">
                <?php echo mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM admin")); ?>
            </div>
            <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold">Staff Pengelola</p>
        </div>
    </div>

    <div class="max-w-xl">
        <h3 class="font-serif text-2xl tracking-wide border-b border-earth/10 pb-4 mb-8">Detail Pengguna Saat Ini</h3>
        <div class="bg-white border border-gray-100 p-10 space-y-6">
            <div class="flex border-b border-gray-50 pb-4">
                <span class="w-40 text-[10px] tracking-widest uppercase font-bold opacity-40">Nama</span>
                <span class="text-sm font-semibold"><?php echo isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : '-'; ?></span>
            </div>
            <div class="flex border-b border-gray-50 pb-4">
                <span class="w-40 text-[10px] tracking-widest uppercase font-bold opacity-40">Username</span>
                <span class="text-sm font-semibold"><?php echo isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : '-'; ?></span>
            </div>
            <div class="flex">
                <span class="w-40 text-[10px] tracking-widest uppercase font-bold opacity-40">Level Akses</span>
                <span class="px-3 py-1 bg-gold/10 text-gold text-[9px] tracking-widest uppercase font-bold rounded-full">
                    <?php
                    $lvl = isset($_SESSION['admin_level']) ? $_SESSION['admin_level'] : 'staff';
                    echo ($lvl == 'super_admin') ? 'Seller (Owner)' : 'Staff';
                    ?>
                </span>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
