<?php include 'header.php'; ?>

<div class="max-w-2xl">
    <div class="mb-10">
        <a href="kategori.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>
        <h1 class="font-serif text-3xl tracking-widest uppercase font-bold text-earth">Kategori Baru</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Tambahkan grup koleksi perhiasan baru</p>
    </div>

    <form action="kategori_act.php" method="post" class="bg-white border border-gray-100 shadow-sm p-10 space-y-8">
        <div class="space-y-2 group">
            <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Kategori</label>
            <input type="text" name="kategori" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="Contoh: Beaded Necklace">
        </div>

        <div class="pt-6 text-right">
            <button type="submit" class="bg-earth text-white px-10 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-md active:scale-95">
                Simpan Kategori
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
