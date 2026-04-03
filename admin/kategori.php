<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <a href="index.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all">Dashboard</a>
                <span class="text-[10px] opacity-20">/</span>
                <span class="text-[10px] tracking-[2px] uppercase font-bold text-gold">Kategori</span>
            </div>
            <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Kategori Produk</h1>
            <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Kelola pengelompokan koleksi jewelry</p>
        </div>

        <a href="kategori_tambah.php" class="inline-flex items-center justify-center bg-earth text-white px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-lg active:scale-95">
            <i class="fa fa-plus mr-2"></i> Tambah Kategori
        </a>
    </div>

    <?php
    if(isset($_GET['alert'])){
        if($_GET['alert']=="berhasil"){
            echo "<div class='mb-8 p-4 bg-green-50 border border-green-100 text-green-700 text-[11px] tracking-wider text-center'>Kategori berhasil diperbarui.</div>";
        }
    }
    ?>

    <div class="bg-white border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-beige/20 border-b border-gray-100 text-[10px] tracking-[3px] uppercase font-bold opacity-50">
                    <th class="px-8 py-6 w-20 text-center">No</th>
                    <th class="px-8 py-6">Nama Kategori</th>
                    <th class="px-8 py-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY kategori_nama ASC");
                while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-5 text-center opacity-40 font-medium"><?php echo $no++; ?></td>
                        <td class="px-8 py-5">
                            <span class="font-semibold text-earth group-hover:text-gold transition-colors italic"><?php echo $d['kategori_nama']; ?></span>
                        </td>
                        <td class="px-8 py-5 text-right space-x-4">
                            <a href="kategori_edit.php?id=<?php echo $d['kategori_id']; ?>" class="inline-block p-2 text-earth hover:text-gold transition-colors" title="Edit">
                                <i class="fa fa-pencil"></i>
                            </a>
                            <?php if($d['kategori_id'] != 1): // Safety check ?>
                            <a onclick="return confirm('Yakin ingin menghapus kategori ini?')" href="kategori_hapus.php?id=<?php echo $d['kategori_id']; ?>" class="inline-block p-2 text-red-300 hover:text-red-500 transition-colors" title="Hapus">
                                <i class="fa fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
