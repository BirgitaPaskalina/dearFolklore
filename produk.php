<?php include 'header.php'; ?>

<div class="bg-beige/30 py-16 md:py-24 text-center">
    <?php
    // Logika Menentukan Judul Halaman
    if(isset($_GET['kategori'])){
        $id_kat = mysqli_real_escape_string($koneksi, $_GET['kategori']);
        $kat_detail = mysqli_query($koneksi, "SELECT * FROM kategori WHERE kategori_id='$id_kat'");
        $kd = mysqli_fetch_assoc($kat_detail);
        $judul = $kd['kategori_nama'];
    } else {
        $judul = "Semua Koleksi";
    }
    ?>
    <h1 class="font-serif text-4xl md:text-6xl tracking-widest uppercase font-bold text-earth mb-4 italic"><?php echo $judul; ?></h1>
    <div class="w-24 h-px bg-gold mx-auto mb-6"></div>
    <p class="text-[10px] md:text-xs tracking-[4px] uppercase opacity-60">Keajaiban yang dikurasi khusus untuk keindahan Anda</p>
</div>

<div class="container mx-auto px-4 py-16">
    <div class="flex flex-col lg:flex-row gap-16">

        <aside class="lg:w-1/4 space-y-12">
            <div>
                <h4 class="text-[10px] tracking-[4px] uppercase font-bold text-earth mb-8 border-b border-gray-100 pb-4">Kategori</h4>
                <ul class="space-y-4">
                    <li>
                        <a href="produk.php" class="text-xs tracking-widest uppercase <?php echo !isset($_GET['kategori']) ? 'text-gold font-bold' : 'opacity-50 hover:opacity-100'; ?> transition-all">
                            Lihat Semua
                        </a>
                    </li>
                    <?php
                    $list_kat = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY kategori_nama ASC");
                    while($lk = mysqli_fetch_array($list_kat)){
                        $active = (isset($_GET['kategori']) && $_GET['kategori'] == $lk['kategori_id']) ? 'text-gold font-bold' : 'opacity-50 hover:opacity-100';
                    ?>
                    <li>
                        <a href="produk.php?kategori=<?php echo $lk['kategori_id']; ?>" class="text-xs tracking-widest uppercase <?php echo $active; ?> transition-all">
                            <?php echo $lk['kategori_nama']; ?>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </div>

            <div class="p-8 bg-earth text-white text-center">
                <i class="fa fa-envelope-o text-2xl text-gold mb-4 block"></i>
                <h5 class="font-serif text-lg italic mb-4">Custom Request?</h5>
                <p class="text-[10px] leading-relaxed opacity-60 mb-6 uppercase tracking-wider">Ingin perhiasan dengan desain khusus? Hubungi tim artisan kami.</p>
                <a href="https://wa.me/628123456789" class="inline-block border border-gold/50 px-6 py-3 text-[9px] tracking-[2px] uppercase font-bold hover:bg-gold hover:text-earth transition-all">WhatsApp Kami</a>
            </div>
        </aside>

        <main class="lg:w-3/4">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-12">
                <?php
                // LOGIKA QUERY FILTER
                if(isset($_GET['kategori'])){
                    $id_k = mysqli_real_escape_string($koneksi, $_GET['kategori']);
                    $query = "SELECT * FROM produk, kategori WHERE kategori_id=produk_kategori AND kategori_id='$id_k' ORDER BY produk_id DESC";
                } else {
                    $query = "SELECT * FROM produk, kategori WHERE kategori_id=produk_kategori ORDER BY produk_id DESC";
                }

                $tampil = mysqli_query($koneksi, $query);

                if(mysqli_num_rows($tampil) == 0){
                    echo "<div class='col-span-full py-20 text-center italic opacity-40'>Belum ada koleksi untuk kategori ini.</div>";
                }

                while($d = mysqli_fetch_array($tampil)){
                ?>
                <div class="group">
                    <div class="relative aspect-[4/5] bg-white border border-gray-100 mb-6 overflow-hidden">
                        <?php if($d['produk_foto1'] == ""){ ?>
                            <img src="gambar/sistem/produk.png" class="w-full h-full object-cover opacity-30 grayscale">
                        <?php } else { ?>
                            <img src="gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <?php } ?>

                        <div class="absolute inset-0 bg-earth/20 opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center gap-4">
                            <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>" class="w-10 h-10 bg-white flex items-center justify-center text-earth hover:bg-gold hover:text-white transition-all">
                                <i class="fa fa-eye"></i>
                            </a>
                            <a href="keranjang_masukkan.php?id=<?php echo $d['produk_id']; ?>&redirect=katalog" class="w-10 h-10 bg-earth text-white flex items-center justify-center hover:bg-gold transition-all">
                                <i class="fa fa-shopping-cart"></i>
                            </a>
                        </div>
                    </div>

                    <div class="text-center px-4">
                        <p class="text-[8px] tracking-[3px] uppercase opacity-40 font-bold mb-2"><?php echo $d['kategori_nama']; ?></p>
                        <h4 class="font-serif text-lg text-earth mb-3 italic">
                            <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>" class="hover:text-gold transition-colors italic">
                                <?php echo $d['produk_nama']; ?>
                            </a>
                        </h4>
                        <p class="text-gold font-bold text-sm tracking-widest">Rp <?php echo number_format($d['produk_harga']); ?></p>
                    </div>
                </div>
                <?php } ?>
            </div>
        </main>

    </div>
</div>

<?php include 'footer.php'; ?>
