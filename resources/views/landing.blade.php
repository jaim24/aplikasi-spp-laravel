<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TK Damhil DWP UNG - Cerdas, Ceria, Berakhlak Mulia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Fredoka+One&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Poppins', sans-serif;
        }
        .font-fredoka {
            font-family: 'Fredoka One', cursive;
        }
        .hero-bg {
            background-image: linear-gradient(to right, rgba(255, 243, 205, 0.9), rgba(255, 243, 205, 0.9)), url('https://placehold.co/1920x1080/a0aec0/ffffff?text=Anak-Anak+Ceria');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <!-- Anda bisa mengganti ini dengan file logo Anda -->
                <img src="https://placehold.co/40x40/34D399/FFFFFF?text=TKD" alt="Logo TK Damhil" class="h-10 w-10">
                <div class="text-xl font-bold text-gray-800">
                    <span class="text-green-500">TK DAMHIL</span> DWP UNG
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-6">
                 <a href="#about" class="text-gray-600 hover:text-green-500">Tentang Kami</a>
                 <a href="#programs" class="text-gray-600 hover:text-green-500">Program</a>
                 <a href="#gallery" class="text-gray-600 hover:text-green-500">Galeri</a>
            </div>
            <div>
                @if (Route::has('login'))
                    <div class="space-x-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full text-sm transition duration-300">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-bold py-2 px-4 rounded-full text-sm transition duration-300">Log in</a>
                        @endauth
                    </div>
                @endif
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-bg py-20 md:py-32">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-fredoka text-green-600 mb-4">Membangun Generasi Emas</h1>
            <p class="text-xl text-gray-700 mb-8 max-w-3xl mx-auto">Selamat datang di TK Damhil DWP UNG, tempat terbaik untuk awal perjalanan pendidikan anak Anda yang penuh keceriaan dan pembelajaran.</p>
            <a href="#programs" class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-10 rounded-full text-lg transition duration-300 shadow-lg">
                <i class="fas fa-star mr-2"></i>Lihat Program Kami
            </a>
        </div>
    </section>

     <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-2 text-gray-800">Tentang <span class="text-yellow-500">TK Damhil</span></h2>
            <p class="text-gray-500 mb-10">Cerdas, Ceria, dan Berakhlak Mulia</p>
            <p class="max-w-4xl mx-auto text-gray-600 text-lg">
                Kami adalah lembaga pendidikan anak usia dini yang berdedikasi untuk memberikan lingkungan belajar yang aman, menyenangkan, dan merangsang perkembangan potensi setiap anak. Dengan kurikulum yang inovatif dan para pengajar yang berpengalaman, kami siap mengantarkan putra-putri Anda menjadi generasi yang percaya diri dan siap menghadapi masa depan.
            </p>
        </div>
    </section>

    <!-- Programs Section -->
    <section id="programs" class="py-20 bg-green-50">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-10 text-gray-800">Program Unggulan Kami</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Program 1 -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-5xl text-yellow-500 mb-4"><i class="fas fa-brain"></i></div>
                    <h3 class="text-xl font-bold mb-2">Pembelajaran Interaktif</h3>
                    <p class="text-gray-600">Menggunakan metode belajar sambil bermain yang merangsang kreativitas dan kemampuan berpikir kritis anak.</p>
                </div>
                <!-- Program 2 -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="text-5xl text-green-500 mb-4"><i class="fas fa-seedling"></i></div>
                    <h3 class="text-xl font-bold mb-2">Pendidikan Karakter</h3>
                    <p class="text-gray-600">Menanamkan nilai-nilai akhlak mulia, kemandirian, dan rasa hormat sejak usia dini.</p>
                </div>
                <!-- Program 3 -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                     <div class="text-5xl text-blue-500 mb-4"><i class="fas fa-palette"></i></div>
                    <h3 class="text-xl font-bold mb-2">Eksplorasi Seni & Kreativitas</h3>
                    <p class="text-gray-600">Memberikan ruang bagi anak untuk berekspresi melalui musik, tari, dan seni rupa.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">Galeri Kegiatan Kami</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <img src="https://placehold.co/400x300/a0aec0/ffffff?text=Bermain+Bersama" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                <img src="https://placehold.co/400x300/a0aec0/ffffff?text=Belajar+di+Kelas" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                <img src="https://placehold.co/400x300/a0aec0/ffffff?text=Olahraga+Pagi" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                <img src="https://placehold.co/400x300/a0aec0/ffffff?text=Karya+Seni" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6 text-center">
            <h3 class="text-2xl font-bold mb-4">TK Damhil DWP UNG</h3>
            <p class="mb-6">Jl. Contoh Alamat No. 123, Kota Gorontalo, Gorontalo</p>
            <div class="flex justify-center space-x-4">
                <a href="#" class="text-white hover:text-yellow-400"><i class="fab fa-facebook fa-2x"></i></a>
                <a href="#" class="text-white hover:text-yellow-400"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="#" class="text-white hover:text-yellow-400"><i class="fab fa-youtube fa-2x"></i></a>
            </div>
            <p class="mt-8 text-sm text-gray-400">&copy; 2024 TK Damhil DWP UNG. Dibuat dengan penuh cinta.</p>
        </div>
    </footer>

</body>
</html>

