<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPROUTIFY - Monitoring Bibit Tanaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 100vh;
            z-index: 10;
        }
        
        .sprout-stem {
            position: absolute;
            bottom: 0;
            top: 15%;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 100vh;
            z-index: 10;
        }
        
        .sprout-leaf {
            position: absolute;
            transform-origin: bottom center;
            z-index: 11;
        }
        
        .leaf-1 {
            width: 120px;
            bottom: 40vh;
            left: 65%;
            transform: translateX(-50%) rotate(-20deg);
            animation: leaf-sway-1 6s ease-in-out infinite alternate;
        }
        
        .leaf-2 {
            width: 150px;
            bottom: 50vh;
            left: 38%;
            transform: translateX(-50%) rotate(10deg);
            animation: leaf-sway-2 5.5s ease-in-out infinite alternate;
        }
        
        .leaf-3 {
            width: 100px;
            bottom: 30vh;
            left: 50%;
            transform: translateX(-50%) rotate(-15deg);
            animation: leaf-sway-3 7s ease-in-out infinite alternate;
        }
        
        .leaf-4 {
            width: 100px;
            top: 90vh;
            left: 50%;
            transform: translateX(-50%) rotate(-15deg);
            animation: leaf-sway-4 7s ease-in-out infinite alternate;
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
    </style>
</head>
<body class="font-sans bg-white">
    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-green-600">SPROUTIFY</div>
            <div class="flex items-center space-x-4">
                <!-- Dark Mode Toggle -->
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-gray-700"></div>
                </label>
                <!-- User/Sign In -->
                <button onclick="window.location.href='{{ route('login.form') }}'" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Sign In
                </button>

            </div>
            <button class="md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Hero Section with Image-based Sprout -->
    <div class="sprout-container bg-gradient-to-b from-sky-50 to-green-50">
        <!-- Background Text -->
        <div class="bg-text">SPROUTIFY</div>
        
        <!-- Image-based Sprout Animation -->
        <div class="sprout-animation">
            <!-- Stem (static image) -->
            <img src="{{ asset('assets/img/stem.png') }}" 
                 class="sprout-stem object-contain h-full"
                 alt="Plant stem">
                 
            <!-- Leaves (animated images) -->
            <img src="{{ asset('assets/img/leaf1.png') }}" 
                 class="sprout-leaf leaf-1 object-contain"
                 alt="Plant leaf 1">
                 
            <img src="{{ asset('assets/img/leaf2.png') }}" 
                 class="sprout-leaf leaf-2 object-contain"
                 alt="Plant leaf 2">
                 
            <img src="{{ asset('assets/img/leaf3.png') }}" 
                 class="sprout-leaf leaf-3 object-contain"
                 alt="Plant leaf 3">
            
            <img src="{{ asset('assets/img/leaf4.png') }}" 
            class="sprout-leaf leaf-3 object-contain"
            alt="Plant leaf 3">
        </div>
        
        <!-- Hero Content -->
        <div class="hero-content">
            <h1 class="text-2xl md:text-3xl font-light mb-4 text-green-800">Pantau Pertumbuhan<br>Bibitmu</h1>
            <p class="text-sm md:text-base text-gray-600 mb-8 max-w-md mx-auto">Teknologi real-time untuk hasil panen optimal</p>
            <a href="{{ route('login.form') }}" class="bg-green-600 text-white px-6 py-3 rounded-full text-sm font-medium hover:bg-green-700 transition inline-block">Mulai Sekarang</a>
        </div>
    </div>

    <!-- Soil Transition Section -->
    <div class="soil-bg">
        <img src="{{ asset('assets/img/soil-texture.jpg') }}" alt="Soil Texture" class="w-full h-full object-cover">
        <div class="soil-content">
            <div class="text-center px-6">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Memantau dari Akar hingga Pucuk</h2>
                <p class="text-xl max-w-3xl mx-auto">Sistem kami memberikan data lengkap tentang kondisi tanah dan pertumbuhan tanaman</p>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-gray-100">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">Apa yang Kami Tawarkan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">🌱</div>
                    <h3 class="text-xl font-bold mb-2">Monitoring Real-time</h3>
                    <p class="text-gray-700">Pantau kondisi tanaman Anda setiap saat dengan data sensor yang akurat</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">💧</div>
                    <h3 class="text-xl font-bold mb-2">Notifikasi Cerdas</h3>
                    <p class="text-gray-700">Dapatkan peringatan ketika tanaman membutuhkan perhatian</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="glass p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">📊</div>
                    <h3 class="text-xl font-bold mb-2">Analisis Pertumbuhan</h3>
                    <p class="text-gray-700">Lacak perkembangan tanaman Anda dari waktu ke waktu</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="py-20 bg-gray-200">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-12">People Behind the Scenes</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Person 1 -->
                <div class="glass p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-gray-300 overflow-hidden">
                        <!-- Placeholder for team member photo -->
                    </div>
                    <h3 class="text-xl font-bold mb-1">Muhammad Omar Wylie</h3>
                    <p class="text-green-600 mb-2">J0404231059</p>
                    <p class="text-gray-700">Pecinta tanaman sejak kecil</p>
                </div>
                
                <!-- Person 2 -->
                <div class="glass p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-gray-300 overflow-hidden">
                        <!-- Placeholder for team member photo -->
                    </div>
                    <h3 class="text-xl font-bold mb-1">Sarah Aninditya</h3>
                    <p class="text-green-600 mb-2">J0404231075</p>
                    <p class="text-gray-700">Ahli IoT dan sensor tanaman</p>
                </div>
                
                <!-- Person 3 -->
                <div class="glass p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full bg-gray-300 overflow-hidden">
                        <!-- Placeholder for team member photo -->
                    </div>
                    <h3 class="text-xl font-bold mb-1">Jeremia Andreas.P</h3>
                    <p class="text-green-600 mb-2">J0404231074</p>
                    <p class="text-gray-700">Spesialis pertumbuhan tanaman</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-8 bg-gray-800 text-white text-center">
        <div class="container mx-auto px-6">
            <p>© 2025 SPROUTIFY. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Show navbar when scrolling into soil section
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            const soilSection = document.querySelector('.soil-bg');
            const scrollPosition = window.scrollY;
            const soilPosition = soilSection.offsetTop;
            
            if (scrollY > soilPosition - window.innerHeight * 0.5) {
                nav.classList.add('visible');
            } else {
                nav.classList.remove('visible');
            }
            
            // Soil gradient effect
            if (scrollY > 0) {
                const depth = Math.min(scrollY / 10, 100);
                soilSection.style.background = `linear-gradient(to bottom, #f5f5f4 ${100-depth}%, #57534e)`;
            }
        });
    </script>
</body>
</html>