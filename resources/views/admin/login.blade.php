<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Login | AURA Restaurant</title>

    <!-- Theme Init Script (Lock to Dark Theme) -->
    <script>
        document.documentElement.classList.add('dark');
        localStorage.theme = 'dark';
    </script>

    <!-- Tailwind CSS with Dark Mode -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html.dark body {
            background-color: #04120e;
            color: #e5edea;
        }
        html:not(.dark) body {
            background-color: #f4f7f6;
            color: #07241e;
        }
        body {
            font-family: system-ui, sans-serif;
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
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md dark:bg-[#092620] bg-white border-2 dark:border-[#d4af37]/40 border-gray-200 rounded-3xl p-8 shadow-2xl space-y-6 transition-colors duration-300 relative">

        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-block">
                <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Restaurant" class="h-12 mx-auto object-contain">
            </a>
            <p class="text-xs dark:text-gray-400 text-gray-500 font-medium">Management &amp; Payment Administrator Portal</p>
        </div>

        @if($errors->any())
        <div class="p-3 bg-red-900/80 border border-red-500 rounded-xl text-xs text-red-200">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase dark:text-gray-300 text-[#07241e] mb-1">Staff Email</label>
                <input type="email" name="email" value="{{ old('email', 'admin@aurarestaurant.com') }}" required class="w-full dark:bg-[#041411] bg-gray-50 border dark:border-gray-700 border-gray-300 focus:border-[#d4af37] rounded-xl px-4 py-3 text-sm dark:text-white text-[#07241e] focus:outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase dark:text-gray-300 text-[#07241e] mb-1">Access Key / Password</label>
                <input type="password" name="password" value="admin123" required class="w-full dark:bg-[#041411] bg-gray-50 border dark:border-gray-700 border-gray-300 focus:border-[#d4af37] rounded-xl px-4 py-3 text-sm dark:text-white text-[#07241e] focus:outline-none transition">
            </div>

            <div class="flex items-center justify-between text-xs dark:text-gray-400 text-gray-600">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" checked class="accent-[#d4af37]"> Remember session
                </label>
                <span class="text-[11px] text-[#b89228] font-semibold">Demo credentials prefilled</span>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider shadow-xl transition hover:scale-[1.02]">
                Authenticate &amp; Enter Dashboard
            </button>
        </form>

        <div class="text-center pt-2">
            <a href="{{ route('home') }}" class="text-xs dark:text-gray-400 text-gray-500 hover:text-gold-500 transition">
                ← Return to Restaurant Website
            </a>
        </div>

    </div>
</body>
</html>
