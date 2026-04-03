<?php
include 'koneksi.php';
session_start();

// 1. PROTEKSI: Cek sebelum include header
if(!isset($_SESSION['customer_status']) || $_SESSION['customer_status'] != "login"){
    header("location:masuk.php?alert=belum_masuk");
    exit();
}

include 'header.php';
?>

<div class="bg-beige/20 py-16 md:py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <?php include 'customer_sidebar.php'; ?>

            <main class="lg:col-span-9">
                <div class="bg-white border border-gray-100 p-10 md:p-16 relative overflow-hidden shadow-sm">
                    <div class="absolute -right-10 -top-10 font-serif text-[150px] opacity-[0.03] italic pointer-events-none">Folklore</div>

                    <div class="relative z-10">
                        <div class="flex items-center space-x-4 mb-8">
                            <div class="h-px w-12 bg-gold"></div>
                            <p class="text-[10px] tracking-[4px] uppercase font-bold text-gold">Welcome Back</p>
                        </div>

                        <h2 class="font-serif text-3xl md:text-5xl text-earth mb-6 italic">
                            Halo, <?php echo isset($_SESSION['customer_nama']) ? explode(' ', $_SESSION['customer_nama'])[0] : 'Member'; ?>
                        </h2>

                        <p class="text-sm text-earth/60 leading-relaxed max-w-xl italic mb-12">
                            Senang melihat Anda kembali. Di sini Anda dapat memantau koleksi perhiasan yang sedang kami siapkan untuk Anda.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="p-8 border border-gray-100 bg-gray-50/50 hover:border-gold transition-all">
                                <i class="fa fa-shopping-bag text-2xl text-gold mb-6 block"></i>
                                <h5 class="text-[9px] tracking-[3px] uppercase font-bold opacity-40 mb-2">Aktivitas Pesanan</h5>
                                <?php
                                $id_c = $_SESSION['customer_id'];
                                $cek = mysqli_query($koneksi, "SELECT * FROM invoice WHERE invoice_customer='$id_c'");
                                $total_inv = mysqli_num_rows($cek);
                                ?>
                                <p class="font-serif text-3xl text-earth italic"><?php echo $total_inv; ?> <span class="text-sm opacity-40 uppercase tracking-widest ml-2">Invoice</span></p>
                                <a href="customer_pesanan.php" class="inline-block mt-6 text-[9px] tracking-[2px] uppercase font-bold text-gold border-b border-gold/20 hover:border-gold transition-all">Lihat Riwayat</a>
                            </div>
                            </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
