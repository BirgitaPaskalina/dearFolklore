<?php include 'header.php'; ?>

<div class="bg-beige/20 py-16 md:py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <?php include 'customer_sidebar.php'; ?>

            <main class="lg:col-span-9">
                <?php
                $id_invoice = mysqli_real_escape_string($koneksi, $_GET['id']);
                $id_customer = $_SESSION['customer_id'];

                // Pastikan invoice ini benar milik customer yang sedang login
                $query = "SELECT * FROM invoice WHERE invoice_customer='$id_customer' AND invoice_id='$id_invoice'";
                $data = mysqli_query($koneksi, $query);

                if(mysqli_num_rows($data) == 0){
                    echo "<div class='bg-white p-20 text-center italic opacity-40'>Data invoice tidak ditemukan atau Anda tidak memiliki akses.</div>";
                } else {
                    while($t = mysqli_fetch_array($data)){
                ?>
                <div class="bg-white border border-gray-100 shadow-sm p-10 md:p-16">
                    <div class="flex flex-col md:flex-row justify-between items-start border-b border-gray-100 pb-10 mb-10">
                        <div>
                            <h3 class="font-serif text-3xl font-bold text-earth uppercase tracking-[4px] mb-2">Invoice</h3>
                            <div class="bg-gold/10 px-3 py-1 inline-block border border-gold/20">
                                <span class="text-[10px] tracking-[2px] uppercase font-bold text-gold">#INV-00<?php echo $t['invoice_id']; ?></span>
                            </div>
                        </div>
                        <div class="text-left md:text-right mt-6 md:mt-0">
                            <p class="text-[10px] tracking-[2px] uppercase font-bold opacity-30 mb-1">Tanggal Transaksi</p>
                            <p class="text-sm font-bold text-earth"><?php echo date('d F Y', strtotime($t['invoice_tanggal'])); ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                        <div>
                            <h4 class="text-[9px] tracking-[3px] uppercase font-bold opacity-30 mb-4">Detail Pengiriman</h4>
                            <p class="font-bold text-earth mb-1"><?php echo $t['invoice_nama']; ?></p>
                            <p class="text-xs opacity-60 leading-relaxed italic">
                                <?php echo $t['invoice_alamat']; ?>, <?php echo $t['invoice_kabupaten']; ?>, <?php echo $t['invoice_provinsi']; ?>
                            </p>
                            <p class="text-xs font-bold mt-3"><?php echo $t['invoice_hp']; ?></p>
                        </div>
                        <div class="md:text-right">
                            <h4 class="text-[9px] tracking-[3px] uppercase font-bold opacity-30 mb-4">Status & Kurir</h4>
                            <div class="space-y-3">
                                <p class="text-[10px] uppercase tracking-wider font-bold text-earth"><?php echo $t['invoice_kurir']; ?></p>
                                <?php if($t['invoice_resi'] != ""): ?>
                                    <p class="text-[10px] bg-sage/10 text-sage px-3 py-1 inline-block border border-sage/20 font-bold tracking-widest"><?php echo $t['invoice_resi']; ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <table class="w-full text-left mb-10">
                        <thead>
                            <tr class="border-b border-earth/10 text-[9px] tracking-[3px] uppercase font-bold opacity-40">
                                <th class="py-4">Koleksi Perhiasan</th>
                                <th class="py-4 text-center">Kuantitas</th>
                                <th class="py-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-50">
                            <?php
                            $trans = mysqli_query($koneksi, "SELECT * FROM transaksi,produk WHERE transaksi_invoice='$id_invoice' AND transaksi_produk=produk_id");
                            while($tr = mysqli_fetch_array($trans)){
                            ?>
                            <tr>
                                <td class="py-6 italic text-earth font-medium"><?php echo $tr['produk_nama']; ?></td>
                                <td class="py-6 text-center opacity-60"><?php echo $tr['transaksi_jumlah']; ?> pcs</td>
                                <td class="py-6 text-right font-bold">Rp <?php echo number_format($tr['transaksi_harga'] * $tr['transaksi_jumlah']); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot class="border-t-2 border-earth/5">
                            <tr>
                                <td colspan="2" class="py-4 text-right text-[10px] tracking-[2px] uppercase font-bold opacity-30">Ongkos Kirim</td>
                                <td class="py-4 text-right font-bold">Rp <?php echo number_format($t['invoice_ongkir']); ?></td>
                            </tr>
                            <tr class="text-xl">
                                <td colspan="2" class="py-6 text-right font-serif font-bold text-earth italic uppercase tracking-widest">Total Bayar</td>
                                <td class="py-6 text-right font-serif font-bold text-gold">Rp <?php echo number_format($t['invoice_total_bayar']); ?></td>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="flex flex-col sm:flex-row justify-center gap-4 pt-10 border-t border-gray-50">
                        <a href="customer_invoice_cetak.php?id=<?php echo $t['invoice_id']; ?>" target="_blank" class="bg-earth text-white px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-lg text-center">
                            <i class="fa fa-print mr-2"></i> Cetak Invoice Fisik
                        </a>
                        <a href="customer_pesanan.php" class="bg-beige/30 text-earth px-8 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-beige transition-all text-center">
                            Kembali ke Pesanan
                        </a>
                    </div>
                </div>
                <?php
                    }
                }
                ?>
            </main>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
