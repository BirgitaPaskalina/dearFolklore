<?php include 'header.php'; ?>

<div class="bg-beige/10 py-20 md:py-32 min-h-[80vh]">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto bg-white p-10 md:p-16 border border-gray-100 shadow-sm relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-gold"></div>

            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl md:text-4xl text-earth italic font-bold mb-4">Join Folklore</h2>
                <div class="w-16 h-px bg-gold mx-auto mb-6"></div>
                <p class="text-tiny tracking-[3px] uppercase opacity-40 font-bold italic">Daftar untuk mulai mengoleksi keajaiban</p>
            </div>

            <?php
            if(isset($_GET['alert'])){
                if($_GET['alert'] == "duplikat"){
                    echo "<div class='mb-8 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 text-xs font-bold uppercase tracking-widest text-center'>Email sudah terdaftar! Gunakan email lain.</div>";
                }
            }
            ?>

            <form action="daftar_act.php" method="post" class="grid grid-cols-1 md:grid-cols-2 gap-10" autocomplete="off">
                <div class="space-y-2 group">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold italic">Nama Lengkap *</label>
                    <input type="text" name="nama" required
                           class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="Sesuai KTP.." maxlength="100">
                </div>

                <div class="space-y-2 group">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold italic">Email Aktif *</label>
                    <input type="email" name="email" required
                           class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="example@mail.com" maxlength="100">
                </div>

                <div class="space-y-2 group">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold italic">No. HP / WhatsApp *</label>
                    <input type="number" name="hp" required
                           class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="Contoh: 08xxx atau 62xxx" maxlength="13">
                    <p class="text-[9px] opacity-30 italic">* Otomatis dikonversi ke format 08xx</p>
                </div>

                <div class="space-y-2 group relative">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold italic">Password *</label>
                    <input type="password" name="password" id="pass_daftar" required
                           class="w-full bg-transparent border-b border-earth/10 py-3 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="Minimal 5 Karakter" minlength="5" maxlength="50">
                    <button type="button" onclick="togglePassword('pass_daftar', this)" class="absolute right-0 bottom-3 text-earth/30 hover:text-gold">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>

                <div class="md:col-span-2 space-y-2 group">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold italic">Alamat Lengkap Pengiriman *</label>
                    <textarea name="alamat" required
                              class="w-full bg-transparent border border-earth/10 p-4 text-btq focus:outline-none focus:border-gold transition-all h-32 leading-relaxed"
                              placeholder="Jl. Nama Jalan, No. Rumah, RT/RW, Kec, Kab, Prov.."></textarea>
                </div>

                <div class="md:col-span-2 pt-6">
                    <button type="submit" class="w-full bg-earth text-white py-5 text-tiny tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95 duration-500">
                        Buat Akun Sekarang
                    </button>
                    <p class="text-center text-btq opacity-40 mt-8 italic">
                        Sudah punya akun? <a href="masuk.php" class="text-gold font-bold hover:underline">Klik di sini untuk Masuk</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
