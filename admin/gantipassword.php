<?php include 'header.php'; ?>

<div class="max-w-xl">
    <div class="mb-10">
        <h1 class="font-serif text-3xl tracking-widest uppercase font-bold text-earth">Keamanan Akun</h1>
        <p class="text-xs tracking-[3px] uppercase opacity-40 italic mt-2">Perbarui kata sandi akses pengelola Anda</p>
    </div>

    <?php
    if(isset($_GET['alert'])){
        if($_GET['alert'] == "sukses"){
            echo "<div class='mb-8 p-4 bg-green-50 border border-green-100 text-green-700 text-[11px] tracking-wider text-center uppercase font-bold'>Password Berhasil Diganti</div>";
        }
    }
    ?>

    <form action="gantipassword_act.php" method="post" class="bg-white border border-gray-100 shadow-sm p-10 space-y-8">
        <div class="space-y-2 group">
            <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40 group-focus-within:text-gold transition-colors">Password Baru</label>
            <input type="password" name="pass" required class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="••••••••">
        </div>

        <div class="pt-6">
            <button type="submit" class="w-full bg-earth text-white py-4 text-[10px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-lg active:scale-95">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
