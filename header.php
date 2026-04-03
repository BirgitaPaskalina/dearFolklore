<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dear Folklore - Boutique Jewelry</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: '#b8944d',
                        sage: '#7d8f78',
                        earth: '#332d1d', // Dibuat lebih kontras (lebih gelap)
                        beige: '#d1cfbb',
                        softwhite: '#fcfbf7',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="assets/bower_components/font-awesome/css/font-awesome.min.css">

    <style>
        body { font-size: 16px; } /* Ukuran font global diperbesar */
        .text-tiny { font-size: 13px; }
        .text-btq { font-size: 15px; }
        .input-standard { height: 50px; border-radius: 0; }

        /* Hilangkan Background Logo */
        .logo-container img {
            background: transparent !important;
            mix-blend-mode: multiply; /* Membantu transparansi jika bg putih */
        }
    </style>

    <?php
    include 'koneksi.php';
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    ?>
</head>
<body class="bg-softwhite text-earth font-sans antialiased">

    <nav class="fixed top-0 left-0 right-0 bg-white/95 backdrop-blur-md z-[1000] border-b border-gray-100">
        <div class="container mx-auto px-4 md:px-10">
            <div class="relative flex items-center justify-between h-24 md:h-36">

                <div class="flex-shrink-0 z-10 logo-container">
                    <a href="index.php">
                        <img src="gambar/sistem/logo.png" alt="Dear Folklore" class="h-20 md:h-32 w-auto transition-all duration-300 transform hover:scale-105">
                    </a>
                </div>

                <div class="hidden md:flex absolute inset-0 items-center justify-center pointer-events-none">
                    <div class="flex space-x-12 pointer-events-auto">
                        <a href="index.php" class="text-tiny tracking-[4px] uppercase font-bold text-earth hover:text-gold transition-colors">Beranda</a>
                        <a href="produk.php" class="text-tiny tracking-[4px] uppercase font-bold text-earth hover:text-gold transition-colors">Koleksi</a>
                        <a href="tentangkami.php" class="text-tiny tracking-[4px] uppercase font-bold text-earth hover:text-gold transition-colors">Cerita</a>
                    </div>
                </div>

                <div class="flex items-center space-x-5 md:space-x-8 z-10">
                    <a href="keranjang.php" class="relative group text-earth hover:text-gold transition-colors">
                        <i class="fa fa-shopping-bag text-2xl md:text-3xl"></i>
                        <?php if(isset($_SESSION['keranjang']) && count($_SESSION['keranjang']) > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-gold text-white text-[10px] w-6 h-6 flex items-center justify-center rounded-full shadow-md font-bold">
                            <?php echo count($_SESSION['keranjang']); ?>
                        </span>
                        <?php endif; ?>
                    </a>

                    <?php if(isset($_SESSION['customer_status'])): ?>
                        <a href="customer.php" class="text-earth hover:text-gold transition-colors">
                            <i class="fa fa-user-o text-2xl md:text-3xl"></i>
                        </a>
                    <?php else: ?>
                        <a href="masuk.php" class="hidden md:block text-tiny tracking-[2px] uppercase font-bold text-earth hover:text-gold transition-colors">Masuk</a>
                    <?php endif; ?>

                    <button class="md:hidden text-3xl p-2" onclick="toggleMobileMenu()">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-nav" class="hidden md:hidden bg-white border-t border-gray-50 py-10 px-8 space-y-8 shadow-2xl">
            <a href="index.php" class="block text-btq tracking-[3px] uppercase font-bold text-earth">Beranda</a>
            <a href="produk.php" class="block text-btq tracking-[3px] uppercase font-bold text-earth">Koleksi</a>
            <a href="tentangkami.php" class="block text-btq tracking-[3px] uppercase font-bold text-earth">Cerita Kami</a>
            <hr class="border-gray-100">
            <?php if(!isset($_SESSION['customer_status'])): ?>
                <a href="masuk.php" class="block text-btq tracking-[3px] uppercase font-bold text-gold">Masuk / Daftar</a>
            <?php else: ?>
                <a href="customer.php" class="block text-btq tracking-[3px] uppercase font-bold text-gold">Akun Saya</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="h-24 md:h-36"></div>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-nav');
            menu.classList.toggle('hidden');
        }
    </script>
