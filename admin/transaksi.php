<?php include 'header.php'; ?>

<div class="p-8 md:p-12">
    <div class="mb-12">
        <div class="flex items-center space-x-3 mb-2">
            <a href="index.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all">Dashboard</a>
            <span class="text-[10px] opacity-20">/</span>
            <span class="text-[10px] tracking-[2px] uppercase font-bold text-gold">Pesanan</span>
        </div>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Data Pesanan</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Kelola transaksi dan pengiriman Dear Folklore</p>
    </div>

    <div class="bg-white border border-gray-100 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[1000px]">
            <thead>
                <tr class="bg-beige/20 border-b border-gray-100 text-[9px] tracking-[3px] uppercase font-bold opacity-50">
                    <th class="px-8 py-6 w-32">Invoice</th>
                    <th class="px-8 py-6">Tanggal</th>
                    <th class="px-8 py-6">Pelanggan</th>
                    <th class="px-8 py-6">Total Bayar</th>
                    <th class="px-8 py-6 text-center">Status</th>
                    <th class="px-8 py-6 text-right">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                <?php
                // FIX: Query menggunakan tabel invoice dan customer
                $data = mysqli_query($koneksi,"SELECT * FROM invoice,customer WHERE customer_id=invoice_customer ORDER BY invoice_id DESC");
                while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-5">
                            <span class="font-bold text-earth tracking-tighter uppercase text-xs">INV-00<?php echo $d['invoice_id']; ?></span>
                        </td>
                        <td class="px-8 py-5 opacity-60">
                            <?php echo date('d M Y', strtotime($d['invoice_tanggal'])); ?>
                        </td>
                        <td class="px-8 py-5">
                            <p class="font-semibold text-earth"><?php echo $d['invoice_nama']; ?></p>
                            <p class="text-[10px] opacity-40 uppercase tracking-wider italic"><?php echo $d['customer_email']; ?></p>
                        </td>
                        <td class="px-8 py-5 font-serif font-bold text-gold">
                            Rp <?php echo number_format($d['invoice_total_bayar']); ?>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <?php
                            if($d['invoice_status'] == "0"){
                                echo "<span class='px-3 py-1 bg-amber-50 text-amber-600 text-[9px] tracking-widest uppercase font-bold border border-amber-100 rounded-full'>Menunggu Pembayaran</span>";
                            }elseif($d['invoice_status'] == "1"){
                                echo "<span class='px-3 py-1 bg-blue-50 text-blue-600 text-[9px] tracking-widest uppercase font-bold border border-blue-100 rounded-full'>Menunggu Verifikasi</span>";
                            }elseif($d['invoice_status'] == "2"){
                                echo "<span class='px-3 py-1 bg-red-50 text-red-600 text-[9px] tracking-widest uppercase font-bold border border-red-100 rounded-full'>Ditolak</span>";
                            }elseif($d['invoice_status'] == "3"){
                                echo "<span class='px-3 py-1 bg-gold/10 text-gold text-[9px] tracking-widest uppercase font-bold border border-gold/20 rounded-full'>Dikonfirmasi / Diproses</span>";
                            }elseif($d['invoice_status'] == "4"){
                                echo "<span class='px-3 py-1 bg-sage/10 text-sage text-[9px] tracking-widest uppercase font-bold border border-sage/20 rounded-full'>Dikirim</span>";
                            }elseif($d['invoice_status'] == "5"){
                                echo "<span class='px-3 py-1 bg-green-50 text-green-600 text-[9px] tracking-widest uppercase font-bold border border-green-100 rounded-full'>Selesai</span>";
                            }
                            ?>
                        </td>
                        <td class="px-8 py-5 text-right">
                            <a href="transaksi_invoice.php?id=<?php echo $d['invoice_id']; ?>"
                               class="inline-flex items-center justify-center bg-earth text-white px-4 py-2 text-[9px] tracking-[2px] uppercase font-bold hover:bg-gold transition-all shadow-md">
                                <i class="fa fa-search mr-2"></i> Detail
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
