<aside class="lg:col-span-3 space-y-2">
    <div class="bg-white border border-gray-100 p-8 text-center mb-6">
        <div class="w-20 h-20 bg-gold/10 rounded-full flex items-center justify-center mx-auto mb-4 border border-gold/20">
            <i class="fa fa-user text-2xl text-gold"></i>
        </div>
        <h4 class="font-serif text-lg italic text-earth"><?php echo $_SESSION['customer_nama']; ?></h4>
        <p class="text-[9px] tracking-[2px] uppercase opacity-40 font-bold">Member Area</p>
    </div>

    <nav class="space-y-1">
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        function isActive($page, $current_page) {
            return ($page == $current_page) ? 'bg-earth text-white shadow-lg' : 'text-earth/60 hover:bg-white hover:text-gold';
        }
        ?>
        <a href="customer.php" class="block px-6 py-4 text-[10px] tracking-[3px] uppercase font-bold transition-all <?php echo isActive('customer.php', $current_page); ?>">Dashboard</a>
        <a href="customer_pesanan.php" class="block px-6 py-4 text-[10px] tracking-[3px] uppercase font-bold transition-all <?php echo isActive('customer_pesanan.php', $current_page); ?>">Pesanan Saya</a>
        <a href="customer_password.php" class="block px-6 py-4 text-[10px] tracking-[3px] uppercase font-bold transition-all <?php echo isActive('customer_password.php', $current_page); ?>">Ganti Password</a>
        <a href="customer_logout.php" class="block px-6 py-4 text-[10px] tracking-[3px] uppercase font-bold text-red-400 hover:bg-red-50 transition-all">Keluar</a>
    </nav>
</aside>
