@extends('layouts.app')

@section('title', 'AURA Restaurant | Fine Dining & Luxury Lounge')

@section('content')
<!-- Hero Section (Matches Reference Images 1 & 2) -->
<section class="relative min-h-[88vh] flex items-center justify-center overflow-hidden py-16 sm:py-20 transition-colors duration-300">
    <!-- Background Image with Theme-Aware Color Grading (Subtly visible & rich luxury ambience) -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/aura/interior.jpg') }}" alt="AURA Restaurant Interior" class="w-full h-full object-cover object-center filter dark:brightness-[0.65] dark:contrast-[1.12] brightness-[0.98] contrast-[1.08] saturate-[1.15] scale-105 transform hover:scale-100 transition-all duration-1000">
        <!-- Dark Mode Gradient Overlays: Balanced so the restaurant interior is clearly visible while text stays crisp -->
        <div class="hidden dark:block absolute inset-0 bg-gradient-to-t from-[#041411] via-[#041411]/50 to-black/30"></div>
        <div class="hidden dark:block absolute inset-0 bg-gradient-to-r from-[#041411]/65 via-transparent to-[#041411]/65"></div>
        <!-- Light Mode Gradient Overlays: Subtle warm glow that preserves interior detail and crisp contrast -->
        <div class="block dark:hidden absolute inset-0 bg-gradient-to-t from-[#faf8f2]/60 via-transparent to-black/10"></div>
        <div class="block dark:hidden absolute inset-0 bg-gradient-to-r from-[#faf8f2]/40 via-transparent to-[#faf8f2]/40"></div>
    </div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Floating Brand Badge -->
        <div class="inline-flex items-center gap-2.5 px-6 py-2 rounded-full dark:bg-[#07241e]/90 bg-[#07241e] border border-gold-400 text-gold-300 text-xs font-semibold uppercase tracking-[0.25em] mb-7 shadow-xl backdrop-blur-md">
            <i class="fa-solid fa-crown text-gold-400 text-xs"></i> THE EMERALD STANDARD OF FINE DINING
        </div>

        <h1 class="font-serif text-4xl sm:text-6xl lg:text-7xl font-bold tracking-tight mb-5 leading-[1.15] drop-shadow-[0_4px_24px_rgba(0,0,0,0.85)]">
            <span class="block dark:text-white text-[#051f18]">Where Royal Flavours Meet</span>
            <span class="gold-gradient-text drop-shadow-[0_2px_14px_rgba(0,0,0,0.7)]">Emerald Elegance</span>
        </h1>

        <p class="max-w-2xl mx-auto text-base sm:text-lg dark:text-gray-100 text-[#0c2a22] mb-9 font-medium leading-relaxed drop-shadow-[0_2px_12px_rgba(0,0,0,0.85)]">
            Immerse yourself in our plush emerald velvet lounge and savor authentic Awadhi recipes, charcoal-smoked tandoori grills, and artisanal cocktails crafted with timeless perfection.
        </p>

        <!-- CTA Action Buttons (Matches Reference Layout) -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button onclick="openReservationModal()" class="w-full sm:w-auto px-7 py-3.5 rounded-full btn-gold text-xs font-serif font-bold uppercase tracking-[0.14em] shadow-xl flex items-center justify-center gap-2 hover:scale-105 transition-all">
                <i class="fa-regular fa-calendar-check"></i> RESERVE A TABLE <i class="fa-solid fa-arrow-right text-[11px] ml-1"></i>
            </button>
            <a href="{{ route('menu') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-full dark:bg-[#07241e]/85 bg-white/95 border dark:border-gold-500/40 border-[#07241e]/30 dark:text-gold-300 text-[#07241e] hover:border-gold-500 text-xs font-bold uppercase tracking-[0.14em] flex items-center justify-center gap-2 shadow-md hover:scale-105 transition-all">
                <i class="fa-solid fa-utensils text-xs"></i> EXPLORE FOOD MENU
            </a>
            <a href="{{ route('cart') }}" class="w-full sm:w-auto px-7 py-3.5 rounded-full dark:bg-[#07241e]/85 bg-white/95 border dark:border-gold-500/40 border-[#07241e]/30 dark:text-gray-200 text-[#07241e] hover:border-gold-500 text-xs font-bold uppercase tracking-[0.14em] flex items-center justify-center gap-2 shadow-md hover:scale-105 transition-all">
                <i class="fa-solid fa-bag-shopping text-xs text-gold-500"></i> ORDER ONLINE
            </a>
        </div>

        <!-- Bottom Decorative Crown Ribbon (Matches Reference Images) -->
        <div class="mt-12 flex flex-col items-center justify-center text-center">
            <div class="flex items-center gap-4 text-xs font-semibold tracking-[0.3em] uppercase dark:text-gold-400/90 text-gold-600">
                <span class="w-16 sm:w-28 h-px dark:bg-gradient-to-r dark:from-transparent dark:to-gold-500/60 bg-gold-500/60"></span>
                <div class="flex flex-col items-center">
                    <i class="fa-solid fa-crown text-gold-400 text-sm mb-1"></i>
                    <span>DINE &bull; RELAX &bull; INDULGE</span>
                </div>
                <span class="w-16 sm:w-28 h-px dark:bg-gradient-to-l dark:from-transparent dark:to-gold-500/60 bg-gold-500/60"></span>
            </div>
        </div>

        <!-- Quick Rating & Trust Markers -->
        <div class="mt-10 pt-7 border-t dark:border-gold-500/20 border-amber-900/20 grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
            <div>
                <span class="block font-serif text-2xl sm:text-3xl font-bold text-gold-500">4.9 ★</span>
                <span class="text-xs dark:text-gray-300 text-[#07241e]/80 tracking-wider font-semibold">Over 1,200+ Reviews</span>
            </div>
            <div>
                <span class="block font-serif text-2xl sm:text-3xl font-bold text-gold-500">Awadhi &amp; North</span>
                <span class="text-xs dark:text-gray-300 text-[#07241e]/80 tracking-wider font-semibold">Artisanal Cuisines</span>
            </div>
            <div>
                <span class="block font-serif text-2xl sm:text-3xl font-bold text-gold-500">100% Fresh</span>
                <span class="text-xs dark:text-gray-300 text-[#07241e]/80 tracking-wider font-semibold">Handpicked Spices</span>
            </div>
            <div>
                <span class="block font-serif text-2xl sm:text-3xl font-bold text-gold-500">Velvet Lounge</span>
                <span class="text-xs dark:text-gray-300 text-[#07241e]/80 tracking-wider font-semibold">Premium Ambience</span>
            </div>
        </div>
    </div>
</section>

<!-- Our Story & Ambience Feature -->
<section class="py-24 dark:bg-gradient-to-b dark:from-[#041411] dark:via-[#07241e] dark:to-[#041411] bg-gradient-to-b from-[#faf8f2] via-[#f4efe4] to-[#faf8f2] transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Imagery Grid -->
            <div class="relative">
                <div class="relative rounded-2xl overflow-hidden border dark:border-gold-500/30 border-amber-300/60 shadow-2xl group">
                    <img src="{{ asset('images/aura/interior.jpg') }}" alt="Aura Restaurant Velvet Lounge" class="w-full h-[450px] object-cover object-center group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 dark:bg-gradient-to-t dark:from-emerald-950/80 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 p-4 rounded-xl glass-card border dark:border-gold-500/30 border-white/20">
                        <span class="text-gold-400 text-xs font-semibold tracking-widest uppercase block">The AURA Experience</span>
                        <p class="dark:text-white text-gray-100 text-sm font-medium">Lush velvet booths, floor-to-ceiling panoramic glass, and signature ambient lighting.</p>
                    </div>
                </div>
                <!-- Accent Floating Badge -->
                <div class="absolute -top-5 -right-5 w-24 h-24 rounded-full dark:bg-emerald-900 bg-[#07241e] border-2 border-gold-400 flex flex-col items-center justify-center text-center shadow-xl p-2 text-white">
                    <span class="text-[10px] uppercase tracking-wider text-gray-300">ESTD</span>
                    <span class="font-serif text-xl font-bold text-gold-400">2026</span>
                    <span class="text-[9px] text-gold-200">LUXURY</span>
                </div>
            </div>

            <!-- Narrative -->
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.25em] uppercase text-gold-500">
                    <span class="w-8 h-px bg-gold-400"></span> Culinary Heritage &amp; Design
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold dark:text-white text-[#07241e] leading-tight">
                    An Invitation to Unhurried <br>
                    <span class="gold-gradient-text">Gourmet Indulgence</span>
                </h2>
                <p class="dark:text-gray-300 text-[#1e3f36] leading-relaxed text-sm sm:text-base font-light">
                    At AURA Restaurant, every detail has been thoughtfully orchestrated to transport you to an era of unhurried splendor. From our custom-tailored emerald green velvet seating and statement circular chandeliers to our floor-to-ceiling glass design that lets the daylight bathe your table, your comfort is paramount.
                </p>
                <p class="dark:text-gray-300 text-[#1e3f36] leading-relaxed text-sm sm:text-base font-light">
                    Our master chefs honor centuries-old culinary lineages. Every marinade is steeped for hours, our curries simmer overnight in traditional copper vessels, and every flatbread emerges hot and blistered from traditional clay tandoors.
                </p>

                <!-- Features list -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg dark:bg-emerald-900/80 bg-[#07241e] border border-gold-500/40 flex items-center justify-center text-gold-400 flex-shrink-0">
                            <i class="fa-solid fa-gem"></i>
                        </div>
                        <div>
                            <h4 class="dark:text-white text-[#07241e] font-semibold text-sm">Opulent Ambience</h4>
                            <p class="text-xs dark:text-gray-400 text-gray-600">Designed for romantic evenings and family galas alike.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg dark:bg-emerald-900/80 bg-[#07241e] border border-gold-500/40 flex items-center justify-center text-gold-400 flex-shrink-0">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <div>
                            <h4 class="dark:text-white text-[#07241e] font-semibold text-sm">Authentic Clay Tandoor</h4>
                            <p class="text-xs dark:text-gray-400 text-gray-600">Charcoal-smoked kebabs and flaky artisanal parathas.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-4">
                    <button onclick="openReservationModal()" class="px-6 py-3 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                        Book Your Table Now
                    </button>
                    <a href="{{ route('about') }}" class="dark:text-gold-300 text-gold-600 hover:text-gold-500 text-xs font-semibold uppercase tracking-wider flex items-center gap-2 transition">
                        Read Full Story <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Chef's Signature Delicacies Section -->
<section class="py-24 dark:bg-[#041310] bg-[#faf8f2] relative transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-xs uppercase tracking-[0.3em] text-gold-500 font-bold block mb-2">Masterpiece Creations</span>
            <h2 class="font-serif text-3xl sm:text-5xl font-bold dark:text-white text-[#07241e] mb-4">
                Chef’s Signature Selection
            </h2>
            <p class="dark:text-gray-400 text-gray-600 text-sm sm:text-base leading-relaxed">
                Handcrafted masterpieces celebrated by our patrons for their depth of flavor, fragrant spices, and royal presentation.
            </p>
        </div>

        <!-- Dishes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredDishes as $dish)
            <div class="group rounded-3xl overflow-hidden transition-all duration-300 hover:-translate-y-1.5 flex flex-col justify-between shadow-xl hover:shadow-2xl dark:bg-gradient-to-b dark:from-[#06201a] dark:to-[#041411] bg-white border dark:border-gold-500/25 border-gray-200/90 hover:border-gold-500/60">
                <div>
                    <!-- Dish Photography Header -->
                    <div class="relative h-56 w-full overflow-hidden bg-emerald-950">
                        @if($dish->image)
                        <img src="{{ asset($dish->image) }}" alt="{{ $dish->name }}" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-700">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-emerald-900/40 text-gold-500/40">
                            <i class="fa-solid fa-utensils text-3xl"></i>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/30 pointer-events-none"></div>
                        
                        <!-- Floating Badges Overlay -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between pointer-events-none">
                            <!-- Dietary Badge -->
                            <div class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md border border-white/20 flex items-center gap-1.5 shadow-md">
                                @if($dish->dietary_type === 'veg' || $dish->dietary_type === 'vegan')
                                <span class="w-3.5 h-3.5 rounded-[3px] border border-green-500 flex items-center justify-center bg-black/40">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                </span>
                                <span class="text-[10px] font-bold text-green-400 uppercase tracking-wider">Veg</span>
                                @else
                                <span class="w-3.5 h-3.5 rounded-[3px] border border-red-500 flex items-center justify-center bg-black/40">
                                    <span class="w-0 h-0 border-x-[3px] border-x-transparent border-b-[5px] border-b-red-500"></span>
                                </span>
                                <span class="text-[10px] font-bold text-red-400 uppercase tracking-wider">Non-Veg</span>
                                @endif
                            </div>

                            <!-- Spice & Chef Special Badges -->
                            <div class="flex items-center gap-1.5">
                                @if($dish->is_spicy)
                                <span class="w-6 h-6 rounded-full bg-black/60 backdrop-blur-md border border-red-500/40 text-red-400 flex items-center justify-center text-[10px] shadow" title="Spicy Recipe">
                                    <i class="fa-solid fa-pepper-hot"></i>
                                </span>
                                @endif
                                @if($dish->is_chef_special)
                                <span class="px-2.5 py-1 rounded-full bg-gradient-to-r from-amber-400 via-amber-500 to-yellow-600 text-[#051915] text-[10px] font-extrabold uppercase tracking-wider shadow-lg flex items-center gap-1">
                                    <i class="fa-solid fa-crown text-[9px]"></i> Chef's Special
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Category Pill -->
                        <div class="absolute bottom-3 left-3">
                            <span class="px-3 py-1 rounded-full bg-black/75 backdrop-blur-md border border-gold-500/40 text-[10px] font-semibold text-gold-300 uppercase tracking-widest shadow">
                                {{ $dish->category?->name ?? 'Special' }}
                            </span>
                        </div>
                    </div>

                    <!-- Dish Info: Title & Description -->
                    <div class="p-5 flex-grow">
                        <h3 class="font-serif text-lg sm:text-xl font-bold dark:text-white text-[#07241e] group-hover:text-gold-500 transition-colors mb-2 leading-snug line-clamp-1">
                            {{ $dish->name }}
                        </h3>
                        <p class="text-xs dark:text-gray-300/85 text-gray-600 leading-relaxed line-clamp-2 h-9 font-normal">
                            {{ $dish->description }}
                        </p>
                    </div>
                </div>

                <!-- Price and Action Strip -->
                <div class="p-5 pt-3 border-t dark:border-emerald-900/60 border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="flex items-baseline gap-2">
                            <span class="font-serif text-2xl font-bold dark:text-gold-400 text-gold-600">₹{{ number_format($dish->effective_price, 0) }}</span>
                            @if($dish->discounted_price)
                            <span class="text-xs dark:text-gray-500 text-gray-400 line-through">₹{{ number_format($dish->price, 0) }}</span>
                            @endif
                        </div>
                    </div>
                    <button onclick="addToCart({{ $dish->id }})" class="px-4 py-2.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md hover:scale-105 active:scale-95 transition-all">
                        <i class="fa-solid fa-plus text-[10px]"></i> Add To Order
                    </button>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-400">
                Menu items currently updating. Please check our full menu.
            </div>
            @endforelse
        </div>

        <!-- View Full Menu CTA -->
        <div class="text-center mt-12">
            <a href="{{ route('menu') }}" class="inline-flex items-center gap-3 px-8 py-4 rounded-full btn-outline-gold text-sm font-bold uppercase tracking-wider">
                Browse Complete 50+ Item Menu <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Automated Customer Review & QR Code Showcase Banner -->
<section class="py-20 dark:bg-gradient-to-r dark:from-[#03130f] dark:via-[#07241e] dark:to-[#03130f] bg-gradient-to-r from-[#03130f] via-[#07241e] to-[#03130f] border-y dark:border-gold-500/20 border-gold-500/30 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl p-8 sm:p-12 border border-gold-500/40 relative overflow-hidden shadow-2xl bg-[#06201a]/95 text-white">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <div class="lg:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-500/20 text-gold-300 text-xs font-bold tracking-widest uppercase">
                        <i class="fa-solid fa-qrcode text-gold-400"></i> Smart Table QR Automation
                    </span>
                    <h3 class="font-serif text-2xl sm:text-4xl font-bold text-white leading-snug">
                        Dined With Us? Scan Your Table QR &amp; Get AI Review Suggestions
                    </h3>
                    <p class="text-gray-200 text-sm leading-relaxed max-w-2xl font-light">
                        We value genuine customer voices! Scan the QR code on your table standee or bill to open our instant mobile review page. Pick your favorite aspects—Food, Ambience, Service—and let our AI suggest heartfelt, authentic review drafts in English, Hindi, or Hinglish with 1-click Google Review posting.
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('review.page') }}" class="px-6 py-3 rounded-full btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-2 shadow-lg hover:scale-105 transition-all">
                            <i class="fa-solid fa-star text-emerald-950"></i> Review Your Experience
                        </a>
                        <a href="{{ \App\Models\Setting::get('google_review_url', '#') }}" target="_blank" rel="noopener" class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold uppercase tracking-wider border border-white/20 flex items-center gap-2 transition hover:scale-105">
                            <i class="fa-brands fa-google text-red-400"></i> Open Google Reviews
                        </a>
                    </div>
                </div>

                <!-- QR Visualizer with Brass Standee Border -->
                <div class="lg:col-span-4 flex flex-col items-center justify-center text-center">
                    <div class="p-4 bg-gradient-to-b from-[#faecc1] via-[#dfba5c] to-[#9e7514] rounded-3xl shadow-2xl p-[3px]">
                        <div class="bg-white p-4 rounded-[21px]">
                            <img src="{{ route('qr.svg', ['code' => 'AURA-GEN-REVIEW']) }}" alt="AURA Restaurant Review QR Code" class="w-40 h-40 object-contain">
                        </div>
                    </div>
                    <span class="text-xs text-gold-300 font-semibold tracking-wider mt-4 flex items-center gap-1.5">
                        <i class="fa-solid fa-camera text-gold-400"></i> Scan with any smartphone camera
                    </span>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Genuine Patrons Testimonials -->
<section class="py-24 dark:bg-[#041411] bg-[#faf8f2] transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-xs uppercase tracking-[0.3em] text-gold-500 font-bold block mb-2">Guest Testimonials</span>
            <h2 class="font-serif text-3xl sm:text-5xl font-bold dark:text-white text-[#07241e] mb-4">
                Cherished By Our Guests
            </h2>
            <p class="dark:text-gray-400 text-gray-600 text-sm leading-relaxed">
                Real words from esteemed diners who celebrated birthdays, anniversaries, and evening feasts with us.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($testimonials as $review)
            <div class="glass-card rounded-2xl p-6 border dark:border-gold-500/25 border-amber-200/60 flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Stars -->
                    <div class="flex items-center gap-1 text-gold-500 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $review->rating)
                            <i class="fa-solid fa-star text-sm"></i>
                            @else
                            <i class="fa-regular fa-star text-sm dark:text-gray-600 text-gray-300"></i>
                            @endif
                        @endfor
                        <span class="text-xs dark:text-gray-400 text-gray-600 ml-2 font-semibold">({{ $review->rating }}.0)</span>
                    </div>

                    <!-- Review Text -->
                    <p class="dark:text-gray-300 text-[#1e3f36] text-xs sm:text-sm leading-relaxed italic mb-6">
                        "{{ $review->final_review }}"
                    </p>
                </div>

                <div class="pt-4 border-t dark:border-emerald-900/60 border-amber-100 flex items-center justify-between">
                    <div>
                        <h4 class="dark:text-white text-[#07241e] font-semibold text-sm">{{ $review->customer_name }}</h4>
                        <span class="text-[11px] text-gold-500 font-medium">Verified Diner</span>
                    </div>
                    @if($review->clicked_google_review)
                    <span class="text-[10px] dark:text-gray-400 text-gray-600 flex items-center gap-1 dark:bg-emerald-900/50 bg-amber-50 px-2 py-1 rounded-full border dark:border-emerald-700/50 border-amber-200/60">
                        <i class="fa-brands fa-google text-gold-500"></i> Google Review
                    </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Direct Embedded Reservation Booking Strip -->
<section class="py-20 dark:bg-emerald-950 bg-[#f7f5ef] relative border-t dark:border-gold-500/20 border-amber-200/60 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-3xl p-8 sm:p-12 border dark:border-gold-500/40 border-amber-300/80 text-center shadow-2xl">
            <span class="text-xs uppercase tracking-[0.3em] text-gold-500 font-bold block mb-2">Immediate Confirmation</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold dark:text-white text-[#07241e] mb-4">
                Planning A Memorable Dining Experience?
            </h2>
            <p class="dark:text-gray-300 text-[#1e3f36] text-sm max-w-xl mx-auto mb-8">
                Reserve your favorite velvet booth or window table now. We prepare each table with personalized warmth and celebratory touches.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <button onclick="openReservationModal()" class="w-full sm:w-auto px-10 py-4 rounded-full btn-gold font-bold uppercase tracking-wider text-xs shadow-xl">
                    <i class="fa-regular fa-calendar-check mr-2"></i> Book Table Online
                </button>
                <a href="tel:{{ \App\Models\Setting::get('restaurant_phone', '+919876543210') }}" class="w-full sm:w-auto px-8 py-4 rounded-full btn-outline-gold font-bold uppercase tracking-wider text-xs flex items-center justify-center gap-2">
                    <i class="fa-solid fa-phone"></i> Call {{ \App\Models\Setting::get('restaurant_phone', '+91 98765 43210') }}
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

