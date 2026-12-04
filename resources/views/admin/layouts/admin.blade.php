<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="format-detection" content="telephone=no">
    <title>@yield('title', 'Admin Portal | AURA Restaurant')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Theme Init Script (Lock to Dark Theme) -->
    <script>
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
                            400: '#e2be5f',
                            500: '#d4af37',
                            600: '#b89228',
                        }
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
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

        /* Prevent iOS Safari auto-zoom on input focus */
        @media screen and (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }

        /* Momentum scrolling on iOS WebKit */
        .no-scrollbar, [class*="overflow-x-auto"], [class*="overflow-y-auto"] {
            -webkit-overflow-scrolling: touch;
        }

        /* Dark Theme (Default) */
        html.dark body {
            background-color: #04120e;
            color: #e5edea;
        }
        html.dark .admin-card {
            background: #092620;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        html.dark aside {
            background-color: #041310 !important;
            border-color: rgba(212, 175, 55, 0.2) !important;
        }
        html.dark header.admin-topbar {
            background-color: #041310 !important;
            border-color: rgba(212, 175, 55, 0.2) !important;
        }
        html.dark .admin-site-btn {
            background-color: #0a2e26 !important;
            color: #faecc1 !important;
            border: 1px solid rgba(212, 175, 55, 0.45) !important;
        }
        html.dark .admin-site-btn:hover {
            background-color: #0e3d33 !important;
            color: #ffffff !important;
            border-color: #e2be5f !important;
        }
        html.dark .admin-theme-btn {
            background-color: #0a2e26 !important;
            border: 1px solid rgba(212, 175, 55, 0.45) !important;
            color: #faecc1 !important;
        }

        /* Light Theme */
        html:not(.dark) body {
            background-color: #f4f7f6;
            color: #0e2b24;
        }
        html:not(.dark) .admin-card {
            background: #ffffff !important;
            border: 1.5px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
        }
        html:not(.dark) aside {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) header.admin-topbar {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) .admin-site-btn {
            background-color: #ffffff !important;
            color: #07241e !important;
            border: 1.5px solid #cbd5e1 !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06) !important;
        }
        html:not(.dark) .admin-site-btn:hover {
            background-color: #f8fafc !important;
            border-color: #07241e !important;
        }
        html:not(.dark) .admin-theme-btn {
            background-color: #ffffff !important;
            border: 1.5px solid #cbd5e1 !important;
            color: #07241e !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06) !important;
        }

        html:not(.dark) .admin-card .text-white,
        html:not(.dark) h1.text-white,
        html:not(.dark) h2.text-white,
        html:not(.dark) h3.text-white {
            color: #07241e !important;
        }
        html:not(.dark) .text-gray-400,
        html:not(.dark) .text-gray-300 {
            color: #4a5568 !important;
        }
        html:not(.dark) .bg-emerald-950,
        html:not(.dark) .bg-emerald-900 {
            background-color: #e6f4f1 !important;
            color: #07241e !important;
        }
        html:not(.dark) .divide-emerald-900\/60 > :not([hidden]) ~ :not([hidden]),
        html:not(.dark) .divide-emerald-900\/80 > :not([hidden]) ~ :not([hidden]) {
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) .border-emerald-900\/80,
        html:not(.dark) .border-emerald-900\/60 {
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) input[type="text"],
        html:not(.dark) input[type="password"],
        html:not(.dark) input[type="email"],
        html:not(.dark) input[type="number"],
        html:not(.dark) select,
        html:not(.dark) textarea {
            background-color: #ffffff !important;
            color: #07241e !important;
            border: 1.5px solid #cbd5e1 !important;
        }
        html:not(.dark) label {
            color: #07241e !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .btn-gold {
            background: linear-gradient(135deg, #e5c07b 0%, #d4af37 50%, #b89228 100%);
            color: #07241e;
            font-weight: 700;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #f5e8be 0%, #e5c07b 50%, #c59b27 100%);
        }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- Sidebar Navigation -->
    <aside class="w-64 border-r flex flex-col justify-between flex-shrink-0 min-h-screen hidden md:flex transition-colors duration-300">
        <div>
            <!-- Admin Brand Logo -->
            <div class="h-20 flex items-center gap-3 px-6 border-b dark:border-emerald-900/80 border-gray-200">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Admin" class="h-9 w-auto object-contain">
                    <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-gold-500 text-emerald-950 shadow-sm">Admin</span>
                </a>
            </div>

            <!-- Nav Links -->
            <nav class="p-4 space-y-1.5 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie text-sm"></i> Dashboard Overview
                </a>

                <a href="{{ route('admin.pos.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.pos.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-cash-register text-sm text-gold-400"></i> POS Terminal
                    </span>
                    <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded bg-emerald-500/20 text-emerald-400">Live</span>
                </a>

                <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.menu.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-utensils text-sm"></i> Food Menu & Dishes
                </a>

                <a href="{{ route('admin.tables.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.tables.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-qrcode text-sm text-gold-400"></i> Table QR Codes &amp; Tables
                </a>

                <a href="{{ route('admin.orders.table-orders') }}" class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.orders.table-orders') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-bell-concierge text-sm text-gold-400"></i> Table Orders (Live)
                    </span>
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.orders.index', 'admin.orders.show') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-receipt text-sm"></i> Orders & Kitchen
                </a>

                <a href="{{ route('admin.reservations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.reservations.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-calendar-check text-sm"></i> Table Reservations
                </a>

                <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.payments.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-credit-card text-sm"></i> Payment Transactions
                </a>

                <a href="{{ route('admin.qr-reviews.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.qr-reviews.*') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-wand-magic-sparkles text-sm text-gold-400"></i> AI Reviews
                </a>

                <div class="pt-4 pb-1 px-4 text-[10px] uppercase font-bold tracking-widest text-gold-500">Settings</div>

                <a href="{{ route('admin.settings.payment-gateways') }}" class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.payment-gateways') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-sliders text-sm"></i> Payment Gateway
                    </span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.index') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-gear text-sm"></i> General & SEO
                </a>

                <a href="{{ route('admin.settings.audit-logs') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.settings.audit-logs') ? 'bg-gold-500 text-emerald-950 font-bold shadow-md' : 'dark:text-gray-300 text-gray-700 dark:hover:bg-emerald-900 hover:bg-emerald-50 dark:hover:text-white' }}">
                    <i class="fa-solid fa-shield-halved text-sm"></i> Security Audit Logs
                </a>
            </nav>
        </div>

        <!-- Admin Profile & Logout -->
        <div class="p-4 border-t dark:border-emerald-900/80 border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold dark:text-white text-[#07241e] block">{{ auth()->user()?->name ?? 'Administrator' }}</span>
                    <span class="text-[10px] text-gray-400 capitalize">{{ auth()->user()?->role ?? 'Manager' }}</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-400 hover:bg-red-500/10 transition" title="Sign Out">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-grow flex flex-col min-w-0">
        <!-- Top bar -->
        <header class="admin-topbar h-20 border-b px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 transition-colors duration-300">
            <div class="flex items-center gap-3">
                <button onclick="toggleAdminMobileMenu()" class="md:hidden w-10 h-10 rounded-xl dark:bg-emerald-900/80 bg-gray-100 flex items-center justify-center text-gold-400 border dark:border-gold-500/30 border-gray-200" aria-label="Toggle Navigation">
                    <i class="fa-solid fa-bars text-base"></i>
                </button>
                <a href="{{ route('home') }}" target="_blank" class="admin-site-btn text-xs font-bold transition flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-full shadow-sm">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> <span class="hidden xs:inline">View Restaurant Site</span><span class="xs:hidden">Live Site</span>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-xs text-emerald-500 font-medium hidden sm:inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Live System Active
                </span>
                <span class="text-xs text-gray-400 hidden lg:inline">Database: MySQL (Localhost)</span>
            </div>
        </header>

        <!-- Mobile Navigation Drawer -->
        <div id="admin-mobile-drawer" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm md:hidden">
            <div class="fixed inset-y-0 left-0 w-72 dark:bg-[#041310] bg-white border-r dark:border-gold-500/30 border-gray-200 p-6 flex flex-col justify-between overflow-y-auto" style="-webkit-overflow-scrolling: touch; padding-bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b dark:border-emerald-900/80 border-gray-200">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Admin" class="h-8 w-auto object-contain">
                            <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full bg-gold-500 text-emerald-950">Admin</span>
                        </div>
                        <button onclick="toggleAdminMobileMenu()" class="text-gray-400 hover:text-white p-1">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>
                    <nav class="pt-4 space-y-1 text-xs font-semibold">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-chart-pie"></i> Dashboard Overview
                        </a>
                        <a href="{{ route('admin.orders.table-orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.orders.table-orders') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <span class="flex items-center gap-3"><i class="fa-solid fa-bell-concierge text-gold-400"></i> Table Orders (Live)</span>
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        </a>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.orders.index') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-receipt"></i> Orders & Kitchen
                        </a>
                        <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.menu.*') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-utensils"></i> Food Menu & Dishes
                        </a>
                        <a href="{{ route('admin.tables.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.tables.*') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-qrcode text-gold-400"></i> Table QR Codes & Tables
                        </a>
                        <a href="{{ route('admin.reservations.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.reservations.*') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-calendar-check"></i> Reservations
                        </a>
                        <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.payments.*') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-credit-card"></i> Payment Transactions
                        </a>
                        <a href="{{ route('admin.qr-reviews.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.qr-reviews.*') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> AI Reviews
                        </a>
                        <a href="{{ route('admin.settings.payment-gateways') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.settings.payment-gateways') ? 'bg-gold-500 text-emerald-950 font-bold' : 'dark:text-gray-300 text-gray-700' }}">
                            <i class="fa-solid fa-sliders"></i> Payment Gateway
                        </a>
                    </nav>
                </div>
                <div class="pt-4 border-t dark:border-emerald-900/80 border-gray-200">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-red-950/80 border border-red-500/40 text-red-200 text-xs font-bold flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Alerts -->
        <div class="px-6 sm:px-8 mt-4">
            @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-800/90 border border-emerald-500 text-emerald-100 text-xs flex items-center justify-between shadow-lg">
                <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-gold-400 text-sm"></i> {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            @endif
            @if(session('error'))
            <div class="p-4 rounded-xl bg-red-900/90 border border-red-500 text-red-100 text-xs flex items-center justify-between shadow-lg">
                <span class="flex items-center gap-2"><i class="fa-solid fa-circle-exclamation text-red-300 text-sm"></i> {{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-200 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
            </div>
            @endif
        </div>

        <main class="p-6 sm:p-8 flex-grow">
            @yield('admin-content')
        </main>
    </div>

    <script>
        function toggleAdminMobileMenu() {
            const drawer = document.getElementById('admin-mobile-drawer');
            if (drawer) {
                drawer.classList.toggle('hidden');
            }
        }
    </script>
    @yield('admin-scripts')
</body>
</html>
