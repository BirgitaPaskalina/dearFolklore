<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Admin Login - Dear Folklore</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { gold: '#e0b970', sage: '#93a78d', earth: '#655935', beige: '#dad9ca' },
                    fontFamily: { serif: ['"Playfair Display"', 'serif'], sans: ['Montserrat', 'sans-serif'] }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="assets/bower_components/font-awesome/css/font-awesome.min.css">
</head>
<body class="bg-beige/30 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <div class="text-center mb-12">
            <img src="gambar/sistem/logo.png" alt="Logo" class="h-24 mx-auto mb-6 opacity-80">
            <h1 class="font-serif text-3xl tracking-[4px] uppercase font-bold text-earth">Management</h1>
            <p class="text-[10px] tracking-[3px] uppercase opacity-50 mt-2 italic">Official Admin Gateway</p>
        </div>

        <?php
        if(isset($_GET['alert'])){
            $msg = "";
            $class = "bg-red-50 text-red-700 border-red-100";
            if($_GET['alert'] == "gagal"){ $msg = "Login Gagal! Username atau Password salah."; }
            else if($_GET['alert'] == "logout"){ $msg = "Anda telah berhasil keluar."; $class = "bg-green-50 text-green-700 border-green-100"; }
            else if($_GET['alert'] == "belum_login"){ $msg = "Sesi berakhir. Silakan login kembali."; }

            if($msg != "") echo "<div class='mb-8 p-4 border text-[11px] tracking-wider text-center $class'>$msg</div>";
        }
        ?>

        <div class="bg-white p-10 shadow-2xl border border-gray-100 rounded-sm">
            <form action="periksa_login.php" method="POST" class="space-y-8">
                <div>
                    <label class="block text-[10px] tracking-[3px] uppercase font-bold mb-3 opacity-40">Username Access</label>
                    <input type="text" name="username" required class="w-full bg-transparent border-b border-gray-200 py-3 focus:outline-none focus:border-gold transition-colors text-sm" placeholder="Admin ID">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[3px] uppercase font-bold mb-3 opacity-40">Secret Password</label>
                    <input type="password" name="password" required class="w-full bg-transparent border-b border-gray-200 py-3 focus:outline-none focus:border-gold transition-colors text-sm" placeholder="••••••••">
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-earth text-white py-4 text-[11px] tracking-[4px] uppercase font-bold hover:bg-gold transition-all duration-500 shadow-lg active:scale-95">
                        Authorize Entry
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-12 text-center">
            <a href="index.php" class="text-[9px] tracking-[3px] uppercase opacity-40 hover:opacity-100 hover:text-gold transition-all">
                <i class="fa fa-long-arrow-left mr-2"></i> Return to Storefront
            </a>
        </div>
    </div>

</body>
</html>
