<footer class="bg-earth text-white/90 pt-16 pb-10 mt-24 border-t border-gold/20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col items-center text-center">

                <div class="mb-6">
                    <img src="gambar/sistem/logo.png" alt="Dear Folklore" class="h-20 w-auto mx-auto">
                </div>

                <h2 class="font-serif text-3xl tracking-[5px] font-bold uppercase mb-2 text-gold">Dear Folklore</h2>
                <p class="font-serif italic text-base opacity-60 mb-10">"When fairytales become jewelry"</p>

                <div class="flex flex-wrap justify-center gap-x-10 gap-y-4 mb-10">
                    <a href="produk.php" class="text-tiny tracking-[2px] uppercase font-bold hover:text-gold transition-colors">Koleksi</a>
                    <a href="tentangkami.php" class="text-tiny tracking-[2px] uppercase font-bold hover:text-gold transition-colors">Cerita Kami</a>
                    <a href="mailto:support@dearfolklore.com?subject=Pengaduan Layanan" class="text-tiny tracking-[2px] uppercase font-bold hover:text-gold transition-colors underline decoration-gold/30">Layanan Pengaduan</a>
                </div>

                <div class="flex space-x-10 mb-12">
                    <a href="https://instagram.com/dearfolklore.jewelry" target="_blank" class="text-2xl opacity-60 hover:opacity-100 hover:text-gold transition-all"><i class="fa fa-instagram"></i></a>
                    <a href="https://tiktok.com/@dearfolklore" target="_blank" class="text-2xl opacity-60 hover:opacity-100 hover:text-white transition-all"><i class="fa fa-music"></i></a>
                    <a href="https://pinterest.com/dearfolklore" target="_blank" class="text-2xl opacity-60 hover:opacity-100 hover:text-red-500 transition-all"><i class="fa fa-pinterest"></i></a>
                </div>

                <div class="w-full max-w-xl border-t border-white/5 pt-8">
                    <p class="text-[10px] tracking-[4px] uppercase opacity-40 font-semibold leading-relaxed">
                        &copy; <?php echo date('Y'); ?> DEAR FOLKLORE JEWELRY BOUTIQUE.<br class="md:hidden"> ALL RIGHTS RESERVED.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://api.whatsapp.com/send?phone=6283824523422&text=Halo Dear Folklore, saya tertarik dengan koleksi Anda."
       class="fixed bottom-8 right-8 w-14 h-14 bg-[#25d366] text-white rounded-full flex items-center justify-center text-3xl shadow-2xl hover:scale-110 active:scale-95 transition-all z-[9999]"
       target="_blank">
        <i class="fa fa-whatsapp"></i>
    </a>

    <script src="assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script>
        // Global Password Toggle Logic (Point 7)
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
