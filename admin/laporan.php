<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="mb-12">
        <div class="flex items-center space-x-3 mb-2">
            <a href="index.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all">Dashboard</a>
            <span class="text-[10px] opacity-20">/</span>
            <span class="text-[10px] tracking-[2px] uppercase font-bold text-gold">Laporan</span>
        </div>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Laporan Penjualan</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Pantau perkembangan keajaiban Dear Folklore</p>
    </div>

    <div class="bg-white border border-gray-100 shadow-sm p-8 mb-10">
        <form method="get" class="grid grid-cols-1 md:grid-cols-3 gap-8 items-end">
            <div class="space-y-2">
                <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Dari Tanggal</label>
                <input type="date" name="tgl_dari" value="<?php echo isset($_GET['tgl_dari']) ? $_GET['tgl_dari'] : ''; ?>" required class="w-full bg-beige/10 border-b border-earth/20 py-3 text-xs focus:outline-none focus:border-gold transition-all">
            </div>
            <div class="space-y-2">
                <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Sampai Tanggal</label>
                <input type="date" name="tgl_sampai" value="<?php echo isset($_GET['tgl_sampai']) ? $_GET['tgl_sampai'] : ''; ?>" required class="w-full bg-beige/10 border-b border-earth/20 py-3 text-xs focus:outline-none focus:border-gold transition-all">
            </div>
            <button type="submit" class="bg-earth text-white py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-md active:scale-95">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <?php if(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])): ?>
    <div class="bg-white border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-gray-50 flex justify-between items-center">
            <h3 class="text-[11px] tracking-[2px] uppercase font-bold opacity-60 italic">
                Periode: <?php echo date('d/m/Y', strtotime($_GET['tgl_dari'])); ?> — <?php echo date('d/m/Y', strtotime($_GET['tgl_sampai'])); ?>
            </h3>
            <a href="laporan_print.php?tgl_dari=<?php echo $_GET['tgl_dari']; ?>&tgl_sampai=<?php echo $_GET['tgl_sampai']; ?>" target="_blank" class="text-[10px] tracking-[2px] uppercase font-bold text-gold hover:underline">
                <i class="fa fa-print mr-2"></i> Cetak Laporan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-beige/5 border-b border-gray-100 text-[9px] tracking-[3px] uppercase font-bold opacity-40">
                        <th class="px-8 py-6 w-16 text-center">No</th>
                        <th class="px-8 py-6">Invoice</th>
                        <th class="px-8 py-6">Tanggal</th>
                        <th class="px-8 py-6">Pelanggan</th>
                        <th class="px-8 py-6 text-right">Total Bayar</th>
                        <th class="px-8 py-6 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    <?php
                    $no = 1;
                    $tgl_dari = $_GET['tgl_dari'];
                    $tgl_sampai = $_GET['tgl_sampai'];
                    $total_omzet = 0;
                    $data = mysqli_query($koneksi,"SELECT * FROM invoice,customer WHERE customer_id=invoice_customer AND date(invoice_tanggal) >= '$tgl_dari' AND date(invoice_tanggal) <= '$tgl_sampai' ORDER BY invoice_id DESC");
                    while($d = mysqli_fetch_array($data)){
                        $total_omzet += $d['invoice_total_bayar'];
                        ?>
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-8 py-5 text-center opacity-40"><?php echo $no++; ?></td>
                            <td class="px-8 py-5 font-bold tracking-tighter">INV-00<?php echo $d['invoice_id']; ?></td>
                            <td class="px-8 py-5 opacity-60"><?php echo date('d/m/y', strtotime($d['invoice_tanggal'])); ?></td>
                            <td class="px-8 py-5"><?php echo $d['invoice_nama']; ?></td>
                            <td class="px-8 py-5 text-right font-serif font-bold text-gold">Rp <?php echo number_format($d['invoice_total_bayar']); ?></td>
                            <td class="px-8 py-5 text-center">
                                <?php
                                $status = $d['invoice_status'];
                                if($status == "5") echo "<span class='text-[9px] uppercase font-bold text-green-600'>Selesai</span>";
                                else echo "<span class='text-[9px] uppercase font-bold opacity-30'>Proses</span>";
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr class="bg-earth text-white">
                        <td colspan="4" class="px-8 py-6 text-right text-[11px] tracking-[4px] uppercase font-bold">Total Penjualan</td>
                        <td class="px-8 py-6 text-right font-serif text-lg font-bold text-gold">Rp <?php echo number_format($total_omzet); ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
