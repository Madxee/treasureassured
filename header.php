<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treasure Assured Nigeria Limited | Trusted Solutions. Assured Results.</title>
    <meta name="description" content="Treasure Assured Nigeria Limited delivers reliable, secure, and professional services to individuals and businesses across Nigeria. Based in Abuja.">
    <link rel="icon" type="image/svg+xml" href="public/favicon.svg">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: {
                            DEFAULT: '#2D1E76',
                            50: '#F3F1FB',
                            100: '#E7E3F7',
                            200: '#CFCAF0',
                            300: '#B7B0E8',
                            400: '#9F97DF',
                            500: '#877DD7',
                            600: '#2D1E76',
                            700: '#24185E',
                            800: '#1B1247',
                            900: '#120C2F',
                        },
                        gold: {
                            DEFAULT: '#9CCC69',
                            50: '#F5FAF0',
                            100: '#ECF5E1',
                            200: '#D8ECC2',
                            300: '#C4E2A4',
                            400: '#ABD97C',
                            500: '#9CCC69',
                            600: '#7DA354',
                            700: '#5E7A3F',
                            800: '#3F522A',
                            900: '#1F2915',
                        },
                        'text-gray': '#6B7280',
                        'border-gray': '#E5E7EB',
                        'light-gray': '#F5F7FA',
                    },
                    fontFamily: {
                        display: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        card: '0 12px 40px rgba(45,30,118,0.08)',
                        'card-hover': '0 20px 60px rgba(45,30,118,0.12)',
                        'gold-glow': '0 4px 20px rgba(156,204,105,0.3)',
                    },
                    keyframes: {
                        "pulse-soft": {
                            "0%, 100%": { transform: "scale(1)" },
                            "50%": { transform: "scale(1.05)" },
                        },
                        "bounce-subtle": {
                            "0%, 100%": { transform: "translateY(0)" },
                            "50%": { transform: "translateY(-8px)" },
                        },
                        "orbit": {
                            "0%": { transform: "rotate(0deg) translateX(140px) rotate(0deg)" },
                            "100%": { transform: "rotate(360deg) translateX(140px) rotate(-360deg)" },
                        }
                    },
                    animation: {
                        "pulse-soft": "pulse-soft 2s ease-in-out infinite",
                        "bounce-subtle": "bounce-subtle 2s ease-in-out infinite",
                        "orbit": "orbit 20s linear infinite",
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Inter & Plus Jakarta Sans Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #ffffff;
            color: #2D1E76;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.875rem 2rem;
            background-color: #9CCC69;
            color: #2D1E76;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #ABD97C;
            transform: scale(1.02);
            box-shadow: 0 4px 20px rgba(156,204,105,0.3);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.875rem 2rem;
            border: 2px solid #2D1E76;
            color: #2D1E76;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 0.5rem;
            background-color: transparent;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #2D1E76;
            color: #ffffff;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.875rem 2rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 0.5rem;
            background-color: transparent;
            transition: all 0.3s ease;
        }
        .btn-ghost:hover {
            border-color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .section-label {
            color: #9CCC69;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 2.25rem;
            color: #2D1E76;
            line-height: 1.25;
            letter-spacing: -0.025em;
        }

        .section-title-light {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 2.25rem;
            color: #ffffff;
            line-height: 1.25;
            letter-spacing: -0.025em;
        }

        .card-base {
            background-color: #ffffff;
            border: 1px solid #E5E7EB;
            border-radius: 0.75rem;
            padding: 2rem;
            transition: all 0.4s ease;
        }
        .card-base:hover {
            transform: translateY(-0.25rem);
            box-shadow: 0 12px 40px rgba(45,30,118,0.08);
            border-color: rgba(156,204,105,0.5);
        }

        .input-field {
            width: 100%;
            padding: 0.875rem 1rem;
            background-color: #ffffff;
            border: 1px solid #E5E7EB;
            border-radius: 0.5rem;
            color: #2D1E76;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .input-field:focus {
            border-color: #9CCC69;
            box-shadow: 0 0 0 3px rgba(156,204,105,0.15);
        }

        .input-field-dark {
            width: 100%;
            padding: 0.875rem 1rem;
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 0.5rem;
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            outline: none;
            transition: all 0.2s ease;
        }
        .input-field-dark:focus {
            border-color: #9CCC69;
            box-shadow: 0 0 0 3px rgba(156,204,105,0.2);
        }
        .input-field-dark::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .duration-400 {
            transition-duration: 400ms;
        }

        .text-balance {
            text-wrap: balance;
        }
    </style>
</head>
<body class="min-h-screen bg-white">

    <!-- Navigation Header -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
        <div class="max-w-[1280px] mx-auto px-6 flex items-center justify-between h-20">
            <!-- Logo -->
            <a href="#home" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full overflow-hidden bg-white flex items-center justify-center border border-gold/30 shadow-sm">
                    <img src="public/logo.png" alt="Treasure Assured Logo" class="w-10 h-10 object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-base text-white leading-tight tracking-wide">
                        TREASURE ASSURED
                    </span>
                    <span class="font-body font-medium text-[11px] text-gold tracking-wider">
                        NIGERIA LIMITED
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="#home" class="nav-link relative font-body font-medium text-sm text-white/80 hover:text-white transition-colors pb-1 active-link" data-section="home">
                    Home
                    <span class="absolute bottom-0 left-0 h-0.5 bg-gold transition-all duration-300 w-full"></span>
                </a>
                <a href="#about" class="nav-link relative font-body font-medium text-sm text-white/80 hover:text-white transition-colors pb-1" data-section="about">
                    About
                    <span class="absolute bottom-0 left-0 h-0.5 bg-gold transition-all duration-300 w-0"></span>
                </a>
                <a href="#services" class="nav-link relative font-body font-medium text-sm text-white/80 hover:text-white transition-colors pb-1" data-section="services">
                    Services
                    <span class="absolute bottom-0 left-0 h-0.5 bg-gold transition-all duration-300 w-0"></span>
                </a>
                <a href="#book" class="nav-link relative font-body font-medium text-sm text-white/80 hover:text-white transition-colors pb-1" data-section="book">
                    Book Now
                    <span class="absolute bottom-0 left-0 h-0.5 bg-gold transition-all duration-300 w-0"></span>
                </a>
                <a href="#contact" class="nav-link relative font-body font-medium text-sm text-white/80 hover:text-white transition-colors pb-1" data-section="contact">
                    Contact
                    <span class="absolute bottom-0 left-0 h-0.5 bg-gold transition-all duration-300 w-0"></span>
                </a>
            </div>

            <!-- Desktop Actions -->
            <div class="hidden lg:flex items-center gap-3">
                <a href="tel:+2348061562112" class="flex items-center gap-2 text-white/80 hover:text-gold transition-colors font-body text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    Call Now
                </a>
                <a href="#book" class="btn-primary py-2.5 px-5 text-xs">
                    Book Appointment
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <button id="menu-btn" class="lg:hidden text-white p-2 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Navigation Overlay -->
    <div id="mobile-menu" class="fixed inset-0 z-40 bg-navy/98 backdrop-blur-xl flex flex-col items-center justify-center gap-8 lg:hidden hidden">
        <button id="close-menu-btn" class="absolute top-6 right-6 text-white p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
        <a href="#home" class="mobile-nav-link font-display font-semibold text-2xl text-white hover:text-gold transition-colors">Home</a>
        <a href="#about" class="mobile-nav-link font-display font-semibold text-2xl text-white hover:text-gold transition-colors">About</a>
        <a href="#services" class="mobile-nav-link font-display font-semibold text-2xl text-white hover:text-gold transition-colors">Services</a>
        <a href="#book" class="mobile-nav-link font-display font-semibold text-2xl text-white hover:text-gold transition-colors">Book Now</a>
        <a href="#contact" class="mobile-nav-link font-display font-semibold text-2xl text-white hover:text-gold transition-colors">Contact</a>
        <a href="tel:+2348061562112" class="flex items-center gap-2 text-gold font-body text-lg mt-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            0806 156 2112
        </a>
    </div>
