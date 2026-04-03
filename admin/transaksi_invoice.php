<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="mb-10 flex items-center justify-between">
        <a href="transaksi.php" class="group text-[10px] tracking-[3px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center font-bold">
            <i class="fa fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Pesanan
        </a>
        <div class="h-px flex-grow mx-8 bg-earth/5 hidden md:block"></div>
        <button onclick="window.print()" class="text-[10px] tracking-[3px] uppercase font-bold opacity-40 hover:text-gold transition-all">
            <i class="fa fa-print mr-2"></i> Cetak Invoice
        </button>
    </div>

    <?php
    $id = $_GET['id'];
    // Query Utama: Menghubungkan Invoice dengan Data Pelanggan
    $data = mysqli_query($koneksi,"SELECT * FROM invoice,customer WHERE customer_id=invoice_customer AND invoice_id='$id'");
    while($t = mysqli_fetch_array($data)){
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

        <div class="lg:col-span-8 bg-white border border-gray-100 shadow-sm p-10 md:p-16 relative overflow-hidden">
            <div class="absolute -top-10 -right-10 font-serif text-[120px] opacity-[0.02] rotate-12 pointer-events-none uppercase font-bold text-earth">Folklore</div>

            <div class="flex flex-col md:flex-row justify-between items-start border-b border-gray-50 pb-12 mb-12 relative z-10">
                <div class="mb-8 md:mb-0">
                    <h2 class="font-serif text-4xl tracking-widest font-bold text-earth mb-2 uppercase italic">Invoice</h2>
                    <div class="flex items-center space-x-3">
                        <span class="text-[10px] tracking-[3px] uppercase opacity-40 font-bold">No. Transaksi</span>
                        <span class="bg-beige/30 px-3 py-1 text-[11px] font-bold text-earth border border-beige/50">#INV-00<?php echo $t['invoice_id']; ?></span>
                    </div>
                </div>
                <div class="text-right">
                    <h3 class="font-serif text-xl tracking-[4px] font-bold text-gold uppercase">Dear Folklore</h3>
                    <p class="text-[9px] tracking-[2px] uppercase opacity-40 font-bold mt-1">Handcrafted Boutique Jewelry</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-16 relative z-10">
                <div class="p-6 bg-beige/5 border-l-2 border-gold/20">
                    <h4 class="text-[9px] tracking-[3px] uppercase font-bold opacity-30 mb-4">Dikirim Kepada</h4>
                    <p class="font-bold text-earth text-lg mb-1"><?php echo $t['invoice_nama']; ?></p>
                    <p class="text-xs opacity-60 leading-relaxed mb-4">
                        <?php echo $t['invoice_alamat']; ?><br>
                        <?php echo $t['invoice_kabupaten']; ?>, <?php echo $t['invoice_provinsi']; ?>
                    </p>
                    <div class="flex items-center text-xs font-bold text-earth/40 italic">
                        <i class="fa fa-phone mr-2 text-gold"></i> <?php echo $t['invoice_hp']; ?>
                    </div>
                </div>
                <div>
                    <h4 class="text-[9px] tracking-[3px] uppercase font-bold opacity-30 mb-4">Informasi Pengiriman</h4>
                    <div class="space-y-4">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider font-bold text-earth"><?php echo $t['invoice_kurir']; ?></p>
                            <p class="text-[10px] opacity-40 italic">Metode: Flat Rate Delivery</p>
                        </div>
                        <?php if($t['invoice_resi'] != ""){ ?>
                            <div class="p-4 bg-sage/5 border border-sage/10 rounded italic text-xs">
                                <span class="text-[9px] block mb-1 opacity-40 font-bold tracking-widest">NO. RESI / KURIR:</span>
                                <span class="font-bold text-earth tracking-widest uppercase"><?php echo $t['invoice_resi']; ?></span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="relative z-10">
                <table class="w-full text-left mb-12">
                    <thead>
                        <tr class="border-b border-earth/10 text-[9px] tracking-[3px] uppercase font-bold opacity-40">
                            <th class="py-4">Item Jewelry</th>
                            <th class="py-4 text-center">Jumlah</th>
                            <th class="py-4 text-right">Harga Satuan</th>
                            <th class="py-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        <?php
                        $total = 0;
                        $invoice_id = $t['invoice_id'];
                        $brg = mysqli_query($koneksi,"SELECT * FROM transaksi,produk WHERE transaksi_invoice='$invoice_id' AND produk_id=transaksi_produk");
                        while($b = mysqli_fetch_array($brg)){
                            $total += ($b['transaksi_harga'] * $b['transaksi_jumlah']);
                            ?>
                            <tr class="group hover:bg-beige/5 transition-colors">
                                <td class="py-6 italic font-medium text-earth"><?php echo $b['produk_nama']; ?></td>
                                <td class="py-6 text-center opacity-60"><?php echo $b['transaksi_jumlah']; ?> pcs</td>
                                <td class="py-6 text-right opacity-60">Rp <?php echo number_format($b['transaksi_harga']); ?></td>
                                <td class="py-6 text-right font-bold text-earth">Rp <?php echo number_format($b['transaksi_harga'] * $b['transaksi_jumlah']); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot class="border-t-2 border-earth/5">
                        <tr>
                            <td colspan="3" class="py-6 text-right text-[10px] tracking-[2px] uppercase font-bold opacity-30">Total Produk</td>
                            <td class="py-6 text-right font-semibold">Rp <?php echo number_format($total); ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="py-2 text-right text-[10px] tracking-[2px] uppercase font-bold opacity-30">Biaya Pengiriman</td>
                            <td class="py-2 text-right font-semibold">Rp <?php echo number_format($t['invoice_ongkir']); ?></td>
                        </tr>
                        <tr class="text-xl">
                            <td colspan="3" class="py-8 text-right font-serif tracking-[2px] uppercase font-bold text-earth">Total Pembayaran</td>
                            <td class="py-8 text-right font-serif font-bold text-gold">Rp <?php echo number_format($t['invoice_total_bayar']); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-10 pt-10 border-t border-gray-50 text-center opacity-30">
                <p class="text-[9px] tracking-[4px] uppercase italic">Generated by Dear Folklore Management System</p>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-8">

            <div class="bg-white border border-gray-100 shadow-sm p-8 md:p-10 sticky top-32">
                <h3 class="font-serif text-xl tracking-widest font-bold text-earth mb-8 uppercase border-b border-gray-50 pb-4">Aksi Pengelola</h3>

                <form action="transaksi_status.php" method="post" class="space-y-8">
                    <input type="hidden" name="id" value="<?php echo $t['invoice_id']; ?>">

                    <div class="space-y-3">
                        <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Update Status Pesanan</label>
                        <select name="status" class="w-full bg-beige/10 border-b border-earth/20 py-4 text-xs font-bold focus:outline-none focus:border-gold transition-all appearance-none">
                            <option <?php if($t['invoice_status'] == "0"){echo "selected='selected'";} ?> value="0">Menunggu Pembayaran</option>
                            <option <?php if($t['invoice_status'] == "1"){echo "selected='selected'";} ?> value="1">Menunggu Verifikasi</option>
                            <option <?php if($t['invoice_status'] == "2"){echo "selected='selected'";} ?> value="2">Ditolak</option>
                            <option <?php if($t['invoice_status'] == "3"){echo "selected='selected'";} ?> value="3">Dikonfirmasi / Diproses</option>
                            <option <?php if($t['invoice_status'] == "4"){echo "selected='selected'";} ?> value="4">Dikirim</option>
                            <option <?php if($t['invoice_status'] == "5"){echo "selected='selected'";} ?> value="5">Selesai</option>
                        </select>
                    </div>

                    <div class="space-y-3">
                        <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Info Kurir / Nomor Resi</label>
                        <input type="text" name="resi" value="<?php echo $t['invoice_resi']; ?>"
                               class="w-full bg-transparent border-b border-earth/20 py-4 text-xs font-bold focus:outline-none focus:border-gold transition-all"
                               placeholder="Contoh: JNE - 12345678">
                    </div>

                    <button type="submit" class="w-full bg-earth text-white py-5 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95 duration-500">
                        Simpan Perubahan
                    </button>
                </form>

                <div class="mt-12 pt-12 border-t border-gray-50">
                    <h3 class="font-serif text-lg tracking-widest font-bold text-earth mb-6 uppercase opacity-40">Bukti Transfer</h3>
                    <div class="relative group cursor-zoom-in bg-beige/10 border border-gray-100 rounded p-2">
                        <?php if($t['invoice_bukti'] == ""){ ?>
                            <div class="py-16 text-center">
                                <i class="fa fa-camera text-3xl opacity-10 mb-4 block"></i>
                                <span class="text-[10px] opacity-30 uppercase font-bold tracking-widest">Belum ada bukti</span>
                            </div>
                        <?php }else{ ?>
                            <img src="../gambar/bukti_pembayaran/<?php echo $t['invoice_bukti']; ?>"
                                 class="w-full h-auto shadow-sm rounded-sm transition-all duration-700 group-hover:brightness-50"
                                 onclick="window.open(this.src)">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                                <span class="text-white text-[10px] tracking-[3px] uppercase font-bold"><i class="fa fa-search-plus mr-2"></i> Perbesar</span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
