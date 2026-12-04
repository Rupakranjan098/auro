@extends('layouts.app')

@section('title', 'Our Story & Ambience | AURA Restaurant')

@section('content')
<!-- Header -->
<div class="py-16 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-2">Heritage & Architecture</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-white mb-4">The Story Behind AURA</h1>
        <p class="text-gray-300 text-sm sm:text-base leading-relaxed">
            A sanctuary where royal emerald tones, velvet tranquility, and centuries of culinary craftsmanship unite.
        </p>
    </div>
</div>

<!-- Ambience & Interior Highlight -->
<div class="py-20 bg-[#041411]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div>
                <img src="{{ asset('images/aura/interior.jpg') }}" alt="AURA Restaurant Interior" class="w-full h-[480px] object-cover rounded-2xl border-2 border-gold-500/30 shadow-2xl">
            </div>

            <div class="space-y-6">
                <span class="text-xs uppercase tracking-[0.25em] text-gold-400 font-bold">The Visual Poetry</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white leading-tight">
                    Designed for Unhurried <br>
                    <span class="gold-gradient-text">Conversations & Memorable Feasts</span>
                </h2>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Step inside AURA Restaurant and you are immediately welcomed by deep emerald green tones—a color long revered in royalty as a symbol of prosperity, nature, and peaceful grace.
                </p>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Our dining room showcases plush dark green velvet banquettes and circular armchairs, illuminated by modern celestial lighting fixtures and large grid window panels that frame the natural world outside. Glass-top tables reflect the warm ambient glow, creating an intimate yet spacious setting for both family celebrations and romantic dates.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-4 border-t border-emerald-900/60">
                    <div>
                        <span class="font-serif text-2xl font-bold text-gold-400">120+</span>
                        <p class="text-xs text-gray-400">Luxury Seating Capacity</p>
                    </div>
                    <div>
                        <span class="font-serif text-2xl font-bold text-gold-400">24 Awadhi Spices</span>
                        <p class="text-xs text-gray-400">In Every Signature Marinade</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Culinary Philosophy -->
<div class="py-20 bg-[#041310] border-t border-gold-500/20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold">Mastery in Every Bite</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white">Our Culinary Philosophy</h2>
        <p class="text-gray-300 text-sm sm:text-base leading-relaxed">
            We reject shortcuts. Our broths are reduced over charcoal for 14 hours. Our biryanis are sealed in purdah with dough and fragrant saffron milk. Our tandoor master uses only hand-cut clay skewered meats and seasoned paneer. It is this dedication to authenticity that defines our aura.
        </p>

        <div class="pt-8 flex justify-center gap-4">
            <button onclick="openReservationModal()" class="px-8 py-4 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                Book A Table To Experience It
            </button>
            <a href="{{ route('menu') }}" class="px-8 py-4 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                View Food Menu
            </a>
        </div>
    </div>
</div>
@endsection

