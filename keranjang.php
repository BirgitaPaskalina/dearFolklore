<?php include 'header.php'; ?>

<div class="bg-beige/30 py-10 md:py-16 text-center">
    <h1 class="font-serif text-3xl md:text-5xl tracking-widest uppercase font-bold text-earth mb-4">Keranjang Belanja</h1>
    <p class="text-xs md:text-sm tracking-[3px] uppercase opacity-60">Koleksi pilihan yang menanti untuk Anda miliki</p>
</div>

<div class="container mx-auto px-4 py-12 md:py-20">
    <?php
    if(!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0){
        ?>
        <div class="max-w-2xl mx-auto text-center py-20 bg-white border border-gray-100 shadow-sm">
            <div class="mb-8 opacity-20">
                <i class="fa fa-shopping-basket text-6xl"></i>
            </div>
            <h3 class="font-serif text-2xl text-earth mb-4 italic">Keranjang Anda Kosong</h3>
            <p class="text-xs tracking-[2px] uppercase opacity-40 mb-10">Sepertinya Anda belum menemukan keajaiban hari ini.</p>
            <a href="produk.php" class="inline-block bg-earth text-white px-10 py-4 text-[11px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all duration-500 shadow-lg">
                Mulai Menjelajah
            </a>
        </div>
        <?php
    } else {
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">

        <div class="lg:col-span-8 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-earth/10 text-[10px] tracking-[3px] uppercase font-bold opacity-40">
                        <th class="py-6">Koleksi Jewelry</th>
                        <th class="py-6 text-center">Harga</th>
                        <th class="py-6 text-center">Jumlah</th>
                        <th class="py-6 text-right">Total</th>
                        <th class="py-6 text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $total_seluruh = 0;
                    $keranjang = $_SESSION['keranjang'];
                    for($a=0; $a<count($keranjang); $a++){
                        $id_p = $keranjang[$a]['produk'];
                        $jml = $keranjang[$a]['jumlah'];
                        $res = mysqli_query($koneksi, "SELECT * FROM produk WHERE produk_id='$id_p'");
                        $p = mysqli_fetch_assoc($res);
                        $subtotal = $p['produk_harga'] * $jml;
                        $total_seluruh += $subtotal;
                    ?>
                    <tr class="group">
                        <td class="py-8">
                            <div class="flex items-center space-x-6">
                                <div class="w-20 h-20 bg-beige/10 border border-gray-100 flex-shrink-0 overflow-hidden">
                                    <img src="gambar/produk/<?php echo $p['produk_foto1']; ?>" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="font-serif text-lg text-earth italic"><?php echo $p['produk_nama']; ?></h4>
                                    <p class="text-[9px] tracking-widest uppercase opacity-40 font-bold mt-1">Ref: DF-00<?php echo $p['produk_id']; ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-8 text-center text-sm opacity-60">
                            Rp <?php echo number_format($p['produk_harga']); ?>
                        </td>
                        <td class="py-8 text-center">
                            <div class="inline-flex items-center border border-gray-200">
                                <a href="keranjang_kurang.php?id=<?php echo $p['produk_id']; ?>" class="px-3 py-1 hover:bg-beige/20 transition-colors border-r border-gray-100">
                                    <i class="fa fa-minus text-[10px] opacity-40"></i>
                                </a>
                                <span class="px-4 py-1 text-xs font-bold"><?php echo $jml; ?></span>
                                <a href="keranjang_tambah.php?id=<?php echo $p['produk_id']; ?>" class="px-3 py-1 hover:bg-beige/20 transition-colors border-l border-gray-100">
                                    <i class="fa fa-plus text-[10px] opacity-40"></i>
                                </a>
                            </div>
                        </td>
                        <td class="py-8 text-right font-bold text-earth">
                            Rp <?php echo number_format($subtotal); ?>
                        </td>
                        <td class="py-8 text-right pl-6">
                            <a href="keranjang_hapus.php?id=<?php echo $p['produk_id']; ?>" class="text-red-200 hover:text-red-500 transition-colors p-2" title="Hapus Item">
                                <i class="fa fa-trash-o text-lg"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="mt-12 flex justify-between items-center">
                <a href="produk.php" class="text-[10px] tracking-[3px] uppercase font-bold opacity-40 hover:opacity-100 hover:text-gold transition-all flex items-center">
                    <i class="fa fa-long-arrow-left mr-3"></i> Kembali Belanja
                </a>
                <a href="keranjang_hapus_semua.php" class="text-[10px] tracking-[3px] uppercase font-bold text-red-400 opacity-60 hover:opacity-100 transition-all">
                    Kosongkan Keranjang
                </a>
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="bg-beige/10 p-8 md:p-10 border border-beige/30 sticky top-40">
                <h3 class="font-serif text-2xl tracking-wide mb-8">Ringkasan</h3>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center text-sm">
                        <span class="opacity-60 uppercase tracking-widest text-[10px] font-bold">Total Harga Barang</span>
                        <span class="font-medium">Rp <?php echo number_format($total_seluruh); ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm italic">
                        <span class="opacity-40 text-[10px]">Pajak & Layanan</span>
                        <span class="opacity-40 text-[10px]">Sudah Termasuk</span>
                    </div>
                </div>

                <div class="border-t border-earth/10 pt-6 mb-10">
                    <div class="flex justify-between items-baseline">
                        <span class="font-serif text-xl font-bold uppercase tracking-widest">Total</span>
                        <span class="text-2xl text-gold font-bold">Rp <?php echo number_format($total_seluruh); ?></span>
                    </div>
                    <p class="text-[9px] opacity-40 mt-3 tracking-widest uppercase italic">* Belum termasuk ongkos kirim (dihitung pada tahap selanjutnya)</p>
                </div>

                <a href="checkout.php" class="block w-full bg-earth text-white text-center py-5 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all duration-500 shadow-xl active:scale-95">
                    Lanjut Ke Checkout
                </a>
            </div>
        </div>

    </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
