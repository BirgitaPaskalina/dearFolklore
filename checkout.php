<?php
session_start();
if(!isset($_SESSION['customer_status'])){
    header("location:masuk.php?alert=belum_masuk");
    exit();
}

if(!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0){
    header("location:keranjang.php");
    exit();
}

include 'header.php';

// Point 9: Ambil data pembeli untuk AUTOFILL
$id_customer = $_SESSION['customer_id'];
$customer = mysqli_query($koneksi, "SELECT * FROM customer WHERE customer_id='$id_customer'");
$c = mysqli_fetch_assoc($customer);
?>

<div class="bg-beige/10 py-16 md:py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="mb-12">
            <h1 class="font-serif text-4xl md:text-5xl text-earth italic font-bold mb-4 uppercase tracking-widest">Penyelesaian Pesanan</h1>
            <div class="w-24 h-1 bg-gold mb-8"></div>
        </div>

        <form action="checkout_act.php" method="post">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                <div class="lg:col-span-7 bg-white p-8 md:p-12 border border-gray-100 shadow-sm space-y-10">
                    <h3 class="font-serif text-2xl text-earth font-bold italic mb-6">Detail Penerima</h3>

                    <div class="space-y-8">
                        <div class="group">
                            <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1 group-focus-within:text-gold transition-all">Nama Lengkap</label>
                            <input type="text" name="nama" value="<?php echo $c['customer_nama']; ?>" required
                                   class="w-full bg-transparent border-b-2 border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all font-bold text-earth"
                                   maxlength="100" placeholder="Masukkan nama penerima..">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="group">
                                <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1">Email</label>
                                <input type="email" name="email" value="<?php echo $c['customer_email']; ?>" readonly
                                       class="w-full bg-gray-50 border-b-2 border-earth/5 py-3 text-btq opacity-50 cursor-not-allowed font-bold">
                            </div>
                            <div class="group">
                                <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1 group-focus-within:text-gold transition-all">No. Handphone</label>
                                <input type="number" name="hp" value="<?php echo $c['customer_hp']; ?>" required
                                       class="w-full bg-transparent border-b-2 border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all font-bold text-earth"
                                       maxlength="15" placeholder="08xxxx">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="group">
                                <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1">Provinsi</label>
                                <select name="provinsi" id="provinsi" required class="w-full bg-transparent border-b-2 border-earth/10 py-3 text-btq focus:outline-none focus:border-gold font-bold appearance-none">
                                    <option value="">Pilih Provinsi</option>
                                    <?php
                                    // Ambil data provinsi dari file rajaongkir helper
                                    include 'rajaongkir/rajaongkir.php';
                                    $provinsi = get_province();
                                    $data = json_decode($provinsi, true);
                                    if ($data && isset($data['data']) && is_array($data['data'])) {
                                        foreach ($data['data'] as $item) {
                                            $code = isset($item['code']) ? $item['code'] : '';
                                            $name = isset($item['name']) ? $item['name'] : '';
                                            if ($code !== '' && $name !== '') {
                                                echo "<option value='".htmlspecialchars($code, ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($name, ENT_QUOTES, 'UTF-8')."</option>";
                                            }
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="group">
                                <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1">Kota / Kabupaten</label>
                                <select name="kabupaten" id="kabupaten" required class="w-full bg-transparent border-b-2 border-earth/10 py-3 text-btq focus:outline-none focus:border-gold font-bold appearance-none">
                                    <option value="">Pilih Kota</option>
                                </select>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-tiny tracking-[2px] uppercase font-bold opacity-40 mb-1 group-focus-within:text-gold transition-all">Alamat Lengkap</label>
                            <textarea name="alamat" required class="w-full bg-transparent border-2 border-earth/10 p-4 text-btq focus:outline-none focus:border-gold transition-all h-32 leading-relaxed font-medium"
                                      placeholder="Nama Jalan, Blok, No. Rumah, RT/RW, Kecamatan.."><?php echo $c['customer_alamat']; ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-8 sticky top-40">
                    <div class="bg-earth text-white p-8 md:p-12 shadow-2xl">
                        <h3 class="font-serif text-2xl text-gold font-bold italic mb-8 border-b border-white/10 pb-4">Pesanan Anda</h3>

                        <div class="space-y-6 mb-10 max-h-[300px] overflow-y-auto pr-4">
                            <?php
                            $total = 0;
                            foreach($_SESSION['keranjang'] as $item){
                                $id = isset($item['produk']) ? $item['produk'] : '';
                                $jumlah = isset($item['jumlah']) && is_numeric($item['jumlah']) ? intval($item['jumlah']) : 0;
                                $produk = mysqli_query($koneksi,"SELECT * FROM produk WHERE produk_id='$id'");
                                $p = mysqli_fetch_assoc($produk);
                                if ($p && isset($p['produk_harga']) && is_numeric($p['produk_harga']) && $jumlah > 0) {
                                    $subtotal = $p['produk_harga'] * $jumlah;
                                    $total += $subtotal;
                                } else {
                                    $subtotal = 0;
                                }
                            ?>
                            <?php if ($p && isset($p['produk_nama']) && isset($p['produk_harga'])) { ?>
                            <div class="flex justify-between items-center text-btq">
                                <div class="italic opacity-80">
                                    <p class="font-bold"><?php echo $p['produk_nama']; ?></p>
                                    <p class="text-[10px] uppercase tracking-widest"><?php echo $jumlah; ?> x Rp <?php echo number_format($p['produk_harga']); ?></p>
                                </div>
                                <span class="font-bold text-gold">Rp <?php echo number_format($subtotal); ?></span>
                            </div>
                            <?php } ?>
                            <?php } ?>
                        </div>

                        <div class="border-t border-white/10 pt-6 space-y-4">
                            <div class="flex justify-between text-tiny uppercase tracking-widest opacity-60">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($total); ?></span>
                            </div>
                            <div class="flex justify-between items-center pt-4">
                                <span class="font-serif text-2xl italic font-bold">Total Bayar</span>
                                <span class="font-serif text-3xl font-bold text-gold">Rp <?php echo number_format($total); ?></span>
                            </div>
                            <input type="hidden" name="total_bayar" value="<?php echo $total; ?>">
                        </div>

                        <div class="pt-10">
                            <button type="submit" class="w-full bg-gold text-earth py-5 text-tiny tracking-[4px] uppercase font-bold hover:bg-white hover:text-earth transition-all shadow-xl active:scale-95 duration-500">
                                Buat Pesanan Sekarang
                            </button>
                            <p class="text-[10px] text-center opacity-40 mt-4 italic">* Dengan mengklik, Anda menyetujui syarat & ketentuan Dear Folklore.</p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Logic Dropdown Wilayah (Point 10)
    $(document).ready(function(){
        $('#provinsi').change(function(){
            var prov_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: 'rajaongkir/cek_kabupaten.php',
                data: 'prov_id=' + prov_id,
                success: function(response){
                    $('#kabupaten').html(response);
                }
            });
        });
    });
</script>

<?php include 'footer.php'; ?>
