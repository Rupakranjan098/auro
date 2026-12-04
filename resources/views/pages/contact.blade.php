@extends('layouts.app')

@section('title', 'Contact Us & Location | AURA Restaurant')

@section('content')
<div class="py-16 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-2">Hospitality Concierge</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-white mb-4">Connect With AURA</h1>
        <p class="text-gray-300 text-sm sm:text-base leading-relaxed">
            For table bookings, corporate dinner inquiries, wedding catering, or feedback, our team is at your service.
        </p>
    </div>
</div>

<div class="py-20 bg-[#041411]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Contact Details & Map Info -->
            <div class="space-y-8">
                <div>
                    <h3 class="font-serif text-2xl font-bold text-white mb-2">Visit Our Dining Sanctuary</h3>
                    <p class="text-gray-400 text-sm">Centrally located with convenient dedicated valet parking.</p>
                </div>

                <div class="space-y-4 text-sm text-gray-300">
                    <div class="flex items-start gap-4 p-4 rounded-xl glass-card border border-gold-500/30">
                        <div class="w-10 h-10 rounded-full bg-emerald-900 border border-gold-500/40 flex items-center justify-center text-gold-400 flex-shrink-0">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Address</h4>
                            <p class="text-xs text-gray-400 mt-0.5">{{ \App\Models\Setting::get('restaurant_address', 'Plot 42, Emerald Promenade, Central Boulevard') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-xl glass-card border border-gold-500/30">
                        <div class="w-10 h-10 rounded-full bg-emerald-900 border border-gold-500/40 flex items-center justify-center text-gold-400 flex-shrink-0">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">Phone Reservations</h4>
                            <p class="text-xs text-gray-400 mt-0.5">{{ \App\Models\Setting::get('restaurant_phone', '+91 98765 43210') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-xl glass-card border border-gold-500/30">
                        <div class="w-10 h-10 rounded-full bg-emerald-900 border border-gold-500/40 flex items-center justify-center text-gold-400 flex-shrink-0">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold">WhatsApp Direct Concierge</h4>
                            <p class="text-xs text-gray-400 mt-0.5">+{{ \App\Models\Setting::get('restaurant_whatsapp', '919876543210') }}</p>
                            <a href="https://wa.me/{{ \App\Models\Setting::get('restaurant_whatsapp', '919876543210') }}" target="_blank" class="inline-block mt-2 text-xs font-bold text-gold-400 hover:text-gold-300">
                                Open WhatsApp Chat <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Google Map Embed Frame -->
                <div class="rounded-2xl overflow-hidden border border-gold-500/30 shadow-2xl h-64 bg-emerald-900/40">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14000!2d77.2090!3d28.6139!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjjCsDM2JzUwLjAiTiA3N8KwMTInMzIuNCJF!5e0!3m2!1sen!2sin!4v1600000000000!5m2!1sen!2sin" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Direct Table Booking Form -->
            <div class="glass-card rounded-2xl p-8 border border-gold-500/30 shadow-2xl">
                <span class="text-xs uppercase tracking-[0.25em] text-gold-400 font-bold block mb-1">Instant Reservation</span>
                <h3 class="font-serif text-2xl font-bold text-white mb-6">Book Your Dining Experience</h3>
                
                <form onsubmit="handleReservationSubmit(event)" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Full Name</label>
                        <input type="text" name="customer_name" required placeholder="Your Name" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Phone</label>
                            <input type="tel" name="customer_phone" required placeholder="+91 98765 43210" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Email</label>
                            <input type="email" name="customer_email" required placeholder="diner@email.com" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Guests</label>
                            <select name="guest_count" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                                <option value="2">2 Guests</option>
                                <option value="4" selected>4 Guests</option>
                                <option value="6">6 Guests</option>
                                <option value="10">10+ Guests</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Date</label>
                            <input type="date" name="reservation_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Time</label>
                            <select name="reservation_time" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                                <option value="12:30">12:30 PM</option>
                                <option value="19:30" selected>07:30 PM</option>
                                <option value="20:30">08:30 PM</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Seating Preference</label>
                        <select name="table_preference" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            <option value="Emerald Velvet Booth">Emerald Velvet Booth</option>
                            <option value="Glass Window View">Glass Window View</option>
                            <option value="Central Lounge Table">Central Lounge Table</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Special Requests</label>
                        <textarea name="special_requests" rows="2" placeholder="Anniversary decor, specific seating request..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400"></textarea>
                    </div>
                    <button type="submit" class="w-full py-3.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                        Send Booking Request
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

