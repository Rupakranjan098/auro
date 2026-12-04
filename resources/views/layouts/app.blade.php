<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color" content="#041411">
    <title>@yield('title', \App\Models\Setting::get('seo_meta_title', 'AURA Restaurant – Luxury Fine Dining & Gourmet Cuisine'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('seo_meta_description', 'Experience luxurious dining with artisanal North Indian, Tandoori grills, and decadent desserts at AURA Restaurant.'))">
    <meta name="keywords" content="@yield('meta_keywords', \App\Models\Setting::get('seo_keywords', 'aura restaurant, fine dining, luxury food, best tandoor, cocktails'))">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Search Console Verification -->
    @if(\App\Models\Setting::get('google_search_console'))
    <meta name="google-site-verification" content="{{ \App\Models\Setting::get('google_search_console') }}">
    @endif

    <!-- OpenGraph / Social Meta -->
    <meta property="og:type" content="restaurant.restaurant">
    <meta property="og:title" content="@yield('title', 'AURA Restaurant – Luxury Fine Dining')">
    <meta property="og:description" content="@yield('meta_description', 'Indulge in a royal culinary journey surrounded by plush emerald velvet decor.')">
    <meta property="og:image" content="{{ asset('images/aura/logo.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/aura/favicon.png') }}">

    <!-- Theme Init Script (Locked to Luxury Dark Theme) -->
    <script>
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,900;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS with Dark Mode -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            950: '#041310',
                            900: '#07241e',
                            850: '#0a2e26',
                            800: '#0e3d33',
                            700: '#145346',
                            600: '#1c6e5e',
                            500: '#268d79',
                        },
                        gold: {
                            100: '#faf5e4',
                            200: '#f5e8be',
                            300: '#edd58f',
                            400: '#e2be5f',
                            500: '#d4af37', // signature metallic gold
                            600: '#b89228',
                            700: '#94721d',
                            800: '#755819',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom Luxury Styling (Dark & Light Mode) -->
    <style>
        /* iOS and Android Safe Area and Touch Optimization */
        :root {
            --sat: env(safe-area-inset-top, 0px);
            --sar: env(safe-area-inset-right, 0px);
            --sab: env(safe-area-inset-bottom, 0px);
            --sal: env(safe-area-inset-left, 0px);
        }

        html {
            -webkit-tap-highlight-color: transparent;
            touch-action: manipulation;
        }

        /* Prevent iOS Safari auto-zoom on input focus (Safari triggers zoom if font < 16px) */
        @media screen and (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }

        /* Momentum scrolling on iOS WebKit */
        .no-scrollbar, [class*="overflow-x-auto"], [class*="overflow-y-auto"] {
            -webkit-overflow-scrolling: touch;
        }

        /* Safe area helpers */
        .pb-safe {
            padding-bottom: max(1rem, env(safe-area-inset-bottom, 0px));
        }
        .bottom-safe {
            bottom: calc(1rem + env(safe-area-inset-bottom, 0px));
        }

        /* Dark Theme Default */
        html.dark body {
            background-color: #041411;
            color: #e5edea;
        }
        /* Light Theme */
        html:not(.dark) body {
            background-color: #faf8f2;
            color: #07241e;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .gold-gradient-text {
            background: linear-gradient(135deg, #faecc1 0%, #dfba5c 40%, #c59b27 75%, #8a6512 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        html:not(.dark) .gold-gradient-text {
            background: linear-gradient(135deg, #c49a2a 0%, #9e7514 50%, #684c07 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-gold {
            background: linear-gradient(135deg, #dfba5c 0%, #c49a2a 50%, #9e7514 100%);
            color: #051915;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 18px rgba(212, 175, 55, 0.28);
            border: 1px solid rgba(250, 236, 193, 0.4);
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #faecc1 0%, #dfba5c 45%, #b88d22 100%);
            box-shadow: 0 6px 24px rgba(212, 175, 55, 0.45);
            transform: translateY(-2px);
            color: #03130f;
        }
        .btn-outline-gold {
            border: 1px solid rgba(212, 175, 55, 0.6);
            color: #f5e8be;
            background: rgba(14, 61, 51, 0.25);
            transition: all 0.3s ease;
        }
        html:not(.dark) .btn-outline-gold {
            border: 1.5px solid #0e3d33;
            color: #0e3d33;
            background: rgba(255, 255, 255, 0.7);
        }
        .btn-outline-gold:hover {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(212, 175, 55, 0.08) 100%);
            border-color: #f5e8be;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(212, 175, 55, 0.15);
        }
        html:not(.dark) .btn-outline-gold:hover {
            background: #0e3d33;
            border-color: #0e3d33;
            color: #ffffff;
        }
        .glass-card {
            background: rgba(7, 36, 30, 0.7);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.18);
        }
        html:not(.dark) .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(14, 61, 51, 0.12);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        }
        .glass-card:hover {
            border-color: rgba(212, 175, 55, 0.35);
        }
        .nav-underline-active {
            position: relative;
        }
        .nav-underline-active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            right: 0;
            height: 2.5px;
            background: #d4af37;
            border-radius: 2px;
        }

        /* Floating Island Capsule Navbar Styling */
        .floating-navbar {
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
        }
        html.dark .floating-navbar {
            background-color: rgba(4, 20, 17, 0.95) !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.6) !important;
        }
        html:not(.dark) .floating-navbar {
            background-color: rgba(255, 255, 255, 0.98) !important;
            border: 1.5px solid rgba(7, 36, 30, 0.18) !important;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08) !important;
        }

        /* Floating Nav Links (100% High Contrast) */
        html.dark .floating-nav-link {
            color: #e5edea !important;
            font-weight: 700 !important;
        }
        html.dark .floating-nav-link:hover,
        html.dark .floating-nav-link.active-link {
            color: #d4af37 !important;
        }
        html:not(.dark) .floating-nav-link {
            color: #06221b !important;
            font-weight: 700 !important;
        }
        html:not(.dark) .floating-nav-link:hover,
        html:not(.dark) .floating-nav-link.active-link {
            color: #94721d !important;
        }

        /* Floating Nav Control Buttons */
        html.dark .floating-nav-btn {
            background-color: #0c2f26 !important;
            border: 1px solid rgba(212, 175, 55, 0.4) !important;
            color: #e2be5f !important;
        }
        html:not(.dark) .floating-nav-btn {
            background-color: #f1f5f9 !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #06221b !important;
        }
    </style>

    <!-- Schema.org JSON-LD Structured Data for LocalBusiness & Restaurant -->
    <script type="application/ld+json">
    {
      "{{ '@' }}context": "https://schema.org",
      "{{ '@' }}type": "Restaurant",
      "name": "{{ \App\Models\Setting::get('restaurant_name', 'AURA Restaurant') }}",
      "image": "{{ asset('images/aura/logo.jpg') }}",
      "address": {
        "{{ '@' }}type": "PostalAddress",
        "streetAddress": "{{ \App\Models\Setting::get('restaurant_address', 'Plot 42, Emerald Promenade') }}",
        "addressLocality": "Central City",
        "addressCountry": "IN"
      },
      "telephone": "{{ \App\Models\Setting::get('restaurant_phone', '+91 98765 43210') }}",
      "servesCuisine": ["North Indian", "Mughlai", "Tandoori", "Gourmet Continental"],
      "priceRange": "₹₹₹",
      "openingHours": "Mo-Su 11:30-23:30",
      "menu": "{{ url('/menu') }}",
      "acceptsReservations": "True"
    }
    </script>

    <!-- Google Analytics 4 (GA4) -->
    @php $gaId = \App\Models\Setting::get('google_analytics_id'); @endphp
    @if($gaId)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ $gaId }}');
    </script>
    @endif
</head>
<body class="flex flex-col min-h-screen selection:bg-gold-500 selection:text-emerald-950">

    <!-- Top Announcement Bar (Theme Aware) -->
    <div class="dark:bg-[#020e0b] bg-[#f8f6ef] dark:border-gold-500/20 border-amber-200/60 border-b py-2 px-4 text-xs tracking-wider transition-colors duration-300">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4 dark:text-gray-300 text-[#07241e] font-medium">
                <span class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-gold-500"></i> {{ \App\Models\Setting::get('opening_hours', 'Mon – Sun: 11:30 AM – 11:30 PM') }}</span>
                <span class="hidden md:inline text-gold-500/40">|</span>
                <span class="hidden md:flex items-center gap-1.5"><i class="fa-solid fa-location-dot text-gold-500"></i> {{ \App\Models\Setting::get('restaurant_address', 'Plot 42, Emerald Promenade, Central Boulevard') }}</span>
            </div>
            <div class="flex items-center gap-4 dark:text-gray-300 text-[#07241e] font-medium">
                <a href="tel:{{ \App\Models\Setting::get('restaurant_phone', '+919876543210') }}" class="dark:text-gold-300 text-gold-600 hover:text-gold-500 flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-phone text-xs text-gold-500"></i> {{ \App\Models\Setting::get('restaurant_phone', '+91 98765 43210') }}
                </a>
                <span class="text-gold-500/40">|</span>
                <a href="{{ route('admin.login') }}" class="text-xs dark:text-gray-400 text-gray-600 hover:text-gold-500 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-shield-halved text-gold-500"></i> Staff Portal
                </a>
            </div>
        </div>
    </div>

    <!-- Floating Island Pill Navigation Bar (Craft by Code Capsule Style) -->
    <header class="sticky top-3 z-40 px-4 sm:px-6 w-full max-w-7xl mx-auto transition-all duration-300">
        <div class="floating-navbar rounded-full px-5 sm:px-7 py-2.5 sm:py-3 flex items-center justify-between backdrop-blur-xl transition-all duration-300">
            
            <!-- Exact Brand Logo (From Reference Image: AURA + Fork + Wave + RESTAURANT) -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group flex-shrink-0" aria-label="AURA Restaurant Home">
                <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Restaurant" class="h-10 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 filter drop-shadow">
            </a>

            <!-- Desktop Nav Links in Center -->
            <nav class="hidden lg:flex items-center gap-7 text-xs font-bold uppercase tracking-[0.16em]">
                <a href="{{ route('home') }}" class="floating-nav-link relative py-1.5 transition-colors {{ request()->routeIs('home') ? 'nav-underline-active active-link' : '' }}">Home</a>
                <a href="{{ route('menu') }}" class="floating-nav-link relative py-1.5 transition-colors flex items-center gap-1.5 {{ request()->routeIs('menu', 'digital-menu') ? 'nav-underline-active active-link' : '' }}">
                    <i class="fa-solid fa-qrcode text-[10px] text-gold-400"></i> Digital Menu
                </a>
                <a href="{{ route('about') }}" class="floating-nav-link relative py-1.5 transition-colors {{ request()->routeIs('about') ? 'nav-underline-active active-link' : '' }}">Our Story</a>
                <a href="{{ route('contact') }}" class="floating-nav-link relative py-1.5 transition-colors {{ request()->routeIs('contact') ? 'nav-underline-active active-link' : '' }}">Contact</a>
                <a href="{{ route('review.page') }}" class="floating-nav-link relative py-1.5 transition-colors flex items-center gap-1.5 {{ request()->routeIs('review.*') ? 'nav-underline-active active-link' : '' }}">
                    <i class="fa-solid fa-star text-[10px] text-gold-400"></i> Reviews
                </a>
                @if(session()->has('dining_table_number'))
                <span class="px-2.5 py-1 rounded-full bg-emerald-950 text-gold-400 border border-gold-500/40 text-[10px] font-black uppercase tracking-wider flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span> Table {{ session('dining_table_number') }}
                </span>
                @endif
            </nav>

            <!-- Action Controls: Cart + Book Table + Mobile Menu -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                <!-- Circular Cart Button -->
                @php $cartCount = array_sum(array_column(session('cart', []), 'quantity')); @endphp
                <a href="{{ route('cart') }}" class="floating-nav-btn relative w-10 h-10 rounded-full transition-all flex items-center justify-center shadow-inner flex-shrink-0" title="View Dining Cart">
                    <i class="fa-solid fa-bag-shopping text-sm"></i>
                    <span id="cart-badge" class="absolute -top-1 -right-1 bg-gradient-to-r from-gold-400 to-gold-600 text-emerald-950 text-[10px] font-black w-4 h-4 rounded-full flex items-center justify-center shadow-md {{ $cartCount > 0 ? '' : 'hidden' }}">
                        {{ $cartCount }}
                    </span>
                </a>

                <!-- Reserve Table Button (Capsule Style) -->
                <button onclick="openReservationModal()" class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full btn-gold text-xs font-serif font-bold uppercase tracking-[0.14em] shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex-shrink-0">
                    <i class="fa-regular fa-calendar-check text-xs"></i> BOOK TABLE
                </button>

                <!-- Mobile Hamburger Button (Clean 3-bar icon matching craft by code) -->
                <button onclick="toggleMobileMenu()" class="floating-nav-btn lg:hidden w-10 h-10 rounded-full flex flex-col items-center justify-center gap-1.5 p-2 focus:outline-none transition shadow-sm" aria-label="Toggle Navigation">
                    <span class="w-5 h-0.5 dark:bg-gray-200 bg-gray-800 rounded-full transition-all duration-300" id="hb-line-1"></span>
                    <span class="w-5 h-0.5 dark:bg-gray-200 bg-gray-800 rounded-full transition-all duration-300" id="hb-line-2"></span>
                    <span class="w-5 h-0.5 dark:bg-gray-200 bg-gray-800 rounded-full transition-all duration-300" id="hb-line-3"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Floating Drawer (Matches Capsule Island) -->
        <div id="mobile-menu" class="hidden lg:hidden mt-2.5 rounded-3xl dark:bg-[#041411]/95 bg-white/95 backdrop-blur-xl border dark:border-gold-500/30 border-gray-200 p-6 space-y-3 shadow-2xl transition-all">
            <a href="{{ route('home') }}" class="block dark:text-gray-200 text-[#07241e] hover:text-gold-500 py-2 border-b dark:border-emerald-900/50 border-gray-100 text-sm font-semibold">Home</a>
            <a href="{{ route('menu') }}" class="block dark:text-gray-200 text-[#07241e] hover:text-gold-500 py-2 border-b dark:border-emerald-900/50 border-gray-100 text-sm font-semibold flex items-center justify-between">
                <span><i class="fa-solid fa-qrcode text-gold-400 mr-2"></i> Digital Menu</span>
                @if(session()->has('dining_table_number'))
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-900 text-emerald-300">Table {{ session('dining_table_number') }}</span>
                @endif
            </a>
            <a href="{{ route('about') }}" class="block dark:text-gray-200 text-[#07241e] hover:text-gold-500 py-2 border-b dark:border-emerald-900/50 border-gray-100 text-sm font-semibold">Our Story &amp; Ambience</a>
            <a href="{{ route('contact') }}" class="block dark:text-gray-200 text-[#07241e] hover:text-gold-500 py-2 border-b dark:border-emerald-900/50 border-gray-100 text-sm font-semibold">Contact Us</a>
            <a href="{{ route('review.page') }}" class="block dark:text-gray-200 text-[#07241e] hover:text-gold-500 py-2 border-b dark:border-emerald-900/50 border-gray-100 text-sm font-semibold flex items-center gap-2">
                <i class="fa-solid fa-star text-gold-400 text-xs"></i> Customer Reviews &amp; QR
            </a>
            <button onclick="openReservationModal(); toggleMobileMenu();" class="w-full mt-3 py-3 rounded-full btn-gold text-center text-xs uppercase tracking-wider font-bold shadow-lg">
                <i class="fa-regular fa-calendar-check mr-2"></i> Book A Table
            </button>
        </div>
    </header>

    <!-- Global Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-800/80 border border-emerald-500 text-emerald-100 flex items-center justify-between shadow-lg">
            <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-gold-400"></i> {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif
        @if(session('error'))
        <div class="p-4 rounded-xl bg-red-900/80 border border-red-500 text-red-100 flex items-center justify-between shadow-lg">
            <span class="flex items-center gap-2"><i class="fa-solid fa-circle-exclamation text-red-300"></i> {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif
        @if(session('info'))
        <div class="p-4 rounded-xl bg-blue-900/70 border border-blue-400 text-blue-100 flex items-center justify-between shadow-lg">
            <span class="flex items-center gap-2"><i class="fa-solid fa-circle-info text-blue-300"></i> {{ session('info') }}</span>
            <button onclick="this.parentElement.remove()" class="text-blue-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Concierge Action with 'Need Help?' Pill (Matches Reference) -->
    @php $waNumber = \App\Models\Setting::get('restaurant_whatsapp', '919876543210'); @endphp
    <div id="whatsapp-floating-concierge" class="fixed right-4 sm:right-6 z-40 flex items-center gap-2 group transition-all duration-300" style="bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px));">
        <a href="https://wa.me/{{ $waNumber }}?text=Hello%20AURA%20Restaurant,%20I%20would%20like%20to%20inquire%20about%20table%20reservations%20and%20dining." 
           target="_blank" 
           rel="noopener"
           aria-label="WhatsApp Concierge"
           class="flex items-center gap-2.5">
            <span class="bg-white text-[#07241e] text-xs font-bold px-3.5 py-1.5 rounded-full shadow-2xl border border-gray-200 group-hover:scale-105 transition-transform flex items-center gap-1.5">
                Need Help?
            </span>
            <div class="bg-[#25D366] text-white p-3.5 rounded-full shadow-2xl group-hover:scale-110 transition-transform duration-300 flex items-center justify-center border-2 border-white/30">
                <i class="fa-brands fa-whatsapp text-2xl"></i>
            </div>
        </a>
    </div>

    <!-- Table Reservation Modal -->
    <div id="reservation-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/80 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div class="glass-card w-full max-w-lg rounded-t-3xl sm:rounded-2xl p-6 sm:p-8 relative shadow-2xl border border-gold-500/40 animate-fade-in max-h-[90vh] overflow-y-auto" style="-webkit-overflow-scrolling: touch; padding-bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));">
            <button onclick="closeReservationModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gold-300 text-xl transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-[0.25em] text-gold-400 font-semibold">Fine Dining Table Booking</span>
                <h3 class="font-serif text-2xl sm:text-3xl text-white font-bold mt-1">Reserve Your Experience</h3>
                <p class="text-xs text-gray-400 mt-1">Immerse yourself in velvet luxury and authentic gourmet perfection.</p>
            </div>
            
            <form id="reservation-form" onsubmit="handleReservationSubmit(event)" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Full Name</label>
                    <input type="text" name="customer_name" required placeholder="Lord/Lady Name" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Phone Number</label>
                        <input type="tel" name="customer_phone" required placeholder="+91 98765 43210" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Email</label>
                        <input type="email" name="customer_email" required placeholder="diner@domain.com" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Guests</label>
                        <select name="guest_count" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            <option value="2">2 Guests</option>
                            <option value="4" selected>4 Guests</option>
                            <option value="6">6 Guests</option>
                            <option value="8">8 Guests</option>
                            <option value="12">12+ Family Feast</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Date</label>
                        <input type="date" name="reservation_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Time Slot</label>
                        <select name="reservation_time" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            <option value="12:30">12:30 PM (Lunch)</option>
                            <option value="13:30">01:30 PM</option>
                            <option value="19:30" selected>07:30 PM (Dinner)</option>
                            <option value="20:30">08:30 PM</option>
                            <option value="21:30">09:30 PM</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Seating Ambience Preference</label>
                    <select name="table_preference" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                        <option value="Emerald Velvet Booth">Emerald Velvet Booth (Signature)</option>
                        <option value="Glass Window Panorama">Glass Window Panorama View</option>
                        <option value="Royal Circular Light Lounge">Royal Circular Light Central Lounge</option>
                        <option value="Private Celebration Corner">Private Celebration Corner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Special Occasion / Dietary Notes</label>
                    <textarea name="special_requests" rows="2" placeholder="Anniversary, Birthday decor, chef spice preferences..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400"></textarea>
                </div>
                <div id="reservation-msg" class="hidden text-center text-xs p-3 rounded-lg"></div>
                <button type="submit" id="btn-submit-res" class="w-full py-3.5 rounded-xl btn-gold font-bold tracking-wider uppercase text-xs">
                    Confirm Reservation Request
                </button>
            </form>
        </div>
    </div>

    <!-- Luxury Footer -->
    <footer class="bg-emerald-950 border-t border-gold-500/20 pt-16 pb-8 text-gray-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-emerald-900/60">
                <!-- Col 1: About & Logo -->
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-block group">
                        <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Restaurant" class="h-14 w-auto object-contain transition-transform group-hover:scale-105">
                    </a>
                    <p class="text-xs text-gray-400 leading-relaxed">
                        Where royal culinary heritage meets contemporary fine-dining aesthetics. Savor exceptional Awadhi kebabs, artisanal curries, and handcrafted cocktails in an enchanting emerald ambiance.
                    </p>
                    <div class="flex items-center gap-3 text-gold-400 pt-2">
                        <a href="https://instagram.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-emerald-950/80 border border-gold-500/30 flex items-center justify-center hover:bg-gold-500 hover:text-emerald-950 transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://facebook.com" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-emerald-950/80 border border-gold-500/30 flex items-center justify-center hover:bg-gold-500 hover:text-emerald-950 transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="{{ \App\Models\Setting::get('google_review_url', '#') }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-emerald-950/80 border border-gold-500/30 flex items-center justify-center hover:bg-gold-500 hover:text-emerald-950 transition" title="Google Reviews"><i class="fa-brands fa-google"></i></a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h5 class="text-white font-serif font-bold text-base mb-4 tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-gold-400"></span> Quick Links
                    </h5>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-gold-300 transition">Home Experience</a></li>
                        <li><a href="{{ route('menu') }}" class="hover:text-gold-300 transition">Culinary Menu</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-gold-300 transition">Ambience & Story</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-gold-300 transition">Find & Contact Us</a></li>
                        <li><a href="{{ route('review.page') }}" class="hover:text-gold-300 transition">QR Review Automation</a></li>
                        <li><a href="{{ route('sitemap') }}" class="hover:text-gold-300 transition">XML Sitemap</a></li>
                    </ul>
                </div>

                <!-- Col 3: Hours & Dining -->
                <div>
                    <h5 class="text-white font-serif font-bold text-base mb-4 tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-gold-400"></span> Dining Hours
                    </h5>
                    <ul class="space-y-2 text-xs">
                        <li class="flex justify-between pb-1.5 border-b border-emerald-900/50">
                            <span>Monday – Thursday</span>
                            <span class="text-gold-300 font-medium">11:30 AM – 11:00 PM</span>
                        </li>
                        <li class="flex justify-between pb-1.5 border-b border-emerald-900/50">
                            <span>Friday – Saturday</span>
                            <span class="text-gold-300 font-medium">11:30 AM – 11:45 PM</span>
                        </li>
                        <li class="flex justify-between pb-1.5 border-b border-emerald-900/50">
                            <span>Sunday Gala Lunch</span>
                            <span class="text-gold-300 font-medium">11:30 AM – 11:30 PM</span>
                        </li>
                    </ul>
                    <div class="mt-4 p-3 rounded-lg bg-emerald-900/40 border border-gold-500/20 text-xs">
                        <span class="text-gold-400 font-semibold"><i class="fa-solid fa-bell mr-1"></i> Valet Parking Available</span>
                    </div>
                </div>

                <!-- Col 4: Reach Us -->
                <div>
                    <h5 class="text-white font-serif font-bold text-base mb-4 tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-gold-400"></span> Address & Contact
                    </h5>
                    <p class="text-xs text-gray-300 leading-relaxed mb-3">
                        <i class="fa-solid fa-location-dot text-gold-400 mr-2"></i>
                        {{ \App\Models\Setting::get('restaurant_address', 'Plot 42, Emerald Promenade, Central Boulevard') }}
                    </p>
                    <p class="text-xs text-gray-300 mb-2">
                        <i class="fa-solid fa-phone text-gold-400 mr-2"></i>
                        {{ \App\Models\Setting::get('restaurant_phone', '+91 98765 43210') }}
                    </p>
                    <p class="text-xs text-gray-300 mb-4">
                        <i class="fa-solid fa-envelope text-gold-400 mr-2"></i>
                        {{ \App\Models\Setting::get('restaurant_email', 'reservations@aurarestaurant.com') }}
                    </p>
                    <button onclick="openReservationModal()" class="w-full py-2.5 rounded-xl btn-outline-gold text-xs font-bold uppercase tracking-wider">
                        Request Table Online
                    </button>
                </div>
            </div>

            <!-- Bottom Strip -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 gap-4">
                <p>© {{ date('Y') }} AURA Restaurant. All Rights Reserved. Crafted for Extraordinary Dining.</p>
                <div class="flex items-center gap-4">
                    <span class="text-emerald-400"><i class="fa-solid fa-shield-halved text-gold-400 mr-1"></i> 256-Bit SSL Secured</span>
                    <span>•</span>
                    <a href="{{ route('admin.login') }}" class="hover:text-gold-400 transition">Administrator Portal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Scripts -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const l1 = document.getElementById('hb-line-1');
            const l2 = document.getElementById('hb-line-2');
            const l3 = document.getElementById('hb-line-3');
            menu.classList.toggle('hidden');
            if (l1 && l2 && l3) {
                if (!menu.classList.contains('hidden')) {
                    l1.style.transform = 'translateY(8px) rotate(45deg)';
                    l2.style.opacity = '0';
                    l3.style.transform = 'translateY(-8px) rotate(-45deg)';
                } else {
                    l1.style.transform = 'none';
                    l2.style.opacity = '1';
                    l3.style.transform = 'none';
                }
            }
        }

        function openReservationModal() {
            document.getElementById('reservation-modal').classList.remove('hidden');
        }

        function closeReservationModal() {
            document.getElementById('reservation-modal').classList.add('hidden');
        }

        async function handleReservationSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const btn = document.getElementById('btn-submit-res');
            const msgBox = document.getElementById('reservation-msg');
            
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Booking...';
            msgBox.classList.add('hidden');

            const formData = new FormData(form);

            try {
                const response = await fetch("{{ route('book-table') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    msgBox.className = 'text-center text-xs p-3 rounded-lg bg-emerald-800 text-emerald-100 border border-emerald-400';
                    msgBox.innerHTML = `<strong>Booking Reference: ${data.booking_reference}</strong><br>${data.message}`;
                    msgBox.classList.remove('hidden');
                    form.reset();
                    btn.innerHTML = '<i class="fa-solid fa-check mr-2"></i> Reserved!';
                    setTimeout(() => {
                        closeReservationModal();
                        btn.disabled = false;
                        btn.innerHTML = 'Confirm Reservation Request';
                    }, 4000);
                } else {
                    throw new Error(data.message || 'Validation error');
                }
            } catch (err) {
                msgBox.className = 'text-center text-xs p-3 rounded-lg bg-red-900 text-red-100 border border-red-500';
                msgBox.innerHTML = err.message || 'Failed to submit reservation. Please check fields.';
                msgBox.classList.remove('hidden');
                btn.disabled = false;
                btn.innerHTML = 'Confirm Reservation Request';
            }
        }

        // Add to cart helper
        async function addToCart(itemId, quantity = 1) {
            try {
                const response = await fetch("{{ route('cart.add') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ menu_item_id: itemId, quantity: quantity })
                });

                const data = await response.json();
                if (data.success) {
                    const badge = document.getElementById('cart-badge');
                    badge.textContent = data.cartCount;
                    badge.classList.remove('hidden');

                    // Show quick notification
                    showToast(data.message, 'success');
                }
            } catch (err) {
                showToast('Unable to add item to cart.', 'error');
            }
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed top-24 right-6 z-50 px-5 py-3 rounded-xl shadow-2xl text-xs font-semibold flex items-center gap-2 animate-bounce ${type === 'success' ? 'bg-emerald-800 text-gold-300 border border-gold-400' : 'bg-red-800 text-white'}`;
            toast.innerHTML = `<i class="fa-solid fa-circle-check"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2800);
        }
    </script>
    @yield('scripts')
</body>
</html>
