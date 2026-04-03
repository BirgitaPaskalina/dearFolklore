<?php include 'header.php'; ?>

<div class="max-w-xl">
    <div class="mb-10">
        <h1 class="font-serif text-3xl tracking-widest uppercase font-bold text-earth">Pengaturan Toko</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Kelola biaya operasional Dear Folklore</p>
    </div>

    <?php
    if(isset($_GET['alert'])){
        if($_GET['alert'] == "sukses"){
            echo "<div class='mb-8 p-4 bg-green-50 border border-green-100 text-green-700 text-[11px] tracking-wider text-center uppercase font-bold'>Biaya Ongkir Berhasil Diperbarui</div>";
        }
    }

    $data = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE pengaturan_id='1'");
    $p = mysqli_fetch_assoc($data);
    ?>

    <form action="pengaturan_update.php" method="post" class="bg-white border border-gray-100 shadow-sm p-10 space-y-8">
        <div class="space-y-4 group">
            <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Biaya Ongkir Flat (Rp)</label>
            <div class="relative">
                <span class="absolute left-0 top-3 text-sm opacity-30 italic">Rp</span>
                <input type="number" name="ongkir" value="<?php echo $p['pengaturan_ongkir']; ?>" required
                       class="w-full bg-transparent border-b border-earth/10 py-3 pl-8 text-sm focus:outline-none focus:border-gold transition-all font-bold text-earth">
            </div>
            <p class="text-[9px] opacity-40 italic leading-relaxed">
                * Biaya ini akan diterapkan secara otomatis ke seluruh pesanan tanpa memandang lokasi tujuan (Flat Rate).
            </p>
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full bg-earth text-white py-4 text-[10px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-lg active:scale-95">
                Update Pengaturan
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
