<?php include 'header.php'; ?>

<div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Manajemen Pengelola</h1>
        <p class="text-[11px] tracking-[3px] uppercase opacity-40 italic mt-2">Daftar staf dan hak akses sistem</p>
    </div>

    <a href="admin_tambah.php" class="inline-flex items-center justify-center bg-gold text-white px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-earth transition-all shadow-lg active:scale-95">
        <i class="fa fa-user-plus mr-2"></i> Daftarkan Staf
    </a>
</div>

<div class="bg-white border border-gray-100 shadow-sm overflow-hidden overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
        <thead>
            <tr class="bg-beige/20 border-b border-gray-100 text-[10px] tracking-[3px] uppercase font-bold opacity-50">
                <th class="px-8 py-6 w-20 text-center">No</th>
                <th class="px-8 py-6">Profil Staf</th>
                <th class="px-8 py-6">Hak Akses Modul</th>
                <th class="px-8 py-6 text-right">Manajemen</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 text-sm italic">
            <?php
            $no = 1;
            $data = mysqli_query($koneksi,"SELECT * FROM admin ORDER BY admin_id ASC");
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="px-8 py-5 text-center opacity-40 font-bold"><?php echo $no++; ?></td>
                    <td class="px-8 py-5 flex items-center gap-6">
                        <img src="../gambar/user/<?php echo ($d['admin_foto'] == "") ? "user.png" : $d['admin_foto']; ?>" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <span class="block font-bold text-earth text-base"><?php echo $d['admin_nama']; ?></span>
                            <span class="text-[10px] opacity-40 uppercase tracking-widest">@<?php echo $d['admin_username']; ?></span>
                            <?php if($d['admin_id'] == 1): ?>
                                <span class="ml-2 text-[9px] bg-gold text-white px-2 py-0.5 font-bold uppercase">System Owner</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex flex-wrap gap-2">
                            <?php
                            if($d['admin_level'] == 'super_admin' || $d['admin_id'] == 1){
                                echo "<span class='text-[9px] border border-gold text-gold px-2 py-1 uppercase font-bold'>Akses Penuh (Root)</span>";
                            } else {
                                $izins = explode(',', $d['admin_izin']);
                                foreach($izins as $i){
                                    if($i != "") echo "<span class='text-[9px] bg-gray-100 px-2 py-1 uppercase font-bold opacity-60'>$i</span>";
                                }
                            }
                            ?>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-right space-x-2">
                        <a href="admin_edit.php?id=<?php echo $d['admin_id']; ?>" class="inline-block p-2 text-earth hover:text-gold transition-colors"><i class="fa fa-pencil text-lg"></i></a>

                        <?php if($d['admin_id'] != 1): ?>
                            <a href="admin_hapus.php?id=<?php echo $d['admin_id']; ?>" class="inline-block p-2 text-red-300 hover:text-red-500 transition-colors"><i class="fa fa-trash text-lg"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
