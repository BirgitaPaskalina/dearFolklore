<?php include 'header.php'; ?>

<div class="max-w-5xl mx-auto py-10">
    <div class="mb-12">
        <a href="produk.php" class="text-[11px] tracking-[2px] uppercase opacity-40 hover:opacity-100 transition-all flex items-center mb-4">
            <i class="fa fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>
        <h1 class="font-serif text-3xl md:text-4xl tracking-widest uppercase font-bold text-earth">Tambah Koleksi Baru</h1>
        <p class="text-sm tracking-[2px] uppercase opacity-40 italic mt-2">Pastikan semua field bertanda <span class="mandatory">*</span> terisi dengan benar</p>
    </div>

    <form action="produk_act.php" method="post" enctype="multipart/form-data" class="bg-white border border-gray-100 shadow-sm p-10 md:p-16 space-y-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40">Nama Produk <span class="mandatory">*</span></label>
                <input type="text" name="nama" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="Contoh: Kalung Emas 18K..">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40">Kategori <span class="mandatory">*</span></label>
                <select name="kategori" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold appearance-none">
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    $kat = mysqli_query($koneksi,"SELECT * FROM kategori ORDER BY kategori_nama ASC");
                    while($k = mysqli_fetch_array($kat)){
                        echo "<option value='".$k['kategori_id']."'>".$k['kategori_nama']."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40">Harga (Rp) <span class="mandatory">*</span></label>
                <input type="number" name="harga" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="0">
            </div>
            <div class="space-y-2 group">
                <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40">Berat (Gram) <span class="mandatory">*</span></label>
                <input type="number" name="berat" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="0">
            </div>
        </div>

        <div class="space-y-2 group">
            <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40">Deskripsi Produk <span class="mandatory">*</span></label>
            <textarea name="keterangan" required class="w-full bg-gray-50 border border-gray-100 p-6 text-sm focus:outline-none focus:border-gold transition-all h-48 leading-relaxed" placeholder="Tuliskan spesifikasi, bahan, dan detail lainnya.."></textarea>
        </div>

        <div class="pt-8 border-t border-gray-50">
            <label class="block text-[11px] tracking-[3px] uppercase font-bold opacity-40 mb-8 text-gold italic">Media Koleksi (Maks. 3 Foto)</label>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="space-y-4">
                    <p class="text-[10px] uppercase font-bold opacity-30">Foto Utama <span class="mandatory">*</span></p>
                    <div id="preview-box-1" class="hidden w-full aspect-square border border-gray-100 bg-gray-50 flex items-center justify-center overflow-hidden mb-4">
                        <img id="img-1" src="" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="foto1" required onchange="previewImage(this, 1)" class="text-xs file:bg-beige file:border-0 file:px-4 file:py-2 file:uppercase file:text-[9px] file:font-bold">
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] uppercase font-bold opacity-30">Foto Samping</p>
                    <div id="preview-box-2" class="hidden w-full aspect-square border border-gray-100 bg-gray-50 flex items-center justify-center overflow-hidden mb-4">
                        <img id="img-2" src="" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="foto2" onchange="previewImage(this, 2)" class="text-xs file:bg-beige file:border-0 file:px-4 file:py-2 file:uppercase file:text-[9px] file:font-bold">
                </div>

                <div class="space-y-4">
                    <p class="text-[10px] uppercase font-bold opacity-30">Foto Detail</p>
                    <div id="preview-box-3" class="hidden w-full aspect-square border border-gray-100 bg-gray-50 flex items-center justify-center overflow-hidden mb-4">
                        <img id="img-3" src="" class="w-full h-full object-cover">
                    </div>
                    <input type="file" name="foto3" onchange="previewImage(this, 3)" class="text-xs file:bg-beige file:border-0 file:px-4 file:py-2 file:uppercase file:text-[9px] file:font-bold">
                </div>
            </div>
        </div>

        <div class="pt-10">
            <button type="submit" class="w-full bg-earth text-white py-5 text-[12px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95 duration-500">
                Simpan Koleksi Baru
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(input, id) {
    const previewBox = document.getElementById('preview-box-' + id);
    const img = document.getElementById('img-' + id);

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            previewBox.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'footer.php'; ?>
