<?php include 'header.php'; ?>

<div class="max-w-2xl">
    <div class="mb-10">
        <a href="kategori.php" class="text-[10px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>
        <h1 class="font-serif text-3xl tracking-widest uppercase font-bold text-earth">Edit Kategori</h1>
    </div>

    <?php
    $id = $_GET['id'];
    $data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE kategori_id='$id'");
    while($d = mysqli_fetch_array($data)){
    ?>
    <form action="kategori_update.php" method="post" class="bg-white border border-gray-100 shadow-sm p-10 space-y-8">
        <input type="hidden" name="id" value="<?php echo $d['kategori_id']; ?>">
        <div class="space-y-2 group">
            <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Nama Kategori</label>
            <input type="text" name="kategori" value="<?php echo $d['kategori_nama']; ?>" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all">
        </div>

        <div class="pt-6 text-right">
            <button type="submit" class="bg-earth text-white px-10 py-4 text-[10px] tracking-[3px] uppercase font-bold hover:bg-gold transition-all shadow-md active:scale-95">
                Update Kategori
            </button>
        </div>
    </form>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
