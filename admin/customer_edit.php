<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="max-w-3xl mx-auto">
        <div class="mb-12">
            <a href="customer.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
                <i class="fa fa-arrow-left mr-2"></i> Kembali ke Daftar
            </a>
            <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Profil Pelanggan</h1>
            <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Kelola informasi anggota eksklusif Dear Folklore</p>
        </div>

        <?php
        $id = $_GET['id'];
        $data = mysqli_query($koneksi,"SELECT * FROM customer WHERE customer_id='$id'");
        while($d = mysqli_fetch_array($data)){
        ?>
        <form action="customer_update.php" method="post" class="bg-white border border-gray-100 shadow-sm p-10 md:p-16 space-y-10">
            <input type="hidden" name="id" value="<?php echo $d['customer_id']; ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?php echo $d['customer_nama']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>

                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Email Address</label>
                    <input type="email" name="email" value="<?php echo $d['customer_email']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nomor HP / WhatsApp</label>
                    <input type="text" name="hp" value="<?php echo $d['customer_hp']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>

                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Password Baru (Opsional)</label>
                    <input type="password" name="password" class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="Kosongkan jika tidak diganti">
                </div>
            </div>

            <div class="space-y-2 group">
                <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Alamat Pengiriman</label>
                <textarea name="alamat" required class="w-full bg-transparent border border-earth/10 p-4 text-sm focus:outline-none focus:border-gold transition-all h-32 leading-relaxed"><?php echo $d['customer_alamat']; ?></textarea>
            </div>

            <div class="pt-10 flex flex-col md:flex-row gap-4">
                <button type="submit" class="flex-grow bg-earth text-white py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-lg active:scale-95">
                    Update Informasi
                </button>
                <a href="customer_hapus_konfir.php?id=<?php echo $d['customer_id']; ?>" class="bg-red-50 text-red-400 px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-red-500 hover:text-white transition-all text-center">
                    Hapus Anggota
                </a>
            </div>
        </form>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>
