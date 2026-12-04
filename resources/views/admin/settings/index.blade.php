@extends('admin.layouts.admin')

@section('title', 'General & SEO Settings | AURA Admin')

@section('admin-content')
<div class="space-y-8 max-w-4xl">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Restaurant & Google SEO Configuration</h1>
            <p class="text-xs text-gray-400 mt-1">Configure search visibility, analytics tracking, Google Search Console, and business details.</p>
        </div>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- 1. General Restaurant Profile -->
        <div class="admin-card rounded-2xl p-6 border border-gold-500/30 space-y-4 shadow-xl">
            <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2 border-b border-emerald-900/80 pb-3">
                <i class="fa-solid fa-hotel text-gold-400"></i> Restaurant Identity & Information
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Restaurant Name</label>
                    <input type="text" name="restaurant_name" value="{{ $settings['restaurant_name'] ?? 'AURA Restaurant' }}" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Brand Tagline</label>
                    <input type="text" name="restaurant_tagline" value="{{ $settings['restaurant_tagline'] ?? 'Opulent Dining & Handcrafted Culinary Artistry' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Phone Number (Reservations)</label>
                    <input type="text" name="restaurant_phone" value="{{ $settings['restaurant_phone'] ?? '+91 98765 43210' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">WhatsApp Direct Number (Format: 919876543210)</label>
                    <input type="text" name="restaurant_whatsapp" value="{{ $settings['restaurant_whatsapp'] ?? '919876543210' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Contact Email</label>
                    <input type="email" name="restaurant_email" value="{{ $settings['restaurant_email'] ?? 'reservations@aurarestaurant.com' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Operating Hours</label>
                    <input type="text" name="opening_hours" value="{{ $settings['opening_hours'] ?? 'Mon – Sun: 11:30 AM – 11:30 PM' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-gray-300 mb-1">Full Street Address</label>
                    <input type="text" name="restaurant_address" value="{{ $settings['restaurant_address'] ?? 'Plot 42, Emerald Promenade, Central Boulevard' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
        </div>

        <!-- 2. Google SEO & Analytics Settings (Section 2) -->
        <div class="admin-card rounded-2xl p-6 border border-gold-500/30 space-y-4 shadow-xl">
            <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2 border-b border-emerald-900/80 pb-3">
                <i class="fa-brands fa-google text-gold-400"></i> Google SEO, Search Console & Analytics 4
            </h3>

            <div class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Google Search Console Verification Token / Meta Code</label>
                    <input type="text" name="google_search_console" value="{{ $settings['google_search_console'] ?? '' }}" placeholder="e.g. gsc-verification-code" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white font-mono">
                    <span class="text-[11px] text-gray-400 mt-1 block">Inserts automatic &lt;meta name="google-site-verification"&gt; tag in website head.</span>
                </div>

                <div>
                    <label class="block font-bold text-gray-300 mb-1">Google Analytics 4 (GA4) Measurement ID</label>
                    <input type="text" name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" placeholder="e.g. G-AURA2026XX" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white font-mono">
                    <span class="text-[11px] text-gray-400 mt-1 block">Tracks user traffic, conversion events, and page sessions.</span>
                </div>

                <div>
                    <label class="block font-bold text-gray-300 mb-1">Google Business Profile Review Link</label>
                    <input type="url" name="google_review_url" value="{{ $settings['google_review_url'] ?? 'https://g.page/r/AURA-RESTAURANT/review' }}" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white font-mono">
                    <span class="text-[11px] text-gray-400 mt-1 block">Where customers are redirected when they tap "Continue to Google Reviews".</span>
                </div>

                <div>
                    <label class="block font-bold text-gray-300 mb-1">Homepage SEO Meta Title</label>
                    <input type="text" name="seo_meta_title" value="{{ $settings['seo_meta_title'] ?? 'AURA Restaurant – Luxury Fine Dining & Gourmet Cuisine' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>

                <div>
                    <label class="block font-bold text-gray-300 mb-1">Homepage SEO Meta Description</label>
                    <textarea name="seo_meta_description" rows="2" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">{{ $settings['seo_meta_description'] ?? 'Indulge in a royal culinary journey surrounded by plush emerald velvet decor.' }}</textarea>
                </div>

                <div>
                    <label class="block font-bold text-gray-300 mb-1">Search Keywords</label>
                    <input type="text" name="seo_keywords" value="{{ $settings['seo_keywords'] ?? 'Aura Restaurant, fine dining, luxury restaurant, best food' }}" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
        </div>

        <!-- 3. AI Suggestion Engine Settings -->
        <div class="admin-card rounded-2xl p-6 border border-gold-500/30 space-y-4 shadow-xl">
            <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2 border-b border-emerald-900/80 pb-3">
                <i class="fa-solid fa-robot text-gold-400"></i> AI API Integration (Review Suggestions)
            </h3>
            <div class="text-xs">
                <label class="block font-bold text-gray-300 mb-1">Google Gemini API Key (Optional)</label>
                <input type="password" name="gemini_api_key" value="{{ $settings['gemini_api_key'] ?? '' }}" placeholder="AIzaSy..." class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white font-mono">
                <span class="text-[11px] text-gray-400 mt-1 block">If left blank, our intelligent built-in multi-lingual prompt matrix generates natural review suggestions instantly with 0 latency.</span>
            </div>
        </div>

        <button type="submit" class="px-8 py-3.5 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs shadow-xl">
            Save All Restaurant & SEO Settings
        </button>

    </form>

</div>
@endsection

