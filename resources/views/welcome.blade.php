<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPROUTIFY - Monitoring Bibit Tanaman</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">
    
    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
    
<body class="font-[Poppins] bg-white text-black">
    <!-- Flying Leaves -->
    <img src="assets/img/leaf1.png" class="flying-leaf" style="top: 10%; animation-delay: 0s;">
    <img src="assets/img/leaf2.png" class="flying-leaf" style="top: 20%; animation-delay: 5s;">
    <img src="assets/img/leaf3.png" class="flying-leaf" style="top: 30%; animation-delay: 10s;">
    <!-- Daun-daun terbang -->
    <img src="{{ asset('assets/img/leaf1.png') }}" class="leaf-float leaf1 w-10">
    <img src="{{ asset('assets/img/leaf2.png') }}" class="leaf-float leaf2 w-12">
    <img src="{{ asset('assets/img/leaf3.png') }}" class="leaf-float leaf3 w-9">

    <!-- Navbar - Always visible but transparent in hero section -->
    <nav id="mainNav">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-green-600 hover:text-green-700 transition-colors duration-300">SPROUTIFY</div>
            <div class="flex items-center space-x-4">
                <button onclick="window.location.href='{{ route('login.form') }}'" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300 transform hover:scale-105">Sign In</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative mx-auto w-full h-screen px-4 py-8 flex flex-col items-center justify-center">
        <div id="particles-hero" class="particles-container"></div>
        <div class="sprout-container rounded-3xl border-[40px] border-white border-solid overflow-hidden h-full max-h-full p-6 flex flex-col items-center justify-between relative" 
            style="background: linear-gradient(rgba(255,255,255,0.2), rgba(255,255,255,0.6)), url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=2670&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') center/cover no-repeat;">
            <div class="bg-text floating">SPROUTIFY</div> 
            <div class="hero-content" style="z-index: 30;">
                <h1 class="text-2xl md:text-3xl font-light mb-4 animate__animated animate__fadeInDown">
                    Pantau Pertumbuhan Bibitmu
                </h1>
                <p class="text-sm md:text-base text-black mb-8 max-w-md mx-auto animate__animated animate__fadeIn animate__delay-1s">
                    Teknologi real-time untuk hasil panen optimal
                </p>
            </div>
        </div>

        <div class="sprout-animation growing">
            <img src="{{ asset('assets/img/sprout.png') }}" class="object-contain h-full" alt="Sprout Tree">
        </div>

        <!-- Scroll Down Indicator -->
        <div class="scroll-down animate__animated animate__fadeIn animate__delay-2s">Scroll Down</div>
    </div>

    <!-- Soil Section (Parallax + Reduced Height) -->
    <div class="relative h-[80vh] overflow-hidden" id="soilSection">
        <div class="absolute inset-0 bg-fixed bg-center bg-cover opacity-80" 
            style="background-image: url('https://images.unsplash.com/photo-1715766911065-83723bc00d2f?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDN8fHxlbnwwfHx8fHw%3D'); z-index: 0;">
        </div>
        <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-4">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-white drop-shadow-lg section-title">
                Memantau dari Akar hingga Pucuk
            </h2>
            <p class="text-xl md:text-2xl text-white max-w-2xl drop-shadow-md animate__animated">
                Sistem kami memberikan data lengkap tentang kondisi tanah dan pertumbuhan tanaman
            </p>
            <a href="{{ route('login.form') }}" class="glass-button animate__animated animate__pulse animate__infinite">
                Mulai Sekarang
            </a>
        </div>
    </div>

    <!-- Features -->
    <div class="py-20 bg-gray-100 relative min-h-screen" id="features">
        <div id="particles-features" class="particles-container"></div>
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-3xl font-bold text-center mb-12 text-black section-title">Apa yang Kami Tawarkan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">🌱</div>
                    <h3 class="text-xl font-bold mb-2 text-black">Monitoring Real-time</h3>
                    <p class="text-black">Pantau kondisi tanaman setiap saat dengan data sensor yang akurat</p>
                </div>
                <div class="feature-card p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">💧</div>
                    <h3 class="text-xl font-bold mb-2 text-black">Notifikasi Cerdas</h3>
                    <p class="text-black">Dapatkan peringatan ketika tanaman membutuhkan perhatian</p>
                </div>
                <div class="feature-card p-8 rounded-xl">
                    <div class="text-4xl mb-4 text-green-600">📊</div>
                    <h3 class="text-xl font-bold mb-2 text-black">Analisis Pertumbuhan</h3>
                    <p class="text-black">Lacak perkembangan tanaman dari waktu ke waktu</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="py-20 bg-gray-200 relative min-h-screen" id="team">
        <div id="particles-team" class="particles-container"></div>
        <div class="container mx-auto px-6 relative z-10">
            <h2 class="text-3xl font-bold text-center mb-12 text-black section-title">Tim Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="team-card feature-card p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-[#16a34a] bg-[#16a34a] team-img">
                        <img src="assets/img/omar.png" alt="M. Omar Wylie" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold mb-1 text-black">M. Omar Wylie</h3>
                    <p class="text-[#16a34a] mb-2">J0404231059</p>
                    <p class="text-black">Ketua Tim & UI/UX Designer</p>
                </div>
                <div class="team-card feature-card p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-[#16a34a] bg-[#16a34a] team-img">
                        <img src="assets/img/jere.png" alt="Jeremia Andreas.P" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold mb-1 text-black">Jeremia Andreas.P</h3>
                    <p class="text-[#16a34a] mb-2">J0404231074</p>
                    <p class="text-black">Spesialis Hardware</p>
                </div>
                <div class="team-card feature-card p-8 rounded-xl text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-[#16a34a] bg-[#16a34a] team-img">
                        <img src="assets/img/sarah.png" alt="Sarah Aninditya" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl font-bold mb-1 text-black">Sarah Aninditya</h3>
                    <p class="text-[#16a34a] mb-2">J0404231075</p>
                    <p class="text-black">Lead Web Developer</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-[#16a34a] text-white text-center py-4">
        <div class="container mx-auto px-6">
            <p>© 2025 SPROUTIFY. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('assets/js/welcome.js') }}"></script>
</body>
</html>