<?php include 'header.php'; ?>

<section class="relative h-[80vh] flex items-center overflow-hidden bg-beige/10">
    <div class="container mx-auto px-4 md:px-10 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center relative z-10">
        <div class="space-y-8" data-aos="fade-right">
            <div class="flex items-center space-x-4">
                <div class="h-px w-12 bg-gold"></div>
                <p class="text-tiny tracking-[4px] uppercase font-bold text-gold">The New Era of Jewelry</p>
            </div>
            <h1 class="font-serif text-5xl md:text-8xl text-earth leading-[1.1] italic font-bold">Elegansi Tanpa <br> Batas Waktu.</h1>
            <p class="text-btq text-earth/60 max-w-md leading-relaxed italic">"Setiap detail diciptakan untuk menceritakan kisah Anda. Temukan kilau sejati dalam koleksi artisan kami."</p>
            <div class="pt-6">
                <a href="produk.php" class="inline-block bg-earth text-white px-12 py-5 text-tiny tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-2xl active:scale-95">Lihat Koleksi</a>
            </div>
        </div>
        <div class="hidden lg:block relative">
            <div class="absolute -inset-10 border border-gold/20 translate-x-10 translate-y-10"></div>
            <img src="gambar/sistem/about-jewelry.jpg" class="relative z-10 w-full h-[600px] object-cover shadow-2xl">
        </div>
    </div>
</section>


<section class="py-24 bg-white">
    <div class="container mx-auto px-4 md:px-10">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <div class="space-y-4">
                <p class="text-tiny tracking-[3px] uppercase font-bold text-gold italic">Curated for you</p>
                <h2 class="font-serif text-4xl md:text-5xl text-earth font-bold uppercase tracking-widest italic">Koleksi Terbaru</h2>
            </div>
            <a href="produk.php" class="text-tiny tracking-[2px] uppercase font-bold text-earth border-b-2 border-gold/30 pb-1 hover:border-gold transition-all">Lihat Semua</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php
            // Ambil 4 produk terbaru
            $data = mysqli_query($koneksi,"SELECT * FROM produk,kategori WHERE kategori_id=produk_kategori ORDER BY produk_id DESC LIMIT 4");
            while($d = mysqli_fetch_array($data)){
            ?>
            <div class="group relative" data-aos="fade-up">
                <div class="relative aspect-[4/5] bg-softwhite overflow-hidden mb-6 shadow-sm border border-gray-100">
                    <?php if($d['produk_foto1'] == ""){ ?>
                        <img src="gambar/sistem/produk.png" class="w-full h-full object-cover opacity-20 grayscale">
                    <?php } else { ?>
                        <img src="gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <?php } ?>

                    <div class="absolute inset-0 bg-earth/40 opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center gap-4">
                        <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>" class="w-12 h-12 bg-white flex items-center justify-center text-earth hover:bg-gold hover:text-white transition-all shadow-lg">
                            <i class="fa fa-eye text-lg"></i>
                        </a>
                        <a href="keranjang_masukkan.php?id=<?php echo $d['produk_id']; ?>&redirect=index" class="w-12 h-12 bg-earth text-white flex items-center justify-center hover:bg-gold transition-all shadow-lg">
                            <i class="fa fa-shopping-cart text-lg"></i>
                        </a>
                    </div>
                </div>

                <div class="text-center px-4">
                    <p class="text-[10px] tracking-[3px] uppercase text-gold font-bold mb-2 opacity-60"><?php echo $d['kategori_nama']; ?></p>
                    <h4 class="font-serif text-xl text-earth mb-3 font-bold italic transition-colors group-hover:text-gold">
                        <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>"><?php echo $d['produk_nama']; ?></a>
                    </h4>
                    <p class="text-earth font-bold text-lg tracking-widest">Rp <?php echo number_format($d['produk_harga']); ?></p>
              </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>



<?php include 'footer.php'; ?>
