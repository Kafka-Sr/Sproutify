<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPROUTIFY - Monitoring Bibit Tanaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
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
            top: 59.5%;
            left: 50%;
            transform: translate(-50%, -50%) scale(1);
            width: 580px;
            height: auto;
            z-index: 10;
            transition: all 0.5s ease;
        }
        
        /* Text */
        .hero-content {
            position: relative;
            z-index: 20;
            margin-top: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            text-align: center;
            padding: 1rem;
            padding-top: 20vh;
        }

        .hero-content h1 {
            color: #1a1a1a;
            font-weight: 700;
            font-size: 2rem;
            line-height: 1.2;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            margin-bottom: 0.5rem;
            letter-spacing: 0.5em;
        }

        .hero-content p {
            color: #333333;
            font-weight: 500;
            font-size: 1.5rem;
            text-shadow: 0.5px 0.5px 1px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            margin: 0 auto 2rem;
        }
  
        /* SPROUTIFY title */
        .bg-text {
            position: absolute;
            transform: translate(-50%, -50%);
            font-size: 10vw;
            font-weight: 900;
            color: rgba(255, 255, 255, 0.8);
            text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.3);
            z-index: 1;
            white-space: nowrap;
            letter-spacing: 0.2em;
            transition: all 0.5s ease;
        }
        
        /* Glassmorphism Button */
        .glass-button {
            display: inline-block;
            padding: 15px 30px;
            font-size: 1.5rem;
            background-color: rgba(255, 255, 255, 0.2);
            color:rgb(255, 255, 255);
            text-align: center;
            text-decoration: none;
            border-radius: 20px;
            font-weight: 600;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
            margin-top: 5rem;
        }

        .glass-button:hover {
            background-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .glass-button:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 255, 0, 0.5);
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
                    
        /* Navbar */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 50;
            background-color: #16a34a;
            background-color: transparent;
            transition: background-color 0.3s ease, backdrop-filter 0.3s ease;
        }

        /* Glassmorphism navbar after scroll */
        nav.scrolled {
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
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
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.2));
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
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.2));
        }

        /* Variasi untuk daun berbeda */
        .leaf1 { top: 50px; left: -60px; animation-delay: 0s; }
        .leaf2 { top: 100px; left: -80px; animation-delay: 3s; }
        .leaf3 { top: 150px; left: -100px; animation-delay: 6s; }

        @keyframes pulseSprout {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.05); }
        }

        .feature-card {
            background-color: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            transition: all 0.5s ease;
            transform: translateY(20px);
            opacity: 0;
        }

        .feature-card.animate {
            transform: translateY(0);
            opacity: 1;
        }

        .feature-card:hover {
            background-color: rgba(200, 255, 200, 0.4);
            transform: translateY(-5px) scale(1.03);
        }
        
        .feature-card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover {
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.15);
        }

        /* Particle containers */
        .particles-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Adjust z-index for content in sections with particles */
        .hero-content, 
        .soil-content,
        .features-content,
        .team-content {
            position: relative;
            z-index: 10;
        }

        /* Make sure particles don't interfere with clickable elements */
        #particles-hero, #particles-features, #particles-team {
            pointer-events: none;
        }

        /* Team Card Animation */
        .team-card {
            transition: all 0.5s ease;
            transform: translateY(20px);
            opacity: 0;
        }

        .team-card.animate {
            transform: translateY(0);
            opacity: 1;
        }

        .team-card:hover .team-img {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .team-img {
            transition: all 0.5s ease;
        }

        /* Growing Animation for Sprout */
        @keyframes grow {
            0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }

        .growing {
            animation: grow 1.5s ease-out forwards;
        }

        /* Floating Animation */
        @keyframes floating {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        /* Scroll Down Indicator */
        .scroll-down {
            position: absolute;
            bottom: 120px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 30;
            color: white;
            font-size: 14px;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
        }

        .scroll-down::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 2px;
            height: 30px;
            background: white;
            animation: scrollDown 1.5s infinite;
        }

        @keyframes scrollDown {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(20px); opacity: 0; }
        }

        /* Section Title Animation */
        .section-title {
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: #16a34a;
            transition: width 0.5s ease;
        }

        .section-title.animate::after {
            width: 100%;
        }
    </style>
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
    <div class="py-20 bg-gray-100" id="features">
        <div id="particles-features" class="particles-container"></div>
        <div class="container mx-auto px-6">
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
    <div class="py-20 bg-gray-200" id="team">
        <div id="particles-team" class="particles-container"></div>
        <div class="container mx-auto px-6">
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

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
    // Common particle configuration
    const particleConfig = {
        "particles": {
            "number": {
                "value": 40,  // Fewer particles for better performance
                "density": {
                    "enable": true,
                    "value_area": 800
                }
            },
            "color": {
                "value": "#16a34a"
            },
            "shape": {
                "type": "circle",
                "stroke": {
                    "width": 0,
                    "color": "#000000"
                }
            },
            "opacity": {
                "value": 0.3,
                "random": true,
                "anim": {
                    "enable": false,
                    "speed": 1,
                    "opacity_min": 0.1,
                    "sync": false
                }
            },
            "size": {
                "value": 3,
                "random": true,
                "anim": {
                    "enable": false,
                    "speed": 40,
                    "size_min": 0.1,
                    "sync": false
                }
            },
            "line_linked": {
                "enable": true,
                "distance": 150,
                "color": "#16a34a",
                "opacity": 0.2,
                "width": 1
            },
            "move": {
                "enable": true,
                "speed": 1,  // Slower movement
                "direction": "none",
                "random": true,
                "straight": false,
                "out_mode": "out",
                "bounce": false
            }
        },
        "interactivity": {
            "detect_on": "canvas",
            "events": {
                "onhover": {
                    "enable": true,
                    "mode": "grab"
                },
                "onclick": {
                    "enable": false  // Disable click interaction for multiple instances
                },
                "resize": true
            },
            "modes": {
                "grab": {
                    "distance": 140,
                    "line_linked": {
                        "opacity": 0.5
                    }
                }
            }
        },
        "retina_detect": true
    };

    // Initialize particles for each section
    document.addEventListener('DOMContentLoaded', function() {
        // Hero section particles
        if (document.getElementById('particles-hero')) {
            particlesJS('particles-hero', {
                ...particleConfig,
                particles: {
                    ...particleConfig.particles,
                    color: { value: "#ffffff" },  // White particles for hero
                    opacity: { value: 0.5 }  // More visible on hero
                }
            });
        }

        // Features section particles
        if (document.getElementById('particles-features')) {
            particlesJS('particles-features', particleConfig);
        }

        // Team section particles
        if (document.getElementById('particles-team')) {
            particlesJS('particles-team', {
                ...particleConfig,
                particles: {
                    ...particleConfig.particles,
                    number: { value: 30 }  // Fewer particles for team section
                }
            });
        }

        // Navbar Scroll Effect
        window.addEventListener('scroll', function () {
            const navbar = document.getElementById('mainNav');
            const soilSection = document.getElementById('soilSection');
            const soilSectionTop = soilSection.offsetTop;
            
            if (window.scrollY > soilSectionTop - 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll animations
        const animateOnScroll = function() {
            const sectionTitles = document.querySelectorAll('.section-title');
            const featureCards = document.querySelectorAll('.feature-card');
            const teamCards = document.querySelectorAll('.team-card');
            
            sectionTitles.forEach(title => {
                const titlePosition = title.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if(titlePosition < screenPosition) {
                    title.classList.add('animate');
                }
            });
            
            featureCards.forEach((card, index) => {
                const cardPosition = card.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if(cardPosition < screenPosition) {
                    setTimeout(() => {
                        card.classList.add('animate');
                    }, index * 200);
                }
            });
            
            teamCards.forEach((card, index) => {
                const cardPosition = card.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if(cardPosition < screenPosition) {
                    setTimeout(() => {
                        card.classList.add('animate');
                    }, index * 200);
                }
            });
        };

        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll();

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Hero section floating effect
        const bgText = document.querySelector('.bg-text');
        if (bgText) {
            window.addEventListener('scroll', function() {
                const scrollPosition = window.scrollY;
                bgText.style.transform = `translate(-50%, calc(-50% + ${scrollPosition * 0.2}px))`;
            });
        }
    });
    </script>
</body>
</html>