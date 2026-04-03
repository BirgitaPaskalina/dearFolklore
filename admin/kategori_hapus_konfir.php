<?php include 'header.php'; ?>

<div class="max-w-xl mx-auto py-20 text-center">
    <div class="mb-12">
        <div class="w-20 h-20 bg-red-50 text-red-400 rounded-full flex items-center justify-center mx-auto mb-8 animate-pulse">
            <i class="fa fa-trash text-3xl"></i>
        </div>
        <h1 class="font-serif text-3xl tracking-widest uppercase font-bold text-earth">Hapus Kategori?</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-4 leading-relaxed">
            Data kategori akan dihapus secara permanen. <br>
            Produk yang menggunakan kategori ini mungkin akan kehilangan referensinya.
        </p>
    </div>

    <?php
    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE kategori_id='$id'");
    while($d = mysqli_fetch_array($data)){
    ?>
    <div class="bg-white border border-gray-100 p-10 mb-12 shadow-sm italic text-earth font-serif text-2xl tracking-wide">
        "<?php echo $d['kategori_nama']; ?>"
    </div>

    <div class="flex flex-col md:flex-row gap-6 justify-center">
        <a href="kategori_hapus.php?id=<?php echo $d['kategori_id']; ?>"
           class="bg-red-500 text-white px-12 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-red-600 transition-all shadow-lg active:scale-95">
            Konfirmasi Hapus
        </a>
        <a href="kategori.php"
           class="bg-gray-100 text-earth px-12 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gray-200 transition-all">
            Kembali
        </a>
    </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
