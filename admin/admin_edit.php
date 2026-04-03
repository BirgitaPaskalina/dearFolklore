<?php include 'header.php'; ?>

<div class="max-w-4xl mx-auto py-10">
    <div class="mb-12">
        <a href="admin.php" class="text-[11px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
            <i class="fa fa-arrow-left mr-2"></i> Kembali ke Daftar Staf
        </a>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Edit Profil Pengelola</h1>
        <p class="text-btq tracking-[3px] uppercase opacity-40 italic mt-2">Perbarui informasi akun dan hak akses pengelola</p>
    </div>

    <?php
    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM admin WHERE admin_id='$id'");
    while($d = mysqli_fetch_array($data)){
    ?>
    <form action="admin_update.php" method="post" enctype="multipart/form-data" class="bg-white border border-gray-100 shadow-sm p-10 md:p-16 space-y-10">
        <input type="hidden" name="id" value="<?php echo $d['admin_id']; ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Lengkap</label>
                <input type="text" name="nama" value="<?php echo $d['admin_nama']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Username</label>
                <input type="text" name="username" value="<?php echo $d['admin_username']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Password Baru</label>
                <input type="password" name="password" class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all" placeholder="Kosongkan jika tidak diganti">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Level Jabatan</label>
                <select name="level" class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all appearance-none">
                    <option <?php if($d['admin_level'] == 'staff'){echo "selected='selected'";} ?> value="staff">Staff (Terbatas)</option>
                    <option <?php if($d['admin_level'] == 'super_admin'){echo "selected='selected'";} ?> value="super_admin">Seller (Owner)</option>
                </select>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-50">
            <label class="block text-[11px] tracking-[3px] uppercase font-bold text-gold mb-6 italic underline">Hak Akses Modul (Khusus Level Staff)</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <?php
                $modul = ['kategori', 'produk', 'transaksi', 'customer', 'laporan'];
                $izin_sekarang = explode(',', (string) ($d['admin_izin'] ?? ''));
                $izin_sekarang = array_filter($izin_sekarang, fn($value) => $value !== '');

                foreach($modul as $m):
                    $checked = in_array($m, $izin_sekarang) ? "checked" : "";
                ?>
                <label class="flex items-center space-x-3 cursor-pointer group">
                    <input type="checkbox" name="izin[]" value="<?php echo $m; ?>" <?php echo $checked; ?> class="w-5 h-5 accent-gold">
                    <span class="text-btq uppercase tracking-wider opacity-60 group-hover:opacity-100 font-bold"><?php echo $m; ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-50 flex flex-col md:flex-row items-center gap-10">
            <div class="w-32 h-32 rounded-full overflow-hidden border-2 border-beige shadow-inner">
                <img src="../gambar/user/<?php echo ($d['admin_foto'] == "") ? "user.png" : $d['admin_foto']; ?>" class="w-full h-full object-cover">
            </div>
            <div class="flex-grow space-y-2">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 text-gold">Ganti Foto Profil</label>
                <input type="file" name="foto" class="text-btq opacity-60">
                <p class="text-[10px] opacity-30 italic">* Format: JPG, PNG. Maksimal 2MB.</p>
            </div>
        </div>

        <div class="pt-10">
            <button type="submit" class="w-full bg-earth text-white py-4 text-[12px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95">
                Simpan Perubahan Akun
            </button>
        </div>
    </form>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
