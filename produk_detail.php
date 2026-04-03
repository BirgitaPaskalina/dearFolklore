<?php include 'header.php'; ?>

<div class="bg-beige/20 py-6 border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="flex items-center space-x-3 text-[10px] tracking-[3px] uppercase font-bold">
            <a href="index.php" class="opacity-40 hover:opacity-100 transition-all">Beranda</a>
            <span class="opacity-20">/</span>
            <a href="produk.php" class="opacity-40 hover:opacity-100 transition-all">Koleksi</a>
            <span class="opacity-20">/</span>
            <span class="text-gold">Detail Produk</span>
        </div>
    </div>
</div>

<section class="py-16 md:py-24">
    <div class="container mx-auto px-4">
        <?php
        $id = mysqli_real_escape_string($koneksi, $_GET['id']);
        $data = mysqli_query($koneksi, "SELECT * FROM produk, kategori WHERE kategori_id=produk_kategori AND produk_id='$id'");

        if(mysqli_num_rows($data) == 0) {
            echo "<div class='text-center py-20 italic opacity-50'>Produk tidak ditemukan atau telah dihapus.</div>";
        } else {
            while($d = mysqli_fetch_array($data)) {
        ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">

            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white border border-gray-100 p-2 shadow-sm">
                    <?php if($d['produk_foto1'] == "") { ?>
                        <img src="gambar/sistem/produk.png" class="w-full h-auto grayscale opacity-30">
                    <?php } else { ?>
                        <img src="gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-auto object-cover" alt="<?php echo $d['produk_nama']; ?>">
                    <?php } ?>
                </div>
            </div>

            <div class="lg:col-span-5 sticky top-32">
                <div class="space-y-8">
                    <div class="space-y-2">
                        <span class="text-[10px] tracking-[4px] uppercase font-bold text-gold opacity-80"><?php echo $d['kategori_nama']; ?></span>
                        <h1 class="font-serif text-4xl md:text-5xl text-earth leading-tight italic"><?php echo $d['produk_nama']; ?></h1>
                    </div>

                    <div class="flex items-baseline space-x-6">
                        <span class="text-2xl font-bold text-earth">Rp <?php echo number_format($d['produk_harga']); ?></span>
                        <?php if($d['produk_jumlah'] > 0) { ?>
                            <span class="text-[9px] tracking-widest uppercase font-bold text-sage px-3 py-1 bg-sage/10 rounded-full border border-sage/20">Tersedia: <?php echo $d['produk_jumlah']; ?> pcs</span>
                        <?php } else { ?>
                            <span class="text-[9px] tracking-widest uppercase font-bold text-red-500 px-3 py-1 bg-red-50 rounded-full border border-red-100 italic">Koleksi Habis Terjual</span>
                        <?php } ?>
                    </div>

                    <div class="pt-8 border-t border-gray-100">
                        <h4 class="text-[10px] tracking-[3px] uppercase font-bold opacity-40 mb-6">Deskripsi & Cerita</h4>
                        <div class="prose prose-sm prose-earth text-earth/70 leading-relaxed italic">
                            <?php echo $d['produk_keterangan']; ?>
                        </div>
                    </div>

                    <div class="pt-10 flex flex-col sm:flex-row gap-4">
                        <?php if($d['produk_jumlah'] > 0) { ?>
                            <a href="keranjang_masukkan.php?id=<?php echo $d['produk_id']; ?>&redirect=detail"
                               class="flex-grow bg-earth text-white text-center py-5 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all duration-500 shadow-xl active:scale-95">
                                Tambahkan Ke Keranjang
                            </a>
                        <?php } ?>
                        <a href="https://wa.me/628123456789?text=Halo Dear Folklore, saya tertarik dengan produk <?php echo $d['produk_nama']; ?>"
                           target="_blank"
                           class="flex-none bg-sage/10 text-sage px-8 py-5 text-[11px] tracking-[4px] uppercase font-bold border border-sage/20 hover:bg-sage hover:text-white transition-all text-center">
                            <i class="fa fa-whatsapp mr-2"></i> Tanya Detail
                        </a>
                    </div>

                    <div class="pt-12 grid grid-cols-2 gap-6 border-t border-gray-50">
                        <div class="space-y-1">
                            <p class="text-[9px] tracking-widest uppercase font-bold opacity-30">Berat Produk</p>
                            <p class="text-xs font-semibold"><?php echo $d['produk_berat']; ?> Gram</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[9px] tracking-widest uppercase font-bold opacity-30">SKU Koleksi</p>
                            <p class="text-xs font-semibold">DF-00<?php echo $d['produk_id']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
            }
        }
        ?>
    </div>
</section>

<?php include 'footer.php'; ?>
