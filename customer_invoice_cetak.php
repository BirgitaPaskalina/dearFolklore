<!DOCTYPE html>
<html>
<head>
    <title>Cetak Invoice - Dear Folklore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } }
        body { font-family: 'Georgia', serif; color: #444; }
    </style>
</head>
<body class="p-10 bg-white" onload="window.print()">
    <?php
    include 'koneksi.php';
    $id = $_GET['id'];
    $data = mysqli_query($koneksi,"SELECT * FROM invoice WHERE invoice_id='$id'");
    while($t = mysqli_fetch_array($data)){
    ?>
    <div class="max-w-3xl mx-auto border p-10 border-gray-200">
        <div class="text-center mb-10 border-b pb-10">
            <h1 class="text-2xl uppercase tracking-[5px] font-bold">Dear Folklore</h1>
            <p class="text-[10px] tracking-[2px] uppercase opacity-60 mt-1">Artisan Jewelry Boutique</p>
        </div>

        <div class="flex justify-between mb-10 text-xs">
            <div>
                <p class="font-bold uppercase tracking-widest opacity-30 mb-1">Tagihan Untuk:</p>
                <p class="font-bold text-sm"><?php echo $t['invoice_nama']; ?></p>
                <p><?php echo $t['invoice_alamat']; ?></p>
            </div>
            <div class="text-right">
                <p class="font-bold uppercase tracking-widest opacity-30 mb-1">Nomor Invoice:</p>
                <p class="font-bold text-sm">#INV-00<?php echo $t['invoice_id']; ?></p>
                <p><?php echo date('d M Y', strtotime($t['invoice_tanggal'])); ?></p>
            </div>
        </div>

        <table class="w-full text-left text-xs mb-10">
            <thead class="border-b-2 border-gray-100">
                <tr>
                    <th class="py-3">Produk</th>
                    <th class="py-3 text-center">Qty</th>
                    <th class="py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php
                $trans = mysqli_query($koneksi, "SELECT * FROM transaksi,produk WHERE transaksi_invoice='$id' AND transaksi_produk=produk_id");
                while($tr = mysqli_fetch_array($trans)){
                ?>
                <tr>
                    <td class="py-4 italic"><?php echo $tr['produk_nama']; ?></td>
                    <td class="py-4 text-center"><?php echo $tr['transaksi_jumlah']; ?></td>
                    <td class="py-4 text-right">Rp <?php echo number_format($tr['transaksi_harga'] * $tr['transaksi_jumlah']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot class="border-t-2 border-gray-100">
                <tr>
                    <td colspan="2" class="py-4 text-right font-bold uppercase tracking-widest opacity-40">Total Bayar</td>
                    <td class="py-4 text-right font-bold text-sm">Rp <?php echo number_format($t['invoice_total_bayar']); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="text-center mt-20 italic text-[10px] opacity-40">
            Terima kasih telah memilih Dear Folklore untuk melengkapi momen berharga Anda.
        </div>
    </div>
    <?php } ?>
</body>
</html>
