<?php
include 'koneksi.php';

// 1. CEK ID: Pastikan ID ada di URL, jika tidak ada kirim kembali ke produk.php
if(!isset($_GET['id']) || $_GET['id'] == ""){
    header("location:produk.php");
    exit(); // Wajib pakai exit setelah header redirect
}

$id_kat = mysqli_real_escape_string($koneksi, $_GET['id']);
$kat_query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE kategori_id='$id_kat'");
$k = mysqli_fetch_assoc($kat_query);

// 2. CEK DATA: Jika ID ada tapi tidak ditemukan di database
if(!$k){
    header("location:produk.php");
    exit();
}

// 3. BARU INCLUDE HEADER setelah semua logika redirect selesai
include 'header.php';
?>

<div class="bg-white py-16 md:py-24 border-b border-gray-50">
    <div class="container mx-auto px-4 text-center">
        <p class="text-[9px] tracking-[5px] uppercase text-gold font-bold mb-4">The Collection</p>
        <h1 class="font-serif text-4xl md:text-6xl text-earth italic font-bold uppercase tracking-widest"><?php echo $k['kategori_nama']; ?></h1>
        <div class="w-20 h-px bg-gold mx-auto mt-8"></div>
    </div>
</div>

<div class="bg-gray-50 py-4">
    <div class="container mx-auto px-4">
        <div class="flex items-center space-x-3 text-[9px] tracking-[3px] uppercase font-bold opacity-40">
            <a href="index.php" class="hover:text-gold transition-colors">Beranda</a>
            <span>/</span>
            <a href="produk.php" class="hover:text-gold transition-colors">Koleksi</a>
            <span>/</span>
            <span class="text-gold opacity-100"><?php echo $k['kategori_nama']; ?></span>
        </div>
    </div>
</div>

<section class="py-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
            <?php
            $data = mysqli_query($koneksi,"SELECT * FROM produk WHERE produk_kategori='$id_kat' ORDER BY produk_id DESC");

            if(mysqli_num_rows($data) == 0){
                echo "<div class='col-span-full py-40 text-center italic opacity-30 font-serif text-2xl'>Belum ada koleksi yang tersedia untuk kategori ini.</div>";
            }

            while($d = mysqli_fetch_array($data)){
            ?>
            <div class="group">
                <div class="relative aspect-[4/5] bg-white border border-gray-100 mb-6 overflow-hidden shadow-sm">
                    <?php if($d['produk_foto1'] == ""){ ?>
                        <img src="gambar/sistem/produk.png" class="w-full h-full object-cover opacity-30 grayscale">
                    <?php } else { ?>
                        <img src="gambar/produk/<?php echo $d['produk_foto1']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <?php } ?>

                    <div class="absolute inset-0 bg-earth/20 opacity-0 group-hover:opacity-100 transition-all duration-500 flex items-center justify-center gap-4">
                        <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>" class="w-10 h-10 bg-white flex items-center justify-center text-earth hover:bg-gold hover:text-white transition-all shadow-lg">
                            <i class="fa fa-eye"></i>
                        </a>
                        <a href="keranjang_masukkan.php?id=<?php echo $d['produk_id']; ?>&redirect=katalog" class="w-10 h-10 bg-earth text-white flex items-center justify-center hover:bg-gold transition-all shadow-lg">
                            <i class="fa fa-shopping-cart"></i>
                        </a>
                    </div>
                </div>

                <div class="text-center px-4">
                    <h4 class="font-serif text-xl text-earth mb-3 italic">
                        <a href="produk_detail.php?id=<?php echo $d['produk_id']; ?>" class="hover:text-gold transition-colors italic font-bold">
                            <?php echo $d['produk_nama']; ?>
                        </a>
                    </h4>
                    <p class="text-gold font-bold text-sm tracking-widest">Rp <?php echo number_format($d['produk_harga']); ?></p>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
