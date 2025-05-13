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