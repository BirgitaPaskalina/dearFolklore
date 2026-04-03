<?php include 'header.php'; ?>
<div class="bg-beige/20 py-16 md:py-24">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <?php include 'customer_sidebar.php'; ?>

            <main class="lg:col-span-9">
                <div class="bg-white border border-gray-100 p-10 md:p-16 shadow-sm">
                    <h3 class="font-serif text-2xl text-earth mb-8 italic">Keamanan Akun</h3>

                    <?php if(isset($_GET['alert']) && $_GET['alert'] == "sukses") { ?>
                        <div class="mb-8 p-4 bg-green-50 border border-green-100 text-green-700 text-[10px] tracking-widest uppercase font-bold text-center">Password Berhasil Diperbarui</div>
                    <?php } ?>

                    <form action="customer_password_act.php" method="post" class="max-w-md space-y-8">
                        <div class="space-y-2 group">
                            <label class="block text-[9px] tracking-[3px] uppercase font-bold opacity-40">Password Baru</label>
                            <input type="password" name="password" required minlength="5" class="w-full bg-transparent border-b border-earth/10 py-3 text-sm focus:outline-none focus:border-gold transition-all" placeholder="••••••••">
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="bg-earth text-white px-10 py-4 text-[10px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all shadow-xl active:scale-95">Update Password</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
