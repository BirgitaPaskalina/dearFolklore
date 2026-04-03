<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Print Laporan - Dear Folklore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#e0b970',
                        earth: '#655935',
                        beige: '#dad9ca',
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { box-shadow: none !important; border: none !important; width: 100% !important; max-width: 100% !important; }
        }
        body { font-family: 'Montserrat', sans-serif; color: #655935; }
        h1 { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-10">
    <div class="print-container max-w-4xl mx-auto bg-white p-8 md:p-16 shadow-sm border border-gray-100">

        <div class="flex justify-between items-center border-b-2 border-[#655935] pb-8 mb-10">
            <div>
                <h1 class="text-3xl font-bold uppercase tracking-[4px] text-[#655935]">Laporan Penjualan</h1>
                <p class="text-[10px] tracking-[2px] uppercase opacity-60 mt-2 font-semibold">Dear Folklore Jewelry Boutique</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold uppercase tracking-widest opacity-40 mb-1">Periode Laporan</p>
                <p class="text-sm italic font-medium">
                    <?php echo date('d M Y', strtotime($_GET['tgl_dari'])); ?> — <?php echo date('d M Y', strtotime($_GET['tgl_sampai'])); ?>
                </p>
            </div>
        </div>

        <table class="w-full text-sm border-collapse mb-10">
            <thead>
                <tr class="border-b border-[#655935]/20 text-[10px] tracking-widest uppercase font-bold text-[#655935]/60">
                    <th class="py-4 text-left w-12">No</th>
                    <th class="py-4 text-left">Nomor Invoice</th>
                    <th class="py-4 text-left">Tanggal Transaksi</th>
                    <th class="py-4 text-left">Nama Pelanggan</th>
                    <th class="py-4 text-right">Total Transaksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                include '../koneksi.php';
                $no = 1;
                $tgl_dari = $_GET['tgl_dari'];
                $tgl_sampai = $_GET['tgl_sampai'];
                $total_omzet = 0;
                $data = mysqli_query($koneksi,"SELECT * FROM invoice WHERE date(invoice_tanggal) >= '$tgl_dari' AND date(invoice_tanggal) <= '$tgl_sampai' ORDER BY invoice_id DESC");
                while($d = mysqli_fetch_array($data)){
                    $total_omzet += $d['invoice_total_bayar'];
                    ?>
                    <tr class="text-[#655935]">
                        <td class="py-4 opacity-50"><?php echo $no++; ?></td>
                        <td class="py-4 font-bold tracking-tighter uppercase">INV-00<?php echo $d['invoice_id']; ?></td>
                        <td class="py-4 opacity-70"><?php echo date('d/m/Y', strtotime($d['invoice_tanggal'])); ?></td>
                        <td class="py-4"><?php echo $d['invoice_nama']; ?></td>
                        <td class="py-4 text-right font-bold text-[#e0b970]">Rp <?php echo number_format($d['invoice_total_bayar']); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-[#655935] mt-4">
                    <td colspan="4" class="py-8 text-right font-bold uppercase tracking-[3px] text-[11px]">Total Omzet Keseluruhan</td>
                    <td class="py-8 text-right font-serif text-2xl font-bold text-[#655935]">Rp <?php echo number_format($total_omzet); ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-20 flex justify-end">
            <div class="text-center w-56 border-t border-gray-200 pt-4">
                <p class="text-[9px] tracking-[3px] uppercase font-bold mb-16 opacity-40">Authorized Manager</p>
                <p class="text-xs font-bold underline text-[#655935]">Dear Folklore Team</p>
            </div>
        </div>

        <div class="mt-16 no-print flex flex-col items-center space-y-4">
            <button onclick="window.print()"
                    class="bg-[#655935] text-white px-12 py-4 text-[11px] tracking-[4px] uppercase font-bold border border-[#655935] hover:bg-white hover:text-[#655935] transition-all duration-500 shadow-xl active:scale-95">
                Cetak Dokumen
            </button>
            <p class="text-[9px] tracking-widest uppercase opacity-40 italic">Pastikan printer atau Save as PDF sudah siap</p>
        </div>
    </div>
</body>
</html>
