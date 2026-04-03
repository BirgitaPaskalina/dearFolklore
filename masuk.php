<?php include 'header.php'; ?>

<div class="bg-beige/10 py-20 md:py-32 min-h-[80vh] flex items-center">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto bg-white p-10 md:p-16 border border-gray-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gold"></div>

            <div class="text-center mb-12">
                <h2 class="font-serif text-3xl md:text-4xl text-earth italic font-bold mb-4">Welcome Back</h2>
                <div class="w-16 h-px bg-gold mx-auto mb-6"></div>
                <p class="text-tiny tracking-[3px] uppercase opacity-40 font-bold">Masuk ke Akun Anda</p>
            </div>

            <?php
            if(isset($_GET['alert'])){
                if($_GET['alert'] == "gagal"){
                    echo "<div class='mb-8 p-4 bg-red-50 border-l-4 border-red-400 text-red-700 text-xs font-bold uppercase tracking-widest'>Login Gagal! Cek email & password.</div>";
                }else if($_GET['alert'] == "belum_masuk"){
                    echo "<div class='mb-8 p-4 bg-amber-50 border-l-4 border-amber-400 text-amber-700 text-xs font-bold uppercase tracking-widest'>Silakan login terlebih dahulu.</div>";
                }else if($_GET['alert'] == "logout"){
                    echo "<div class='mb-8 p-4 bg-sage/20 border-l-4 border-sage text-earth text-xs font-bold uppercase tracking-widest'>Anda telah berhasil keluar.</div>";
                }else if($_GET['alert'] == "daftar"){
                    echo "<div class='mb-8 p-4 bg-sage/20 border-l-4 border-sage text-earth text-xs font-bold uppercase tracking-widest'>Pendaftaran sukses! Silakan login.</div>";
                }
            }
            ?>

            <form action="masuk_act.php" method="post" class="space-y-8" autocomplete="off">
                <div class="space-y-2 group">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors italic">Email Address</label>
                    <input type="email" name="email" required
                           class="w-full bg-transparent border-b border-earth/10 py-4 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="yourname@email.com"
                           maxlength="100"> </div>

                <div class="space-y-2 group relative">
                    <label class="block text-tiny tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors italic">Password</label>
                    <input type="password" name="password" id="pass_login" required
                           class="w-full bg-transparent border-b border-earth/10 py-4 text-btq focus:outline-none focus:border-gold transition-all"
                           placeholder="••••••••"
                           maxlength="50"> <button type="button" onclick="togglePassword('pass_login', this)" class="absolute right-0 bottom-4 text-earth/30 hover:text-gold transition-colors">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-earth text-white py-5 text-tiny tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95">
                        Sign In
                    </button>
                </div>

                <div class="text-center pt-8 border-t border-gray-50">
                    <p class="text-btq opacity-40 italic mb-4">Belum memiliki akun?</p>
                    <a href="daftar.php" class="text-tiny tracking-[3px] uppercase font-bold text-gold hover:text-earth transition-colors border-b border-gold/20 pb-1">Buat Akun Baru</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
