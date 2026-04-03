<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="max-w-4xl mx-auto">
        <div class="mb-12">
            <a href="produk.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
                <i class="fa fa-arrow-left mr-2"></i> Kembali ke Katalog
            </a>
            <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Edit Koleksi</h1>
            <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Perbarui detail keajaiban perhiasan Anda</p>
        </div>

        <?php
        $id = $_GET['id'];
        $data = mysqli_query($koneksi,"SELECT * FROM produk WHERE produk_id='$id'");
        while($d = mysqli_fetch_array($data)){
        ?>
        <form action="produk_update.php" method="post" enctype="multipart/form-data" class="bg-white border border-gray-100 shadow-sm p-10 md:p-16 space-y-12">
            <input type="hidden" name="id" value="<?php echo $d['produk_id']; ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Produk</label>
                    <input type="text" name="nama" value="<?php echo $d['produk_nama']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>

                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Kategori</label>
                    <select name="kategori" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all appearance-none">
                        <?php
                        $kat = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY kategori_nama ASC");
                        while($k = mysqli_fetch_array($kat)){
                            ?>
                            <option <?php if($d['produk_kategori'] == $k['kategori_id']){echo "selected='selected'";} ?> value="<?php echo $k['kategori_id']; ?>"><?php echo $k['kategori_nama']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Harga (Rp)</label>
                    <input type="number" name="harga" value="<?php echo $d['produk_harga']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Berat (Gram)</label>
                    <input type="number" name="berat" value="<?php echo $d['produk_berat']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>
                <div class="space-y-2 group">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Jumlah Stok</label>
                    <input type="number" name="jumlah" value="<?php echo $d['produk_jumlah']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
                </div>
            </div>

            <div class="space-y-4">
                <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Cerita & Deskripsi Produk</label>
                <textarea name="keterangan" class="editor w-full border border-gray-100 p-4 min-h-[200px] focus:outline-none focus:border-gold"><?php echo $d['produk_keterangan']; ?></textarea>
            </div>

            <div class="pt-10 border-t border-gray-50 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="space-y-4">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 text-gold">Foto Saat Ini</label>
                    <div class="w-48 h-48 bg-beige/10 border border-gray-100 p-2">
                        <?php if($d['produk_foto1'] == ""){ ?>
                            <img src="../gambar/sistem/produk.png" class="w-full h-full object-cover grayscale opacity-30">
                        <?php }else{ ?>
                            <img src="../gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-full object-cover">
                        <?php } ?>
                    </div>
                </div>
                <div class="space-y-4">
                    <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto1" class="text-xs file:mr-4 file:py-2 file:px-4 file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-beige/30 file:text-earth hover:file:bg-gold hover:file:text-white transition-all">
                    <p class="text-[9px] opacity-40 italic leading-relaxed">Kosongkan jika tidak ingin mengubah foto. Pastikan format gambar JPG atau PNG.</p>
                </div>
            </div>

            <div class="pt-10">
                <button type="submit" class="w-full bg-earth text-white py-5 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95">
                    Update Koleksi
                </button>
            </div>
        </form>
        <?php } ?>
    </div>
</div>

<script src="../assets/bower_components/ckeditor/ckeditor.js"></script>
<?php include 'footer.php'; ?>
