<?php include 'header.php'; ?>

<div class="bg-beige/30 py-10 md:py-16 text-center">
    <h1 class="font-serif text-3xl md:text-5xl tracking-widest uppercase font-bold text-earth mb-4">Riwayat Pesanan</h1>
    <p class="text-xs md:text-sm tracking-[3px] uppercase opacity-60">Pantau perjalanan koleksi Dear Folklore Anda</p>
</div>

<div class="container mx-auto px-4 py-12 md:py-20">
    <div class="max-w-6xl mx-auto">

        <?php
        if(isset($_GET['alert'])){
            if($_GET['alert'] == "sukses"){
                echo "<div class='mb-10 p-5 bg-green-50 border border-green-100 text-green-700 text-[11px] tracking-widest uppercase font-bold text-center'>Konfirmasi Pembayaran Berhasil Dikirim. Mohon Tunggu Verifikasi.</div>";
            }
        }
        ?>

        <div class="bg-white border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-beige/10 border-b border-gray-100 text-[10px] tracking-[3px] uppercase font-bold opacity-40">
                        <th class="px-8 py-6">No. Invoice</th>
                        <th class="px-8 py-6">Tanggal</th>
                        <th class="px-8 py-6">Total Bayar</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php
                    $id_customer = $_SESSION['customer_id'];
                    // Query mengambil data dari tabel invoice milik pelanggan tersebut
                    $data = mysqli_query($koneksi, "SELECT * FROM invoice WHERE invoice_customer='$id_customer' ORDER BY invoice_id DESC");

                    if(mysqli_num_rows($data) == 0){
                        echo "<tr><td colspan='5' class='py-20 text-center italic opacity-30'>Anda belum memiliki riwayat pesanan.</td></tr>";
                    }

                    while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-8 py-6">
                            <span class="font-bold text-earth tracking-tighter uppercase text-xs">INV-00<?php echo $d['invoice_id']; ?></span>
                        </td>
                        <td class="px-8 py-6 text-xs opacity-60">
                            <?php echo date('d M Y', strtotime($d['invoice_tanggal'])); ?>
                        </td>
                        <td class="px-8 py-6 font-bold text-earth text-sm">
                            Rp <?php echo number_format($d['invoice_total_bayar']); ?>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <?php
                            // Logika Warna Badge Status
                            $status = $d['invoice_status'];
                            if($status == "0"){
                                echo "<span class='px-3 py-1 bg-amber-50 text-amber-600 text-[9px] tracking-widest uppercase font-bold border border-amber-100 rounded-full'>Menunggu Pembayaran</span>";
                            }elseif($status == "1"){
                                echo "<span class='px-3 py-1 bg-blue-50 text-blue-600 text-[9px] tracking-widest uppercase font-bold border border-blue-100 rounded-full'>Menunggu Verifikasi</span>";
                            }elseif($status == "2"){
                                echo "<span class='px-3 py-1 bg-red-50 text-red-600 text-[9px] tracking-widest uppercase font-bold border border-red-100 rounded-full'>Ditolak</span>";
                            }elseif($status == "3"){
                                echo "<span class='px-3 py-1 bg-gold/10 text-gold text-[9px] tracking-widest uppercase font-bold border border-gold/20 rounded-full'>Diproses</span>";
                            }elseif($status == "4"){
                                echo "<span class='px-3 py-1 bg-sage/10 text-sage text-[9px] tracking-widest uppercase font-bold border border-sage/20 rounded-full'>Dikirim</span>";
                            }elseif($status == "5"){
                                echo "<span class='px-3 py-1 bg-green-50 text-green-600 text-[9px] tracking-widest uppercase font-bold border border-green-100 rounded-full'>Selesai</span>";
                            }
                            ?>
                        </td>
                        <td class="px-8 py-6 text-right space-x-3">
                            <a href="customer_invoice.php?id=<?php echo $d['invoice_id']; ?>" class="inline-block p-2 text-earth hover:text-gold transition-colors" title="Lihat Invoice">
                                <i class="fa fa-file-text-o"></i>
                            </a>

                            <?php if($status == "0" || $status == "2"){ ?>
                                <a href="customer_pembayaran.php?id=<?php echo $d['invoice_id']; ?>"
                                   class="inline-flex items-center bg-earth text-white px-4 py-2 text-[9px] tracking-[2px] uppercase font-bold hover:bg-gold transition-all shadow-md">
                                    Konfirmasi Bayar
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="mt-12 text-center">
            <p class="text-[10px] tracking-[3px] uppercase opacity-40 italic">Terima kasih telah mempercayakan momen Anda pada Dear Folklore.</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
