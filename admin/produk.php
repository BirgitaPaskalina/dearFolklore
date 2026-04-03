<?php include 'header.php'; ?>

<div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Katalog Perhiasan</h1>
        <p class="text-[11px] tracking-[3px] uppercase opacity-40 italic mt-2">Kelola inventaris dan stok Dear Folklore</p>
    </div>

    <a href="produk_tambah.php" class="inline-flex items-center justify-center bg-earth text-white px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-lg active:scale-95">
        <i class="fa fa-plus mr-2"></i> Produk Baru
    </a>
</div>

<div class="bg-white border border-gray-100 shadow-sm overflow-hidden overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[1000px]">
        <thead>
            <tr class="bg-beige/20 border-b border-gray-100 text-[10px] tracking-[3px] uppercase font-bold opacity-50">
                <th class="px-8 py-6 w-20 text-center">No</th>
                <th class="px-8 py-6 w-32">Preview</th>
                <th class="px-8 py-6">Nama & Kategori</th>
                <th class="px-8 py-6">Harga & Berat</th>
                <th class="px-8 py-6 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 text-sm italic">
            <?php
            $no = 1;
            $data = mysqli_query($koneksi,"SELECT * FROM produk, kategori WHERE kategori_id=produk_kategori ORDER BY produk_id DESC");
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="px-8 py-5 text-center opacity-40 font-bold"><?php echo $no++; ?></td>
                    <td class="px-8 py-5">
                        <div class="w-20 h-20 bg-gray-50 border border-gray-100 overflow-hidden shadow-inner">
                            <img src="../gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-full object-cover">
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <span class="block font-bold text-earth text-base mb-1"><?php echo $d['produk_nama']; ?></span>
                        <span class="text-[10px] uppercase tracking-widest bg-beige/30 px-2 py-1 text-gold font-bold"><?php echo $d['kategori_nama']; ?></span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="block font-bold text-earth">Rp <?php echo number_format($d['produk_harga']); ?></span>
                        <span class="text-[10px] opacity-40 uppercase tracking-widest"><?php echo $d['produk_berat']; ?> Gram</span>
                    </td>
                    <td class="px-8 py-5 text-right space-x-2">
                        <?php if($is_owner): ?>
                        <a href="produk_edit.php?id=<?php echo $d['produk_id']; ?>" class="inline-block p-2 text-earth hover:text-gold transition-colors"><i class="fa fa-pencil text-lg"></i></a>
                        <a href="produk_hapus.php?id=<?php echo $d['produk_id']; ?>" class="inline-block p-2 text-red-300 hover:text-red-500 transition-colors"><i class="fa fa-trash text-lg"></i></a>
                        <?php else: ?>
                        <span class="text-[9px] uppercase tracking-widest opacity-20 font-bold italic">Read Only</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
