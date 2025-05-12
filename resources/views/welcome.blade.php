<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPROUTIFY - Monitoring Bibit Tanaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        };
        
    </script>
    
    <style>
         /* Sprout Container */
        .sprout-container {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }
        
        /* Image-based Sprout Animation */
            .sprout-animation {
                position: absolute;
                top: 70%;
                left: 50%;
                transform: translate(-50%, -50%) scale(1); /* Initial state */
                width: 600px;
                height: auto;
                z-index: 10;
                animation: pulseSprout 4s ease-in-out infinite;
                }


            .hero-content {
                position: relative;
                z-index: 20;
                margin-top: -60px; /* sesuaikan dengan ukuran pohon baru */
                text-align: center;
                backdrop-filter: blur(3px);
                padding: 1rem;
            }

            .hero-content h1 {
                font-weight: 700; /* teks lebih tebal */
                font-size: 2.75rem;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3); /* efek border/outline gelap */
            }

            .hero-content p {
                font-weight: 500;
                font-size: 1.5rem;
                text-shadow: 0.5px 0.5px 1px rgba(0, 0, 0, 0.2); /* sedikit shadow */
            }

            .bg-text {
                font-size: 10rem;
                font-weight: 900;
                color: rgba(0, 0, 0, 0.07);
                text-align: center;
                z-index: 1;
                position: relative;
            }
        

            /* Background Text */
            .bg-text {
                position: absolute;
                top: 25%;
                left: 50%;
                transform: translate(-50%, -50%);
                font-size: 15vw;
                font-weight: 900;
                color: rgba(0, 0, 0, 0.1);
                z-index: 1;
                white-space: nowrap;
            }
            
            /* Content */
            .hero-content {
                position: relative;
                z-index: 20;
                text-align: center;
                padding-top: 20vh;
            }
            
            /* Animations */
            @keyframes leaf-sway-1 {
                0% { transform: translateX(-50%) rotate(-25deg); }
                100% { transform: translateX(-50%) rotate(-15deg); }
            }
            
            @keyframes leaf-sway-2 {
                0% { transform: translateX(-50%) rotate(5deg); }
                100% { transform: translateX(-50%) rotate(20deg); }
            }
            
            @keyframes leaf-sway-3 {
                0% { transform: translateX(-50%) rotate(-20deg); }
                100% { transform: translateX(-50%) rotate(-5deg); }
            }
            
            /* Soil Transition Effect */
            .soil-bg {
                background: linear-gradient(to bottom, #f5f5f4, #57534e);
                height: 200vh;
                position: relative;
            }
            
            .soil-content {
                position: sticky;
                top: 0;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
            }
            
            /* Glassmorphism Effect */
            .glass {
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.18);
            }
            
            /* Hidden Navbar Initially */
            nav {
                transform: translateY(-100%);
                transition: transform 0.3s ease;
            }
            
            nav.visible {
                transform: translateY(0);
            }
            <style>
            html {
                scroll-behavior: smooth;
            }

        /* Flying Leaf Animation */
        .flying-leaf {
            position: absolute;
            left: -150px;
            width: 80px;
            opacity: 0.8;
            animation: fly-across 15s linear infinite;
            z-index: 50;
            pointer-events: none;
        }

            @keyframes fly-across {
                0% {
                    transform: translateX(0) rotate(0deg) translateY(0);
                    opacity: 0;
                }
                10% {
                    opacity: 1;
                }
                50% {
                    transform: translateX(50vw) rotate(20deg) translateY(10vh);
                }
                100% {
                    transform: translateX(100vw) rotate(45deg) translateY(-5vh);
                    opacity: 0;
                }
                }
                @keyframes floatLeaf {
            0% {
                transform: translateX(0) translateY(0) rotate(0deg);
                opacity: 1;
            }
            50% {
                transform: translateX(50vw) translateY(20px) rotate(45deg);
                opacity: 0.8;
            }
            100% {
                transform: translateX(100vw) translateY(40px) rotate(90deg);
                opacity: 0;
            }
            }

            .leaf-float {
            position: absolute;
            top: 0;
            animation: floatLeaf 12s linear infinite;
            pointer-events: none;
            z-index: 20;
            }

            /* Variasi untuk daun berbeda */
            .leaf1 { top: 50px; left: -60px; animation-delay: 0s; }
            .leaf2 { top: 100px; left: -80px; animation-delay: 3s; }
            .leaf3 { top: 150px; left: -100px; animation-delay: 6s; }
            .leaf4 { top: 200px; left: -120px; animation-delay: 9s; }

            @keyframes pulseSprout {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1); }
            }
            .sprout-animation {
            animation: pulseSprout 4s ease-in-out infinite;
            }
            @keyframes pulseSprout {
        0%, 100% { transform: translate(-50%, -50%) scale(1); }
        50% { transform: translate(-50%, -50%) scale(1.05); }
        }

        .glass {
            background-color: rgba(255, 255, 255, 0.4); /* semi transparan */
            backdrop-filter: blur(10px); /* efek kaca */
            transition: background-color 0.3s ease, transform 0.3s ease;
            }

            .glass:hover {
            background-color: rgba(200, 255, 200, 0.4); /* warna hijau muda transparan */
            transform: translateY(-5px);
            }
        .glass {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            .glass:hover {
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
            }


     </style>
     
    </style>


    </head>
    
        <body class="font-sans bg-white text-black dark:bg-gray-900 dark:text-white transition duration-300">
            <!-- Flying Leaves -->
        <img src="assets/img/leaf1.png" class="flying-leaf" style="top: 10%; animation-delay: 0s;">
        <img src="assets/img/leaf2.png" class="flying-leaf" style="top: 20%; animation-delay: 5s;">
        <img src="assets/img/leaf3.png" class="flying-leaf" style="top: 30%; animation-delay: 10s;">
        <!-- Daun-daun terbang -->
        <img src="{{ asset('assets/img/leaf1.png') }}" class="leaf-float leaf1 w-10">
        <img src="{{ asset('assets/img/leaf2.png') }}" class="leaf-float leaf2 w-12">
        <img src="{{ asset('assets/img/leaf3.png') }}" class="leaf-float leaf3 w-9">



    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
         <div class="text-2xl font-bold text-green-600 dark:text-green-400">SPROUTIFY</div>
         <div class="flex items-center space-x-4">
             <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" id="darkToggle" class="sr-only peer">
                  <div class="w-12 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-[26px] peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-700">
                  </div>
                  <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform duration-300 peer-checked:translate-x-6"></div>
             </label>
              <button onclick="window.location.href='{{ route('login.form') }}'" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Sign In</button>
         </div>
     </div>
    </nav>


    <!-- Hero Section -->
    <div class="sprout-container bg-gradient-to-b from-sky-50 to-green-50 dark:from-gray-800 dark:to-green-900">
        <div class="bg-text">SPROUTIFY</div>
        
        <!-- Gambar pohon utuh -->
        <div class="sprout-animation">
            <img src="{{ asset('assets/img/sprout.png') }}" class="object-contain h-full" alt="Sprout Tree">
        </div>

        <div class="hero-content">
            <h1 class="text-2xl md:text-3xl font-light mb-4 text-green-800 dark:text-green-300">
                Pantau Pertumbuhan<br>Bibitmu
            </h1>
            <p class="text-sm md:text-base text-black dark:text-gray-300 mb-8 max-w-md mx-auto">
                Teknologi real-time untuk hasil panen optimal
            </p>
            <a href="{{ route('login.form') }}" class="bg-green-600 text-white px-6 py-3 rounded-full text-sm font-medium hover:bg-green-700 transition inline-block">
                Mulai Sekarang
            </a>
        </div>
    </div>


    <!-- Soil Section -->
    <div class="soil-bg dark:bg-gradient-to-b dark:from-gray-900 dark:to-black relative">
        <img src="{{ asset('assets/img/soil-texture2.jpg')}}" alt="Soil" class="w-full h-full object-cover opacity-30 dark:opacity-10 absolute inset-0">
        <div class="soil-content absolute inset-0 flex flex-col items-center justify-center" style="top: 25%;">
            <h2 class="text-5xl md:text-6xl font-bold mb-4 text-white dark:text-white">Memantau dari Akar hingga Pucuk</h2>
            <p class="text-2xl text-white dark:text-gray-300">Sistem kami memberikan data lengkap tentang kondisi tanah dan pertumbuhan tanaman</p>
        </div>
    </div>

    <!-- Features -->
    <div class="py-20 bg-gray-100 dark:bg-gray-800">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12 text-black dark:text-white">Apa yang Kami Tawarkan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">🌱</div>
                    <h3 class="text-xl font-bold mb-2 text-black dark:text-white">Monitoring Real-time</h3>
                    <p class="text-black dark:text-gray-300">Pantau kondisi tanaman Anda setiap saat dengan data sensor yang akurat</p>
                </div>
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">💧</div>
                    <h3 class="text-xl font-bold mb-2 text-black dark:text-white">Notifikasi Cerdas</h3>
                    <p class="text-black dark:text-gray-300">Dapatkan peringatan ketika tanaman membutuhkan perhatian</p>
                </div>
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">📊</div>
                    <h3 class="text-xl font-bold mb-2 text-black dark:text-white">Analisis Pertumbuhan</h3>
                    <p class="text-black dark:text-gray-300">Lacak perkembangan tanaman Anda dari waktu ke waktu</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="py-20 bg-gray-200 dark:bg-gray-900">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12 text-black dark:text-white">People Behind the Scenes</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass p-8 rounded-xl text-center">
                <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-green-500">
                    <img src="assets/img/omar.jpeg" alt="Muhammad Omar Wylie" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-bold mb-1 text-black dark:text-white">Muhammad Omar Wylie</h3>
                <p class="text-green-600 mb-2">J0404231059</p>
                <p class="text-black dark:text-gray-300">Team Leader, UI/UX Designer</p>
            </div>
            <div class="glass p-8 rounded-xl text-center">
                <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-green-500">
                    <img src="assets/img/sarah almet2.jpeg"Sarah Aninditya" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-bold mb-1 text-black dark:text-white">Sarah Aninditya</h3>
                <p class="text-green-600 mb-2">J0404231075</p>
                <p class="text-black dark:text-gray-300">Lead Web Application Developer</p>
            </div>
            <div class="glass p-8 rounded-xl text-center">
                <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-green-500">
                    <img src="assets/img/jeremia.jpeg" alt="Jeremia Andreas.P" class="w-full h-full object-cover">
                </div>
                <h3 class="text-xl font-bold mb-1 text-black dark:text-white">Jeremia Andreas.P</h3>
                <p class="text-green-600 mb-2">J0404231074</p>
                <p class="text-black dark:text-gray-300">Lead Hardware Engineer</p>
            </div>
        </div>
    </div>
</div>


    <!-- Footer -->
    <footer class="py-8 bg-gray-800 dark:bg-black text-white text-center">
        <div class="container mx-auto px-6">
            <p>© 2025 SPROUTIFY. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Navbar animation on scroll
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            const soilSection = document.querySelector('.soil-bg');
            if (scrollY > soilSection.offsetTop - window.innerHeight * 0.5) {
                nav.classList.add('visible');
            } else {
                nav.classList.remove('visible');
            }
        });

        // Dark mode toggle with localStorage
        const toggle = document.getElementById('darkToggle');
        const html = document.documentElement;
        const savedTheme = localStorage.getItem('theme');

        if (savedTheme === 'dark') {
            html.classList.add('dark');
            toggle.checked = true;
        } else {
            html.classList.remove('dark');
            toggle.checked = false;
        }

        toggle.addEventListener('change', function () {
            if (this.checked) {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        });
    </script>
</body>
</html>
