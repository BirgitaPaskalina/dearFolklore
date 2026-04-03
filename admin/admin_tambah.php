<?php include 'header.php'; ?>

<div class="max-w-4xl mx-auto py-10">
    <div class="mb-12">
        <a href="admin.php" class="text-[11px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
            <i class="fa fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Tambah Staf</h1>
        <p class="text-btq tracking-[3px] uppercase opacity-40 italic mt-2">Daftarkan pengelola sistem yang baru</p>
    </div>

    <form action="admin_act.php" method="post" enctype="multipart/form-data" class="bg-white border border-gray-100 shadow-sm p-10 md:p-16 space-y-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all" placeholder="Masukkan nama staf..">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Username Akses</label>
                <input type="text" name="username" required class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all" placeholder="ID unik untuk login..">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Password</label>
                <input type="password" name="password" required class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all" placeholder="••••••••">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Level Jabatan</label>
                <select name="level" class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all appearance-none">
                    <option value="staff">Staff (Akses Terbatas)</option>
                    <option value="super_admin">Seller (Akses Penuh)</option>
                </select>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-50">
            <label class="block text-[11px] tracking-[3px] uppercase font-bold text-gold mb-6 italic underline">Hak Akses Modul (Khusus Level Staff)</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <?php
                $modul = ['kategori', 'produk', 'transaksi', 'customer', 'laporan'];
                foreach($modul as $m):
                ?>
                <label class="flex items-center space-x-3 cursor-pointer group">
                    <input type="checkbox" name="izin[]" value="<?php echo $m; ?>" class="w-5 h-5 accent-gold">
                    <span class="text-btq uppercase tracking-wider opacity-60 group-hover:opacity-100 font-bold"><?php echo $m; ?></span>
                </label>
                <?php endforeach; ?>
            </div>
            <p class="text-[10px] opacity-40 mt-6 italic">* Super Admin otomatis memiliki akses ke seluruh modul.</p>
        </div>

        <div class="pt-6 border-t border-gray-50">
            <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 mb-6 text-gold">Foto Profil Pengelola</label>
            <div class="flex items-center justify-center w-full">
                <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-beige hover:border-gold transition-colors cursor-pointer bg-beige/5">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <i class="fa fa-user-circle-o text-2xl opacity-20 mb-2"></i>
                        <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold">Unggah foto profil (JPG/PNG)</p>
                    </div>
                    <input type="file" name="foto" class="hidden" />
                </label>
            </div>
        </div>

        <div class="pt-10">
            <button type="submit" class="w-full bg-earth text-white py-5 text-[12px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95">
                Daftarkan Pengelola
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
