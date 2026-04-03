<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Packing Slip - Dear Folklore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-area { border: 1px dashed #655935 !important; }
        }
        body { font-family: 'Montserrat', sans-serif; color: #655935; }
        h1 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-50 p-6 md:p-20">

    <?php
    include '../koneksi.php';
    $id = $_GET['id'];
    $data = mysqli_query($koneksi,"SELECT * FROM invoice,customer WHERE customer_id=invoice_customer AND invoice_id='$id'");
    while($t = mysqli_fetch_array($data)){
    ?>
    <div class="print-area max-w-2xl mx-auto bg-white p-10 border border-gray-200">
        <div class="text-center border-b border-gray-100 pb-8 mb-8">
            <h1 class="text-2xl font-bold uppercase tracking-[4px] text-earth">Dear Folklore</h1>
            <p class="text-[9px] tracking-[2px] uppercase opacity-60">Handcrafted Jewelry & Keepsakes</p>
        </div>

        <div class="flex justify-between mb-10">
            <div>
                <p class="text-[9px] tracking-widest uppercase font-bold opacity-30 mb-2">Nomor Invoice</p>
                <p class="text-sm font-bold tracking-tighter uppercase">INV-00<?php echo $t['invoice_id']; ?></p>
            </div>
            <div class="text-right">
                <p class="text-[9px] tracking-widest uppercase font-bold opacity-30 mb-2">Tanggal Pesanan</p>
                <p class="text-sm font-medium"><?php echo date('d M Y', strtotime($t['invoice_tanggal'])); ?></p>
            </div>
        </div>

        <div class="bg-beige/10 p-6 border border-beige/30 mb-8">
            <h4 class="text-[10px] tracking-[3px] uppercase font-bold opacity-50 mb-4 border-b border-beige pb-2">Tujuan Pengiriman</h4>
            <p class="text-lg font-bold text-earth mb-1"><?php echo $t['invoice_nama']; ?></p>
            <p class="text-sm leading-relaxed mb-4">
                <?php echo $t['invoice_alamat']; ?><br>
                <?php echo $t['invoice_kabupaten']; ?>, <?php echo $t['invoice_provinsi']; ?>
            </p>
            <div class="flex items-center space-x-2 text-earth">
                <span class="text-[10px] font-bold uppercase tracking-widest opacity-40">Kontak:</span>
                <span class="text-sm font-bold"><?php echo $t['invoice_hp']; ?></span>
            </div>
        </div>

        <table class="w-full text-left mb-8">
            <thead>
                <tr class="border-b border-earth/10 text-[9px] tracking-widest uppercase font-bold opacity-40">
                    <th class="py-3">Produk Jewelry</th>
                    <th class="py-3 text-center">Qty</th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-gray-50">
                <?php
                $invoice_id = $t['invoice_id'];
                $brg = mysqli_query($koneksi,"SELECT * FROM transaksi,produk WHERE transaksi_invoice='$invoice_id' AND produk_id=transaksi_produk");
                while($b = mysqli_fetch_array($brg)){
                ?>
                <tr>
                    <td class="py-4 italic font-medium"><?php echo $b['produk_nama']; ?></td>
                    <td class="py-4 text-center"><?php echo $b['transaksi_jumlah']; ?> pcs</td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="pt-8 border-t border-dashed border-gray-200 text-center">
            <p class="text-[10px] italic opacity-40 tracking-widest">Thank you for choosing Dear Folklore. Handle with care.</p>
        </div>

        <div class="no-print mt-12 flex justify-center space-x-4">
            <button onclick="window.print()" class="bg-earth text-white px-10 py-3 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all">
                Cetak Slip
            </button>
            <button onclick="window.close()" class="bg-gray-100 text-earth px-10 py-3 text-[10px] tracking-[3px] uppercase font-bold">
                Tutup
            </button>
        </div>
    </div>
    <?php } ?>

</body>
</html>
