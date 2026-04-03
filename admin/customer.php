<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="mb-12">
        <div class="flex items-center space-x-3 mb-2">
            <a href="index.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all">Dashboard</a>
            <span class="text-[10px] opacity-20">/</span>
            <span class="text-[10px] tracking-[2px] uppercase font-bold text-gold">Pelanggan</span>
        </div>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Daftar Pelanggan</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Manajemen data anggota Dear Folklore</p>
    </div>

    <div class="bg-white border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-beige/20 border-b border-gray-100 text-[9px] tracking-[3px] uppercase font-bold opacity-50">
                    <th class="px-8 py-6">Nama Pelanggan</th>
                    <th class="px-8 py-6">Kontak & Email</th>
                    <th class="px-8 py-6">Alamat Utama</th>
                    <th class="px-8 py-6 text-right">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                <?php
                $data = mysqli_query($koneksi,"SELECT * FROM customer ORDER BY customer_nama ASC");
                while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-5">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 bg-beige/30 rounded-full flex items-center justify-center text-earth/40 font-bold text-xs uppercase">
                                    <?php echo substr($d['customer_nama'], 0, 2); ?>
                                </div>
                                <span class="font-bold text-earth italic"><?php echo $d['customer_nama']; ?></span>
                            </div>
                        </td>
                        <td class="px-8 py-5">
                            <p class="font-medium text-earth"><?php echo $d['customer_email']; ?></p>
                            <p class="text-[10px] opacity-40 tracking-widest"><?php echo $d['customer_hp']; ?></p>
                        </td>
                        <td class="px-8 py-5 max-w-xs">
                            <p class="text-xs opacity-60 truncate italic"><?php echo $d['customer_alamat']; ?></p>
                        </td>
                        <td class="px-8 py-5 text-right space-x-2">
                            <a href="customer_edit.php?id=<?php echo $d['customer_id']; ?>" class="inline-flex items-center justify-center w-9 h-9 border border-gray-100 text-earth hover:border-gold hover:text-gold transition-all" title="Detail">
                                <i class="fa fa-user"></i>
                            </a>
                            <a onclick="return confirm('Hapus data pelanggan ini secara permanen?')" href="customer_hapus.php?id=<?php echo $d['customer_id']; ?>" class="inline-flex items-center justify-center w-9 h-9 border border-gray-100 text-red-200 hover:border-red-400 hover:text-red-500 transition-all" title="Hapus">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
