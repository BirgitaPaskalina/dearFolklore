<?php include 'header.php'; ?>

<div class="bg-beige/30 py-10 md:py-16 text-center">
    <h1 class="font-serif text-3xl md:text-5xl tracking-widest uppercase font-bold text-earth mb-4">Konfirmasi Pembayaran</h1>
    <p class="text-xs md:text-sm tracking-[3px] uppercase opacity-60">Selesaikan transaksi keajaiban Anda</p>
</div>

<div class="container mx-auto px-4 py-12 md:py-20">
    <div class="max-w-5xl mx-auto">

        <?php
        $id_invoice = mysqli_real_escape_string($koneksi, $_GET['id']);
        $id_customer = $_SESSION['customer_id'];

        $data = mysqli_query($koneksi, "SELECT * FROM invoice WHERE invoice_customer='$id_customer' AND invoice_id='$id_invoice'");
        if(mysqli_num_rows($data) == 0){
            echo "<div class='text-center py-20 italic opacity-50'>Pesanan tidak ditemukan.</div>";
        } else {
            while($d = mysqli_fetch_array($data)){
        ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">

            <div class="lg:col-span-5 space-y-10">
                <div class="bg-white border border-gray-100 p-8 shadow-sm">
                    <h3 class="font-serif text-xl tracking-wide border-b border-earth/10 pb-4 mb-6">Informasi Rekening</h3>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="bg-blue-50 text-blue-600 px-3 py-1 rounded text-[10px] font-bold">BCA</div>
                            <div>
                                <p class="text-sm font-bold tracking-wider">1234567890</p>
                                <p class="text-[10px] uppercase opacity-40">A/N Dear Folklore Jewelry</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4 border-t border-gray-50 pt-6">
                            <div class="bg-amber-50 text-amber-600 px-3 py-1 rounded text-[10px] font-bold">MANDIRI</div>
                            <div>
                                <p class="text-sm font-bold tracking-wider">0987654321</p>
                                <p class="text-[10px] uppercase opacity-40">A/N Dear Folklore Jewelry</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-earth text-white p-8">
                    <p class="text-[9px] tracking-[3px] uppercase opacity-50 mb-2 font-bold">Total Tagihan (INV-00<?php echo $d['invoice_id']; ?>)</p>
                    <h2 class="font-serif text-3xl font-bold text-gold">Rp <?php echo number_format($d['invoice_total_bayar']); ?></h2>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white border border-gray-100 p-8 md:p-12 shadow-sm">
                    <h3 class="font-serif text-2xl tracking-wide mb-8">Unggah Bukti Transfer</h3>

                    <form action="customer_pembayaran_act.php" method="post" enctype="multipart/form-data" class="space-y-8">
                        <input type="hidden" name="id" value="<?php echo $d['invoice_id']; ?>">

                        <div class="space-y-4">
                            <label class="block text-[10px] tracking-[3px] uppercase font-bold opacity-40">Pilih Foto Struk / Screenshot</label>

                            <div class="relative group">
                                <label for="bukti_input" class="flex flex-col items-center justify-center w-full h-64 border-2 border-dashed border-beige hover:border-gold transition-colors cursor-pointer bg-beige/5 overflow-hidden">

                                    <div id="placeholder_content" class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i class="fa fa-cloud-upload text-3xl opacity-20 mb-3 group-hover:text-gold group-hover:opacity-100 transition-all"></i>
                                        <p class="text-[10px] tracking-widest uppercase opacity-40 font-bold text-center px-4">Klik untuk memilih file</p>
                                    </div>

                                    <img id="image_preview" src="#" alt="Preview" class="hidden w-full h-full object-contain p-2" />

                                </label>
                                <input type="file" id="bukti_input" name="bukti" class="hidden" required onchange="previewImage(this)" />
                            </div>

                            <button type="button" id="reset_button" onclick="resetPreview()" class="hidden text-[9px] tracking-[2px] uppercase font-bold text-red-400 hover:text-red-600 transition-colors">
                                <i class="fa fa-times mr-1"></i> Ganti Gambar
                            </button>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="w-full bg-earth text-white py-5 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all duration-500 shadow-xl active:scale-95">
                                Kirim Konfirmasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image_preview');
    const placeholder = document.getElementById('placeholder_content');
    const resetBtn = document.getElementById('reset_button');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
            resetBtn.classList.remove('hidden');
        }

        reader.readAsDataURL(input.files[0]);
    }
}

function resetPreview() {
    const input = document.getElementById('bukti_input');
    const preview = document.getElementById('image_preview');
    const placeholder = document.getElementById('placeholder_content');
    const resetBtn = document.getElementById('reset_button');

    input.value = "";
    preview.src = "#";
    preview.classList.add('hidden');
    placeholder.classList.remove('hidden');
    resetBtn.classList.add('hidden');
}
</script>

<?php include 'footer.php'; ?>
